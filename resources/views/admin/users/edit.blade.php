@extends('layouts.admin')

@section('content')
    <div class="mb-8 animate-fade-in-up">
        <div class="flex items-center gap-3 mb-1">
            <a href="{{ route('admin.users.index') }}" class="text-slate-500 hover:text-teal-400 transition text-sm">←
                Kembali ke Data User</a>
        </div>
        <h1 class="text-3xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-teal-400 to-indigo-400">
            Edit Data User
        </h1>
        <p class="text-slate-400 mt-1">Perbarui informasi untuk <span
                class="text-white font-medium">{{ $user->name }}</span>.</p>
    </div>

    <div style="animation-delay: 100ms"
        class="animate-fade-in-up bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-xl max-w-3xl">
        <form action="{{ route('admin.users.update', $user->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                        class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-2 text-slate-200 focus:ring-2 focus:ring-teal-500 outline-none @error('name') border-red-500 @enderror">
                    @error('name') <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">Email Address</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                        class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-2 text-slate-200 focus:ring-2 focus:ring-teal-500 outline-none @error('email') border-red-500 @enderror">
                    @error('email') <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">Nomor Telepon</label>
                    <input type="text" name="phone" value="{{ old('phone', $user->phone) }}"
                        class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-2 text-slate-200 focus:ring-2 focus:ring-teal-500 outline-none @error('phone') border-red-500 @enderror">
                    @error('phone') <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">Role Akses</label>
                    <select name="role" required
                        class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-2 text-slate-200 focus:ring-2 focus:ring-teal-500 outline-none @error('role') border-red-500 @enderror">
                        <option value="customer" {{ old('role', $user->role) == 'customer' ? 'selected' : '' }}>Customer
                        </option>
                        <option value="agent" {{ old('role', $user->role) == 'agent' ? 'selected' : '' }}>Agent</option>
                        <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Admin</option>
                    </select>
                    @error('role') <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 bg-slate-950/50 p-4 rounded-xl border border-slate-800">
                <div class="md:col-span-2">
                    <p class="text-xs text-slate-400 mb-1">ℹ️ Biarkan kosong jika tidak ingin mengubah password.</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">Password Baru</label>
                    <input type="password" name="password"
                        class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-2 text-slate-200 focus:ring-2 focus:ring-teal-500 outline-none @error('password') border-red-500 @enderror">
                    @error('password') <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">Konfirmasi Password Baru</label>
                    <input type="password" name="password_confirmation"
                        class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-2 text-slate-200 focus:ring-2 focus:ring-teal-500 outline-none">
                </div>
            </div>

            <div class="pt-4 border-t border-slate-800">
                <label class="block text-sm font-medium text-slate-300 mb-2">Status Akun</label>
                <div class="flex gap-4">
                    <label class="flex items-center gap-2 cursor-pointer group">
                        <input type="radio" name="status" value="active" {{ old('status', $user->status) == 'active' ? 'checked' : '' }} class="text-teal-500 focus:ring-teal-500 bg-slate-900 border-slate-700">
                        <span class="text-sm text-slate-300 group-hover:text-white transition">🌟 Active</span>
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer group">
                        <input type="radio" name="status" value="suspended" {{ old('status', $user->status) == 'suspended' ? 'checked' : '' }} class="text-rose-500 focus:ring-rose-500 bg-slate-900 border-slate-700">
                        <span class="text-sm text-slate-300 group-hover:text-white transition">🚫 Suspended</span>
                    </label>
                </div>
                @error('status') <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t border-slate-800">
                <a href="{{ route('admin.users.index') }}"
                    class="px-5 py-2.5 bg-slate-800 text-slate-300 rounded-xl hover:bg-slate-700 transition font-medium text-sm">Batal</a>
                <button type="submit"
                    class="px-5 py-2.5 bg-teal-500 text-white rounded-xl hover:bg-teal-400 shadow-[0_0_15px_-3px_rgba(20,184,166,0.5)] transition font-medium text-sm">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
@endsection