<!DOCTYPE html>
<html lang="en" class="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkyTravel Admin Panel</title>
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
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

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

        [x-cloak] {
            display: none !important;
        }
    </style>
</head>

<body class="bg-slate-950 text-slate-200 antialiased h-screen flex overflow-hidden"
    x-data="{ collapsed: localStorage.getItem('sidebar_collapsed') === 'true' }">
    <!-- Sidebar -->
    <aside class="bg-slate-900 border-r border-slate-800 flex flex-col transition-all duration-300 ease-in-out shrink-0"
        :class="collapsed ? 'w-20' : 'w-64'">
        <div class="h-20 flex items-center border-b border-slate-800 transition-all"
            :class="collapsed ? 'justify-center px-0' : 'justify-between px-6'">
            <span x-show="!collapsed" x-cloak
                class="text-2xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-teal-400 to-indigo-400 whitespace-nowrap">SkyAdmin</span>

            <button @click="collapsed = !collapsed; localStorage.setItem('sidebar_collapsed', collapsed)"
                class="p-2 rounded-lg text-slate-400 hover:text-white hover:bg-slate-800 transition shrink-0">
                <svg x-show="!collapsed" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M11 19l-7-7 7-7m8 14l-7-7 7-7" />
                </svg>
                <svg x-show="collapsed" x-cloak class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        </div>
        <nav class="flex-1 py-6 px-4 space-y-2 overflow-y-auto overflow-x-hidden" :class="collapsed ? 'px-2' : 'px-4'">
            <x-admin-nav-link route="admin.dashboard" activeRoute="admin.dashboard">
                <svg class="w-5 h-5 flex-shrink-0" :class="collapsed ? 'mr-0' : 'mr-3'" fill="none"
                    stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6">
                    </path>
                </svg>
                <span x-show="!collapsed" x-cloak class="whitespace-nowrap">Dashboard</span>
            </x-admin-nav-link>

            <x-admin-nav-link route="admin.reservations.index" activeRoute="admin.reservations.*">
                <svg class="w-5 h-5 flex-shrink-0" :class="collapsed ? 'mr-0' : 'mr-3'" fill="none"
                    stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                </svg>
                <span x-show="!collapsed" x-cloak class="whitespace-nowrap">Reservations</span>
            </x-admin-nav-link>

            <x-admin-nav-link route="admin.transactions.index" activeRoute="admin.transactions.*">
                <svg class="w-5 h-5 flex-shrink-0" :class="collapsed ? 'mr-0' : 'mr-3'" fill="none"
                    stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span x-show="!collapsed" x-cloak class="whitespace-nowrap">Transactions</span>
            </x-admin-nav-link>

            <x-admin-nav-link route="admin.tickets.index" activeRoute="admin.tickets.*">
                <svg class="w-5 h-5 flex-shrink-0" :class="collapsed ? 'mr-0' : 'mr-3'" fill="none"
                    stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z">
                    </path>
                </svg>
                <span x-show="!collapsed" x-cloak class="whitespace-nowrap">Tickets & Boarding</span>
            </x-admin-nav-link>

            <x-admin-nav-link route="admin.schedules.index" activeRoute="admin.schedules.*">
                <svg class="w-5 h-5 flex-shrink-0" :class="collapsed ? 'mr-0' : 'mr-3'" fill="none"
                    stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <span x-show="!collapsed" x-cloak class="whitespace-nowrap">Flight Schedules</span>
            </x-admin-nav-link>

            <x-admin-nav-link route="admin.options.index" activeRoute="admin.options.*">
                <svg class="w-5 h-5 flex-shrink-0" :class="collapsed ? 'mr-0' : 'mr-3'" fill="none"
                    stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path>
                </svg>
                <span x-show="!collapsed" x-cloak class="whitespace-nowrap">Add-on Options</span>
            </x-admin-nav-link>

            <x-admin-nav-link route="admin.users.index" activeRoute="admin.users.*">
                <svg class="w-5 h-5 flex-shrink-0" :class="collapsed ? 'mr-0' : 'mr-3'" fill="none"
                    stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                    </path>
                </svg>
                <span x-show="!collapsed" x-cloak class="whitespace-nowrap">User Management</span>
            </x-admin-nav-link>
        </nav>
        <div class="border-t border-slate-800 transition-all" :class="collapsed ? 'p-2' : 'p-4'">
            <form method="POST" action="{{ route('logout') }}" :class="collapsed ? 'flex justify-center' : ''">
                @csrf
                <button title="Logout"
                    :class="collapsed ? 'w-10 h-10 p-0 flex flex-col justify-center items-center rounded-xl bg-slate-800' : 'w-full py-2.5 rounded-lg'"
                    class="bg-slate-800 hover:bg-red-500/20 text-slate-300 hover:text-red-400 transition flex items-center justify-center font-medium gap-2">
                    <svg x-show="collapsed" x-cloak class="w-5 h-5" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1">
                        </path>
                    </svg>
                    <span x-show="!collapsed" x-cloak>Logout</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 flex flex-col h-full bg-slate-950 overflow-y-auto w-full relative">
        <div class="p-8">
            <x-toast />

            @yield('content')
        </div>
    </main>

    <x-delete-modal />
</body>

</html>