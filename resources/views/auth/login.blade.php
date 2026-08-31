<!DOCTYPE html>
<html lang="en" class="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkyTravel - Login</title>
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
    </style>
</head>

<body
    class="bg-slate-950 text-slate-200 antialiased min-h-screen flex items-center justify-center relative overflow-hidden">
    <div
        class="absolute top-[-20%] left-[-10%] w-[50%] h-[50%] bg-teal-600/20 blur-[120px] rounded-full pointer-events-none z-0">
    </div>
    <div
        class="absolute bottom-[-20%] right-[-10%] w-[50%] h-[50%] bg-indigo-600/20 blur-[130px] rounded-full pointer-events-none z-0">
    </div>

    <div class="relative z-10 w-full max-w-md px-4">
        <div class="text-center mb-10 animate-fade-in-up">
            <div class="inline-flex items-center gap-3 mb-4">
                <div class="p-2 bg-gradient-to-tr from-teal-500 to-indigo-500 rounded-xl shadow-lg shadow-teal-500/20">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                    </svg>
                </div>
                <span
                    class="text-3xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-teal-400 to-indigo-400">SkyTravel</span>
            </div>
            <h2 class="text-2xl font-bold text-white">Portal Login</h2>
            <p class="text-slate-400 mt-1 text-sm">Sign in to manage your bookings or access the admin panel.</p>
        </div>

        <div style="animation-delay: 150ms;"
            class="animate-fade-in-up bg-slate-900/80 backdrop-blur-xl border border-slate-800 rounded-3xl p-8 shadow-2xl">
            @if ($errors->any())
                <div class="mb-6 p-4 bg-red-500/10 border border-red-500/30 rounded-xl">
                    @foreach ($errors->all() as $error)
                        <p class="text-red-400 text-sm">{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="/login" class="space-y-5">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-2">Email Address</label>
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus
                        class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-3 text-slate-200 focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-none transition placeholder-slate-600"
                        placeholder="admin@gmail.com">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-2">Password</label>
                    <input type="password" name="password" required
                        class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-3 text-slate-200 focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-none transition placeholder-slate-600"
                        placeholder="••••••••">
                </div>
                <button type="submit"
                    class="w-full py-3 font-bold text-white bg-gradient-to-r from-teal-500 to-indigo-500 rounded-xl hover:from-teal-400 hover:to-indigo-400 transition-all shadow-[0_0_30px_-8px_rgba(20,184,166,0.5)] hover:-translate-y-0.5">
                    Sign In
                </button>
            </form>
            <div class="mt-6 text-center">
                <a href="{{ route('home') }}" class="text-slate-500 hover:text-teal-400 text-sm transition">← Back to
                    public site</a>
            </div>
        </div>
    </div>
</body>

</html>