<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Schedule;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $query = Schedule::where('departure_time', '>=', now())
            ->orderBy('departure_time', 'asc');

        if ($request->filled('origin')) {
            $query->where('origin', 'like', "%{$request->origin}%");
        }
        if ($request->filled('destination')) {
            $query->where('destination', 'like', "%{$request->destination}%");
        }

        $schedules = $query->withCount([
            'reservations' => function ($q) {
                $q->whereIn('status', ['paid', 'pending']);
            }
        ])->take(9)->get();

        // For dropdowns
        $origins = Schedule::where('departure_time', '>=', now())->select('origin')->distinct()->pluck('origin');
        $destinations = Schedule::where('departure_time', '>=', now())->select('destination')->distinct()->pluck('destination');

        return view('home', compact('schedules', 'origins', 'destinations'));
    }
}
