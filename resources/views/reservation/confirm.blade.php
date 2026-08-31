@extends('layouts.app')
@section('title', 'SkyTravel - Review & Confirm')

@section('content')
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="mb-8 flex justify-between items-end border-b border-slate-800 pb-4">
            <div>
                <h2 class="text-4xl font-bold text-white">Review & Confirm</h2>
                <p class="text-slate-400 mt-2">Check all details before completing payment.</p>
            </div>
            <a href="javascript:history.back()" class="text-slate-400 hover:text-white transition group flex items-center">
                <svg class="w-4 h-4 mr-2 transform group-hover:-translate-x-1 transition" fill="none" stroke="currentColor"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18">
                    </path>
                </svg>
                Back
            </a>
        </div>

        <div class="space-y-6">
            <!-- Contact -->
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6">
                <h3 class="text-sm font-bold text-teal-400 uppercase tracking-widest mb-4 flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                        </path>
                    </svg>
                    Booking Contact
                </h3>
                <div class="grid grid-cols-2 gap-4 text-slate-300 text-sm">
                    <div>
                        <p class="text-slate-500 text-xs mb-1">Email</p>
                        <p class="font-medium">{{ $input['customer_email'] }}</p>
                    </div>
                    <div>
                        <p class="text-slate-500 text-xs mb-1">Phone</p>
                        <p class="font-medium">{{ $input['customer_phone'] }}</p>
                    </div>
                </div>
            </div>

            <!-- Passengers List -->
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6">
                <h3 class="text-sm font-bold text-indigo-400 uppercase tracking-widest mb-4 flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z">
                        </path>
                    </svg>
                    Passengers ({{ count($input['passengers']) }})
                </h3>
                <div class="divide-y divide-slate-800">
                    @foreach($input['passengers'] as $i => $pax)
                        <div
                            class="py-4 flex flex-col md:flex-row md:items-center justify-between gap-3 {{ $i === 0 ? 'pt-0' : '' }}">
                            <div>
                                <p class="text-xs text-slate-500 uppercase tracking-widest mb-1">Passenger {{ $i + 1 }}</p>
                                <p class="font-semibold text-slate-200">{{ $pax['title'] }}. {{ $pax['name'] }}</p>
                                <p class="text-xs text-slate-400 mt-0.5">{{ $pax['identity_type'] }}:
                                    {{ $pax['identity_number'] }}</p>
                            </div>
                            <div class="shrink-0">
                                <span
                                    class="px-3 py-1.5 bg-teal-500/20 text-teal-400 border border-teal-500/30 rounded-lg font-black text-lg tracking-widest">{{ $pax['seat_number'] }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Flight Summary -->
            <div class="bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden">
                <div class="p-6 bg-slate-950/50 flex justify-between items-center border-b border-slate-800">
                    <div class="flex items-center gap-3">
                        <span
                            class="px-3 py-1 bg-indigo-500/20 text-indigo-400 rounded-full text-xs font-semibold uppercase">{{ $schedule->flight_number }}</span>
                        <span class="text-slate-400 text-sm">{{ $schedule->departure_time->format('l, d M Y') }}</span>
                    </div>
                </div>
                <div class="p-6">
                    <div class="flex justify-between items-center w-full">
                        <div class="text-left w-1/3">
                            <p class="text-3xl font-light text-white">{{ $schedule->departure_time->format('H:i') }}</p>
                            <p class="text-slate-400">{{ $schedule->origin }}</p>
                        </div>
                        <div class="w-1/3 flex justify-center items-center relative text-slate-600">
                            <div class="absolute w-full h-[2px] bg-slate-700/50 top-1/2 -translate-y-1/2"></div>
                            <svg class="w-6 h-6 text-indigo-400 relative z-10 transform rotate-90" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                            </svg>
                        </div>
                        <div class="text-right w-1/3">
                            <p class="text-3xl font-light text-white">{{ $schedule->arrival_time->format('H:i') }}</p>
                            <p class="text-slate-400">{{ $schedule->destination }}</p>
                        </div>
                    </div>
                </div>

                <div class="px-6 py-3 bg-slate-950/80 flex justify-between items-center border-t border-slate-800">
                    <span class="text-slate-400 text-xs font-semibold uppercase tracking-wide">Base Fare
                        (x{{ count($input['passengers']) }})</span>
                    <span class="text-slate-200">Rp {{ number_format($baseFareTotal, 0, ',', '.') }}</span>
                </div>

                @if($optionsTotal > 0)
                    <div class="px-6 py-3 bg-slate-950/80 flex justify-between items-center border-t border-slate-800">
                        <span class="text-slate-400 text-xs font-semibold uppercase tracking-wide">Add-ons</span>
                        <span class="text-slate-200">Rp {{ number_format($optionsTotal, 0, ',', '.') }}</span>
                    </div>
                @endif
            </div>

            @if(count($selectedOptions) > 0)
                <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6">
                    <h3 class="text-sm font-semibold text-white mb-4 border-b border-slate-800 pb-2 uppercase tracking-widest">
                        Add-ons</h3>
                    <ul class="space-y-2">
                        @foreach($selectedOptions as $opt)
                            <li class="flex justify-between items-center text-slate-300 text-sm">
                                <span>{{ $opt['name'] }} <span class="text-slate-500">×{{ $opt['quantity'] }}</span></span>
                                <span>Rp {{ number_format($opt['subtotal'], 0, ',', '.') }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Total & Submit -->
            <div
                class="bg-slate-800/80 rounded-2xl p-6 border border-teal-500/30 flex flex-col sm:flex-row justify-between items-center gap-4 shadow-[0_0_30px_-10px_rgba(20,184,166,0.2)]">
                <div class="text-center sm:text-left">
                    <p class="text-slate-400 text-sm uppercase tracking-wider font-semibold">Total Pay</p>
                    <p class="text-4xl font-bold text-teal-400 mt-1">Rp {{ number_format($grandTotal, 0, ',', '.') }}</p>
                </div>

                <form action="{{ route('reservation.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="customer_email" value="{{ $input['customer_email'] }}">
                    <input type="hidden" name="customer_phone" value="{{ $input['customer_phone'] }}">
                    <input type="hidden" name="schedule_id" value="{{ $schedule->id }}">
                    <input type="hidden" name="total_passengers" value="{{ count($input['passengers']) }}">
                    @foreach($input['passengers'] as $i => $pax)
                        <input type="hidden" name="passengers[{{ $i }}][title]" value="{{ $pax['title'] }}">
                        <input type="hidden" name="passengers[{{ $i }}][name]" value="{{ $pax['name'] }}">
                        <input type="hidden" name="passengers[{{ $i }}][identity_type]" value="{{ $pax['identity_type'] }}">
                        <input type="hidden" name="passengers[{{ $i }}][identity_number]" value="{{ $pax['identity_number'] }}">
                        <input type="hidden" name="passengers[{{ $i }}][seat_number]" value="{{ $pax['seat_number'] }}">
                    @endforeach
                    <input type="hidden" name="options_data" value="{{ json_encode($selectedOptions) }}">

                    <button type="submit"
                        class="shrink-0 px-8 py-4 font-bold text-slate-900 transition-all bg-teal-400 rounded-xl hover:bg-teal-300 shadow-xl flex items-center justify-center w-full sm:w-auto">
                        Confirm & Pay Now
                        <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                        </svg>
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection