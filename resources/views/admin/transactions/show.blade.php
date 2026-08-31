@extends('layouts.admin')
@section('title', 'Transaction Detail #' . $transaction->booking_code)

@section('content')
    <div class="mb-8 animate-fade-in-up flex items-center justify-between">
        <div>
            <div class="flex items-center gap-3 mb-1">
                <a href="{{ route('admin.transactions.index') }}"
                    class="text-slate-500 hover:text-teal-400 transition text-sm">← Back to Transactions</a>
            </div>
            <h1 class="text-3xl font-bold text-white">
                Transaction <span class="text-teal-400">{{ $transaction->booking_code }}</span>
            </h1>
        </div>
        <div>
            <a href="{{ route('admin.transactions.download-ticket', $transaction->id) }}"
                class="px-5 py-2.5 bg-teal-500 text-white font-bold rounded-xl hover:bg-teal-400 shadow-[0_0_15px_-3px_rgba(20,184,166,0.5)] transition flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                Print E-Ticket
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        {{-- Left Col: Transaction & Flight Data --}}
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-xl relative overflow-hidden">
                <div class="absolute top-0 right-0 p-6 opacity-20 text-teal-400">
                    <svg class="w-24 h-24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1"
                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>

                <h3 class="text-lg font-bold text-white mb-4 border-b border-slate-800 pb-3">Booking Information</h3>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-6 relative z-10 w-full mb-6">
                    <div>
                        <p class="text-xs text-slate-500 uppercase tracking-widest font-semibold mb-1">Status</p>
                        <span
                            class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider {{ $transaction->status?->badgeColor() ?? 'bg-slate-100 text-slate-800' }}">
                            {{ $transaction->status?->label() ?? 'Unknown' }}
                        </span>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500 uppercase tracking-widest font-semibold mb-1">Date Created</p>
                        <p class="text-white font-medium text-sm">{{ $transaction->created_at->format('d M Y, H:i') }}</p>
                    </div>
                    <div class="md:col-span-2">
                        <p class="text-xs text-slate-500 uppercase tracking-widest font-semibold mb-1">Contact Details</p>
                        <p class="text-white font-medium text-sm">{{ $transaction->title }}
                            {{ $transaction->customer_name }}</p>
                        <p class="text-slate-400 text-xs">{{ $transaction->customer_email }} |
                            {{ $transaction->customer_phone }}</p>
                        @if($transaction->nik)
                            <p class="text-slate-400 text-xs mt-1">NIK: {{ $transaction->nik }}</p>
                        @endif
                    </div>
                </div>

                <h3 class="text-lg font-bold text-white mb-4 border-b border-slate-800 pb-3">Flight Details</h3>
                @if($transaction->schedule)
                    <div class="flex items-center justify-between mb-4">
                        <div class="text-center">
                            <p class="text-2xl font-black text-white">{{ $transaction->schedule->origin }}</p>
                            <p class="text-slate-400 text-sm">{{ $transaction->schedule->departure_time->format('d M, H:i') }}
                            </p>
                        </div>
                        <div class="flex-1 flex flex-col items-center px-4">
                            <p class="text-xs text-teal-400 font-bold uppercase tracking-widest mb-1">
                                {{ $transaction->schedule->flight_number }}</p>
                            <div class="w-full flex items-center">
                                <div class="h-px bg-slate-700 flex-1 border-dashed border-b border-slate-600"></div>
                                <svg class="w-6 h-6 text-teal-500 mx-2 rotate-90" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                                </svg>
                                <div class="h-px bg-slate-700 flex-1 border-dashed border-b border-slate-600"></div>
                            </div>
                            <span
                                class="mt-2 inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider {{ $transaction->schedule->status?->badgeColor() ?? 'bg-slate-800 text-slate-300' }}">
                                {{ $transaction->schedule->status?->label() ?? 'Unknown Status' }}
                            </span>
                        </div>
                        <div class="text-center">
                            <p class="text-2xl font-black text-white">{{ $transaction->schedule->destination }}</p>
                            <p class="text-slate-400 text-sm">{{ $transaction->schedule->arrival_time->format('d M, H:i') }}</p>
                        </div>
                    </div>
                @else
                    <div class="p-4 bg-red-500/10 border border-red-500/20 rounded-xl text-red-400 font-medium">
                        Schedule data has been removed.
                    </div>
                @endif
            </div>

            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-xl">
                <h3 class="text-lg font-bold text-white mb-4 border-b border-slate-800 pb-3">Passengers & Seats</h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="text-xs text-slate-400 uppercase tracking-wider border-b border-slate-800">
                            <tr>
                                <th class="pb-3 font-semibold">Ticket No.</th>
                                <th class="pb-3 font-semibold">Name</th>
                                <th class="pb-3 font-semibold">ID Document</th>
                                <th class="pb-3 font-semibold text-center">Seat</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-800">
                            @foreach($transaction->passengers as $pax)
                                <tr>
                                    <td class="py-3 font-mono text-teal-400">{{ $pax->ticket_number }}</td>
                                    <td class="py-3 text-white font-medium">{{ $pax->title }}. {{ $pax->name }}</td>
                                    <td class="py-3 text-slate-400 text-xs">{{ $pax->identity_type }}:
                                        {{ $pax->identity_number }}</td>
                                    <td class="py-3 text-center">
                                        <span
                                            class="inline-flex w-8 h-8 items-center justify-center rounded-lg bg-indigo-500/20 text-indigo-400 font-bold border border-indigo-500/30">
                                            {{ $pax->seat_number }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Right Col: Pricing & Add-ons --}}
        <div class="space-y-6">
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-xl">
                <h3 class="text-lg font-bold text-white mb-4 border-b border-slate-800 pb-3">Payment Summary</h3>

                <div class="space-y-3 mb-4">
                    <div class="flex justify-between text-sm">
                        <span class="text-slate-400">Base Fare (x{{ $transaction->total_passengers }})</span>
                        <span class="text-slate-200">Rp
                            {{ number_format(($transaction->schedule?->price ?? 0) * $transaction->total_passengers, 0, ',', '.') }}</span>
                    </div>

                    @if($transaction->details->count() > 0)
                        <div class="border-t border-slate-800 pt-3">
                            <p class="text-xs text-slate-500 uppercase font-bold tracking-widest mb-2">Options & Add-ons</p>
                            @foreach($transaction->details as $detail)
                                <div class="flex justify-between text-sm mb-1.5">
                                    <span
                                        class="text-slate-400 pl-2 border-l-2 border-slate-700">{{ $detail->option?->name ?? 'Unknown Option' }}
                                        <span class="text-slate-600">x{{ $detail->quantity }}</span></span>
                                    <span class="text-slate-200">Rp
                                        {{ number_format($detail->price * $detail->quantity, 0, ',', '.') }}</span>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="border-t border-slate-700 pt-4 flex justify-between items-center">
                    <span class="text-slate-300 font-bold uppercase tracking-widest">Total Paid</span>
                    <span class="text-2xl font-black text-teal-400">Rp
                        {{ number_format($transaction->total_price, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>
    </div>
@endsection