@props(['route', 'activeRoute' => null])

@php
    $isActive = request()->routeIs($activeRoute ?? $route . '.*' ?? $route);
    $classes = $isActive
        ? 'flex items-center px-4 py-3 bg-slate-800 text-white rounded-xl transition font-medium shadow-inner'
        : 'flex items-center px-4 py-3 text-slate-300 hover:bg-slate-800 hover:text-white rounded-xl transition';
@endphp

<a href="{{ route($route) }}" class="{{ $classes }} relative group overflow-hidden"
    :class="collapsed ? 'justify-center px-2' : 'px-4'">
    {{ $slot }}
</a>