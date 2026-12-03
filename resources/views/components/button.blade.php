@props(['href' => null, 'variant' => 'primary', 'type' => 'button'])

@php
    $variantClasses = match ($variant) {
        'primary' => 'bg-ochre text-white hover:bg-ochre/90 focus:ring-forest-emerald focus:ring-offset-2',
        'secondary' => 'border border-white/35 text-white hover:bg-white/10 focus:ring-white',
        'outline' => 'border border-forest-emerald text-forest-emerald hover:bg-forest-emerald/5 focus:ring-ochre',
        default => throw new InvalidArgumentException("Unknown button variant [{$variant}]."),
    };
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->class(['inline-flex min-h-12 items-center justify-center rounded-sm px-5 py-3 text-sm font-bold transition focus:outline-none focus:ring-2', $variantClasses]) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->class(['inline-flex min-h-12 items-center justify-center rounded-sm px-5 py-3 text-sm font-bold transition focus:outline-none focus:ring-2', $variantClasses]) }}>
        {{ $slot }}
    </button>
@endif
