@props(['unit', 'nested' => false])

@php
    $unitHead = $unit->positions->firstWhere('is_unit_head', true);
    $unitMembers = $unitHead
        ? $unit->positions->where('parent_id', $unitHead->id)
        : collect();
    $unitTypeLabel = match ($unit->type) {
        'secretariat' => 'Sekretariat',
        'field' => 'Bidang',
        'functional' => 'Kelompok jabatan fungsional',
        'uptd' => 'Unit Pelaksana Teknis',
        default => 'Unit organisasi',
    };
@endphp

<article
    data-organization-unit="{{ $unit->slug }}"
    data-animate="card"
    @class([
        'min-w-0 border p-4 sm:p-5',
        'border-forest-emerald/20 bg-white' => ! $nested,
        'border-ochre/30 bg-sand' => $nested,
    ])
>
    <header>
        <p class="text-[0.65rem] font-bold uppercase tracking-[0.14em] text-ochre">{{ $unitTypeLabel }}</p>
        <h2 class="mt-2 text-base font-extrabold leading-6 text-forest-emerald">{{ $unit->name }}</h2>
        <p class="mt-2 text-xs leading-5 text-charcoal/65">{{ $unit->summary }}</p>
    </header>

    @if ($unitHead)
        <div class="mt-4">
            <x-organization-position
                :position="$unitHead"
                :emphasized="true"
                :size="$unit->type === 'uptd' ? 'small' : 'medium'"
            />
        </div>

        @if ($unitMembers->isNotEmpty())
            <div class="mt-4 border-t border-forest-emerald/10 pt-4">
                <h3 class="text-xs font-bold uppercase tracking-[0.1em] text-charcoal/65">Pejabat di bawah koordinasi</h3>
                <div data-animate="card-group" class="mt-3 grid gap-3">
                    @foreach ($unitMembers as $position)
                        <x-organization-position :position="$position" />
                    @endforeach
                </div>
            </div>
        @endif
    @endif

    @if ($unit->children->isNotEmpty())
        <div class="mt-4 border-t border-forest-emerald/10 pt-4">
            <h3 class="text-xs font-bold uppercase tracking-[0.1em] text-charcoal/65">Unit di bawah koordinasi</h3>
            <div data-animate="card-group" class="mt-3 grid gap-3">
                @foreach ($unit->children as $child)
                    <x-organization-unit :unit="$child" nested />
                @endforeach
            </div>
        </div>
    @endif

    @if ($unit->slug !== 'kelompok-jabatan-fungsional')
        <a
            href="{{ route('bidang.show', ['slug' => $unit->slug]) }}"
            class="mt-4 inline-flex min-h-10 items-center text-xs font-bold text-forest-emerald underline decoration-ochre underline-offset-4 focus:outline-none focus:ring-2 focus:ring-ochre"
        >
            Lihat profil unit
        </a>
    @endif
</article>
