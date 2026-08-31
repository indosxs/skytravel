@extends('layouts.admin')

@section('content')
    <div class="mb-8 animate-fade-in-up">
        <h1 class="text-3xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-teal-400 to-indigo-400">
            Dashboard Overview
        </h1>
        <p class="text-slate-400 mt-1">Metrik dan ringkasan sistem secara real-time.</p>
    </div>

    <div style="animation-delay: 150ms" class="animate-fade-in-up grid grid-cols-1 md:grid-cols-4 gap-6 mb-10">
        <x-admin-stat-card color="indigo" title="Total Bookings" :value="$totalReservations" />

        <div class="bg-slate-900/60 border border-slate-800 rounded-2xl p-6 flex flex-col hover:border-teal-500/40 transition-colors shadow-sm">
            <p class="text-slate-400 text-sm font-medium uppercase tracking-wider mb-2">Revenue (Paid)</p>
            <p class="text-3xl font-bold text-white">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
        </div>

        <x-admin-stat-card color="emerald" title="Active Schedules" :value="$totalSchedules" />
        <x-admin-stat-card color="blue" title="Pass. Boarded" :value="$totalBoarded" />
    </div>

    <h2 style="animation-delay: 250ms" class="animate-fade-in-up text-xl font-semibold mb-4 text-white">Recent Bookings</h2>
    <div style="animation-delay: 350ms"
        class="animate-fade-in-up bg-slate-900/60 border border-slate-800 rounded-xl overflow-hidden shadow-lg">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-900/80 text-slate-400 text-xs uppercase font-semibold tracking-wider">
                    <tr class="border-b border-slate-800">
                        <th class="px-5 py-4">Booking Code</th>
                        <th class="px-5 py-4">Customer</th>
                        <th class="px-5 py-4">Flight</th>
                        <th class="px-5 py-4 text-right">Total Price</th>
                        <th class="px-5 py-4 text-center">Status</th>
                        <th class="px-5 py-4">Date</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/70">
                    @forelse($recentReservations as $res)
                        <tr class="hover:bg-slate-800/30 transition-colors group">
                            <td class="px-5 py-4 font-mono font-bold text-teal-400 text-xs">{{ $res->booking_code }}</td>
                            <td class="px-5 py-4 text-slate-300">
                                <p class="font-semibold text-slate-200">{{ $res->customer_name }}</p>
                                <span class="block text-xs text-slate-500 mt-0.5">{{ $res->customer_email }}</span>
                            </td>
                            <td class="px-5 py-4">
                                <span class="text-indigo-400 font-mono font-semibold text-xs">{{ $res->schedule->flight_number }}</span>
                            </td>
                            <td class="px-5 py-4 text-right text-slate-200 font-bold text-sm">Rp {{ number_format($res->total_price, 0, ',', '.') }}</td>
                        <td class="px-5 py-4 text-center">
                            <x-admin-status-badge :status="$res->status" />
                        </td>
                        <td class="px-5 py-4 text-slate-400 text-xs">{{ $res->created_at->format('d M Y') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-12 text-slate-500">No reservations found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        </div>
    </div>
@endsection