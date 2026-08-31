@extends('layouts.admin')
@section('title', 'Admin - Tickets Management')

@section('content')
    <div class="mb-8 animate-fade-in-up">
        <h1 class="text-3xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-teal-400 to-indigo-400">
            Tickets & Boarding
        </h1>
        <p class="text-slate-400 mt-1">Manage passenger check-ins and verify tickets.</p>
    </div>

    @if(session('error'))
        <div class="mb-6 p-4 bg-red-500/10 border border-red-500/30 rounded-xl flex items-center gap-3 animate-fade-in-up">
            <svg class="w-5 h-5 text-red-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z" />
            </svg>
            <p class="text-red-400 text-sm font-medium">{{ session('error') }}</p>
        </div>
    @endif

    @if(session('success'))
        <div class="mb-6 p-4 bg-teal-500/10 border border-teal-500/30 rounded-xl flex items-center gap-3 animate-fade-in-up">
            <svg class="w-5 h-5 text-teal-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
            </svg>
            <p class="text-teal-400 text-sm font-medium">{{ session('success') }}</p>
        </div>
    @endif

    <div style="animation-delay: 100ms"
        class="animate-fade-in-up mb-6 bg-slate-900/60 border border-slate-800 p-4 rounded-xl">
        <form method="GET" action="{{ route('admin.tickets.index') }}" class="flex gap-4">
            <div class="relative flex-1">
                <span class="absolute inset-y-0 left-3 flex items-center text-slate-500">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </span>
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Search Ticket No, PNR, or Name..."
                    class="w-full bg-slate-950 border border-slate-700 rounded-xl pl-10 pr-4 py-2 text-sm text-slate-200 focus:ring-2 focus:ring-teal-500 outline-none transition placeholder-slate-600">
            </div>
            <button type="submit"
                class="px-6 py-2 bg-teal-500 hover:bg-teal-400 text-slate-900 font-bold rounded-xl transition-all shadow-[0_0_15px_-3px_rgba(20,184,166,0.5)]">
                Search
            </button>
        </form>
    </div>

    <div style="animation-delay: 150ms"
        class="animate-fade-in-up bg-slate-900/60 border border-slate-800 rounded-2xl overflow-hidden shadow-lg">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-400">
                <thead class="bg-slate-900/80 text-slate-400 text-xs uppercase font-semibold tracking-wider">
                    <tr class="border-b border-slate-800">
                        <th class="px-5 py-4">Ticket Number</th>
                        <th class="px-5 py-4">Booking (PNR)</th>
                        <th class="px-5 py-4">Passenger</th>
                        <th class="px-5 py-4">Seat</th>
                        <th class="px-5 py-4">Flight</th>
                        <th class="px-5 py-4 text-center">Status</th>
                        <th class="px-5 py-4 text-center">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/70">
                    @forelse($passengers as $pax)
                        <tr class="hover:bg-slate-800/30 transition-colors group">
                            <td class="px-5 py-4 font-mono font-bold text-teal-400 text-xs">
                                <span class="bg-teal-500/10 px-2.5 py-1 rounded-lg border border-teal-500/20">
                                    {{ $pax->ticket_number }}
                                </span>
                            </td>
                            <td class="px-5 py-4 font-bold text-slate-200">{{ $pax->reservation?->booking_code ?? '—' }}</td>
                            <td class="px-5 py-4">
                                <p class="text-white font-medium">{{ $pax->name }}</p>
                                <p class="text-[10px] text-slate-500 mt-1 uppercase">{{ $pax->identity_type }}:
                                    {{ $pax->identity_number }}</p>
                            </td>
                            <td class="px-5 py-4 font-black text-indigo-400">{{ $pax->seat_number }}</td>
                            <td class="px-5 py-4">
                                <span class="text-slate-300">{{ $pax->reservation?->schedule?->flight_number ?? '—' }}</span>
                                @if($pax->reservation?->schedule?->departure_time)
                                    <p class="text-xs text-slate-500 mt-0.5">
                                        {{ $pax->reservation->schedule->departure_time->format('d M, H:i') }}</p>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-center">
                                <x-admin-status-badge :status="$pax->check_in_status === 'boarded' ? 'boarded' : 'pending'" />
                            </td>
                            <td class="px-5 py-4 text-center">
                                <a href="{{ route('admin.tickets.verify', $pax->ticket_number) }}"
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-slate-300 bg-slate-800 border border-slate-700 rounded-lg hover:bg-slate-700 hover:text-white hover:border-teal-500/50 transition-all">Manage</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-12 text-center text-slate-500 font-medium">
                                No tickets found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-5 py-4 border-t border-slate-800">
            {{ $passengers->links('pagination::tailwind') }}
        </div>
    </div>
@endsection