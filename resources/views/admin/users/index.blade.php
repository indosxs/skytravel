@extends('layouts.admin')

@section('content')
    <div class="mb-8 animate-fade-in-up flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-teal-400 to-indigo-400">
                User Management
            </h1>
            <p class="text-slate-400 mt-1">Kelola data pengguna, hak akses, dan status akun sistem.</p>
        </div>
        <a href="{{ route('admin.users.create') }}"
            class="px-5 py-2.5 bg-teal-500 text-white rounded-xl hover:bg-teal-400 shadow-[0_0_15px_-3px_rgba(20,184,166,0.5)] transition font-medium text-sm">+ Tambah User Baru</a>
    </div>

    <!-- Filters & Search -->
    <div style="animation-delay: 100ms" class="animate-fade-in-up mb-6 bg-slate-900/60 border border-slate-800 p-4 rounded-xl">
        <form method="GET" action="{{ route('admin.users.index') }}" class="flex flex-col sm:flex-row gap-4">
            <div class="flex-1 relative">
                <span class="absolute inset-y-0 left-3 flex items-center text-slate-500">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </span>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari Nama, Email, Telp..."
                    class="w-full bg-slate-950 border border-slate-700 rounded-xl pl-10 pr-4 py-2 text-slate-200 focus:ring-2 focus:ring-teal-500 outline-none">
            </div>
            <div class="sm:w-40">
                <select name="role" class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-2 text-slate-200 focus:ring-2 focus:ring-teal-500 outline-none">
                    <option value="all" {{ request('role') == 'all' ? 'selected' : '' }}>Semua Role</option>
                    <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="customer" {{ request('role') == 'customer' ? 'selected' : '' }}>Customer</option>
                    <option value="agent" {{ request('role') == 'agent' ? 'selected' : '' }}>Agent</option>
                </select>
            </div>
            <div class="sm:w-40">
                <select name="status" class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-2 text-slate-200 focus:ring-2 focus:ring-teal-500 outline-none">
                    <option value="all" {{ request('status') == 'all' ? 'selected' : '' }}>Semua Status</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="suspended" {{ request('status') == 'suspended' ? 'selected' : '' }}>Suspended</option>
                </select>
            </div>
            <button type="submit" class="px-6 py-2 bg-teal-500 hover:bg-teal-400 text-slate-900 font-bold rounded-xl transition-all shadow-[0_0_15px_-3px_rgba(20,184,166,0.5)]">
                Filter
            </button>
            <a href="{{ route('admin.users.index') }}" class="px-4 py-2 border border-slate-700 text-slate-400 hover:text-white hover:bg-slate-700 rounded-xl transition text-center flex items-center justify-center">Reset</a>
        </form>
    </div>

    <!-- Table -->
    <div style="animation-delay: 150ms"
        class="animate-fade-in-up bg-slate-900/60 border border-slate-800 rounded-2xl overflow-hidden shadow-lg">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-400">
                <thead class="bg-slate-900/80 text-slate-400 text-xs uppercase font-semibold tracking-wider">
                    <tr class="border-b border-slate-800">
                        <th class="px-5 py-4">User</th>
                        <th class="px-5 py-4">Telp</th>
                        <th class="px-5 py-4 text-center">Role</th>
                        <th class="px-5 py-4 text-center">Status</th>
                        <th class="px-5 py-4">Bergabung</th>
                        <th class="px-5 py-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/70">
                    @forelse($users as $user)
                        <tr class="hover:bg-slate-800/30 transition-colors group">
                            <td class="px-5 py-4 text-slate-300">
                                <span class="block font-medium text-slate-200">{{ $user->name }}</span>
                                <span class="block text-slate-500 text-xs mt-0.5">{{ $user->email }}</span>
                            </td>
                            <td class="px-5 py-4 text-slate-300 text-xs">
                                {{ $user->phone ?? '-' }}
                            </td>
                            <td class="px-5 py-4 text-center">
                                @if($user->role === 'admin')
                                    <span class="bg-rose-500/10 border border-rose-500/20 text-rose-400 font-mono tracking-widest py-1 px-2.5 rounded-lg uppercase text-[10px]">Admin</span>
                                @elseif($user->role === 'agent')
                                    <span class="bg-indigo-500/10 border border-indigo-500/20 text-indigo-400 font-mono tracking-widest py-1 px-2.5 rounded-lg uppercase text-[10px]">Agent</span>
                                @else
                                    <span class="bg-slate-700/50 border border-slate-600/50 text-slate-300 font-mono tracking-widest py-1 px-2.5 rounded-lg uppercase text-[10px]">Customer</span>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-center">
                                @if($user->status === 'active')
                                    <span class="bg-teal-500/10 border border-teal-500/20 text-teal-400 py-1 px-2.5 rounded-lg text-xs font-medium">Active</span>
                                @else
                                    <span class="bg-red-500/10 border border-red-500/20 text-red-400 py-1 px-2.5 rounded-lg text-xs font-medium">Suspended</span>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-slate-400 text-xs">
                                {{ $user->created_at->format('d M Y') }}
                            </td>
                            <td class="px-5 py-4 flex items-center justify-center gap-2 h-full py-auto">
                                <a href="{{ route('admin.users.edit', $user->id) }}"
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-teal-300 bg-teal-500/10 border border-teal-500/30 rounded-lg hover:bg-teal-500/20 hover:text-teal-200 transition-all">Edit</a>
                                
                                @if(auth()->id() !== $user->id)
                                    <button type="button"
                                        @click="$dispatch('open-delete-modal', { url: '{{ route('admin.users.destroy', $user->id) }}', name: 'User {{ addslashes($user->name) }}' })"
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-rose-300 bg-rose-500/10 border border-rose-500/30 rounded-lg hover:bg-rose-500/20 hover:text-rose-200 transition-all">Delete</button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-12 text-slate-500 font-medium">Data user tidak ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-5 py-4 border-t border-slate-800">
            {{ $users->links('pagination::tailwind') }}
        </div>
    </div>
@endsection
