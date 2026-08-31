@extends('layouts.admin')

@section('content')
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold">Add New Schedule</h1>
        <a href="{{ route('admin.schedules.index') }}" class="text-slate-400 hover:text-white transition">← Back to List</a>
    </div>

    <div class="bg-slate-900 border border-slate-800 rounded-xl p-8 shadow-lg max-w-3xl">
        <form action="{{ route('admin.schedules.store') }}" method="POST">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-slate-400 mb-2">Flight Number</label>
                    <input type="text" name="flight_number" value="{{ old('flight_number') }}" required
                        class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-3 text-slate-200 focus:ring-teal-500 focus:border-teal-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-2">Origin</label>
                    <input type="text" name="origin" value="{{ old('origin') }}" required
                        class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-3 text-slate-200 focus:ring-teal-500 focus:border-teal-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-2">Destination</label>
                    <input type="text" name="destination" value="{{ old('destination') }}" required
                        class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-3 text-slate-200 focus:ring-teal-500 focus:border-teal-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-2">Departure Time</label>
                    <input type="datetime-local" name="departure_time" value="{{ old('departure_time') }}" required
                        class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-3 text-slate-400 focus:ring-teal-500 focus:border-teal-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-2">Arrival Time</label>
                    <input type="datetime-local" name="arrival_time" value="{{ old('arrival_time') }}" required
                        class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-3 text-slate-400 focus:ring-teal-500 focus:border-teal-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-2">Price (Rp)</label>
                    <input type="number" name="price" value="{{ old('price') }}" required min="0" step="1"
                        class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-3 text-slate-200 focus:ring-teal-500 focus:border-teal-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-2">Seat Capacity</label>
                    <input type="number" name="seat_capacity" value="{{ old('seat_capacity') }}" required min="1" step="1"
                        class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-3 text-slate-200 focus:ring-teal-500 focus:border-teal-500">
                </div>
            </div>

            <div class="mt-8 flex justify-end">
                <button type="submit"
                    class="px-8 py-3 bg-teal-500 hover:bg-teal-400 text-white rounded-xl font-bold transition shadow-lg shadow-teal-500/20">
                    Save Schedule
                </button>
            </div>
        </form>
    </div>
@endsection