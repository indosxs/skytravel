@extends('layouts.admin')

@section('content')
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold">Reservation Details</h1>
        <a href="{{ route('admin.reservations.index') }}"
            class="text-slate-400 hover:text-white transition group flex items-center">
            <svg class="w-4 h-4 mr-2 transform group-hover:-translate-x-1 transition" fill="none" stroke="currentColor"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18">
                </path>
            </svg>
            Back to List
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <!-- Flight Info -->
            <div class="bg-slate-900 border border-slate-800 rounded-xl p-6 shadow-lg">
                <h2 class="text-lg font-semibold text-white mb-4 border-b border-slate-800 pb-2">Flight Information</h2>
                <div class="flex justify-between items-center mb-4">
                    <span
                        class="px-3 py-1 bg-indigo-500/20 text-indigo-400 rounded-full text-xs font-semibold uppercase">{{ $reservation->schedule->flight_number }}</span>
                    <span
                        class="text-slate-400 text-sm">{{ $reservation->schedule->departure_time->format('l, d M Y') }}</span>
                </div>
                <div class="flex justify-between items-center w-full">
                    <div class="text-left w-1/3">
                        <p class="text-3xl font-light text-white mb-1">
                            {{ $reservation->schedule->departure_time->format('H:i') }}</p>
                        <p class="text-slate-400">{{ $reservation->schedule->origin }}</p>
                    </div>
                    <div class="w-1/3 flex justify-center items-center relative text-slate-600">
                        <div
                            class="absolute w-full h-[2px] bg-slate-700/50 top-1/2 -translate-y-1/2 border-dashed border-t">
                        </div>
                        <svg class="w-6 h-6 text-indigo-400 relative z-10 transform rotate-90" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                        </svg>
                    </div>
                    <div class="text-right w-1/3">
                        <p class="text-3xl font-light text-white mb-1">
                            {{ $reservation->schedule->arrival_time->format('H:i') }}</p>
                        <p class="text-slate-400">{{ $reservation->schedule->destination }}</p>
                    </div>
                </div>
            </div>

            <!-- Passenger Info -->
            <div class="bg-slate-900 border border-slate-800 rounded-xl p-6 shadow-lg">
                <h2 class="text-lg font-semibold text-white mb-4 border-b border-slate-800 pb-2">Passenger Information</h2>
                <div class="grid grid-cols-2 gap-4 text-slate-300">
                    <div>
                        <p class="text-xs text-slate-500 uppercase font-semibold mb-1">Full Name</p>
                        <p class="font-medium text-white">{{ $reservation->title }}. {{ $reservation->customer_name }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500 uppercase font-semibold mb-1">NIK (ID Number)</p>
                        <p class="font-medium text-white">{{ $reservation->nik }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500 uppercase font-semibold mb-1">Email</p>
                        <p class="font-medium">{{ $reservation->customer_email }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500 uppercase font-semibold mb-1">Phone</p>
                        <p class="font-medium">{{ $reservation->customer_phone }}</p>
                    </div>
                </div>
            </div>

            <!-- Add Ons -->
            @if($reservation->details && count($reservation->details) > 0)
                <div class="bg-slate-900 border border-slate-800 rounded-xl p-6 shadow-lg">
                    <h2 class="text-lg font-semibold text-white mb-4 border-b border-slate-800 pb-2">Selected Add-ons</h2>
                    <table class="w-full text-left">
                        <thead class="text-slate-500 text-xs uppercase font-medium border-b border-slate-800">
                            <tr>
                                <th class="pb-3">Item</th>
                                <th class="pb-3 text-right">Price</th>
                                <th class="pb-3 text-center">Qty</th>
                                <th class="pb-3 text-right">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-800/50">
                            @foreach($reservation->details as $detail)
                                <tr>
                                    <td class="py-3 text-slate-300">{{ $detail->option->name }}</td>
                                    <td class="py-3 text-slate-400 text-right">Rp {{ number_format($detail->price, 0, ',', '.') }}
                                    </td>
                                    <td class="py-3 text-slate-300 text-center">{{ $detail->quantity }}</td>
                                    <td class="py-3 text-slate-200 text-right font-medium">Rp
                                        {{ number_format($detail->price * $detail->quantity, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <!-- Summary & Status -->
        <div class="space-y-6">
            <div class="bg-slate-900 border border-slate-800 rounded-xl p-6 shadow-lg text-center">
                <p class="text-xs text-slate-500 uppercase font-bold tracking-widest mb-1">Booking Code</p>
                <p class="text-3xl font-black text-white tracking-tight">{{ $reservation->booking_code }}</p>
            </div>

            <div class="bg-slate-900 border border-slate-800 rounded-xl p-6 shadow-lg">
                <h2 class="text-lg font-semibold text-white mb-4 border-b border-slate-800 pb-2">Payment Summary</h2>
                <div class="space-y-2 mb-4">
                    <div class="flex justify-between text-slate-400 text-sm">
                        <span>Flight Fare</span>
                        <span>Rp {{ number_format($reservation->schedule->price, 0, ',', '.') }}</span>
                    </div>
                    @php
                        $addonsTotal = $reservation->total_price - $reservation->schedule->price;
                     @endphp
                    <div class="flex justify-between text-slate-400 text-sm">
                        <span>Add-ons</span>
                        <span>Rp {{ number_format($addonsTotal, 0, ',', '.') }}</span>
                    </div>
                </div>
                <div class="flex justify-between items-center text-white font-bold border-t border-slate-800 pt-4">
                    <span>Total Price</span>
                    <span class="text-teal-400 text-xl">Rp
                        {{ number_format($reservation->total_price, 0, ',', '.') }}</span>
                </div>
            </div>

            <div class="bg-slate-900 border border-slate-800 rounded-xl p-6 shadow-lg">
                <h2 class="text-lg font-semibold text-white mb-4 border-b border-slate-800 pb-2">Change Status</h2>
                <form action="{{ route('admin.reservations.updateStatus', $reservation->id) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <div class="flex flex-col gap-3">
                        <select name="status"
                            class="bg-slate-950 border border-slate-700 text-slate-200 rounded-xl px-4 py-3 focus:ring-teal-500 text-sm">
                            <option value="pending" {{ $reservation->status == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="paid" {{ $reservation->status == 'paid' ? 'selected' : '' }}>Paid</option>
                            <option value="cancelled" {{ $reservation->status == 'cancelled' ? 'selected' : '' }}>Cancelled
                            </option>
                        </select>
                        <button type="submit"
                            class="w-full py-3 bg-teal-500 hover:bg-teal-400 text-white rounded-xl font-semibold transition">
                            Update Status
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection