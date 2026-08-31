@extends('layouts.admin')

@section('content')
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold">Schedule Details</h1>
        <a href="{{ route('admin.schedules.index') }}" class="text-slate-400 hover:text-white transition">← Back to List</a>
    </div>

    <div class="bg-slate-900 border border-slate-800 rounded-xl p-8 shadow-lg max-w-3xl">
        <div class="space-y-6 text-slate-300">
            <div>
                <p class="text-slate-500 text-sm font-semibold uppercase mb-1">Flight Number</p>
                <p class="text-xl font-bold text-white">{{ $schedule->flight_number }}</p>
            </div>
            <div class="grid grid-cols-2 gap-6 border-t border-slate-800 pt-6">
                <div>
                    <p class="text-slate-500 text-sm font-semibold uppercase mb-1">Origin</p>
                    <p class="font-medium text-white">{{ $schedule->origin }}</p>
                </div>
                <div>
                    <p class="text-slate-500 text-sm font-semibold uppercase mb-1">Destination</p>
                    <p class="font-medium text-white">{{ $schedule->destination }}</p>
                </div>
                <div>
                    <p class="text-slate-500 text-sm font-semibold uppercase mb-1">Departure Time</p>
                    <p class="font-medium text-white">{{ $schedule->departure_time->format('l, d M Y - H:i') }}</p>
                </div>
                <div>
                    <p class="text-slate-500 text-sm font-semibold uppercase mb-1">Arrival Time</p>
                    <p class="font-medium text-white">{{ $schedule->arrival_time->format('l, d M Y - H:i') }}</p>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-6 border-t border-slate-800 pt-6">
                <div>
                    <p class="text-slate-500 text-sm font-semibold uppercase mb-1">Price (Base Fare)</p>
                    <p class="font-bold text-teal-400 text-xl">Rp {{ number_format($schedule->price, 0, ',', '.') }}</p>
                </div>
                <div>
                    <p class="text-slate-500 text-sm font-semibold uppercase mb-1">Total Seat Capacity</p>
                    <p class="font-medium text-white">{{ $schedule->seat_capacity }} Seats</p>
                </div>
            </div>
        </div>

        <div class="mt-8 pt-6 border-t border-slate-800 flex justify-end gap-3">
            <a href="{{ route('admin.schedules.edit', $schedule->id) }}"
                class="px-6 py-2 bg-teal-500 text-white rounded-lg hover:bg-teal-400 font-medium transition">Edit
                Schedule</a>
        </div>
    </div>
@endsection