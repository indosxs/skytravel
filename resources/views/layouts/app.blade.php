<!DOCTYPE html>
<html lang="en" class="scroll-smooth dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SkyTravel - Premium Flights Booking')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'sans-serif'] },
                    colors: {
                        teal: { '50': '#f0fdfa', '100': '#ccfbf1', '200': '#99f6e4', '300': '#5eead4', '400': '#2dd4bf', '500': '#14b8a6', '600': '#0d9488', '700': '#0f766e', '800': '#115e59', '900': '#134e4a', '950': '#042f2e' },
                        indigo: { '50': '#eef2ff', '100': '#e0e7ff', '200': '#c7d2fe', '300': '#a5b4fc', '400': '#818cf8', '500': '#6366f1', '600': '#4f46e5', '700': '#4338ca', '800': '#3730a3', '900': '#312e81', '950': '#1e1b4b' },
                        slate: { '50': '#f8fafc', '100': '#f1f5f9', '200': '#e2e8f0', '300': '#cbd5e1', '400': '#94a3b8', '500': '#64748b', '600': '#475569', '700': '#334155', '800': '#1e293b', '900': '#0f172a', '950': '#020617' },
                    }
                }
            }
        };
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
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
</head>

{{--
SOLUSI TOTAL: CSS GRID (auto 1fr auto)
Memaksa 3 baris:
Baris 1 (Header): Tingginya otomatis menyesuaikan konten (auto)
Baris 2 (Main): Memakan semua sisa ruang yang ada (1fr)
Baris 3 (Footer): Tingginya otomatis menyesuaikan konten, selalu di bawah (auto)
--}}

<body
    class="bg-slate-950 text-slate-200 antialiased min-h-screen grid grid-rows-[auto_1fr_auto] relative selection:bg-teal-500 selection:text-white">

    {{-- Ambient glowing backgrounds --}}
    <div
        class="fixed top-0 left-0 w-[50%] h-[50%] bg-teal-600/20 blur-[150px] rounded-full pointer-events-none z-[-1] print:hidden">
    </div>
    <div
        class="fixed bottom-0 right-0 w-[50%] h-[50%] bg-indigo-600/20 blur-[150px] rounded-full pointer-events-none z-[-1] print:hidden">
    </div>

    {{-- BARIS 1: HEADER --}}
    <header class="sticky top-0 z-50 backdrop-blur-md bg-slate-950/70 border-b border-slate-800/50 print:hidden w-full">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex justify-between h-20 items-center">
            <div class="flex items-center gap-3">
                <div class="p-2 bg-gradient-to-tr from-teal-500 to-indigo-500 rounded-xl shadow-lg shadow-teal-500/20">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                    </svg>
                </div>
                <a href="{{ route('home') }}"
                    class="text-2xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-teal-400 to-indigo-400">SkyTravel</a>
            </div>
            <nav class="hidden md:flex items-center gap-8 font-medium">
                <a href="{{ route('home') }}" class="text-slate-300 hover:text-teal-400 transition-colors">Home</a>
                <a href="{{ route('reservation.create') }}"
                    class="text-slate-300 hover:text-teal-400 transition-colors">Book a Flight</a>
                @auth
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}"
                            class="text-indigo-400 hover:text-indigo-300 font-bold transition-colors">Admin Panel</a>
                    @else
                        <a href="{{ route('customer.dashboard') }}"
                            class="text-teal-400 hover:text-teal-300 font-bold transition-colors">My Dashboard</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}" class="inline ml-2">
                        @csrf
                        <button type="submit"
                            class="text-slate-400 hover:text-red-400 transition-colors text-sm font-semibold">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-slate-300 hover:text-teal-400 transition-colors">Login</a>
                    <a href="{{ route('register') }}"
                        class="px-5 py-2 bg-teal-500 hover:bg-teal-400 text-slate-900 rounded-xl font-bold transition-all shadow-[0_0_15px_-3px_rgba(20,184,166,0.5)]">Register</a>
                @endauth
            </nav>
        </div>
    </header>

    {{-- BARIS 2: MAIN KONTEN --}}
    <main class="w-full relative z-10 block">
        <x-toast />
        @yield('content')
    </main>

    {{-- BARIS 3: FOOTER --}}
    <footer
        class="w-full border-t border-slate-800/80 bg-slate-950/50 backdrop-blur-sm relative z-20 print:hidden block">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 flex flex-col md:flex-row items-center justify-between">
            <p class="text-slate-500 text-sm">© {{ date('Y') }} SkyTravel Enterprise. All rights reserved.</p>
            <div class="flex gap-4 mt-4 md:mt-0 text-slate-500">
                <a href="#" class="hover:text-teal-400 transition-colors text-sm">Privacy Policy</a>
                <a href="#" class="hover:text-teal-400 transition-colors text-sm">Terms of Service</a>
            </div>
        </div>
    </footer>

</body>

</html>