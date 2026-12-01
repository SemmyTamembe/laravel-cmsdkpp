@props(['type' => 'empty', 'title' => null, 'message'])

@php
    $state = match ($type) {
        'empty' => ['role' => 'status', 'classes' => 'border-forest-emerald/15 bg-white text-charcoal/70'],
        'loading' => ['role' => 'status', 'classes' => 'border-forest-emerald/15 bg-white text-charcoal/70'],
        'error', 'offline' => ['role' => 'alert', 'classes' => 'border-red-700/25 bg-red-50 text-red-900'],
        'success' => ['role' => 'status', 'classes' => 'border-forest-emerald/20 bg-forest-emerald/5 text-forest-emerald'],
        default => throw new InvalidArgumentException("Unknown state message type [{$type}]."),
    };
@endphp

<div
    {{ $attributes->class(['border-l-2 p-4 text-sm leading-6', $state['classes']]) }}
    role="{{ $state['role'] }}"
    aria-live="{{ $state['role'] === 'alert' ? 'assertive' : 'polite' }}"
    aria-atomic="true"
    aria-busy="{{ $type === 'loading' ? 'true' : 'false' }}"
    data-state="{{ $type }}"
>
    @if ($title)
        <p data-state-title class="font-bold">{{ $title }}</p>
    @endif
    <p data-state-message @if ($title) class="mt-1" @endif>{{ $message }}</p>
</div>
