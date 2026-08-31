<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Reservation;
use App\Models\Schedule;

class DashboardController extends Controller
{
    public function index()
    {
        $totalReservations = Reservation::count();
        $totalRevenue = Reservation::whereIn('status', ['paid', 'completed'])->sum('total_price');
        $totalSchedules = Schedule::count();
        $totalBoarded = \App\Models\Passenger::where('check_in_status', 'boarded')->count();

        $recentReservations = Reservation::with('schedule')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalReservations',
            'totalRevenue',
            'totalSchedules',
            'totalBoarded',
            'recentReservations'
        ));
    }
}
