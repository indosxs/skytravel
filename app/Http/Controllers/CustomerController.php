<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reservation;
use App\Models\Schedule;

class CustomerController extends Controller
{
    public function dashboard(Request $request)
    {
        $user = $request->user();
        $totalBookings = Reservation::where('user_id', $user->id)->count();
        $activeBookings = Reservation::where('user_id', $user->id)
            ->where('status', 'paid')
            ->whereHas('schedule', function ($q) {
                $q->where('departure_time', '>', now());
            })->count();

        $upcomingFlights = Reservation::with('schedule')
            ->where('user_id', $user->id)
            ->where('status', 'paid')
            ->whereHas('schedule', function ($q) {
                $q->where('departure_time', '>', now());
            })
            ->orderBy(Schedule::select('departure_time')->whereColumn('schedules.id', 'reservations.schedule_id'))
            ->take(3)
            ->get();

        return view('customer.dashboard', compact('totalBookings', 'activeBookings', 'upcomingFlights', 'user'));
    }

    public function bookings(Request $request)
    {
        $bookings = Reservation::with(['schedule', 'passengers'])->where('user_id', $request->user()->id)->orderBy('created_at', 'desc')->paginate(10);
        return view('customer.bookings', compact('bookings'));
    }
}
