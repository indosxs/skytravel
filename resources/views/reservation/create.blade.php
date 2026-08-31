{{-- 
  VIEW: reservation/create.blade.php
  ---------------------------------
  Tujuan: Menangani halaman pemesanan bagi *Guest* atau member.
  Fitur Utama: 
    - Pemilihan Jadwal Penerbangan (Schedules & Price).
    - Polling ketersediaan kursi secara Live / Real-Time via AJAX (XHR).
    - Map pesawat letak barisan dan pemilihan Add-Ons opsi.
    - Loop dinamika Form untuk mengisi data masing-masing detail penumpang sesuai total pax.
--}}
@extends('layouts.app')
@section('title', 'SkyTravel - Book Your Seat')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="mb-8 animate-fade-in-up">
            <h2 class="text-4xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-teal-400 to-indigo-400">Select
                Your Seats</h2>
            <p class="text-slate-400 mt-2 text-lg">Choose your preferred flight and secure your seats for a premium journey.
            </p>
        </div>

        {{-- Menampilkan Error Flash Session jika ada validasi/controller membuang Exception --}}
        @if ($errors->any())
            <div class="mb-8 p-4 bg-red-500/10 border border-red-500/30 rounded-xl">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li class="text-red-400 text-sm">{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start relative pb-16">
            <!-- LEFT COLUMN: SEAT MAP & EXTRAS -->
            <div class="lg:col-span-8 space-y-6">

                <div
                    class="bg-slate-900/50 border border-slate-800 rounded-2xl p-6 backdrop-blur-sm shadow-[0_0_30px_-10px_rgba(20,184,166,0.15)] animate-fade-in-up">
                    <h3 class="text-lg font-semibold text-slate-300 mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-teal-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                        </svg>
                        Flight Schedule
                    </h3>

                    {{-- Form Auto-Submit untuk filter rute & Jumlah pax --}}
                    <form action="{{ route('reservation.create') }}" method="GET">
                        <div class="flex gap-4">
                            <select name="schedule_id" onchange="this.form.submit()"
                                class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-3.5 text-slate-200 focus:ring-teal-500 focus:border-teal-500 shadow-inner font-medium text-sm">
                                <option value="">-- Choose a Flight Schedule --</option>
                                @foreach($schedules as $sched)
                                    <option value="{{ $sched->id }}" {{ $selectedScheduleId == $sched->id ? 'selected' : '' }}>
                                        {{ $sched->flight_number }} | {{ $sched->origin }} ➔ {{ $sched->destination }}
                                        ({{ $sched->departure_time->format('d M Y, H:i') }}) - Rp
                                        {{ number_format($sched->price, 0, ',', '.') }}
                                    </option>
                                @endforeach
                            </select>
                            <select name="passengers_count" onchange="this.form.submit()"
                                class="w-32 bg-slate-950 border border-slate-700 rounded-xl px-4 py-3.5 text-slate-200 focus:ring-teal-500 text-sm">
                                @for($i = 1; $i <= 5; $i++)
                                    <option value="{{ $i }}" {{ $passengersCount == $i ? 'selected' : '' }}>{{ $i }} Pax</option>
                                @endfor
                            </select>
                        </div>
                    </form>

                    {{-- Menampilkan Ringkasan Rute dan Harga Penerbangan jika Jadwal Terpilih --}}
                    @if($selectedSchedule)
                        <div
                            class="mt-4 p-4 bg-slate-800/40 rounded-xl border border-slate-700/50 flex flex-wrap gap-4 items-center justify-between">
                            <div>
                                <p class="text-xs text-slate-500 uppercase tracking-widest font-bold">Base Fare x
                                    {{ $passengersCount }}</p>
                                <p class="text-lg font-bold text-teal-400">Rp
                                    {{ number_format($selectedSchedule->price * $passengersCount, 0, ',', '.') }}</p>
                            </div>
                            <div class="flex items-center gap-3 text-right">
                                <div>
                                    <p class="text-2xl font-light text-white">
                                        {{ $selectedSchedule->departure_time->format('H:i') }}</p>
                                    <p class="text-xs text-slate-400">{{ $selectedSchedule->origin }}</p>
                                </div>
                                <div class="w-12 h-px bg-slate-600 border-dashed border-t relative">
                                    <svg class="w-4 h-4 text-slate-500 absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 transform rotate-90 bg-slate-900 rounded-full"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                                    </svg>
                                </div>
                                <div class="text-left">
                                    <p class="text-2xl font-light text-white">
                                        {{ $selectedSchedule->arrival_time->format('H:i') }}</p>
                                    <p class="text-xs text-slate-400">{{ $selectedSchedule->destination }}</p>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>

                {{-- Inisialisasi Alpine.js Component Map Kursi bila ID Schedulenya Ada --}}
                @if($selectedScheduleId)
                    <div x-data="seatMapEngine({{ json_encode($bookedSeats) }}, {{ $passengersCount }}, {{ $selectedScheduleId }})"
                        class="bg-slate-900/50 border border-slate-800 rounded-2xl p-6 md:p-8 backdrop-blur-sm animate-fade-in-up shadow-[0_0_30px_-10px_rgba(99,102,241,0.15)]">
                        <div
                            class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4 border-b border-slate-800 pb-5">
                            <h3 class="text-xl font-bold text-white flex items-center gap-2">
                                <svg class="w-5 h-5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                                    </path>
                                </svg>
                                Aircraft Cabin Layout
                            </h3>
                            <div class="flex items-center gap-4">
                                {{-- Live status indicator --}}
                                <div class="flex items-center gap-1.5 text-xs font-semibold uppercase tracking-widest"
                                    :class="pollActive ? 'text-teal-400' : 'text-slate-500'">
                                    <span class="relative flex h-2 w-2">
                                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full opacity-75"
                                            :class="pollActive ? 'bg-teal-400' : 'bg-slate-600'"
                                            x-show="pollActive"></span>
                                        <span class="relative inline-flex rounded-full h-2 w-2"
                                            :class="pollActive ? 'bg-teal-400' : 'bg-slate-600'"></span>
                                    </span>
                                    <span x-text="pollActive ? 'Live' : 'Offline'"></span>
                                </div>
                                <div
                                    class="flex items-center gap-4 text-xs font-semibold text-slate-400 uppercase tracking-widest bg-slate-950 px-4 py-2 rounded-xl border border-slate-800">
                                    <div class="flex items-center gap-1.5">
                                        <div class="w-3.5 h-3.5 rounded-sm bg-slate-800 border border-slate-700"></div> Available
                                    </div>
                                    <div class="flex items-center gap-1.5">
                                        <div class="w-3.5 h-3.5 rounded-sm bg-teal-500 border border-teal-400"></div> Selected
                                    </div>
                                    <div class="flex items-center gap-1.5">
                                        <div class="w-3.5 h-3.5 rounded-sm bg-red-900/50 border border-slate-800 opacity-60"></div>
                                        Booked
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Conflict warning banner. Tampil secara reaktif lewat state JS bila bentrok booking terdeteksi --}}
                        <div x-show="conflictMessage" x-transition
                            class="mb-6 p-4 bg-amber-500/10 border border-amber-500/30 rounded-xl flex items-center gap-3">
                            <svg class="w-5 h-5 text-amber-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                            </svg>
                            <p class="text-amber-400 text-sm font-medium" x-text="conflictMessage"></p>
                        </div>

                        <div class="max-w-md mx-auto">
                            <div class="flex justify-between text-xs text-slate-500 mb-6 font-black uppercase">
                                <div class="flex-1 flex justify-around"><span class="w-full text-center">A</span><span
                                        class="w-full text-center">B</span><span class="w-full text-center">C</span></div>
                                <div class="w-12 md:w-16 text-center text-[10px] tracking-widest px-2 opacity-30">Aisle</div>
                                <div class="flex-1 flex justify-around"><span class="w-full text-center">D</span><span
                                        class="w-full text-center">E</span><span class="w-full text-center">F</span></div>
                            </div>

                            <div class="space-y-4">
                                {{-- Melakukan Looping 10 Baris Seat Map Engine dari layout Pesawat. --}}
                                <template x-for="row in 10" :key="row">
                                    <div class="flex justify-between items-center gap-2">
                                        <div class="flex-1 flex gap-1.5 md:gap-2">
                                            <template x-for="col in ['A', 'B', 'C']" :key="col">
                                                <button type="button" @click="selectSeat(`${row}${col}`)"
                                                    :disabled="isBooked(`${row}${col}`)" :class="seatClass(`${row}${col}`)"
                                                    class="flex-1 h-12 md:h-14 border rounded-t-xl rounded-b-md flex items-center justify-center text-xs md:text-sm font-bold transition-all relative">
                                                    <span x-text="`${row}${col}`"></span>
                                                </button>
                                            </template>
                                        </div>
                                        <div class="w-8 md:w-12 flex justify-center">
                                            <span
                                                class="text-xs font-bold text-slate-600 bg-slate-900 w-6 h-6 rounded-full flex items-center justify-center"
                                                x-text="row"></span>
                                        </div>
                                        <div class="flex-1 flex gap-1.5 md:gap-2">
                                            <template x-for="col in ['D', 'E', 'F']" :key="col">
                                                <button type="button" @click="selectSeat(`${row}${col}`)"
                                                    :disabled="isBooked(`${row}${col}`)" :class="seatClass(`${row}${col}`)"
                                                    class="flex-1 h-12 md:h-14 border rounded-t-xl rounded-b-md flex items-center justify-center text-xs md:text-sm font-bold transition-all relative">
                                                    <span x-text="`${row}${col}`"></span>
                                                </button>
                                            </template>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>

                    <!-- Optional Add-ons -->
                    <div class="bg-slate-900/40 border border-slate-800 rounded-2xl p-6 backdrop-blur-sm animate-fade-in-up">
                        <h3
                            class="text-lg font-semibold text-slate-300 mb-6 flex items-center gap-2 border-b border-slate-800 pb-3">
                            <svg class="w-5 h-5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4">
                                </path>
                            </svg>
                            Optional Add-ons
                        </h3>
                        <div class="space-y-6">
                            @foreach(['meal', 'entertainment', 'baggage'] as $cat)
                                @if(isset($options[$cat]))
                                    <div>
                                        <h4 class="text-sm font-semibold text-slate-500 uppercase tracking-widest mb-3">{{ $cat }}</h4>
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                            @foreach($options[$cat] as $opt)
                                                <div class="p-3 bg-slate-950 border border-slate-800 rounded-xl flex items-center gap-3">
                                                    {{-- Gunakan atribut "form" untuk inject ke dalam input form utama tanpa satu nesting khusus --}}
                                                    <input form="main-reservation-form" name="options[{{ $opt->id }}][selected]" value="1"
                                                        type="checkbox"
                                                        class="w-4 h-4 text-teal-500 bg-slate-900 border-slate-600 rounded focus:ring-teal-500">
                                                    <div class="flex-1">
                                                        <p class="text-sm font-medium text-slate-200">{{ $opt->name }}</p>
                                                        <p class="text-xs text-teal-400 font-semibold">+ Rp
                                                            {{ number_format($opt->price, 0, ',', '.') }}</p>
                                                    </div>
                                                    <input form="main-reservation-form" type="number"
                                                        name="options[{{ $opt->id }}][quantity]" value="1" min="1"
                                                        class="w-14 bg-slate-900 border border-slate-700 rounded-lg px-2 py-1 text-slate-200 text-xs text-center focus:ring-teal-500">
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <!-- RIGHT COLUMN: MULTI-PASSENGER FORM -->
            <div class="lg:col-span-4">
                <div
                    class="bg-slate-900/80 border border-slate-800 rounded-2xl p-6 backdrop-blur-md shadow-2xl lg:sticky lg:top-24 space-y-6 animate-fade-in-up">
                    <h3 class="text-lg font-bold text-white mb-2 pb-4 border-b border-slate-800 uppercase tracking-wide">
                        Contact & Passengers</h3>

                    <form id="main-reservation-form" action="{{ route('reservation.confirm') }}" method="POST"
                        onsubmit="return validateSeat()">
                        @csrf
                        <input type="hidden" name="schedule_id" value="{{ $selectedScheduleId }}">
                        <input type="hidden" name="total_passengers" value="{{ $passengersCount }}">

                        <!-- Contact Detail First -->
                        <div class="mb-6 p-4 rounded-xl border border-slate-700 bg-slate-900">
                            <p class="text-xs font-semibold text-teal-400 uppercase tracking-widest mb-3">Booking Contact
                                (Buyer)</p>
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-xs font-medium text-slate-400 mb-1">Email Address</label>
                                    <input type="email" name="customer_email" value="{{ old('customer_email') }}" required
                                        class="w-full bg-slate-950 border border-slate-700 rounded-lg px-3 py-2 text-slate-200 text-sm focus:ring-teal-500">
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-slate-400 mb-1">Phone Number</label>
                                    <input type="text" name="customer_phone" value="{{ old('customer_phone') }}" required
                                        class="w-full bg-slate-950 border border-slate-700 rounded-lg px-3 py-2 text-slate-200 text-sm focus:ring-teal-500">
                                </div>
                            </div>
                        </div>

                        <!-- Passenger Loop -->
                        <div class="space-y-6 accordion" id="passenger-accordion">
                            @for($i = 0; $i < $passengersCount; $i++)
                                <div class="p-4 rounded-xl border border-slate-700 bg-slate-800/30">
                                    <div class="flex justify-between items-center mb-4 pb-2 border-b border-slate-700">
                                        <p class="text-sm font-semibold text-indigo-400 uppercase tracking-widest">Passenger
                                            {{ $i + 1 }}</p>
                                        <div class="text-xs bg-indigo-500/20 text-indigo-300 px-2 py-1 rounded font-bold"
                                            id="selected-seat-display-{{ $i }}">Seat: -</div>
                                    </div>
                                    <input type="hidden" name="passengers[{{ $i }}][seat_number]"
                                        id="selected_seat_input_{{ $i }}">

                                    <div class="space-y-3">
                                        <div class="flex gap-2">
                                            <div class="w-24">
                                                <label class="block text-xs font-medium text-slate-400 mb-1">Title</label>
                                                <select name="passengers[{{ $i }}][title]" required
                                                    class="w-full bg-slate-950 border border-slate-700 rounded-lg px-2 py-2 text-slate-200 text-sm">
                                                    <option value="Mr">Mr.</option>
                                                    <option value="Mrs">Mrs.</option>
                                                    <option value="Ms">Ms.</option>
                                                </select>
                                            </div>
                                            <div class="flex-1">
                                                <label class="block text-xs font-medium text-slate-400 mb-1">Full Name</label>
                                                <input type="text" name="passengers[{{ $i }}][name]" required
                                                    class="w-full bg-slate-950 border border-slate-700 rounded-lg px-3 py-2 text-slate-200 text-sm">
                                            </div>
                                        </div>
                                        <div class="flex gap-2">
                                            <div class="w-24">
                                                <label class="block text-xs font-medium text-slate-400 mb-1">ID Type</label>
                                                <select name="passengers[{{ $i }}][identity_type]" required
                                                    class="w-full bg-slate-950 border border-slate-700 rounded-lg px-2 py-2 text-slate-200 text-sm">
                                                    <option value="KTP">KTP</option>
                                                    <option value="Passport">Passport</option>
                                                </select>
                                            </div>
                                            <div class="flex-1">
                                                <label class="block text-xs font-medium text-slate-400 mb-1">ID Number</label>
                                                <input type="text" name="passengers[{{ $i }}][identity_number]" required
                                                    class="w-full bg-slate-950 border border-slate-700 rounded-lg px-3 py-2 text-slate-200 text-sm"
                                                    placeholder="16 Digits">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endfor
                        </div>

                        <div class="mt-8 pt-6 border-t border-slate-800">
                            <button type="submit"
                                class="w-full py-4 bg-gradient-to-r from-teal-500 to-indigo-600 hover:from-teal-400 hover:to-indigo-500 text-white font-bold rounded-xl shadow-lg shadow-teal-500/25 transition-all text-base uppercase tracking-wider">
                                Review passenger data
                            </button>
                        </div>
                    </form>
                </div>
            </div>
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

    <script>
        document.addEventListener('alpine:init', () => {
            // [SEAT MAP ENGINE] State management interaktif untuk UI Map.
            Alpine.data('seatMapEngine', (bookedSeats, maxSeats, scheduleId) => ({
                booked: bookedSeats || [], // Array kursi yang telah dipesan dan di lock di DB.
                maxSeats: maxSeats,        // Kuota batas klik kursi sesuai jumlah pax
                selectedSeats: [],         // Kursi yang dibidik oleh klien saat ini
                scheduleId: scheduleId,
                pollActive: true,
                pollInterval: null,
                conflictMessage: '',       // String pop-up pemberitahuan bentrok kursi

                init() {
                    // Mulai proses polling sinkronisasi data dari backend pada render pertama
                    this.startPolling();
                },

                destroy() {
                    this.stopPolling();
                },

                startPolling() {
                    // [LIVE UPDATE LOGIC]
                    // Mengecek dan perbarui state kursi setiap 5 detik
                    this.pollInterval = setInterval(() => {
                        this.refreshSeats();
                    }, 5000);
                },

                stopPolling() {
                    if (this.pollInterval) {
                        clearInterval(this.pollInterval);
                        this.pollInterval = null;
                    }
                    this.pollActive = false;
                },

                async refreshSeats() {
                    try {
                        const response = await fetch(`/api/seats/booked/${this.scheduleId}`);
                        if (!response.ok) throw new Error('Fetch status error');

                        const data = await response.json();
                        const newBooked = data.booked || [];

                        // Pre-check jika kursi pilihan user terlanjur di booking secara pararel
                        const conflicted = this.selectedSeats.filter(s => newBooked.includes(s));
                        if (conflicted.length > 0) {
                            // Kosongkan array target apabila ada conflict
                            this.selectedSeats = this.selectedSeats.filter(s => !newBooked.includes(s));
                            // Tampilkan alert error non-intrusif ke blade interface
                            this.conflictMessage = `⚠ Seat(s) ${conflicted.join(', ')} were just booked by another user and have been deselected. Please choose different seats.`;
                            this.syncInputs();
                        } else if (this.conflictMessage && !conflicted.length) {
                            // Pertahankan message hingga the next manual action by user
                        }

                        this.booked = newBooked;
                        this.pollActive = true;
                    } catch (e) {
                        this.pollActive = false;
                        console.warn('Network issue during Seat Polling:', e);
                    }
                },

                isBooked(seat) {
                    return this.booked.includes(seat);
                },

                selectSeat(seat) {
                    // Jika terbooking abaikan click action
                    if (this.isBooked(seat)) return;

                    // Hilangkan banner eror jika user mulai click tindakan baru
                    this.conflictMessage = '';

                    // Jika kursi sudah di click (exist) maka lepaskan
                    if (this.selectedSeats.includes(seat)) {
                        this.selectedSeats = this.selectedSeats.filter(s => s !== seat);
                    } else {
                        // Daftarkan jika kuota slot masih tersedia, tolak (alert) jika lebih
                        if (this.selectedSeats.length < this.maxSeats) {
                            this.selectedSeats.push(seat);
                        } else {
                            alert(`You have chosen ${this.maxSeats} passengers, so you can only select ${this.maxSeats} seats.`);
                            return;
                        }
                    }

                    // Panggil fungsi sinkronisasi value ke atribut value Form tersembunyi
                    this.syncInputs();
                },

                syncInputs() {
                    // DOM Manipulation: Reset seluruh UI & Value Field Hidden
                    for (let i = 0; i < this.maxSeats; i++) {
                        const input = document.getElementById(`selected_seat_input_${i}`);
                        const badge = document.getElementById(`selected-seat-display-${i}`);
                        if (input) input.value = '';
                        if (badge) {
                            badge.innerText = 'Seat: -';
                            badge.classList.remove('bg-teal-500/20', 'text-teal-300');
                            badge.classList.add('bg-indigo-500/20', 'text-indigo-300');
                        }
                    }

                    // DOM Manipulation: Hydrate ulang Data Target Terbaru
                    this.selectedSeats.forEach((s, idx) => {
                        const input = document.getElementById(`selected_seat_input_${idx}`);
                        if (input) input.value = s;
                        const badge = document.getElementById(`selected-seat-display-${idx}`);
                        if (badge) {
                            badge.innerText = 'Seat: ' + s;
                            badge.classList.remove('bg-indigo-500/20', 'text-indigo-300');
                            badge.classList.add('bg-teal-500/20', 'text-teal-300');
                        }
                    });
                },

                seatClass(seat) {
                    // Responsive Tailwind Styling System 
                    if (this.isBooked(seat)) {
                        return 'bg-red-900/50 text-slate-600 border-slate-800 cursor-not-allowed opacity-60';
                    }
                    if (this.selectedSeats.includes(seat)) {
                        return 'bg-teal-500 border-teal-400 text-white shadow-[0_0_15px_-3px_rgba(20,184,166,0.6)] scale-105';
                    }
                    return 'bg-slate-800 text-slate-300 border-slate-700 hover:border-teal-500 hover:text-teal-400 hover:bg-slate-700/50 cursor-pointer';
                }
            }));
        });

        // Validasi Pre-Submit: Memastikan tidak ada form / pemilihan kursi yang blank/kosong. 
        function validateSeat() {
            const scheduleId = document.querySelector('input[name="schedule_id"]').value;
            if (!scheduleId) { alert("⚠️ Please select Flight Schedule"); return false; }

            const paxCount = parseInt(document.querySelector('input[name="total_passengers"]').value);
            let filled = 0;
            for (let i = 0; i < paxCount; i++) {
                if (document.getElementById(`selected_seat_input_${i}`).value) filled++;
            }

            if (filled < paxCount) {
                alert(`⚠️ Please select exactly ${paxCount} seats in the visual map.`);
                return false;
            }
            return true;
        }
    </script>
@endsection