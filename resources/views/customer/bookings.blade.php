@extends('layouts.app')
@section('title', 'My Bookings - SkyTravel')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    
    <div class="mb-8 flex justify-between items-end border-b border-slate-800 pb-4">
        <div>
            <h2 class="text-3xl font-black text-white">Booking History</h2>
            <p class="text-slate-400 mt-2">Manage all your past and upcoming reservations.</p>
        </div>
        <a href="{{ route('customer.dashboard') }}" class="text-slate-400 hover:text-white transition font-medium flex items-center text-sm">
            ← Back to Dashboard
        </a>
    </div>

    @if($bookings->count() > 0)
        <div class="space-y-6">
            @foreach($bookings as $booking)
                <div class="bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden hover:border-teal-500/50 transition-all duration-300">
                    <div class="bg-slate-800/40 px-6 py-4 border-b border-slate-800 flex flex-wrap justify-between items-center gap-4">
                        <div class="flex items-center gap-4">
                            <span class="px-3 py-1 bg-indigo-500/20 text-indigo-400 rounded-lg text-xs font-black uppercase tracking-widest">{{ $booking->booking_code }}</span>
                            <span class="text-slate-400 text-sm font-medium">{{ $booking->created_at->format('d M Y') }}</span>
                            @if($booking->status == 'paid')
                                <span class="px-2 py-1 bg-teal-500/10 text-teal-400 text-xs font-bold uppercase rounded border border-teal-500/20">PAID</span>
                            @else
                                <span class="px-2 py-1 bg-amber-500/10 text-amber-500 text-xs font-bold uppercase rounded border border-amber-500/20">PENDING</span>
                            @endif
                        </div>
                        <div class="text-right flex items-center gap-4">
                            <span class="text-lg font-bold text-slate-200">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</span>
                            @if($booking->status == 'paid')
                                <a href="{{ route('reservation.success', $booking->id) }}" class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-white rounded-lg text-sm font-semibold transition-colors border border-slate-700">
                                    View Tickets
                                </a>
                            @else
                                <button class="px-4 py-2 bg-indigo-600 hover:bg-indigo-500 text-white rounded-lg text-sm font-semibold transition-colors">
                                    Pay Now
                                </button>
                            @endif
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
                            <!-- Route -->
                            <div class="flex items-center gap-6 md:w-1/2">
                                <div class="text-center">
                                    <p class="text-xl font-light text-white">{{ $booking->schedule->departure_time->format('H:i') }}</p>
                                    <p class="text-xs font-bold text-slate-500 mt-1 uppercase">{{ $booking->schedule->origin }}</p>
                                </div>
                                <div class="w-16 h-px bg-slate-700 border-dashed border-t flex-1 relative hidden sm:block"></div>
                                <div class="text-center">
                                    <p class="text-xl font-light text-white">{{ $booking->schedule->arrival_time->format('H:i') }}</p>
                                    <p class="text-xs font-bold text-slate-500 mt-1 uppercase">{{ $booking->schedule->destination }}</p>
                                </div>
                                <div class="pl-6 border-l border-slate-800 hidden md:block">
                                    <p class="text-[10px] text-slate-500 uppercase tracking-widest font-bold">Flight Date</p>
                                    <p class="text-sm font-semibold text-slate-300">{{ $booking->schedule->departure_time->format('d M Y') }}</p>
                                </div>
                            </div>
                            
                            <!-- Passengers summary -->
                            <div class="text-sm bg-slate-950 rounded-xl p-4 w-full md:w-auto flex-1 border border-slate-800/50">
                                <p class="text-[10px] text-slate-500 uppercase font-bold tracking-widest mb-2 border-b border-slate-800 pb-1">Passengers ({{ $booking->passengers->count() }})</p>
                                <div class="space-y-1 mt-2">
                                    @foreach($booking->passengers->take(2) as $pax)
                                        <div class="flex justify-between items-center text-slate-300">
                                            <span class="truncate pr-2 font-medium">{{ $pax->title }}. {{ $pax->name }}</span>
                                            <span class="text-xs font-bold text-teal-400 shrink-0">{{ $pax->seat_number }}</span>
                                        </div>
                                    @endforeach
                                    @if($booking->passengers->count() > 2)
                                        <p class="text-xs text-slate-500 italic mt-1">+ {{ $booking->passengers->count() - 2 }} more</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
            
            <div class="mt-6">
                {{ $bookings->links('pagination::tailwind') }}
            </div>
        </div>
    @else
        <div class="bg-slate-900 border border-slate-800 rounded-3xl p-16 text-center">
            <p class="text-slate-400 text-lg font-medium mb-4">You don't have any bookings yet.</p>
            <a href="{{ route('home') }}" class="px-6 py-3 bg-teal-500 text-slate-900 font-bold rounded-xl hover:bg-teal-400 transition-all shadow-[0_0_20px_-5px_rgba(20,184,166,0.4)]">
                Book a Flight
            </a>
        </div>
    @endif
</div>
@endsection
