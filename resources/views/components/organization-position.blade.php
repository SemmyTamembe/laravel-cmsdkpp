@props(['position', 'emphasized' => false, 'size' => 'small'])

<article data-animate="card" @class([
    'min-w-0 border p-4',
    'border-forest-emerald bg-forest-emerald text-white' => $emphasized,
    'border-forest-emerald/15 bg-white text-charcoal' => ! $emphasized,
])>
    <p @class([
        'text-[0.65rem] font-bold uppercase tracking-[0.12em]',
        'text-white/70' => $emphasized,
        'text-ochre' => ! $emphasized,
    ])>{{ $position->title }}</p>
    @if ($position->name)
        <div class="mt-3 flex min-w-0 items-center gap-3">
            <x-official-avatar :position="$position" :size="$size" />
            <div class="min-w-0">
                <h3 @class([
                    'text-sm font-bold leading-6',
                    'text-white' => $emphasized,
                    'text-forest-emerald' => ! $emphasized,
                ])>{{ $position->name }}</h3>
                @if ($position->nip)
                    <p @class([
                        'mt-1 break-words font-mono text-xs tabular-nums',
                        'text-white/75' => $emphasized,
                        'text-charcoal/60' => ! $emphasized,
                    ])>NIP. {{ $position->nip }}</p>
                @endif
            </div>
        </div>
    @else
        <p @class([
            'mt-2 text-sm font-semibold leading-6',
            'text-white' => $emphasized,
            'text-forest-emerald' => ! $emphasized,
        ])>Kelompok jabatan tanpa pejabat tunggal.</p>
    @endif
</article>
