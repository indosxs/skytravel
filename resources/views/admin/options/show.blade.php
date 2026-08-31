@extends('layouts.admin')

@section('content')
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold">Option Details</h1>
        <a href="{{ route('admin.options.index') }}" class="text-slate-400 hover:text-white transition">← Back to List</a>
    </div>

    <div class="bg-slate-900 border border-slate-800 rounded-xl p-8 shadow-lg max-w-3xl">
        <div class="space-y-6 text-slate-300">
            <div>
                <p class="text-slate-500 text-sm font-semibold uppercase mb-1">Option Name</p>
                <p class="text-xl font-bold text-white">{{ $option->name }}</p>
            </div>

            <div class="grid grid-cols-2 gap-6 border-t border-slate-800 pt-6">
                <div>
                    <p class="text-slate-500 text-sm font-semibold uppercase mb-1">Category</p>
                    <p class="font-medium text-white capitalize bg-slate-800 px-3 py-1 rounded inline-block">
                        {{ $option->category }}</p>
                </div>
                <div>
                    <p class="text-slate-500 text-sm font-semibold uppercase mb-1">Price / Unit</p>
                    <p class="font-bold text-teal-400 text-xl">Rp {{ number_format($option->price, 0, ',', '.') }}</p>
                </div>
            </div>

            <div class="border-t border-slate-800 pt-6">
                <p class="text-slate-500 text-sm font-semibold uppercase mb-1">Description</p>
                <p class="font-medium text-slate-300 leading-relaxed">
                    {{ $option->description ?: 'No description provided.' }}</p>
            </div>
        </div>

        <div class="mt-8 pt-6 border-t border-slate-800 flex justify-end gap-3">
            <a href="{{ route('admin.options.edit', $option->id) }}"
                class="px-6 py-2 bg-teal-500 text-white rounded-lg hover:bg-teal-400 font-medium transition">Edit Option</a>
        </div>
    </div>
@endsection