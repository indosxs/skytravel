<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Enums\TransactionStatus;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        // Query dasar: semua transaksi kecuali PENDING (atau sesuaikan dengan kebutuhan)
        $query = Reservation::with('schedule')->orderBy('created_at', 'desc');

        // Filter berdasarkan status tab
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Search berdasarkan nama penumpang, email, no. penerbangan, atau booking code
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('customer_name', 'like', "%{$search}%")
                    ->orWhere('customer_email', 'like', "%{$search}%")
                    ->orWhere('booking_code', 'like', "%{$search}%")
                    ->orWhereHas('schedule', function ($sq) use ($search) {
                        $sq->where('flight_number', 'like', "%{$search}%")
                            ->orWhere('origin', 'like', "%{$search}%")
                            ->orWhere('destination', 'like', "%{$search}%");
                    });
            });
        }

        $transactions = $query->paginate(10)->withQueryString();

        // Summary Stats (selalu dari semua data, tidak terpengaruh filter)
        $totalRevenue = Reservation::where('status', TransactionStatus::SUCCESS->value)->sum('total_price');
        $totalPaid = Reservation::where('status', TransactionStatus::SUCCESS->value)->count();
        $totalPending = Reservation::where('status', TransactionStatus::PENDING->value)->count();

        return view('admin.transactions.index', compact(
            'transactions',
            'totalRevenue',
            'totalPaid',
            'totalPending'
        ));
    }

    public function show($id)
    {
        $transaction = Reservation::with(['schedule', 'details.option', 'passengers'])->findOrFail($id);
        return view('admin.transactions.show', compact('transaction'));
    }

    public function downloadTicket($id)
    {
        $transaction = Reservation::with(['schedule', 'details.option', 'passengers'])->findOrFail($id);

        $pdf = Pdf::loadView('pdf.e-ticket', compact('transaction'));
        $pdf->setPaper('A4', 'portrait');

        return $pdf->download('E-Ticket-' . $transaction->booking_code . '.pdf');
    }
}
