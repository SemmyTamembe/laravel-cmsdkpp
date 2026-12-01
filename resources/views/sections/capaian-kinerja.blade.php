@php
    $lppd = $lppd ?? config('portal.lppd_2025');
    $budget = $lppd['budget'];
    $rupiah = fn (int $amount): string => 'Rp ' . number_format($amount, 0, ',', '.');
@endphp

<section aria-labelledby="kinerja-title" class="bg-sand py-14 sm:py-18">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl">
            <p class="text-xs font-bold uppercase tracking-[0.18em] text-ochre">Transparansi dan akuntabilitas · LPPD 2025</p>
            <h1 id="kinerja-title" data-animate="word-reveal" class="mt-3 text-3xl font-extrabold tracking-tight text-forest-emerald sm:text-4xl">Capaian kinerja</h1>
            <p class="mt-4 text-base leading-7 text-charcoal/70">
                Target dan realisasi indikator kinerja DKPP Kota Jayapura Tahun 2025. Angka Perjanjian Kinerja 2026 tidak dicantumkan karena tidak termasuk dalam dataset LPPD yang dirujuk pada halaman ini.
            </p>
        </div>

        <div class="mt-8 overflow-x-auto border border-forest-emerald/10 bg-white">
            <table class="w-full min-w-[52rem] border-collapse text-left text-sm">
                <thead class="bg-forest-emerald text-white">
                    <tr>
                        <th scope="col" class="px-4 py-3 font-bold">Indikator</th>
                        <th scope="col" class="px-4 py-3 font-bold">Target 2025</th>
                        <th scope="col" class="px-4 py-3 font-bold">Realisasi 2025</th>
                        <th scope="col" class="px-4 py-3 font-bold">Capaian</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-forest-emerald/10 text-charcoal/75">
                    @foreach ($lppd['performance'] as $indicator)
                        <tr>
                            <th scope="row" class="px-4 py-3 font-semibold text-charcoal">{{ $indicator['indicator'] }}</th>
                            <td class="px-4 py-3 tabular-nums">{{ $indicator['target'] }}</td>
                            <td class="px-4 py-3 tabular-nums">{{ $indicator['realization'] }}</td>
                            <td class="px-4 py-3 font-bold tabular-nums text-forest-emerald">{{ $indicator['achievement'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <p class="mt-3 text-xs leading-5 text-charcoal/55">Sumber: {{ $lppd['source'] }}.</p>

        <section aria-labelledby="budget-title" class="mt-12">
            <div class="max-w-3xl">
                <p class="text-xs font-bold uppercase tracking-[0.16em] text-ochre">Transparansi anggaran</p>
                <h2 id="budget-title" data-animate="word-reveal" class="mt-2 text-2xl font-extrabold text-forest-emerald">Pelaksanaan anggaran 2025</h2>
            </div>

            <div data-animate="card-group" class="mt-5 grid gap-4 sm:grid-cols-3">
                <article data-animate="card" class="border border-forest-emerald/10 bg-white p-5">
                    <p class="text-xs font-bold uppercase tracking-wider text-charcoal/55">Total pagu</p>
                    <p class="mt-2 text-xl font-extrabold tabular-nums text-forest-emerald">{{ $rupiah($budget['total_pagu']) }}</p>
                </article>
                <article data-animate="card" class="border border-forest-emerald/10 bg-white p-5">
                    <p class="text-xs font-bold uppercase tracking-wider text-charcoal/55">Realisasi dilaporkan</p>
                    <p class="mt-2 text-xl font-extrabold tabular-nums text-forest-emerald">{{ $rupiah($budget['total_realization']) }}</p>
                </article>
                <article data-animate="card" class="border border-forest-emerald/10 bg-white p-5">
                    <p class="text-xs font-bold uppercase tracking-wider text-charcoal/55">Persentase realisasi</p>
                    <p class="mt-2 text-xl font-extrabold tabular-nums text-forest-emerald">{{ $budget['total_percentage'] }}</p>
                </article>
            </div>

            <div class="mt-5 overflow-x-auto border border-forest-emerald/10 bg-white">
                <table class="w-full min-w-[42rem] border-collapse text-left text-sm">
                    <thead class="bg-forest-emerald text-white">
                        <tr>
                            <th scope="col" class="px-4 py-3 font-bold">Urusan</th>
                            <th scope="col" class="px-4 py-3 font-bold">Pagu</th>
                            <th scope="col" class="px-4 py-3 font-bold">Realisasi</th>
                            <th scope="col" class="px-4 py-3 font-bold">Persentase</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-forest-emerald/10 text-charcoal/75">
                        @foreach ($budget['components'] as $component)
                            <tr>
                                <th scope="row" class="px-4 py-3 font-semibold text-charcoal">{{ $component['name'] }}</th>
                                <td class="px-4 py-3 tabular-nums">{{ $rupiah($component['pagu']) }}</td>
                                <td class="px-4 py-3 tabular-nums">{{ $rupiah($component['realization']) }}</td>
                                <td class="px-4 py-3 tabular-nums">{{ $component['percentage'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <p role="note" class="mt-4 border-l-4 border-ochre bg-white p-4 text-sm leading-6 text-charcoal/75">
                Verifikasi rekonsiliasi diperlukan: jumlah realisasi dua urusan adalah {{ $rupiah($budget['component_realization_sum']) }}, atau lebih besar {{ $rupiah($budget['realization_difference']) }} daripada total realisasi yang dilaporkan, {{ $rupiah($budget['total_realization']) }}.
            </p>
        </section>
    </div>
</section>
