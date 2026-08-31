@extends('layouts.admin')
@section('title', 'Ticket Verification')

@section('content')
    <div class="max-w-lg mx-auto py-12 animate-fade-in-up">

        {{-- Status Icon + Header --}}
        <div class="text-center mb-8">
            @if($isValid)
                <div
                    class="w-24 h-24 bg-green-500/20 text-green-500 rounded-full flex items-center justify-center mx-auto mb-6 shadow-[0_0_40px_-10px_rgba(34,197,94,0.5)]">
                    <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                    </svg>
                </div>
                <h2 class="text-3xl font-black text-white mb-2">TICKET VALID ✓</h2>
            @else
                <div
                    class="w-24 h-24 bg-red-500/20 text-red-500 rounded-full flex items-center justify-center mx-auto mb-6 shadow-[0_0_40px_-10px_rgba(239,68,68,0.5)]">
                    <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12">
                        </path>
                    </svg>
                </div>
                <h2 class="text-3xl font-black text-white mb-2">TICKET INVALID ✗</h2>
            @endif

            <p class="text-lg text-slate-400 font-semibold">{{ $statusMessage }}</p>
        </div>

        {{-- Ticket Details Card --}}
        <div class="bg-slate-900 border border-slate-700 rounded-2xl p-6 text-left shadow-2xl space-y-4">

            <div>
                <p class="text-xs text-slate-500 uppercase font-bold tracking-widest mb-1">Ticket Number</p>
                <p class="font-mono text-xl font-bold text-teal-400">{{ $passenger->ticket_number ?? 'N/A' }}</p>
            </div>

            <div>
                <p class="text-xs text-slate-500 uppercase font-bold tracking-widest mb-1">Booking Code</p>
                <p class="font-mono text-lg font-bold text-indigo-400">{{ $reservation?->booking_code ?? 'N/A' }}</p>
            </div>

            <div class="border-t border-slate-800 pt-4">
                <p class="text-xs text-slate-500 uppercase font-bold tracking-widest mb-1">Passenger</p>
                <p class="text-lg font-bold text-slate-200">{{ $passenger->title ?? '' }}.
                    {{ $passenger->name ?? 'Unknown' }}</p>
                <p class="text-sm text-slate-400">{{ $passenger->identity_type ?? '' }}:
                    {{ $passenger->identity_number ?? 'N/A' }}</p>
            </div>

            <div class="grid grid-cols-2 gap-4 border-t border-slate-800 pt-4">
                <div>
                    <p class="text-xs text-slate-500 uppercase font-bold tracking-widest mb-1">Seat</p>
                    <p class="font-black text-2xl text-indigo-400">{{ $passenger->seat_number ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-xs text-slate-500 uppercase font-bold tracking-widest mb-1">Flight</p>
                    <p class="font-bold text-slate-200">{{ $reservation?->schedule?->flight_number ?? 'N/A' }}</p>
                </div>
            </div>

            @if($reservation?->schedule)
                <div class="bg-slate-950 p-4 rounded-xl border border-slate-800 text-center">
                    <p class="text-slate-300 font-bold">{{ $reservation->schedule->origin ?? '?' }} ➔
                        {{ $reservation->schedule->destination ?? '?' }}</p>
                    <p class="text-sm text-slate-500 mt-1">
                        {{ $reservation->schedule->departure_time?->format('d M Y, H:i') ?? 'N/A' }}</p>
                </div>
            @else
                <div class="bg-slate-950 p-4 rounded-xl border border-red-900/50 text-center">
                    <p class="text-red-400 font-semibold text-sm">⚠ Flight schedule data is missing for this reservation.</p>
                </div>
            @endif

            {{-- Boarding Action --}}
            @if($passenger->check_in_status === 'pending' && $isValid)
                <form action="{{ route('admin.tickets.checkin', $passenger->id) }}" method="POST" class="mt-4">
                    @csrf
                    @method('PATCH')
                    <button type="submit"
                        class="w-full py-3 bg-teal-500 hover:bg-teal-400 text-slate-900 font-bold rounded-xl transition-all shadow-[0_0_20px_-5px_rgba(20,184,166,0.5)] uppercase tracking-wider">
                        Confirm Boarding
                    </button>
                </form>
            @elseif($passenger->check_in_status === 'boarded')
                <div
                    class="mt-4 py-3 bg-indigo-500/20 text-indigo-400 font-bold rounded-xl text-center border border-indigo-500/30 uppercase tracking-wider">
                    Already Boarded ({{ $passenger->check_in_at?->format('H:i') ?? 'N/A' }})
                </div>
            @endif
        </div>

        {{-- Back Link --}}
        <div class="mt-6 text-center">
            <a href="{{ route('admin.tickets.index') }}"
                class="text-slate-400 hover:text-white transition font-medium text-sm inline-flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18">
                    </path>
                </svg>
                Back to Tickets
            </a>
        </div>
    </div>

    <style>
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade-in-up {
            animation: fadeInUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) both;
        }
    </style>
@endsection