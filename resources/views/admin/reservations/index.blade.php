@extends('layouts.admin')

@section('content')
    <div class="mb-8 animate-fade-in-up">
        <h1 class="text-3xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-teal-400 to-indigo-400">
            Manage Reservations
        </h1>
        <p class="text-slate-400 mt-1">Kelola data pemesanan, perbarui status, dan atur riwayat.</p>
    </div>

    <!-- Filters & Search -->
    <div style="animation-delay: 100ms" class="animate-fade-in-up mb-6 bg-slate-900 border border-slate-800 p-4 rounded-xl">
        <form method="GET" action="{{ route('admin.reservations.index') }}" class="flex flex-col sm:flex-row gap-4">
            <div class="flex-1">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by PNR, Name, Email..."
                    class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-2 text-slate-200 focus:ring-2 focus:ring-teal-500 outline-none">
            </div>
            <div class="sm:w-48">
                <select name="status"
                    class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-2 text-slate-200 focus:ring-2 focus:ring-teal-500 outline-none">
                    <option value="all" {{ request('status') === 'all' ? 'selected' : '' }}>All Status</option>
                    <option value="paid" {{ request('status') === 'paid' ? 'selected' : '' }}>Paid</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
            </div>
            <button type="submit"
                class="px-6 py-2 bg-teal-500 hover:bg-teal-400 text-slate-900 font-bold rounded-xl transition-all shadow-[0_0_15px_-3px_rgba(20,184,166,0.5)]">
                Filter
            </button>
            <a href="{{ route('admin.reservations.index') }}"
                class="px-4 py-2 border border-slate-600 text-slate-400 hover:text-white hover:bg-slate-700 rounded-lg transition text-center">Reset</a>
        </form>
    </div>

    <div style="animation-delay: 150ms"
        class="animate-fade-in-up bg-slate-900/60 border border-slate-800 rounded-2xl overflow-hidden shadow-lg">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-900/80 text-slate-400 text-xs uppercase font-semibold tracking-wider">
                    <tr class="border-b border-slate-800">
                        <th class="px-5 py-4">Booking Code</th>
                        <th class="px-5 py-4">Customer</th>
                        <th class="px-5 py-4">Flight</th>
                        <th class="px-5 py-4">Total Price</th>
                        <th class="px-5 py-4">Status Update</th>
                        <th class="px-5 py-4 text-center">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/70">
                    @forelse($reservations as $res)
                        <tr class="hover:bg-slate-800/30 transition-colors group border-b border-slate-800/70">
                            <td class="px-5 py-4">
                                <span
                                    class="font-mono font-bold text-teal-400 tracking-widest text-xs bg-teal-500/10 px-2.5 py-1 rounded-lg border border-teal-500/20">
                                    {{ $res->booking_code }}
                                </span>
                            </td>
                            <td class="px-5 py-4">
                                <p class="font-semibold text-slate-200">{{ $res->customer_name }}</p>
                                <p class="text-xs text-slate-500 mt-0.5">{{ $res->customer_email }}</p>
                                <p class="text-xs text-slate-600">{{ $res->customer_phone }}</p>
                            </td>
                            <td class="px-5 py-4">
                                <span class="text-indigo-400 font-mono font-semibold">{{ $res->schedule->flight_number }}</span>
                            </td>
                            <td class="px-5 py-4 text-slate-200 font-bold text-sm">Rp
                                {{ number_format($res->total_price, 0, ',', '.') }}</td>
                            <td class="px-5 py-4">
                                <form action="{{ route('admin.reservations.updateStatus', $res->id) }}" method="POST"
                                    class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" onchange="this.form.submit()"
                                        class="bg-slate-950 border border-slate-700 text-slate-300 rounded-lg px-3 py-1.5 text-xs font-semibold uppercase focus:ring-teal-500 outline-none">
                                        <option value="pending" {{ $res->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="paid" {{ $res->status == 'paid' ? 'selected' : '' }}>Paid</option>
                                        <option value="cancelled" {{ $res->status == 'cancelled' ? 'selected' : '' }}>Cancelled
                                        </option>
                                    </select>
                                </form>
                            </td>
                            <td class="px-5 py-4 text-center flex items-center justify-center gap-2">
                                <a href="{{ route('admin.reservations.show', $res->id) }}"
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-slate-300 bg-slate-800 border border-slate-700 rounded-lg hover:bg-slate-700 hover:text-white hover:border-teal-500/50 transition-all">View</a>

                                <button type="button"
                                    @click="$dispatch('open-delete-modal', { url: '{{ route('admin.reservations.destroy', $res->id) }}', name: 'Reservation {{ $res->booking_code }}' })"
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-rose-300 bg-rose-500/10 border border-rose-500/30 rounded-lg hover:bg-rose-500/20 hover:text-rose-200 transition-all">Delete</button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-8 text-slate-500">No reservations found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-5 py-4 border-t border-slate-800">
            {{ $reservations->links() }}
        </div>
    </div>
@endsection