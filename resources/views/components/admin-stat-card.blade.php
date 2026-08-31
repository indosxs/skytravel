@props(['color', 'title', 'value'])

<div
    class="bg-slate-900/60 border border-slate-800 rounded-2xl p-6 flex flex-col hover:border-{{ $color }}-500/40 transition-colors shadow-sm">
    <p class="text-slate-400 text-sm font-medium uppercase tracking-wider mb-2">{{ $title }}</p>
    <p class="text-3xl font-bold text-white">{{ $value }}</p>
</div>