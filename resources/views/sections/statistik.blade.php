@php
    $dataProduksi = $dataProduksiTerverifikasi ?? [];
    $lppd = $lppd ?? config('portal.lppd_2025');
@endphp

<section aria-labelledby="statistik-title" class="bg-sand py-16 sm:py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col justify-between gap-5 lg:flex-row lg:items-end">
            <div class="max-w-3xl">
                <p class="text-xs font-bold uppercase tracking-[0.18em] text-ochre">Data sektoral · LPPD 2025</p>
                <h1 id="statistik-title" data-animate="word-reveal" class="mt-3 text-3xl font-extrabold tracking-tight text-forest-emerald sm:text-4xl">Statistik komoditas</h1>
                <p class="mt-4 text-base leading-7 text-charcoal/70">
                    Produksi komoditas hortikultura unggulan Kota Jayapura dan capaian indikator berdasarkan LPPD Tahun 2025.
                </p>
            </div>
            <p class="max-w-sm border-l-2 border-ochre pl-4 text-xs leading-5 text-charcoal/60">
                Sumber: {{ $lppd['source'] }}. Angka produksi hortikultura merupakan agregat tingkat kota.
            </p>
        </div>

        <div data-animate="card-group" class="mt-8 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
            @foreach (array_slice($lppd['home_statistics'], 0, 4) as $stat)
                <x-stat-card :label="$stat['label']" :value="$stat['value']" :detail="$stat['detail']" />
            @endforeach
        </div>

        <script type="application/json" id="dkpp-production-data">@json($dataProduksi)</script>
        <script type="application/json" id="dkpp-featured-commodities">@json($lppd['featured_commodities'])</script>

        <div data-animate="card-group" class="mt-9 grid gap-5 lg:grid-cols-2">
            <article data-animate="card" class="border border-forest-emerald/10 bg-white p-5 shadow-sm sm:p-6">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.14em] text-ochre">Sebaran wilayah</p>
                        <h2 data-animate="word-reveal" class="mt-2 text-lg font-bold text-forest-emerald">Produksi per distrik</h2>
                    </div>
                    <span class="rounded-sm bg-sand px-2.5 py-1 text-[0.65rem] font-bold uppercase tracking-wider text-charcoal/55">Donat</span>
                </div>
                <div class="relative mt-5 min-h-64">
                    <canvas data-production-doughnut role="img" aria-label="Grafik donat produksi komoditas per distrik"></canvas>
                    <x-state-message
                        type="loading"
                        title="Memuat data distrik"
                        message="Data produksi per distrik sedang disiapkan."
                        data-chart-status="district"
                        class="absolute inset-0 flex flex-col items-center justify-center bg-white/95 px-8 text-center"
                    />
                </div>
            </article>

            <article data-animate="card" class="border border-forest-emerald/10 bg-white p-5 shadow-sm sm:p-6">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.14em] text-ochre">Produksi hortikultura</p>
                        <h2 data-animate="word-reveal" class="mt-2 text-lg font-bold text-forest-emerald">Komoditas unggulan 2025</h2>
                    </div>
                    <span class="rounded-sm bg-sand px-2.5 py-1 text-[0.65rem] font-bold uppercase tracking-wider text-charcoal/55">Kuintal</span>
                </div>
                <div class="relative mt-5 min-h-80">
                    <canvas data-production-bar role="img" aria-label="Grafik batang produksi hortikultura unggulan tahun 2025 dalam kuintal"></canvas>
                    <x-state-message
                        type="loading"
                        title="Memuat data komoditas"
                        message="Data produksi sedang disiapkan."
                        data-chart-status="commodity"
                        class="absolute inset-0 flex flex-col items-center justify-center bg-white/95 px-8 text-center"
                    />
                </div>
            </article>
        </div>

        <div class="mt-14">
            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.16em] text-ochre">Rincian LPPD 2025</p>
                    <h2 data-animate="word-reveal" class="mt-2 text-2xl font-extrabold text-forest-emerald">Produksi hortikultura unggulan</h2>
                </div>
                <label for="commodityTableSearch" class="w-full sm:max-w-sm">
                    <span class="mb-2 block text-xs font-bold text-charcoal/70">Cari komoditas</span>
                    <input
                        id="commodityTableSearch"
                        type="search"
                        autocomplete="off"
                        placeholder="Contoh: kangkung"
                        data-production-search
                        class="min-h-11 w-full rounded-sm border border-forest-emerald/20 bg-white px-3 text-sm text-charcoal placeholder:text-charcoal/40 focus:border-ochre focus:outline-none focus:ring-2 focus:ring-ochre/25"
                    >
                </label>
            </div>

            <div class="mt-5 overflow-x-auto border border-forest-emerald/10 bg-white">
                <table data-production-table class="w-full min-w-[32rem] border-collapse text-left text-sm">
                    <thead class="bg-forest-emerald text-white">
                        <tr>
                            <th scope="col" class="px-4 py-3 font-bold">No.</th>
                            <th scope="col" class="px-4 py-3 font-bold">Komoditas</th>
                            <th scope="col" class="px-4 py-3 font-bold">Produksi 2025</th>
                            <th scope="col" class="px-4 py-3 font-bold">Sumber</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-forest-emerald/10 text-charcoal/75">
                        @foreach ($lppd['featured_commodities'] as $commodity)
                            <tr data-production-row>
                                <td class="px-4 py-3 tabular-nums">{{ $loop->iteration }}</td>
                                <th scope="row" class="px-4 py-3 font-semibold text-charcoal">{{ $commodity['name'] }}</th>
                                <td class="px-4 py-3 tabular-nums">{{ $commodity['display'] }}</td>
                                <td class="px-4 py-3">{{ $lppd['source'] }}</td>
                            </tr>
                        @endforeach
                        <tr data-production-empty hidden>
                            <td colspan="4" class="px-4 py-8 text-center leading-6 text-charcoal/60">
                                <x-state-message
                                    type="empty"
                                    title="Komoditas tidak ditemukan"
                                    message="Tidak ada data yang sesuai dengan pencarian."
                                    class="mx-auto max-w-xl text-left"
                                />
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <p class="mt-3 text-xs leading-5 text-charcoal/55">Rincian produksi tingkat distrik tidak tercantum pada angka agregat LPPD 2025.</p>
        </div>
    </div>
</section>

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js" defer></script>
@endpush
