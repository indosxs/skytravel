@extends('layouts.admin')
@section('title', 'SkyTravel Admin - Transaction History')

@section('content')
    {{-- Page Header --}}
    <div class="mb-8 animate-fade-in-up flex items-center justify-between">
        <div>
            <div class="flex items-center gap-3 mb-1">
                <a href="{{ route('admin.dashboard') }}"
                    class="text-slate-500 hover:text-teal-400 transition text-sm">Dashboard</a>
            </div>
            <h1 class="text-3xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-teal-400 to-indigo-400">
                Transaction History
            </h1>
            <p class="text-slate-400 mt-1">Riwayat semua transaksi yang terdaftar.</p>
        </div>
    </div>

    {{-- Stat Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        {{-- Total Revenue --}}
        <div style="animation-delay: 50ms"
            class="animate-fade-in-up bg-slate-900/60 border border-slate-800 rounded-2xl p-6 flex items-center gap-5 hover:border-teal-500/40 transition-colors">
            <div class="p-3 rounded-xl bg-teal-500/10 text-teal-400">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <div>
                <p class="text-slate-400 text-sm font-medium">Total Revenue</p>
                <p class="text-2xl font-bold text-white">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
            </div>
        </div>

        {{-- Total Tiket Terjual (Paid) --}}
        <div style="animation-delay: 150ms"
            class="animate-fade-in-up bg-slate-900/60 border border-slate-800 rounded-2xl p-6 flex items-center gap-5 hover:border-indigo-500/40 transition-colors">
            <div class="p-3 rounded-xl bg-indigo-500/10 text-indigo-400">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M16 4v12l-4-2-4 2V4M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
            </div>
            <div>
                <p class="text-slate-400 text-sm font-medium">Tiket Terjual (Success)</p>
                <p class="text-2xl font-bold text-white">{{ number_format($totalPaid) }} <span
                        class="text-slate-500 text-sm font-normal">tiket</span></p>
            </div>
        </div>

        {{-- Pending --}}
        <div style="animation-delay: 250ms"
            class="animate-fade-in-up bg-slate-900/60 border border-slate-800 rounded-2xl p-6 flex items-center gap-5 hover:border-yellow-500/40 transition-colors">
            <div class="p-3 rounded-xl bg-yellow-500/10 text-yellow-400">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <div>
                <p class="text-slate-400 text-sm font-medium">Menunggu Pembayaran</p>
                <p class="text-2xl font-bold text-white">{{ number_format($totalPending) }} <span
                        class="text-slate-500 text-sm font-normal">pending</span></p>
            </div>
        </div>
    </div>

    {{-- Filter & Search Bar --}}
    <div style="animation-delay: 300ms"
        class="animate-fade-in-up bg-slate-900/60 border border-slate-800 rounded-2xl p-5 mb-6">
        <form method="GET" action="{{ route('admin.transactions.index') }}"
            class="flex flex-col md:flex-row gap-4 items-start md:items-center">

            {{-- Tab Filter Status --}}
            <div class="flex items-center gap-2 flex-wrap">
                <a href="{{ route('admin.transactions.index', array_merge(request()->except('status', 'page'))) }}"
                    class="px-4 py-2 rounded-xl text-sm font-medium transition-all
                            {{ (!request()->has('status') || request('status') === 'all') ? 'bg-teal-500 text-white shadow-[0_0_15px_-5px_rgba(20,184,166,0.6)]' : 'bg-slate-800 text-slate-400 hover:bg-slate-700 hover:text-white' }}">
                    Semua
                </a>
                @foreach(\App\Enums\TransactionStatus::cases() as $status)
                    <a href="{{ route('admin.transactions.index', array_merge(request()->except('status', 'page'), ['status' => $status->value])) }}"
                        class="px-4 py-2 rounded-xl text-sm font-medium transition-all
                                    {{ (request('status') === $status->value) ? 'bg-teal-500 text-white shadow-[0_0_15px_-5px_rgba(20,184,166,0.6)]' : 'bg-slate-800 text-slate-400 hover:bg-slate-700 hover:text-white' }}">
                        {{ $status->label() }}
                    </a>
                @endforeach
            </div>

            <div class="flex-1 flex items-center gap-3 md:ml-auto">
                <div class="relative flex-1">
                    <span class="absolute inset-y-0 left-3 flex items-center text-slate-500">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </span>
                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="Cari nama, email, kode booking, atau rute..."
                        class="w-full bg-slate-950 border border-slate-700 rounded-xl pl-10 pr-4 py-2.5 text-sm text-slate-200 focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-none transition placeholder-slate-600">
                </div>
                <button type="submit"
                    class="px-5 py-2.5 bg-teal-500 hover:bg-teal-400 text-white text-sm font-semibold rounded-xl transition shrink-0">
                    Cari
                </button>
                @if(request()->hasAny(['search', 'status']))
                    <a href="{{ route('admin.transactions.index') }}"
                        class="px-4 py-2.5 bg-slate-700 hover:bg-slate-600 text-slate-300 text-sm rounded-xl transition shrink-0">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    {{-- Transaction Table --}}
    <div style="animation-delay: 400ms"
        class="animate-fade-in-up bg-slate-900/60 border border-slate-800 rounded-2xl overflow-hidden">
        @if($transactions->isEmpty())
            <div class="py-20 text-center">
                <svg class="w-16 h-16 text-slate-700 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <p class="text-slate-400 text-lg font-medium">Tidak ada transaksi ditemukan</p>
                <p class="text-slate-600 text-sm mt-1">Coba ubah filter atau kata kunci pencarian Anda.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-slate-800 bg-slate-900/80">
                            <th class="text-left px-5 py-4 text-slate-400 font-semibold uppercase text-xs tracking-wider">
                                Booking Code</th>
                            <th class="text-left px-5 py-4 text-slate-400 font-semibold uppercase text-xs tracking-wider">
                                Penumpang</th>
                            <th class="text-left px-5 py-4 text-slate-400 font-semibold uppercase text-xs tracking-wider">Rute
                                Penerbangan</th>
                            <th class="text-right px-5 py-4 text-slate-400 font-semibold uppercase text-xs tracking-wider">Total
                                Bayar</th>
                            <th class="text-center px-5 py-4 text-slate-400 font-semibold uppercase text-xs tracking-wider">
                                Status</th>
                            <th class="text-center px-5 py-4 text-slate-400 font-semibold uppercase text-xs tracking-wider">Aksi
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/70">
                        @foreach($transactions as $trx)
                            <tr class="hover:bg-slate-800/30 transition-colors group">
                                <td class="px-5 py-4">
                                    <span
                                        class="font-mono font-bold text-teal-400 tracking-widest text-xs bg-teal-500/10 px-2.5 py-1 rounded-lg border border-teal-500/20">
                                        {{ $trx->booking_code }}
                                    </span>
                                    <p class="text-slate-600 text-xs mt-1.5">{{ $trx->created_at->format('d M Y, H:i') }}</p>
                                </td>
                                <td class="px-5 py-4">
                                    <p class="font-semibold text-slate-200">
                                        {{ $trx->title }} {{ $trx->customer_name }}
                                    </p>
                                    <p class="text-slate-500 text-xs mt-0.5">{{ $trx->customer_email }}</p>
                                    <p class="text-slate-600 text-xs">{{ $trx->customer_phone }}</p>
                                </td>
                                <td class="px-5 py-4">
                                    @if($trx->schedule)
                                        <div class="flex items-center gap-2">
                                            <span class="text-slate-300 font-medium text-xs">{{ $trx->schedule->origin }}</span>
                                            <svg class="w-3.5 h-3.5 text-teal-500 shrink-0" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                                    d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                            </svg>
                                            <span class="text-slate-300 font-medium text-xs">{{ $trx->schedule->destination }}</span>
                                        </div>
                                        <p class="text-slate-500 text-xs mt-1">
                                            <span
                                                class="text-indigo-400 font-mono font-semibold">{{ $trx->schedule->flight_number }}</span>
                                            · {{ $trx->schedule->departure_time->format('d M Y, H:i') }}
                                        </p>
                                    @else
                                        <span class="text-slate-600 italic text-xs">Jadwal dihapus</span>
                                    @endif
                                </td>
                                <td class="px-5 py-4 text-right">
                                    <span class="font-bold text-white text-sm">
                                        Rp {{ number_format($trx->total_price, 0, ',', '.') }}
                                    </span>
                                </td>
                                <td class="px-5 py-4 text-center">
                                    <span
                                        class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider {{ $trx->status?->badgeColor() ?? 'bg-slate-100 text-slate-800' }}">
                                        {{ $trx->status?->label() ?? 'Unknown' }}
                                    </span>
                                </td>
                                <td class="px-5 py-4 text-center">
                                    <a href="{{ route('admin.transactions.show', $trx->id) }}"
                                        class="inline-flex flex-col md:flex-row items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-slate-300 bg-slate-800 border border-slate-700 rounded-lg hover:bg-slate-700 hover:text-white hover:border-teal-500/50 transition-all">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if($transactions->hasPages())
                <div class="px-5 py-4 border-t border-slate-800 flex justify-between items-center bg-slate-900/60">
                    {{ $transactions->links() }}
                </div>
            @endif
        @endif
    </div>
@endsection