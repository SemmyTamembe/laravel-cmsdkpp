@php
    $budget = $budget ?? config('portal.lppd_2025.budget');
    $rupiah = fn (int $amount): string => 'Rp ' . number_format($amount, 0, ',', '.');
    $eppidUrl = 'https://e-ppid.jayapurakota.go.id/';
@endphp

<section aria-labelledby="publikasi-title" class="bg-sand py-16 sm:py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col justify-between gap-5 lg:flex-row lg:items-end">
            <div class="max-w-3xl">
                <p class="text-xs font-bold uppercase tracking-[0.18em] text-ochre">Keterbukaan informasi</p>
                <h1 id="publikasi-title" data-animate="word-reveal" class="mt-3 text-3xl font-extrabold tracking-tight text-forest-emerald sm:text-4xl">Publikasi dan PPID</h1>
                <p class="mt-4 text-base leading-7 text-charcoal/70">
                    Rujukan dokumen kinerja, dasar kelembagaan, dan transparansi anggaran DKPP Kota Jayapura.
                </p>
            </div>
            <a href="{{ $eppidUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex min-h-11 items-center justify-center border border-forest-emerald px-4 py-2 text-sm font-bold text-forest-emerald hover:bg-white focus:outline-none focus:ring-2 focus:ring-ochre">
                Kunjungi E-PPID Kota Jayapura
                <span class="sr-only">(membuka tab baru)</span>
            </a>
        </div>

        <div class="mt-8 overflow-x-auto border border-forest-emerald/10 bg-white">
            <table class="w-full min-w-[48rem] border-collapse text-left text-sm">
                <thead class="bg-forest-emerald text-white">
                    <tr>
                        <th scope="col" class="px-4 py-3 font-bold">Dokumen</th>
                        <th scope="col" class="px-4 py-3 font-bold">Kategori</th>
                        <th scope="col" class="px-4 py-3 font-bold">Tahun</th>
                        <th scope="col" class="px-4 py-3 font-bold">Akses</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-forest-emerald/10 text-charcoal/75">
                    @foreach ($documents as $document)
                        <tr>
                            <th scope="row" class="px-4 py-4 font-semibold text-charcoal">{{ $document['title'] }}</th>
                            <td class="px-4 py-4">{{ $document['category'] }}</td>
                            <td class="px-4 py-4 tabular-nums">{{ $document['year'] }}</td>
                            <td class="px-4 py-4">
                                <a href="{{ $eppidUrl }}" target="_blank" rel="noopener noreferrer" class="font-bold text-forest-emerald underline decoration-ochre underline-offset-4">
                                    Telusuri di E-PPID
                                    <span class="sr-only">(membuka tab baru)</span>
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <p class="mt-3 text-xs leading-5 text-charcoal/55">Salinan dokumen resmi diakses melalui portal E-PPID Kota Jayapura.</p>

        <section aria-labelledby="budget-title" class="mt-14 border-t border-forest-emerald/10 pt-10">
            <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-end">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.16em] text-ochre">Akuntabilitas anggaran</p>
                    <h2 id="budget-title" data-animate="word-reveal" class="mt-2 text-2xl font-extrabold text-forest-emerald">Ringkasan anggaran 2025</h2>
                </div>
                <a href="{{ route('data-kinerja.capaian-kinerja') }}" class="text-sm font-bold text-forest-emerald underline decoration-ochre underline-offset-4">Lihat capaian kinerja</a>
            </div>

            <div data-animate="card-group" class="mt-5 grid gap-4 sm:grid-cols-3">
                <article data-animate="card" class="border border-forest-emerald/10 bg-white p-5">
                    <p class="text-xs font-bold uppercase tracking-wider text-charcoal/55">Pagu</p>
                    <p class="mt-2 text-lg font-extrabold tabular-nums text-forest-emerald">{{ $rupiah($budget['total_pagu']) }}</p>
                </article>
                <article data-animate="card" class="border border-forest-emerald/10 bg-white p-5">
                    <p class="text-xs font-bold uppercase tracking-wider text-charcoal/55">Realisasi dilaporkan</p>
                    <p class="mt-2 text-lg font-extrabold tabular-nums text-forest-emerald">{{ $rupiah($budget['total_realization']) }}</p>
                </article>
                <article data-animate="card" class="border border-forest-emerald/10 bg-white p-5">
                    <p class="text-xs font-bold uppercase tracking-wider text-charcoal/55">Realisasi</p>
                    <p class="mt-2 text-lg font-extrabold tabular-nums text-forest-emerald">{{ $budget['total_percentage'] }}</p>
                </article>
            </div>

            <div data-animate="card-group" class="mt-5 grid gap-4 md:grid-cols-2">
                @foreach ($budget['components'] as $component)
                    <article data-animate="card" class="border border-forest-emerald/10 bg-white p-5">
                        <h3 class="font-bold text-forest-emerald">{{ $component['name'] }}</h3>
                        <dl class="mt-3 grid grid-cols-[auto_1fr] gap-x-4 gap-y-2 text-sm">
                            <dt class="text-charcoal/60">Pagu</dt>
                            <dd class="text-right font-medium tabular-nums text-charcoal">{{ $rupiah($component['pagu']) }}</dd>
                            <dt class="text-charcoal/60">Realisasi</dt>
                            <dd class="text-right font-medium tabular-nums text-charcoal">{{ $rupiah($component['realization']) }} ({{ $component['percentage'] }})</dd>
                        </dl>
                    </article>
                @endforeach
            </div>

            <p role="note" class="mt-4 border-l-4 border-ochre bg-white p-4 text-sm leading-6 text-charcoal/75">
                Catatan verifikasi: jumlah realisasi dua urusan adalah {{ $rupiah($budget['component_realization_sum']) }}, berbeda {{ $rupiah($budget['realization_difference']) }} dari total realisasi yang dilaporkan. Angka total dan rincian komponen ditampilkan sesuai sumber dan perlu rekonsiliasi.
            </p>
        </section>
    </div>
</section>
