<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Passenger;
use App\Models\Reservation;
use Illuminate\Http\Request;

class ReservationAdminController extends Controller
{
    public function index(Request $request)
    {
        $query = Reservation::with('schedule');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('booking_code', 'like', "%{$search}%")
                ->orWhere('customer_name', 'like', "%{$search}%")
                ->orWhere('customer_email', 'like', "%{$search}%");
        }

        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        $reservations = $query->orderBy('created_at', 'desc')->paginate(10)->withQueryString();

        return view('admin.reservations.index', compact('reservations'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,paid,cancelled',
        ]);

        $reservation = Reservation::findOrFail($id);
        $reservation->update(['status' => $request->status]);

        return redirect()->route('admin.reservations.index')->with('success', 'Reservation status updated.');
    }

    public function show($id)
    {
        $reservation = Reservation::with(['schedule', 'details.option'])->findOrFail($id);
        return view('admin.reservations.show', compact('reservation'));
    }

    /**
     * Verify a ticket by code.
     *
     * Accepts ticket_number (e.g. SKY-4TAWS8-P1), booking_code (e.g. SKY-4TAWS8),
     * or identity_number (NIK/Passport).
     *
     * Uses try-catch with user-friendly flash messages instead of raw 500/404.
     */
    public function verifyTicket(string $code)
    {
        try {
            // 1. Try matching by ticket_number (most specific — exact match)
            $passenger = Passenger::with(['reservation.schedule'])
                ->where('ticket_number', $code)
                ->first();

            // 2. Fallback: match by booking_code on the reservation
            if (!$passenger) {
                $reservation = Reservation::with(['schedule', 'passengers'])
                    ->where('booking_code', $code)
                    ->first();

                if ($reservation) {
                    // Take the first passenger from this booking
                    $passenger = $reservation->passengers->first();
                    // Re-load with eager relations for consistency
                    if ($passenger) {
                        $passenger->load(['reservation.schedule']);
                    }
                }
            }

            // 3. Fallback: match by identity_number (NIK / Passport)
            if (!$passenger) {
                $passenger = Passenger::with(['reservation.schedule'])
                    ->where('identity_number', $code)
                    ->first();
            }

            // 4. Nothing found — redirect back with a friendly flash error
            if (!$passenger) {
                return redirect()
                    ->route('admin.tickets.index')
                    ->with('error', "Ticket not found. No match for code \"{$code}\" in ticket numbers, booking codes, or identity numbers.");
            }

            // Eagerly ensure we have the reservation & schedule loaded
            $passenger->load(['reservation.schedule']);
            $reservation = $passenger->reservation;

            // Guard against orphaned passenger (reservation somehow deleted)
            if (!$reservation) {
                return redirect()
                    ->route('admin.tickets.index')
                    ->with('error', "Passenger record found but has no linked reservation. Data may be corrupted for code \"{$code}\".");
            }

            // Determine verification status
            $isValid = in_array($reservation->status, ['paid', 'completed']);
            $statusMessage = $isValid
                ? "VALID — Status: " . strtoupper($reservation->status)
                : "INVALID — Status: " . strtoupper($reservation->status);

            // Check if flight has already departed
            if ($reservation->schedule && $reservation->schedule->departure_time < now() && $reservation->status === 'paid') {
                $statusMessage = "EXPIRED — Flight departed on " . $reservation->schedule->departure_time->format('d M Y, H:i');
                $isValid = false;
            }

            // Audit: record verification timestamp if not already boarded
            if ($passenger->check_in_status === 'pending') {
                $verifiedAt = now()->format('d M Y, H:i:s');
                $statusMessage .= " | Verified at {$verifiedAt}";
            } elseif ($passenger->check_in_status === 'boarded') {
                $statusMessage = "ALREADY BOARDED at " . ($passenger->check_in_at ? $passenger->check_in_at->format('d M Y, H:i') : 'N/A');
            }

            return view('admin.tickets.verify', compact('passenger', 'reservation', 'isValid', 'statusMessage'));
        } catch (\Throwable $e) {
            return redirect()
                ->route('admin.tickets.index')
                ->with('error', "An unexpected error occurred while verifying code \"{$code}\": " . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        $reservation = Reservation::findOrFail($id);
        $reservation->delete();
        return back()->with('success', 'Data reservasi berhasil dihapus ke tempat sampah.');
    }

    public function restore($id)
    {
        $reservation = Reservation::withTrashed()->findOrFail($id);
        $reservation->restore();
        return back()->with('success', 'Data reservasi berhasil direstore.');
    }

    public function tickets(Request $request)
    {
        $query = Passenger::with(['reservation.schedule']);

        if ($request->has('search')) {
            $search = $request->search;
            $query->where('ticket_number', 'like', "%{$search}%")
                ->orWhere('name', 'like', "%{$search}%")
                ->orWhere('identity_number', 'like', "%{$search}%")
                ->orWhereHas('reservation', function ($q) use ($search) {
                    $q->where('booking_code', 'like', "%{$search}%");
                });
        }

        $passengers = $query->orderBy('updated_at', 'desc')->paginate(20);
        return view('admin.tickets.index', compact('passengers'));
    }

    public function checkinTicket(Request $request, $id)
    {
        $passenger = Passenger::findOrFail($id);
        $passenger->update([
            'check_in_status' => 'boarded',
            'check_in_at' => now(),
        ]);
        return back()->with('success', 'Ticket successfully marked as boarded.');
    }
}
