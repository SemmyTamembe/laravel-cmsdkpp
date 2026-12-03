@props(['label', 'value', 'detail'])

<article data-animate="card" class="border-l-2 border-ochre bg-white p-5 shadow-sm">
    <p class="text-xs font-bold uppercase tracking-[0.12em] text-charcoal/55">{{ $label }}</p>
    <p class="mt-3 font-editorial text-3xl tabular-nums text-forest-emerald">{{ $value }}</p>
    <p class="mt-2 text-xs leading-5 text-charcoal/60">{{ $detail }}</p>
</article>
