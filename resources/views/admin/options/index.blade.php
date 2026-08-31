@extends('layouts.admin')

@section('content')
    <div class="mb-8 animate-fade-in-up flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-teal-400 to-indigo-400">
                Manage Options
            </h1>
            <p class="text-slate-400 mt-1">Kelola data add-ons penerbangan seperti bagasi ekstra atau makanan.</p>
        </div>
        <a href="{{ route('admin.options.create') }}"
            class="px-5 py-2.5 bg-teal-500 text-white rounded-xl hover:bg-teal-400 shadow-[0_0_15px_-3px_rgba(20,184,166,0.5)] transition font-medium text-sm">Add
            New Option</a>
    </div>

    <div style="animation-delay: 150ms"
        class="animate-fade-in-up bg-slate-900/60 border border-slate-800 rounded-2xl overflow-hidden shadow-lg">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-400">
                <thead class="bg-slate-900/80 text-slate-400 text-xs uppercase font-semibold tracking-wider">
                    <tr class="border-b border-slate-800">
                        <th class="px-5 py-4 text-center">Category</th>
                        <th class="px-5 py-4">Name & Description</th>
                        <th class="px-5 py-4 text-right">Price (Rp)</th>
                        <th class="px-5 py-4 text-center">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/70">
                    @forelse($options as $opt)
                        <tr class="hover:bg-slate-800/30 transition-colors group">
                            <td class="px-5 py-4 text-center">
                                <span
                                    class="bg-indigo-500/10 border border-indigo-500/20 text-indigo-400 font-mono tracking-widest py-1 px-3 flex items-center justify-center rounded-lg uppercase text-xs w-max mx-auto">{{ $opt->category }}</span>
                            </td>
                            <td class="px-5 py-4 text-slate-300">
                                <span class="block font-medium text-slate-200 mb-0.5">{{ $opt->name }}</span>
                                <span class="block text-slate-500 text-xs max-w-sm truncate">{{ $opt->description }}</span>
                            </td>
                            <td class="px-5 py-4 text-right text-slate-200 font-bold text-sm">
                                {{ number_format($opt->price, 0, ',', '.') }}</td>
                            <td class="px-5 py-4 flex items-center justify-center gap-2 h-full py-auto">
                                <a href="{{ route('admin.options.show', $opt->id) }}"
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-slate-300 bg-slate-800 border border-slate-700 rounded-lg hover:bg-slate-700 hover:text-white hover:border-teal-500/50 transition-all">View</a>
                                <a href="{{ route('admin.options.edit', $opt->id) }}"
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-teal-300 bg-teal-500/10 border border-teal-500/30 rounded-lg hover:bg-teal-500/20 hover:text-teal-200 transition-all">Edit</a>

                                <button type="button"
                                    @click="$dispatch('open-delete-modal', { url: '{{ route('admin.options.destroy', $opt->id) }}', name: 'Option {{ addslashes($opt->name) }}' })"
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-rose-300 bg-rose-500/10 border border-rose-500/30 rounded-lg hover:bg-rose-500/20 hover:text-rose-200 transition-all">Delete</button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-12 text-slate-500 font-medium">No options found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-5 py-4 border-t border-slate-800">
            {{ $options->links() }}
        </div>
    </div>
@endsection