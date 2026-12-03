@extends('layouts.app')

@section('title', 'Kontak | DKPP Kota Jayapura')

@section('content')
<x-breadcrumb :items="[['label' => 'Kontak']]" />
<section class="bg-sand py-14 sm:py-18">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl">
            <p class="text-xs font-bold uppercase tracking-[0.18em] text-ochre">Hubungi kami</p>
            <h1 data-animate="word-reveal" class="mt-3 text-3xl font-extrabold tracking-tight text-forest-emerald sm:text-4xl">Kontak DKPP</h1>
            <p class="mt-4 text-base leading-7 text-charcoal/70">
                Informasi kantor dan kanal layanan Dinas Ketahanan Pangan dan Pertanian Kota Jayapura.
            </p>
        </div>

        <div class="mt-9 grid gap-6 lg:grid-cols-2">
            <div data-animate="card-group" class="space-y-4">
                <article data-animate="card" class="border-l-2 border-ochre bg-white p-6">
                    <h2 data-animate="word-reveal" class="font-bold text-forest-emerald">Alamat kantor</h2>
                    <p class="mt-3 text-sm leading-6 text-charcoal/65">
                        Dinas Ketahanan Pangan dan Pertanian Kota Jayapura<br>
                        Kota Jayapura, Papua, Indonesia
                    </p>
                    <p class="mt-3 text-xs leading-5 text-charcoal/55">Alamat jalan dan kontak kantor resmi belum terverifikasi di proyek ini.</p>
                </article>

                <article data-animate="card" class="border-l-2 border-forest-emerald bg-white p-6">
                    <h2 data-animate="word-reveal" class="font-bold text-forest-emerald">Jam operasional</h2>
                    <p class="mt-3 text-sm text-charcoal/70">Zona waktu layanan: WIT (Asia/Jayapura, UTC+9).</p>
                    <p class="mt-2 text-xs leading-5 text-charcoal/55">Jam buka resmi perlu dikonfirmasi melalui kanal Pemerintah Kota Jayapura.</p>
                </article>
                <!--
                    <article class="border-l-2 border-ochre bg-white p-6">
                        <h2 class="font-bold text-forest-emerald">Pengaduan masyarakat</h2>
                        <p class="mt-2 text-sm leading-6 text-charcoal/65">Sampaikan pengaduan melalui kanal nasional SP4N-LAPOR!.</p>
                        <a href="https://www.lapor.go.id/" target="_blank" rel="noopener noreferrer" class="mt-4 inline-flex min-h-10 items-center text-sm font-bold text-forest-emerald underline decoration-ochre underline-offset-4">
                            Buka SP4N-LAPOR!
                            <span class="sr-only">(membuka tab baru)</span>
                        </a>
                    </article>
-->
            </div>

            <div data-animate="card" class="overflow-hidden border border-forest-emerald/10 bg-white">
                <div class="border-b border-forest-emerald/10 p-5">
                    <h2 data-animate="word-reveal" class="font-bold text-forest-emerald">Peta lokasi kantor</h2>
                    <p class="mt-2 text-xs leading-5 text-charcoal/55">Pencarian peta menggunakan nama instansi; mohon konfirmasi alamat sebelum berkunjung.</p>
                </div>
                <iframe
                    title="Pencarian peta Dinas Ketahanan Pangan dan Pertanian Kota Jayapura"
                    src="https://www.google.com/maps?q=Dinas+Ketahanan+Pangan+dan+Pertanian+Kota+Jayapura&output=embed"
                    class="h-80 w-full border-0"
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </div>
    </div>
</section>
@endsection