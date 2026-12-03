<section
    id="beranda"
    aria-labelledby="hero-title"
    class="relative overflow-hidden bg-cover bg-center bg-no-repeat text-white"
    style="background-image: url('{{ asset('images/hero-background.jfif') }}')"
>
    <div aria-hidden="true" class="absolute inset-0 bg-gradient-to-r from-[#0F3D2E]/90 via-[#0F3D2E]/85 to-[#0F3D2E]/75"></div>
    <div class="relative z-10 mx-auto grid max-w-7xl items-center gap-12 px-4 py-16 sm:px-6 sm:py-20 lg:grid-cols-[1.15fr_0.85fr] lg:px-8 lg:py-24">
        <div class="max-w-3xl">
            <p class="mb-6 flex items-center gap-3 text-xs font-bold uppercase tracking-[0.2em] text-white/70">
                <span class="h-px w-10 bg-ochre" aria-hidden="true"></span>
                Pangan · Pertanian · Jayapura
            </p>
            <h1 id="hero-title" data-animate="word-reveal" class="max-w-3xl text-4xl font-extrabold leading-[1.12] tracking-tight sm:text-5xl lg:text-6xl">
                Menjaga pangan, menumbuhkan masa depan.
            </h1>
            <p class="mt-6 max-w-2xl text-base leading-7 text-white/75 sm:text-lg sm:leading-8">
                Portal Dinas Ketahanan Pangan dan Pertanian Kota Jayapura—ruang informasi untuk mengenal layanan, program, dan data pangan serta pertanian daerah.
            </p>
            <div class="mt-9 flex flex-wrap gap-3">
                <x-button :href="route('profil.sejarah')">
                    Mengenal DKPP
                </x-button>
                <x-button :href="route('data-kinerja.statistik-komoditas')" variant="secondary">
                    Lihat data dan kinerja
                </x-button>
            </div>
        </div>

        <div aria-hidden="true" class="relative mx-auto flex aspect-square w-full max-w-md items-center justify-center">
            <div class="absolute inset-5 rounded-full border border-white/15"></div>
            <div class="absolute inset-12 rounded-full border border-white/15"></div>
            <div class="absolute inset-[4.5rem] rounded-full border border-dashed border-ochre/80"></div>
            <div class="relative flex h-48 w-48 items-center justify-center rounded-full bg-sand text-center text-forest-emerald shadow-2xl sm:h-56 sm:w-56">
                <div>
                    <span class="font-editorial block text-5xl leading-none">DKPP</span>
                    <span class="mt-3 block text-[0.65rem] font-bold uppercase tracking-[0.18em]">Kota Jayapura</span>
                </div>
            </div>
            <span class="absolute left-[12%] top-[25%] h-3 w-3 rounded-full bg-ochre"></span>
            <span class="absolute bottom-[18%] right-[14%] h-2.5 w-2.5 rounded-full bg-white/70"></span>
            <span class="absolute right-[10%] top-[20%] h-1.5 w-1.5 rounded-full bg-ochre/80"></span>
            <p class="absolute bottom-1 left-0 right-0 text-center text-xs uppercase tracking-[0.16em] text-white/80">
                Prasetya Adi Karya
            </p>
        </div>
    </div>
</section>
