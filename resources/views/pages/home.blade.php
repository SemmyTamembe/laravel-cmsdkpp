@extends('layouts.app')

@section('title', 'Beranda | DKPP Kota Jayapura')

@section('content')
    @include('sections.hero')

    <section aria-labelledby="ringkasan-title" class="bg-sand py-14 sm:py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-ochre">LPPD 2025</p>
                    <h2 id="ringkasan-title" data-animate="word-reveal" class="mt-3 text-2xl font-extrabold text-forest-emerald sm:text-3xl">Capaian utama DKPP</h2>
                </div>
                <a href="{{ route('data-kinerja.statistik-komoditas') }}" class="text-sm font-bold text-forest-emerald underline decoration-ochre underline-offset-4">Semua data dan kinerja</a>
            </div>

            <div data-animate="card-group" class="mt-7 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($homeStatistics as $stat)
                    <x-stat-card :label="$stat['label']" :value="$stat['value']" :detail="$stat['detail']" />
                @endforeach
            </div>
        </div>
    </section>

    <section aria-labelledby="akses-cepat-title" class="bg-white py-14 sm:py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <p class="text-xs font-bold uppercase tracking-[0.18em] text-ochre">Akses cepat</p>
            <h2 id="akses-cepat-title" data-animate="word-reveal" class="mt-3 text-2xl font-extrabold text-forest-emerald sm:text-3xl">Apa yang Anda perlukan?</h2>
            <div data-animate="card-group" class="mt-7 grid gap-4 md:grid-cols-3">
                <a data-animate="card" href="{{ route('layanan.pengajuan') }}" class="group border border-forest-emerald/10 bg-sand p-6 transition hover:border-ochre">
                    <span class="text-xs font-bold uppercase tracking-wider text-ochre">Layanan</span>
                    <span class="mt-3 block text-lg font-bold text-forest-emerald group-hover:text-ochre">Ajukan layanan daring</span>
                    <span class="mt-2 block text-sm leading-6 text-charcoal/65">Kirim permohonan dan pantau status dengan nomor tiket.</span>
                </a>
                <a data-animate="card" href="{{ route('publikasi.dokumen') }}" class="group border border-forest-emerald/10 bg-sand p-6 transition hover:border-ochre">
                    <span class="text-xs font-bold uppercase tracking-wider text-ochre">Informasi publik</span>
                    <span class="mt-3 block text-lg font-bold text-forest-emerald group-hover:text-ochre">Dokumen E-PPID</span>
                    <span class="mt-2 block text-sm leading-6 text-charcoal/65">Lihat daftar publikasi dan status ketersediaan dokumen.</span>
                </a>
                <a data-animate="card" href="{{ route('bidang.show', ['slug' => 'ketersediaan-distribusi-pangan']) }}" class="group border border-forest-emerald/10 bg-sand p-6 transition hover:border-ochre">
                    <span class="text-xs font-bold uppercase tracking-wider text-ochre">Organisasi</span>
                    <span class="mt-3 block text-lg font-bold text-forest-emerald group-hover:text-ochre">Bidang dan UPTD</span>
                    <span class="mt-2 block text-sm leading-6 text-charcoal/65">Kenali unit kerja dan ruang lingkup informasinya.</span>
                </a>
            </div>
        </div>
    </section>

    <section aria-labelledby="warta-terbaru-title" class="bg-sand py-14 sm:py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-ochre">Kabar lapangan</p>
                    <h2 id="warta-terbaru-title" data-animate="word-reveal" class="mt-3 text-2xl font-extrabold text-forest-emerald sm:text-3xl">Warta terbaru</h2>
                </div>
                <a href="{{ route('publikasi.berita.index') }}" class="text-sm font-bold text-forest-emerald underline decoration-ochre underline-offset-4">Semua warta</a>
            </div>
            <div data-animate="card-group" class="mt-7 grid gap-4 md:grid-cols-3">
                @foreach (array_slice($programs, 0, 3) as $program)
                    <article data-animate="card" class="flex flex-col border border-forest-emerald/10 bg-white p-5">
                        <p class="text-xs font-bold uppercase tracking-wider text-ochre">{{ $program['category'] }} · 2025</p>
                        <h3 class="mt-3 text-lg font-bold leading-6 text-forest-emerald">{{ $program['title'] }}</h3>
                        <p class="mt-3 flex-1 text-sm leading-6 text-charcoal/65">{{ $program['summary'] }}</p>
                        <a href="{{ route('publikasi.berita.show', ['slug' => $program['slug']]) }}" class="mt-5 inline-flex min-h-10 items-center text-sm font-bold text-forest-emerald underline decoration-ochre underline-offset-4">
                            Baca rincian program
                        </a>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endsection
