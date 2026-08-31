@extends('layouts.app')
@section('title', 'SkyTravel - Create an Account')

@section('content')
    <div class="max-w-md mx-auto px-4 py-16 animate-fade-in-up">
        <div
            class="bg-slate-900 border border-slate-800 rounded-2xl p-8 shadow-[0_0_40px_-10px_rgba(20,184,166,0.15)] backdrop-blur-sm relative overflow-hidden">
            <div class="absolute inset-0 bg-gradient-to-br from-teal-900/10 to-indigo-900/10 z-0"></div>
            <div class="relative z-10">
                <div class="text-center mb-8">
                    <h1 class="text-3xl font-black text-white tracking-tight mb-2">Join SkyTravel</h1>
                    <p class="text-slate-400">Experience premium flight booking.</p>
                </div>

                @if ($errors->any())
                    <div class="bg-red-500/10 border border-red-500/30 text-red-400 p-4 rounded-xl mb-6 text-sm">
                        <ul class="list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('register') }}" class="space-y-5">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-slate-400 uppercase tracking-widest mb-1.5">Full
                            Name</label>
                        <input type="text" name="name" value="{{ old('name') }}" required autofocus
                            class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-3 text-slate-200 focus:ring-teal-500 focus:border-teal-500 transition-all font-medium placeholder:text-slate-600 focus:bg-slate-900"
                            placeholder="John Doe">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-400 uppercase tracking-widest mb-1.5">Email
                            Address</label>
                        <input type="email" name="email" value="{{ old('email') }}" required
                            class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-3 text-slate-200 focus:ring-teal-500 focus:border-teal-500 transition-all font-medium placeholder:text-slate-600 focus:bg-slate-900"
                            placeholder="john@example.com">
                    </div>

                    <div>
                        <label
                            class="block text-xs font-semibold text-slate-400 uppercase tracking-widest mb-1.5">Password</label>
                        <input type="password" name="password" required
                            class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-3 text-slate-200 focus:ring-teal-500 focus:border-teal-500 transition-all font-medium placeholder:text-slate-600 focus:bg-slate-900"
                            placeholder="••••••••">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-400 uppercase tracking-widest mb-1.5">Confirm
                            Password</label>
                        <input type="password" name="password_confirmation" required
                            class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-3 text-slate-200 focus:ring-teal-500 focus:border-teal-500 transition-all font-medium placeholder:text-slate-600 focus:bg-slate-900"
                            placeholder="••••••••">
                    </div>

                    <button type="submit"
                        class="w-full mt-4 bg-gradient-to-r from-teal-500 to-indigo-500 hover:from-teal-400 hover:to-indigo-400 text-white font-bold px-4 py-3.5 rounded-xl shadow-[0_0_20px_-5px_rgba(20,184,166,0.5)] transition-all">
                        Create Account
                    </button>
                </form>

                <p class="text-center text-slate-400 text-sm mt-8">
                    Already have an account?
                    <a href="{{ route('login') }}"
                        class="text-teal-400 hover:text-teal-300 font-semibold underline-offset-4 hover:underline transition-all">Sign
                        in here</a>
                </p>
            </div>
        </div>
    </div>
@endsection