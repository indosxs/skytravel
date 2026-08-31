@extends('layouts.admin')

@section('content')
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold">Edit Option</h1>
        <a href="{{ route('admin.options.index') }}" class="text-slate-400 hover:text-white transition">← Back to List</a>
    </div>

    <div class="bg-slate-900 border border-slate-800 rounded-xl p-8 shadow-lg max-w-3xl">
        <form action="{{ route('admin.options.update', $option->id) }}" method="POST">
            @csrf
            @method('PUT')

            @if ($errors->any())
                <div class="mb-6 p-4 bg-red-500/10 border border-red-500/30 rounded-xl">
                    @foreach ($errors->all() as $error)
                        <p class="text-red-400 text-sm">{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-slate-400 mb-2">Option Name</label>
                    <input type="text" name="name" value="{{ old('name', $option->name) }}" required
                        class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-3 text-slate-200 focus:ring-teal-500 focus:border-teal-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-2">Category</label>
                    <select name="category" required
                        class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-3 text-slate-200 focus:ring-teal-500 focus:border-teal-500">
                        <option value="meal" {{ $option->category == 'meal' ? 'selected' : '' }}>Meal</option>
                        <option value="entertainment" {{ $option->category == 'entertainment' ? 'selected' : '' }}>
                            Entertainment</option>
                        <option value="baggage" {{ $option->category == 'baggage' ? 'selected' : '' }}>Baggage</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-2">Price (Rp)</label>
                    <input type="number" name="price" value="{{ old('price', $option->price) }}" required min="0" step="1"
                        class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-3 text-slate-200 focus:ring-teal-500 focus:border-teal-500">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-slate-400 mb-2">Description</label>
                    <textarea name="description" rows="3"
                        class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-3 text-slate-200 focus:ring-teal-500 focus:border-teal-500">{{ old('description', $option->description) }}</textarea>
                </div>
            </div>

            <div class="mt-8 flex justify-end">
                <button type="submit"
                    class="px-8 py-3 bg-teal-500 hover:bg-teal-400 text-white rounded-xl font-bold transition shadow-lg shadow-teal-500/20">
                    Update Option
                </button>
            </div>
        </form>
    </div>
@endsection