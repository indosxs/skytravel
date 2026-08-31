<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Schedule;
use App\Http\Requests\ScheduleRequest;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function index(Request $request)
    {
        $query = Schedule::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('flight_number', 'like', "%{$search}%")
                ->orWhere('origin', 'like', "%{$search}%")
                ->orWhere('destination', 'like', "%{$search}%");
        }

        if ($request->filled('date')) {
            $query->whereDate('departure_time', $request->date);
        }

        $schedules = $query->orderBy('departure_time', 'desc')->paginate(15)->withQueryString();
        return view('admin.schedules.index', compact('schedules'));
    }

    public function create()
    {
        return view('admin.schedules.create');
    }

    public function store(ScheduleRequest $request)
    {
        Schedule::create($request->validated());
        return redirect()->route('admin.schedules.index')->with('success', 'Schedule created successfully.');
    }

    public function show(Schedule $schedule)
    {
        return view('admin.schedules.show', compact('schedule'));
    }

    public function edit(Schedule $schedule)
    {
        return view('admin.schedules.edit', compact('schedule'));
    }

    public function update(ScheduleRequest $request, Schedule $schedule)
    {
        $schedule->update($request->validated());
        return redirect()->route('admin.schedules.index')->with('success', 'Schedule updated successfully.');
    }

    public function destroy(Schedule $schedule)
    {
        $schedule->delete();
        return redirect()->route('admin.schedules.index')->with('success', 'Schedule deleted successfully. Moved to trash.');
    }

    public function trash(Request $request)
    {
        $query = Schedule::onlyTrashed();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('flight_number', 'like', "%{$search}%")
                ->orWhere('origin', 'like', "%{$search}%")
                ->orWhere('destination', 'like', "%{$search}%");
        }

        $schedules = $query->orderBy('deleted_at', 'desc')->paginate(10)->withQueryString();
        return view('admin.schedules.trash', compact('schedules'));
    }

    public function restore($id)
    {
        $schedule = Schedule::onlyTrashed()->findOrFail($id);
        $schedule->restore();
        return redirect()->route('admin.schedules.trash')->with('success', 'Schedule restored successfully.');
    }

    public function forceDelete($id)
    {
        $schedule = Schedule::onlyTrashed()->findOrFail($id);
        $schedule->forceDelete();
        return redirect()->route('admin.schedules.trash')->with('success', 'Schedule permanently deleted.');
    }
}
