@props(['status'])

@php
    $color = match ($status) {
        'paid', 'completed' => 'emerald',
        'cancelled' => 'red',
        'pending' => 'amber',
        'boarded' => 'indigo',
        default => 'slate',
    };
@endphp

<span
    class="px-2.5 py-1 bg-{{ $color }}-500/20 text-{{ $color }}-400 rounded text-xs font-medium border border-{{ $color }}-500/20 uppercase">
    {{ $status }}
</span>