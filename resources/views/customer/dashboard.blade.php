@extends('layouts.app')
@section('title', 'My Dashboard - SkyTravel')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-8 border-b border-slate-800 pb-6">
        <div>
            <h2 class="text-3xl font-black text-white tracking-tight">Welcome back, {{ $user->name }}!</h2>
            <p class="text-slate-400 mt-2">Here is an overview of your bookings and upcoming travels.</p>
        </div>
        <div class="mt-4 md:mt-0 flex gap-3 z-10">
            <a href="{{ route('home') }}" class="px-5 py-2.5 bg-slate-800 border border-slate-700 hover:border-teal-500 text-slate-300 hover:text-white rounded-xl transition-all font-semibold text-sm">
                Book a Flight
            </a>
            <a href="{{ route('customer.bookings') }}" class="px-5 py-2.5 bg-teal-500/10 text-teal-400 hover:bg-teal-500 hover:text-slate-900 border border-teal-500/30 rounded-xl transition-all font-bold text-sm">
                View All Bookings
            </a>
        </div>
    </div>

    <!-- Metrics -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-12">
        <div class="bg-indigo-900/20 border border-indigo-500/30 rounded-3xl p-8 relative overflow-hidden backdrop-blur-sm">
            <div class="absolute right-0 top-0 w-32 h-32 bg-indigo-500/20 rounded-bl-full mix-blend-screen blur-xl"></div>
            <p class="text-indigo-300 uppercase tracking-widest text-xs font-bold mb-2">Total Bookings</p>
            <p class="text-5xl font-black text-white">{{ $totalBookings }}</p>
        </div>
        <div class="bg-teal-900/20 border border-teal-500/30 rounded-3xl p-8 relative overflow-hidden backdrop-blur-sm">
            <div class="absolute right-0 top-0 w-32 h-32 bg-teal-500/20 rounded-bl-full mix-blend-screen blur-xl"></div>
            <p class="text-teal-400 uppercase tracking-widest text-xs font-bold mb-2">Upcoming Flights</p>
            <p class="text-5xl font-black text-white">{{ $activeBookings }}</p>
        </div>
    </div>

    <!-- Upcoming Flights -->
    <div>
        <h3 class="text-xl font-bold text-slate-200 mb-6 flex items-center gap-2">
            <svg class="w-5 h-5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
            Your Upcoming Itineraries
        </h3>

        @if($upcomingFlights->count() > 0)
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                @foreach($upcomingFlights as $flight)
                <div class="bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden hover:border-indigo-500/50 transition-colors group">
                    <div class="p-5 border-b border-slate-800 flex justify-between items-center bg-slate-950/50">
                        <span class="text-xs font-bold text-indigo-400 uppercase tracking-widest">{{ $flight->booking_code }}</span>
                        <a href="{{ route('reservation.success', $flight->id) }}" class="text-xs font-semibold text-slate-400 hover:text-white flex items-center">
                            E-Ticket <svg class="w-3 h-3 ml-1 opacity-0 group-hover:opacity-100 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </a>
                    </div>
                    <div class="p-6">
                        <div class="flex justify-between items-center mb-6">
                            <div class="flex-1">
                                <p class="text-2xl font-light text-white">{{ $flight->schedule->departure_time->format('H:i') }}</p>
                                <p class="text-sm font-semibold text-slate-400 mt-1">{{ $flight->schedule->origin }}</p>
                            </div>
                            <div class="w-12 h-px bg-slate-600 border-dashed border-t relative shrink-0">
                                <svg class="w-4 h-4 text-slate-500 absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 transform rotate-90 bg-slate-900 rounded-full" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                            </div>
                            <div class="flex-1 text-right">
                                <p class="text-2xl font-light text-white">{{ $flight->schedule->arrival_time->format('H:i') }}</p>
                                <p class="text-sm font-semibold text-slate-400 mt-1">{{ $flight->schedule->destination }}</p>
                            </div>
                        </div>
                        <div class="bg-slate-950/80 rounded-xl p-3 flex justify-between text-xs text-slate-400 font-medium">
                            <span>{{ $flight->schedule->departure_time->format('d M Y') }}</span>
                            <span class="text-teal-400">{{ $flight->schedule->flight_number }}</span>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        @else
            <div class="bg-slate-900/50 border border-slate-800 rounded-3xl p-12 text-center">
                <div class="w-16 h-16 bg-slate-800 rounded-full flex items-center justify-center mx-auto mb-4 text-slate-600">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                </div>
                <p class="text-slate-400 text-lg font-medium">No upcoming flights found.</p>
                <a href="{{ route('home') }}" class="inline-block mt-4 text-teal-400 hover:text-teal-300 font-semibold underline-offset-4 hover:underline">Book a trip now</a>
            </div>
        @endif
    </div>
</div>
@endsection
