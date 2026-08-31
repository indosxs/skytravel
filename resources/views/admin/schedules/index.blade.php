@extends('layouts.admin')

@section('content')
    <div class="mb-8 animate-fade-in-up flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-teal-400 to-indigo-400">
                Manage Schedules
            </h1>
            <p class="text-slate-400 mt-1">Atur jadwal keberangkatan, rute terbang, dan alokasi harga.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.schedules.trash') }}"
                class="px-5 py-2.5 bg-slate-800 text-slate-300 rounded-xl hover:bg-slate-700 border border-slate-700 transition font-medium text-sm flex items-center gap-2">
                <svg class="w-4 h-4 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                View Trash
            </a>
            <a href="{{ route('admin.schedules.create') }}"
                class="px-5 py-2.5 bg-teal-500 text-white rounded-xl hover:bg-teal-400 shadow-[0_0_15px_-3px_rgba(20,184,166,0.5)] transition font-medium text-sm">Add
                New Schedule
            </a>
        </div>
    </div>

    <!-- Filters & Search -->
    <div style="animation-delay: 100ms"
        class="animate-fade-in-up mb-6 bg-slate-900/60 border border-slate-800 p-4 rounded-xl">
        <form method="GET" action="{{ route('admin.schedules.index') }}" class="flex flex-col sm:flex-row gap-4">
            <div class="flex-1 relative">
                <span class="absolute inset-y-0 left-3 flex items-center text-slate-500">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </span>
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Search Flight No, Origin, Dest..."
                    class="w-full bg-slate-950 border border-slate-700 rounded-xl pl-10 pr-4 py-2 text-slate-200 focus:ring-2 focus:ring-teal-500 outline-none">
            </div>
            <div class="sm:w-48">
                <input type="date" name="date" value="{{ request('date') }}"
                    class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-2 text-slate-200 focus:ring-2 focus:ring-teal-500 outline-none">
            </div>
            <button type="submit"
                class="px-6 py-2 bg-teal-500 hover:bg-teal-400 text-slate-900 font-bold rounded-xl transition-all shadow-[0_0_15px_-3px_rgba(20,184,166,0.5)]">
                Filter
            </button>
            <a href="{{ route('admin.schedules.index') }}"
                class="px-4 py-2 border border-slate-700 text-slate-400 hover:text-white hover:bg-slate-700 rounded-xl transition text-center flex items-center justify-center">Reset</a>
        </form>
    </div>

    <div style="animation-delay: 150ms"
        class="animate-fade-in-up bg-slate-900/60 border border-slate-800 rounded-2xl overflow-hidden shadow-lg">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-400">
                <thead class="bg-slate-900/80 text-slate-400 text-xs uppercase font-semibold tracking-wider">
                    <tr class="border-b border-slate-800">
                        <th class="px-5 py-4 text-center">Flight</th>
                        <th class="px-5 py-4">Origin / Dest</th>
                        <th class="px-5 py-4">Departure / Arrival</th>
                        <th class="px-5 py-4 text-right">Price (Rp)</th>
                        <th class="px-5 py-4 text-center">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/70">
                    @forelse($schedules as $sched)
                        <tr class="hover:bg-slate-800/30 transition-colors group">
                            <td class="px-5 py-4 text-center font-semibold text-white">
                                <span
                                    class="bg-teal-500/10 border border-teal-500/20 text-teal-400 font-mono tracking-widest py-1 px-3 flex items-center justify-center rounded-lg uppercase text-xs w-max mx-auto">{{ $sched->flight_number }}</span>
                            </td>
                            <td class="px-5 py-4 text-slate-300">
                                <span class="block font-medium text-slate-200">{{ $sched->origin }}</span>
                                <span class="block text-slate-500 text-xs mt-0.5">to {{ $sched->destination }}</span>
                            </td>
                            <td class="px-5 py-4 text-slate-300">
                                <span
                                    class="block text-indigo-300 font-medium text-xs">{{ $sched->departure_time->format('d M Y, H:i') }}</span>
                                <span
                                    class="block border-t border-slate-700/50 mt-1 pt-1 text-slate-500 text-xs">{{ $sched->arrival_time->format('d M Y, H:i') }}</span>
                            </td>
                            <td class="px-5 py-4 text-right text-slate-200 font-bold text-sm">
                                {{ number_format($sched->price, 0, ',', '.') }}</td>
                            <td class="px-5 py-4 flex items-center justify-center gap-2 h-full py-auto">
                                <a href="{{ route('admin.schedules.show', $sched->id) }}"
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-slate-300 bg-slate-800 border border-slate-700 rounded-lg hover:bg-slate-700 hover:text-white hover:border-teal-500/50 transition-all">View</a>
                                <a href="{{ route('admin.schedules.edit', $sched->id) }}"
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-teal-300 bg-teal-500/10 border border-teal-500/30 rounded-lg hover:bg-teal-500/20 hover:text-teal-200 transition-all">Edit</a>

                                <button type="button"
                                    @click="$dispatch('open-delete-modal', { url: '{{ route('admin.schedules.destroy', $sched->id) }}', name: 'Flight {{ $sched->flight_number }}' })"
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-rose-300 bg-rose-500/10 border border-rose-500/30 rounded-lg hover:bg-rose-500/20 hover:text-rose-200 transition-all">Delete</button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-12 text-slate-500 font-medium">No schedules found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-5 py-4 border-t border-slate-800">
            {{ $schedules->links() }}
        </div>
    </div>
@endsection