<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use App\Models\Option;
use App\Models\Passenger;
use App\Models\Reservation;
use App\Models\ReservationDetail;
use App\Http\Requests\ReservationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Enums\TransactionStatus;

/**
 * Class ReservationController
 * 
 * Menangani proses pemesanan tiket penerbangan dari end-user (guest / registered user).
 * Termasuk pemilihan jadwal, alokasi kursi real-time dengan pessimistic locking,
 * dan checkout serta pembuatan e-ticket PDF.
 * 
 * @package App\Http\Controllers
 */
class ReservationController extends Controller
{
    /**
     * Menampilkan form pembuatan reservasi dan peta kursi interaktif.
     * Mengambil jadwal penerbangan aktif, opsi tambahan (add-ons), 
     * serta status ketersediaan kursi saat ini.
     *
     * @param Request $request Object request Expressive untuk filtering pencarian
     * @return \Illuminate\View\View Tampilan Blade form reservasi
     */
    public function create(Request $request)
    {
        // Mendapatkan jadwal penerbangan yang akan datang saja
        $schedules = Schedule::where('departure_time', '>=', now())
            ->orderBy('departure_time', 'asc')
            ->get();

        $selectedScheduleId = $request->query('schedule_id');
        if (!$selectedScheduleId && $schedules->isNotEmpty()) {
            $selectedScheduleId = $schedules->first()->id;
        }

        $options = Option::all()->groupBy('category');

        $bookedSeats = [];
        if ($selectedScheduleId) {
            // Mengambil nomor kursi penumpang yang terkait dengan jadwal terpilih & status transaksi valid
            $bookedSeats = Passenger::whereHas('reservation', function ($q) use ($selectedScheduleId) {
                $q->where('schedule_id', $selectedScheduleId)
                    ->whereIn('status', [TransactionStatus::SUCCESS->value, TransactionStatus::PENDING->value]);
            })->pluck('seat_number')->toArray();
        }

        $selectedSchedule = $schedules->firstWhere('id', $selectedScheduleId);
        $passengersCount = (int) $request->query('passengers_count', 1);

        return view('reservation.create', compact('schedules', 'selectedScheduleId', 'selectedSchedule', 'bookedSeats', 'options', 'passengersCount'));
    }

    /**
     * API Endpoint untuk Alpine.js real-time seat polling.
     * Mengembalikan daftar kursi ter-booking dalam format JSON.
     *
     * @param int|string $scheduleId ID jadwal penerbangan
     * @return \Illuminate\Http\JsonResponse JSON status dari ketersediaan kursi
     */
    public function bookedSeatsJson($scheduleId)
    {
        $bookedSeats = Passenger::whereHas('reservation', function ($q) use ($scheduleId) {
            $q->where('schedule_id', $scheduleId)
                ->whereIn('status', [TransactionStatus::SUCCESS->value, TransactionStatus::PENDING->value]);
        })->pluck('seat_number')->toArray();

        return response()->json([
            'booked' => $bookedSeats,
            'timestamp' => now()->toIso8601String(),
        ]);
    }

    /**
     * View untuk mengonfirmasi ulang data tiket sebelum pembayaran final.
     * Menghitung total biaya: [Tarif Dasar × Jml Penumpang] + Total Add-ons
     *
     * @param ReservationRequest $request Data yang tervalidasi dari pengguna
     * @return \Illuminate\View\View Layar konfirmasi rincian pesanan
     */
    public function confirm(ReservationRequest $request)
    {
        $schedule = Schedule::findOrFail($request->schedule_id);
        $selectedOptions = [];
        $optionsTotal = 0;

        if ($request->has('options')) {
            foreach ($request->options as $optId => $optData) {
                if (isset($optData['selected']) && $optData['selected'] == 1) {
                    $qty = max(1, intval($optData['quantity'] ?? 1));
                    $option = Option::find($optId);
                    if ($option) {
                        $subtotal = $option->price * $qty;
                        $optionsTotal += $subtotal;
                        $selectedOptions[] = [
                            'id' => $option->id,
                            'name' => $option->name,
                            'category' => $option->category,
                            'price' => $option->price,
                            'quantity' => $qty,
                            'subtotal' => $subtotal,
                        ];
                    }
                }
            }
        }

        $baseFareTotal = $schedule->price * intval($request->total_passengers);
        $grandTotal = $baseFareTotal + $optionsTotal;

        return view('reservation.confirm', [
            'input' => $request->validated(),
            'schedule' => $schedule,
            'selectedOptions' => $selectedOptions,
            'schedulePrice' => $schedule->price,
            'baseFareTotal' => $baseFareTotal,
            'optionsTotal' => $optionsTotal,
            'grandTotal' => $grandTotal
        ]);
    }

    /**
     * Menyimpan data reservasi final ke dalam database dengan proteksi Deadlock / Race Condition.
     *
     * Logika utama menggunakan Pessimistic Locking dengan transaksi DB.
     * Validasi double seat booking akan dilakukan sebelum di commit.
     *
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Exception apabila terjadi race condition / kursi baru saja diambil orang lain
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_email' => 'required|email|max:255',
            'customer_phone' => 'required|string|max:20',
            'schedule_id' => 'required|exists:schedules,id',
            'total_passengers' => 'required|integer|min:1|max:5',
            'passengers' => 'required|array',
            'passengers.*.title' => 'required|string|in:Mr,Mrs,Ms',
            'passengers.*.name' => 'required|string|max:255',
            'passengers.*.identity_type' => 'required|string|in:KTP,Passport',
            'passengers.*.identity_number' => 'required|string|max:20',
            'passengers.*.seat_number' => 'required|string|max:10',
            'options_data' => 'nullable|string',
        ]);

        $submittedSeats = collect($validated['passengers'])->pluck('seat_number');
        if ($submittedSeats->unique()->count() !== $submittedSeats->count()) {
            return back()->withErrors(['passengers' => 'Two passengers cannot share the same seat number.']);
        }

        try {
            // Memulai transaksi Database
            $reservation = DB::transaction(function () use ($validated, $request) {
                // [PESSIMISTIC LOCKING] Kunci baris jadwal selama transaksi ini berlangsung untuk mencegah perubahan harga/status mendadak
                $schedule = Schedule::lockForUpdate()->findOrFail($validated['schedule_id']);

                // [PESSIMISTIC LOCKING] Kunci baris kursi terkait jadwal ini hingga commit, dan perbarui data.
                $takenSeats = Passenger::whereHas('reservation', function ($q) use ($schedule) {
                    $q->where('schedule_id', $schedule->id)
                        ->whereIn('status', [TransactionStatus::SUCCESS->value, TransactionStatus::PENDING->value]);
                })->lockForUpdate()->pluck('seat_number')->toArray();

                $chosenSeats = collect($validated['passengers'])->pluck('seat_number')->toArray();
                $conflicts = array_intersect($chosenSeats, $takenSeats);

                // [RACE CONDITION PRE-CHECK] Validasi benturan dengan status kursi mutakhir
                if (!empty($conflicts)) {
                    throw new \Exception('The seat you selected has just been booked by another user. Please select a different seat.');
                }

                $optionsTotal = 0;
                $detailsToInsert = [];
                if (!empty($request->options_data)) {
                    $rawOptions = json_decode($request->options_data, true) ?? [];
                    foreach ($rawOptions as $item) {
                        $option = Option::findOrFail($item['id']);
                        $qty = $item['quantity'];
                        $subtotal = $option->price * $qty;
                        $optionsTotal += $subtotal;
                        $detailsToInsert[] = ['option_id' => $option->id, 'price' => $option->price, 'quantity' => $qty];
                    }
                }

                $baseFare = $schedule->price * intval($validated['total_passengers']);
                $totalPrice = $baseFare + $optionsTotal;
                // Generate secure random booking code
                $bookingCode = 'SKY-' . strtoupper(Str::random(6));

                $firstPax = $validated['passengers'][0];

                // Memasukkan data transaksi utama
                $res = Reservation::create([
                    'user_id' => $request->user() ? $request->user()->id : null,
                    'booking_code' => $bookingCode,
                    'title' => $firstPax['title'],
                    'nik' => $firstPax['identity_number'],
                    'customer_name' => $firstPax['name'],
                    'customer_email' => $validated['customer_email'],
                    'customer_phone' => $validated['customer_phone'],
                    'schedule_id' => $schedule->id,
                    'seat_number' => $firstPax['seat_number'],
                    'total_passengers' => intval($validated['total_passengers']),
                    'total_price' => $totalPrice,
                    'status' => TransactionStatus::SUCCESS->value,
                ]);

                // Record riwayat detail masing-masing penumpang dan integrasinya ke tabel utama
                foreach ($validated['passengers'] as $index => $pax) {
                    $res->passengers()->create([
                        'title' => $pax['title'],
                        'name' => $pax['name'],
                        'identity_type' => $pax['identity_type'],
                        'identity_number' => $pax['identity_number'],
                        'seat_number' => $pax['seat_number'],
                        'ticket_number' => strtoupper($bookingCode . '-P' . ($index + 1)),
                    ]);
                }

                // Masukan Add-ons opsional jika ada
                foreach ($detailsToInsert as $detail) {
                    $res->details()->create($detail);
                }

                return $res;
            });

            return redirect()->route('reservation.success', $reservation->id);

        } catch (\Exception $e) {
            // Rollback dan tampilkan pesan kesalahan benturan
            return redirect()->route('reservation.create', [
                'schedule_id' => $validated['schedule_id'],
                'passengers_count' => $validated['total_passengers'],
            ])->withErrors(['passengers' => $e->getMessage()]);
        }
    }

    /**
     * Menampilkan halaman sukses checkout transaksi berserta QR Code
     * untuk setiap penumpang.
     *
     * @param int|string $id ID unik Reservasi
     * @return \Illuminate\View\View Halaman ringkasan sukses pesanan
     */
    public function success($id)
    {
        $reservation = Reservation::with(['schedule', 'details.option', 'passengers'])->findOrFail($id);

        if (request()->user() && !request()->user()->can('view', $reservation)) {
            abort(403, 'Unauthorized access to this booking.');
        }

        $passengerQrCodes = [];
        // [QR CODE GENERATOR] Menghasilkan base64 QR Code untuk diverifikasi
        foreach ($reservation->passengers as $passenger) {
            $qrUrl = route('admin.tickets.verify', $passenger->ticket_number);
            $passengerQrCodes[$passenger->id] = base64_encode(
                QrCode::size(120)->errorCorrection('H')->generate($qrUrl)
            );
        }

        return view('reservation.success', compact('reservation', 'passengerQrCodes'));
    }

    /**
     * Mengunduh E-Ticket dalam form PDF secara real-time.
     * DOMPDF Engine melakukan rendering UI ticket menggunakan ukuran kertas A4.
     *
     * @param int|string $passengerId ID penumpang target
     * @return \Illuminate\Http\Response Hasil unduhan E-Ticket.
     */
    public function downloadTicketPdf($passengerId)
    {
        $passenger = Passenger::with(['reservation.schedule', 'reservation.details.option'])->findOrFail($passengerId);
        $reservation = $passenger->reservation;

        if (!$reservation) {
            abort(404, 'Reservation not found for this passenger.');
        }

        $qrCode = null;
        try {
            $qrUrl = route('admin.tickets.verify', $passenger->ticket_number);
            $qrCode = base64_encode(
                QrCode::size(120)->errorCorrection('H')->generate($qrUrl)
            );
        } catch (\Throwable $e) {
        }

        // [PDF RENDERER] Melakukan integrasi dengan package dompdf
        $pdf = Pdf::loadView('reservation.ticket-pdf', [
            'passenger' => $passenger,
            'reservation' => $reservation,
            'qrCode' => $qrCode,
        ]);

        $pdf->setPaper('A4', 'portrait');

        $filename = 'E-Ticket-' . $passenger->ticket_number . '.pdf';

        return $pdf->download($filename);
    }
}
