@extends('layouts.app')
@section('title', 'SkyTravel - Booking Confirmed!')

@section('content')
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

        <!-- Success Banner -->
        <div class="text-center mb-10 animate-fade-in-up">
            <div
                class="w-20 h-20 bg-teal-500/20 text-teal-400 rounded-full flex items-center justify-center mx-auto mb-5 shadow-[0_0_40px_-10px_rgba(20,184,166,0.6)]">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                </svg>
            </div>
            <h2 class="text-4xl font-black text-white tracking-tight mb-2">Booking Confirmed!</h2>
            <p class="text-slate-400 text-lg">Your tickets are ready. Download each e-ticket as a PDF below.</p>
            <p class="text-indigo-400 font-mono text-xl font-bold mt-3 tracking-widest">{{ $reservation->booking_code }}</p>
        </div>

        <!-- Action Buttons -->
        <div class="flex flex-col sm:flex-row gap-3 mb-10 justify-center">
            <a href="{{ route('home') }}"
                class="px-6 py-3 bg-slate-800 hover:bg-slate-700 text-slate-200 font-semibold rounded-xl transition-all flex items-center justify-center gap-2 border border-slate-700">
                Back to Home
            </a>
        </div>

        <!-- Multi-Stub E-Tickets: one per passenger -->
        @foreach($reservation->passengers as $passenger)
            @php $qr = $passengerQrCodes[$passenger->id] ?? null; @endphp
            <div
                class="ticket-stub bg-white rounded-3xl overflow-hidden shadow-2xl border border-slate-200 mb-10 break-inside-avoid">
                <!-- Header Band -->
                <div class="bg-gradient-to-r from-slate-900 to-indigo-900 px-8 py-4 flex justify-between items-center">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 bg-white/20 rounded flex items-center justify-center">
                            <span class="text-white text-sm">✈</span>
                        </div>
                        <div>
                            <span class="text-white font-black text-xl tracking-tighter">SkyTravel</span>
                            <p class="text-indigo-300 text-xs font-medium mt-0.5">E-TICKET / BOARDING PASS
                            </p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-indigo-300 text-xs font-semibold uppercase tracking-widest">Booking
                            Code</p>
                        <p class="text-white font-black text-lg tracking-wider">
                            {{ $reservation->booking_code }}
                        </p>
                        <span
                            class="inline-block px-2 py-0.5 bg-teal-400 text-slate-900 text-xs font-black rounded uppercase mt-1">{{ strtoupper($reservation->status) }}</span>
                    </div>
                </div>

                <div class="p-8 text-slate-800">
                    <!-- Route Row -->
                    <div class="flex justify-between items-center mb-8">
                        <div>
                            <p class="text-xs text-slate-500 uppercase font-bold tracking-widest mb-1">From</p>
                            <p class="text-4xl font-black text-slate-900">{{ $reservation->schedule?->origin ?? '—' }}</p>
                            <p class="text-slate-500 text-sm mt-1">
                                {{ $reservation->schedule?->departure_time?->format('H:i') ?? '—' }}
                            </p>
                        </div>
                        <div class="flex flex-col items-center text-slate-400">
                            <svg class="w-8 h-8 text-indigo-400 rotate-90" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                            </svg>
                            <p class="text-[10px] uppercase tracking-widest font-bold mt-1">
                                {{ $reservation->schedule?->flight_number ?? '—' }}
                            </p>
                        </div>
                        <div class="text-right">
                            <p class="text-xs text-slate-500 uppercase font-bold tracking-widest mb-1">To</p>
                            <p class="text-4xl font-black text-slate-900">{{ $reservation->schedule?->destination ?? '—' }}</p>
                            <p class="text-slate-500 text-sm mt-1">
                                {{ $reservation->schedule?->arrival_time?->format('H:i') ?? '—' }}</p>
                        </div>
                    </div>

                    <!-- Passenger + Seat Row -->
                    <div class="border-t-2 border-dashed border-slate-200 pt-6 flex flex-col md:flex-row justify-between gap-6">
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 flex-1">
                            <div>
                                <p class="text-xs text-slate-500 uppercase font-bold tracking-widest mb-1">Passenger</p>
                                <p class="font-bold text-base">{{ $passenger->title }}. {{ $passenger->name }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-slate-500 uppercase font-bold tracking-widest mb-1">Seat</p>
                                <p class="font-black text-2xl text-indigo-600">{{ $passenger->seat_number }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-slate-500 uppercase font-bold tracking-widest mb-1">Date</p>
                                <p class="font-bold text-sm">
                                    {{ $reservation->schedule?->departure_time?->format('d M Y') ?? '—' }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-slate-500 uppercase font-bold tracking-widest mb-1">Ticket No.</p>
                                <p class="font-mono font-bold text-sm text-slate-700">{{ $passenger->ticket_number }}</p>
                            </div>
                        </div>

                        <!-- QR Code -->
                        @if($qr)
                            <div class="flex flex-col items-center justify-center shrink-0 break-inside-avoid">
                                <div class="p-2 border-2 border-slate-200 rounded-xl bg-white shadow-sm">
                                    <img src="data:image/svg+xml;base64,{{ $qr }}" alt="QR Code" class="w-24 h-24">
                                </div>
                                <p class="text-[9px] text-slate-400 font-bold uppercase tracking-widest mt-1 text-center">Scan to
                                    Verify</p>
                            </div>
                        @endif
                    </div>

                    <div class="mt-6 border-t border-slate-200 pt-4 flex justify-between items-center">
                        <p class="text-xs text-slate-400">ID: {{ $passenger->identity_type }} {{ $passenger->identity_number }}
                        </p>
                        <p class="text-xs text-slate-400">Issued: {{ $reservation->created_at->format('d M Y, H:i') }}</p>
                    </div>
                </div>

                {{-- Download PDF Button per ticket --}}
                <div class="px-8 pb-6">
                    <a href="{{ route('ticket.download', $passenger->id) }}"
                        class="w-full flex items-center justify-center gap-2 px-6 py-3 bg-gradient-to-r from-teal-500 to-indigo-600 hover:from-teal-400 hover:to-indigo-500 text-white font-bold rounded-xl shadow-lg shadow-teal-500/25 transition-all text-sm uppercase tracking-wider">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                            </path>
                        </svg>
                        Download E-Ticket PDF — {{ $passenger->ticket_number }}
                    </a>
                </div>
            </div>
        @endforeach

        <!-- Add-ons Summary -->
        @if($reservation->details->count() > 0)
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6">
                <h3 class="text-sm font-semibold text-slate-400 uppercase tracking-widest mb-4">Add-ons Purchased</h3>
                <ul class="space-y-2">
                    @foreach($reservation->details as $detail)
                        <li class="flex justify-between text-sm text-slate-300">
                            <span>{{ $detail->option?->name ?? 'Unknown' }} <span
                                    class="text-slate-500">×{{ $detail->quantity }}</span></span>
                            <span>Rp {{ number_format(($detail->option?->price ?? 0) * $detail->quantity, 0, ',', '.') }}</span>
                        </li>
                    @endforeach
                </ul>
                <div class="mt-4 pt-4 border-t border-slate-800 flex justify-between font-bold text-white">
                    <span>Total Paid</span>
                    <span class="text-teal-400">Rp {{ number_format($reservation->total_price, 0, ',', '.') }}</span>
                </div>
            </div>
        @endif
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