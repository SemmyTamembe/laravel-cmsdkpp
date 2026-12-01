<footer id="kontak" class="bg-forest-emerald text-white">
    <div class="mx-auto grid max-w-7xl gap-10 px-4 py-12 sm:px-6 md:grid-cols-2 lg:grid-cols-4 lg:px-8">
        <div class="lg:col-span-2">
            <p class="text-xs font-bold uppercase tracking-[0.18em] text-ochre">Pemerintah Kota Jayapura</p>
            <h2 class="mt-3 max-w-lg text-xl font-extrabold leading-snug">
                Dinas Ketahanan Pangan dan Pertanian
            </h2>
            <p class="mt-4 max-w-md text-sm leading-6 text-white/75">
                Melayani masyarakat dan mendukung ketahanan pangan serta pembangunan pertanian di Kota Jayapura.
            </p>
        </div>

        <div>
            <h2 class="text-sm font-bold uppercase tracking-wider">Kantor</h2>
            <address class="mt-4 text-sm not-italic leading-6 text-white/75">
                Dinas Ketahanan Pangan dan Pertanian Kota Jayapura<br>
                Kota Jayapura, Papua, Indonesia
            </address>
            <p class="mt-3 text-xs leading-5 text-white/55">
                Informasi alamat lengkap dan kontak kantor mengikuti kanal resmi Pemerintah Kota Jayapura.
            </p>
        </div>

        <div>
            <h2 class="text-sm font-bold uppercase tracking-wider">Layanan informasi</h2>
            <ul class="mt-4 space-y-3 text-sm">
                <!--
                <li>
                    <a class="footer-link" href="https://e-ppid.jayapurakota.go.id/" target="_blank" rel="noopener noreferrer">
                        E-PPID Kota Jayapura
                        <span class="sr-only">(membuka tab baru)</span>
                    </a>
                </li>
                <li>
                    <a class="footer-link" href="https://www.lapor.go.id/" target="_blank" rel="noopener noreferrer">
                        SP4N-LAPOR!
                        <span class="sr-only">(membuka tab baru)</span>
                    </a>
                </li>
-->
                <li><a class="footer-link" href="{{ route('kontak') }}">Kontak DKPP</a></li>
            </ul>
        </div>
    </div>

    <div class="border-t border-white/15">
        <div class="mx-auto flex max-w-7xl flex-col gap-2 px-4 py-5 text-xs text-white/60 sm:px-6 md:flex-row md:items-center md:justify-between lg:px-8">
            <p>&copy; {{ date('Y') }} Pemerintah Kota Jayapura. Hak cipta dilindungi.</p>
            <p>Prasetya Adi Karya</p>
        </div>
    </div>
</footer>