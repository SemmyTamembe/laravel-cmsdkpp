@php
    $profilAktif = request()->routeIs('profil.*');
    $bidangAktif = request()->routeIs('bidang.show');
    $dataAktif = request()->routeIs('data-kinerja.*', 'data-sektoral.*');
    $layananAktif = request()->routeIs('layanan.*');
    $publikasiAktif = request()->routeIs('publikasi.*');
    $unitAktif = $bidangAktif ? request()->route('slug') : null;
@endphp

<header class="relative z-30 border-b border-forest-emerald/10 bg-sand">
    <div class="bg-forest-emerald text-white">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-2 text-xs sm:px-6 lg:px-8">
            <p class="hidden sm:block">Portal Resmi Pemerintah Kota Jayapura</p>
            <p class="sm:hidden">Pemkot Jayapura</p>
            <p class="flex shrink-0 items-center gap-2" aria-live="polite">
                <span aria-hidden="true" class="h-1.5 w-1.5 rounded-full bg-ochre"></span>
                <span id="dkpp-wit-clock">WIT · Asia/Jayapura</span>
            </p>
        </div>
    </div>

    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex min-h-24 items-center justify-between gap-4 py-4">
            <a href="{{ route('home') }}" class="flex min-w-0 items-center gap-3" aria-label="DKPP Kota Jayapura, Beranda">
                <img
                    src="{{ asset('images/logo-kota-jayapura.png') }}"
                    alt="Lambang resmi Kota Jayapura"
                    class="h-16 w-16 shrink-0 object-contain"
                    width="64"
                    height="64"
                >
                <span class="min-w-0">
                    <span class="font-editorial block text-[0.65rem] font-bold italic tracking-[0.08em] text-ochre">Prasetya Adi Karya</span>
                    <span class="mt-1 block max-w-xs text-sm font-extrabold leading-tight text-forest-emerald sm:max-w-md sm:text-base">
                        Dinas Ketahanan Pangan dan Pertanian
                    </span>
                    <span class="mt-1 block text-xs font-medium text-charcoal/65">Kota Jayapura</span>
                </span>
            </a>

            <button
                id="dkpp-menu-toggle"
                type="button"
                class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-md border border-forest-emerald/20 text-forest-emerald hover:bg-forest-emerald/5 focus:outline-none focus:ring-2 focus:ring-ochre lg:hidden"
                aria-controls="dkpp-primary-nav"
                aria-expanded="false"
                aria-label="Buka navigasi"
            >
                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-width="1.8" d="M4 7h16M4 12h16M4 17h16" />
                </svg>
            </button>
        </div>

        <nav id="dkpp-primary-nav" aria-label="Navigasi utama" class="hidden border-t border-forest-emerald/10 pb-4 lg:block lg:border-0 lg:pb-0">
            <ul class="flex flex-col gap-1 py-3 lg:flex-row lg:items-center lg:justify-between lg:gap-0 lg:py-0">
                <li>
                    <a @class(['nav-link', 'nav-link-active' => request()->routeIs('home')]) href="{{ route('home') }}" @if (request()->routeIs('home')) aria-current="page" @endif>Beranda</a>
                </li>
                <li>
                    <div class="nav-dropdown">
                        <button id="profil-menu-toggle" type="button" data-dropdown-toggle="profil" aria-controls="profil-menu" aria-expanded="false" @class(['nav-link nav-dropdown-toggle', 'nav-link-active' => $profilAktif])>Profil Dinas</button>
                        <ul id="profil-menu" class="nav-dropdown-menu hidden" hidden>
                            <li><a class="dropdown-link" href="{{ route('profil.index') }}">Ringkasan profil</a></li>
                            <li><a @class(['dropdown-link', 'dropdown-link-active' => request()->routeIs('profil.sejarah')]) href="{{ route('profil.sejarah') }}" @if (request()->routeIs('profil.sejarah')) aria-current="page" @endif>Sejarah &amp; kelembagaan</a></li>
                            <li><a @class(['dropdown-link', 'dropdown-link-active' => request()->routeIs('profil.visi-misi')]) href="{{ route('profil.visi-misi') }}" @if (request()->routeIs('profil.visi-misi')) aria-current="page" @endif>Visi, misi &amp; tujuan</a></li>
                            <li><a @class(['dropdown-link', 'dropdown-link-active' => request()->routeIs('profil.struktur-organisasi')]) href="{{ route('profil.struktur-organisasi') }}" @if (request()->routeIs('profil.struktur-organisasi')) aria-current="page" @endif>Struktur organisasi</a></li>
                        </ul>
                    </div>
                </li>
                <li>
                    <div class="nav-dropdown">
                        <button id="bidang-menu-toggle" type="button" data-dropdown-toggle="bidang" aria-controls="bidang-menu" aria-expanded="false" @class(['nav-link nav-dropdown-toggle', 'nav-link-active' => $bidangAktif])>Bidang &amp; UPTD</button>
                        <ul id="bidang-menu" class="nav-dropdown-menu hidden" hidden>
                            <li><a class="dropdown-link" href="{{ route('bidang.index') }}">Semua bidang &amp; UPTD</a></li>
                            <li><a @class(['dropdown-link', 'dropdown-link-active' => $unitAktif === 'sekretariat']) href="{{ route('bidang.show', ['slug' => 'sekretariat']) }}" @if ($unitAktif === 'sekretariat') aria-current="page" @endif>Sekretariat</a></li>
                            <li><a @class(['dropdown-link', 'dropdown-link-active' => $unitAktif === 'ketersediaan-distribusi-pangan']) href="{{ route('bidang.show', ['slug' => 'ketersediaan-distribusi-pangan']) }}" @if ($unitAktif === 'ketersediaan-distribusi-pangan') aria-current="page" @endif>Bidang Ketersediaan dan Distribusi Pangan</a></li>
                            <li><a @class(['dropdown-link', 'dropdown-link-active' => $unitAktif === 'konsumsi-keamanan-pangan']) href="{{ route('bidang.show', ['slug' => 'konsumsi-keamanan-pangan']) }}" @if ($unitAktif === 'konsumsi-keamanan-pangan') aria-current="page" @endif>Bidang Konsumsi dan Keamanan Pangan</a></li>
                            <li><a @class(['dropdown-link', 'dropdown-link-active' => $unitAktif === 'tanaman-pangan-hortikultura-perkebunan']) href="{{ route('bidang.show', ['slug' => 'tanaman-pangan-hortikultura-perkebunan']) }}" @if ($unitAktif === 'tanaman-pangan-hortikultura-perkebunan') aria-current="page" @endif>Bidang Tanaman Pangan, Hortikultura dan Perkebunan</a></li>
                            <li><a @class(['dropdown-link', 'dropdown-link-active' => $unitAktif === 'peternakan']) href="{{ route('bidang.show', ['slug' => 'peternakan']) }}" @if ($unitAktif === 'peternakan') aria-current="page" @endif>Bidang Peternakan</a></li>
                            <li><a @class(['dropdown-link', 'dropdown-link-active' => $unitAktif === 'prasarana-sarana-penyuluhan']) href="{{ route('bidang.show', ['slug' => 'prasarana-sarana-penyuluhan']) }}" @if ($unitAktif === 'prasarana-sarana-penyuluhan') aria-current="page" @endif>Bidang Prasarana, Sarana dan Penyuluhan</a></li>
                            <li><a @class(['dropdown-link', 'dropdown-link-active' => $unitAktif === 'uptd']) href="{{ route('bidang.show', ['slug' => 'uptd']) }}" @if ($unitAktif === 'uptd') aria-current="page" @endif>Unit Pelaksana Teknis Dinas</a></li>
                            <li><a @class(['dropdown-link', 'dropdown-link-active' => $unitAktif === 'uptd-balai-perbenihan']) href="{{ route('bidang.show', ['slug' => 'uptd-balai-perbenihan']) }}" @if ($unitAktif === 'uptd-balai-perbenihan') aria-current="page" @endif>UPTD Balai Perbenihan</a></li>
                            <li><a @class(['dropdown-link', 'dropdown-link-active' => $unitAktif === 'uptd-rumah-potong-hewan']) href="{{ route('bidang.show', ['slug' => 'uptd-rumah-potong-hewan']) }}" @if ($unitAktif === 'uptd-rumah-potong-hewan') aria-current="page" @endif>UPTD Rumah Potong Hewan (RPH)</a></li>
                        </ul>
                    </div>
                </li>
                <li>
                    <div class="nav-dropdown">
                        <button id="data-menu-toggle" type="button" data-dropdown-toggle="data" aria-controls="data-menu" aria-expanded="false" @class(['nav-link nav-dropdown-toggle', 'nav-link-active' => $dataAktif])>Data &amp; Kinerja</button>
                        <ul id="data-menu" class="nav-dropdown-menu hidden" hidden>
                            <li><a class="dropdown-link" href="{{ route('data-kinerja.index') }}">Semua data &amp; kinerja</a></li>
                            <li><a @class(['dropdown-link', 'dropdown-link-active' => request()->routeIs('data-kinerja.statistik-komoditas')]) href="{{ route('data-kinerja.statistik-komoditas') }}" @if (request()->routeIs('data-kinerja.statistik-komoditas')) aria-current="page" @endif>Statistik komoditas</a></li>
                            <li><a @class(['dropdown-link', 'dropdown-link-active' => request()->routeIs('data-kinerja.capaian-kinerja')]) href="{{ route('data-kinerja.capaian-kinerja') }}" @if (request()->routeIs('data-kinerja.capaian-kinerja')) aria-current="page" @endif>Capaian kinerja</a></li>
                            <li><a @class(['dropdown-link', 'dropdown-link-active' => request()->routeIs('data-sektoral.peta-sebaran')]) href="{{ route('data-sektoral.peta-sebaran') }}" @if (request()->routeIs('data-sektoral.peta-sebaran')) aria-current="page" @endif>Peta sebaran produksi</a></li>
                        </ul>
                    </div>
                </li>
                <li>
                    <div class="nav-dropdown">
                        <button id="layanan-menu-toggle" type="button" data-dropdown-toggle="layanan" aria-controls="layanan-menu" aria-expanded="false" @class(['nav-link nav-dropdown-toggle', 'nav-link-active' => $layananAktif])>Layanan Publik</button>
                        <ul id="layanan-menu" class="nav-dropdown-menu hidden" hidden>
                            <li><a class="dropdown-link" href="{{ route('layanan.index') }}">Semua layanan</a></li>
                            <li><a @class(['dropdown-link', 'dropdown-link-active' => request()->routeIs('layanan.standar')]) href="{{ route('layanan.standar') }}" @if (request()->routeIs('layanan.standar')) aria-current="page" @endif>Standar pelayanan</a></li>
                            <li><a @class(['dropdown-link', 'dropdown-link-active' => request()->routeIs('layanan.pengajuan')]) href="{{ route('layanan.pengajuan') }}" @if (request()->routeIs('layanan.pengajuan')) aria-current="page" @endif>Pengajuan daring</a></li>
                        </ul>
                    </div>
                </li>
                <li>
                    <div class="nav-dropdown">
                        <button id="publikasi-menu-toggle" type="button" data-dropdown-toggle="publikasi" aria-controls="publikasi-menu" aria-expanded="false" @class(['nav-link nav-dropdown-toggle', 'nav-link-active' => $publikasiAktif])>Publikasi &amp; PPID</button>
                        <ul id="publikasi-menu" class="nav-dropdown-menu hidden" hidden>
                            <li><a class="dropdown-link" href="{{ route('publikasi.index') }}">Semua publikasi &amp; PPID</a></li>
                            <li><a @class(['dropdown-link', 'dropdown-link-active' => request()->routeIs('publikasi.dokumen')]) href="{{ route('publikasi.dokumen') }}" @if (request()->routeIs('publikasi.dokumen')) aria-current="page" @endif>Dokumen PPID</a></li>
                            <li><a @class(['dropdown-link', 'dropdown-link-active' => request()->routeIs('publikasi.berita.*')]) href="{{ route('publikasi.berita.index') }}" @if (request()->routeIs('publikasi.berita.*')) aria-current="page" @endif>Warta kegiatan</a></li>
                        </ul>
                    </div>
                </li>
                <li>
                    <a @class(['nav-link', 'nav-link-active' => request()->routeIs('kontak')]) href="{{ route('kontak') }}" @if (request()->routeIs('kontak')) aria-current="page" @endif>Kontak</a>
                </li>
            </ul>
        </nav>
    </div>
</header>
