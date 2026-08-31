@extends('layouts.app')
@section('title', 'SkyTravel - Explore Destinations')

@section('content')
    <div class="w-full flex flex-col items-center justify-center px-6 py-24 text-center">
        <!-- Hero Section -->
        <div class="max-w-4xl mx-auto space-y-8 animate-fade-in-up">
            <h1 class="text-5xl md:text-7xl font-extrabold tracking-tight">
                Elevate Your <span
                    class="bg-clip-text text-transparent bg-gradient-to-r from-teal-400 via-emerald-400 to-indigo-400">Journey</span>
            </h1>
            <p class="text-xl md:text-2xl text-slate-400 max-w-2xl mx-auto font-light leading-relaxed">
                Experience premium air travel. Seamless booking, uncompromised comfort, and world-class service awaits.
            </p>

            <div class="pt-8">
                <a href="{{ route('reservation.create') }}"
                    class="group relative inline-flex items-center justify-center px-8 py-4 font-bold text-white transition-all duration-200 bg-teal-500 font-medium rounded-2xl hover:bg-teal-400 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-teal-500 shadow-[0_0_40px_-10px_rgba(20,184,166,0.6)] hover:shadow-[0_0_60px_-15px_rgba(20,184,166,0.8)] hover:-translate-y-1">
                    <span class="mr-3 text-lg">Book Your Flight Now</span>
                    <svg class="w-6 h-6 transition-transform duration-200 group-hover:translate-x-1" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3">
                        </path>
                    </svg>
                </a>
            </div>
        </div>
    </div>

    <!-- Search Section -->
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 -mt-12 relative z-20 animate-fade-in-up"
        style="animation-delay: 200ms;">
        <div class="bg-slate-900 border border-slate-700 p-6 rounded-3xl shadow-[0_0_30px_-5px_rgba(0,0,0,0.5)]">
            <form action="{{ route('home') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 items-end gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-2">Origin</label>
                    <select name="origin"
                        class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-3 text-slate-200 focus:ring-teal-500 focus:border-teal-500">
                        <option value="">Any Origin...</option>
                        @foreach($origins as $orig)
                            <option value="{{ $orig }}" {{ request('origin') === $orig ? 'selected' : '' }}>{{ $orig }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-2">Destination</label>
                    <select name="destination"
                        class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-3 text-slate-200 focus:ring-teal-500 focus:border-teal-500">
                        <option value="">Any Destination...</option>
                        @foreach($destinations as $dest)
                            <option value="{{ $dest }}" {{ request('destination') === $dest ? 'selected' : '' }}>{{ $dest }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-2">Passengers</label>
                    <select name="passengers_count"
                        class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-3 text-slate-200 focus:ring-teal-500 focus:border-teal-500">
                        @for($i = 1; $i <= 5; $i++)
                            <option value="{{ $i }}" {{ request('passengers_count', 1) == $i ? 'selected' : '' }}>{{ $i }}
                                Passenger(s)</option>
                        @endfor
                    </select>
                </div>
                <div>
                    <button type="submit"
                        class="w-full py-3 font-bold text-white transition-all bg-teal-500 rounded-xl hover:bg-teal-400 shadow-lg flex justify-center items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                        Search Flights
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 w-full">
        <div class="flex items-center gap-4 mb-12">
            <div class="h-px bg-slate-800 flex-1"></div>
            <h2 class="text-3xl font-semibold text-slate-200 tracking-tight">Upcoming Flights</h2>
            <div class="h-px bg-slate-800 flex-1"></div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($schedules as $sched)
                <div style="animation-delay: {{ $loop->index * 150 + 200 }}ms;"
                    class="animate-fade-in-up group relative bg-slate-900/50 backdrop-blur-xl border border-slate-800 rounded-3xl p-6 transition-all duration-300 hover:bg-slate-800/80 hover:border-teal-500/50 hover:shadow-[0_0_30px_-5px_rgba(20,184,166,0.3)]">
                    <div class="flex justify-between items-start mb-6">
                        <div>
                            <span
                                class="px-3 py-1 bg-indigo-500/20 text-indigo-400 rounded-full text-xs font-semibold tracking-wider uppercase border border-indigo-500/20">
                                {{ $sched->flight_number }}
                            </span>
                        </div>
                        <div class="text-right">
                            <p class="text-2xl font-bold text-teal-400">Rp {{ number_format($sched->price, 0, ',', '.') }}</p>
                        </div>
                    </div>

                    <div class="flex justify-between items-center relative">
                        <!-- Departure -->
                        <div class="text-left w-5/12">
                            <p class="text-3xl font-light text-white mb-1">{{ $sched->departure_time->format('H:i') }}</p>
                            <p class="text-slate-400 text-sm truncate">{{ $sched->origin }}</p>
                        </div>

                        <!-- Plane icon & line -->
                        <div class="w-2/12 flex justify-center items-center relative">
                            <div
                                class="absolute w-full h-[1px] bg-slate-700 top-1/2 -translate-y-1/2 border-dashed border-t border-slate-600">
                            </div>
                            <svg class="w-6 h-6 text-teal-500 relative z-10 transform rotate-90" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                            </svg>
                        </div>

                        <!-- Arrival -->
                        <div class="text-right w-5/12">
                            <p class="text-3xl font-light text-white mb-1">{{ $sched->arrival_time->format('H:i') }}</p>
                            <p class="text-slate-400 text-sm truncate">{{ $sched->destination }}</p>
                        </div>
                    </div>

                    <div class="mt-6 pt-6 border-t border-slate-800 flex justify-between items-center text-sm text-slate-500">
                        <span class="flex items-center gap-1">
                            <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                                </path>
                            </svg>
                            {{ max(0, $sched->seat_capacity - $sched->reservations_count) }} Seats Left
                        </span>
                        <a href="{{ route('reservation.create', ['schedule_id' => $sched->id, 'passengers_count' => request('passengers_count', 1)]) }}"
                            class="inline-block mt-6 w-full text-center px-4 py-3 bg-slate-800 hover:bg-teal-500 text-teal-400 hover:text-white rounded-xl font-bold transition-all border border-slate-700 hover:border-teal-400">
                            Book Now
                        </a>
                    </div>
                </div>
            @endforeach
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
            /* Menggunakan 'both' agar selama delay, elemen sudah berada di state 'from' (opacity 0) */
            animation: fadeInUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) both;
        }
    </style>
@endsection