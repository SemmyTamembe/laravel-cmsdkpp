<?php

use App\Models\LayananPublikTicket;
use App\Models\OrganizationPosition;
use App\Models\OrganizationUnit;
use App\Models\Post;
use App\Models\PostCategory;
use Database\Seeders\OrganizationSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function createPost(array $attributes = []): Post
{
    $category = PostCategory::query()->firstOrCreate(
        ['slug' => 'berita-dinas'],
        ['name' => 'Berita Dinas'],
    );

    return Post::query()->forceCreate([
        'post_category_id' => $category->id,
        'title' => 'Judul berita uji',
        'slug' => 'judul-berita-uji',
        'content' => '<p>Isi berita uji.</p>',
        'published_at' => today(),
        ...$attributes,
    ]);
}

test('homepage renders the complete portal sections', function () {
    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Menjaga pangan, menumbuhkan masa depan.')
        ->assertSee('Abisai Rollo')
        ->assertSee('Capaian utama DKPP')
        ->assertSee('372,6 ton')
        ->assertSee('112.084 kuintal')
        ->assertSee('Di bawah target')
        ->assertSee('Gerakan Pasar Murah untuk Pengendalian Inflasi')
        ->assertSee(route('profil.sejarah'), false)
        ->assertDontSee('chart.umd.min.js', false);
});

test('homepage shows an empty state when no news is published', function () {
    createPost(['slug' => 'belum-terbit', 'title' => 'Berita masa depan', 'published_at' => today()->addDay()]);

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Belum ada berita yang diterbitkan.')
        ->assertDontSee('Berita masa depan');
});

test('homepage lists the three latest published news, newest first', function () {
    createPost(['slug' => 'berita-1', 'title' => 'Berita tertua', 'published_at' => today()->subDays(3)]);
    createPost(['slug' => 'berita-2', 'title' => 'Berita kedua', 'published_at' => today()->subDays(2)]);
    createPost(['slug' => 'berita-3', 'title' => 'Berita ketiga', 'published_at' => today()->subDay()]);
    createPost(['slug' => 'berita-4', 'title' => 'Berita paling baru', 'published_at' => today()]);

    $this->get(route('home'))
        ->assertOk()
        ->assertSeeInOrder(['Warta terbaru', 'Berita paling baru', 'Berita ketiga', 'Berita kedua'])
        ->assertSee(route('post.show', ['slug' => 'berita-4']), false)
        ->assertDontSee('Berita tertua')
        ->assertDontSee('Belum ada berita yang diterbitkan.');
});

test('published news has a public detail page and drafts stay hidden', function () {
    createPost(['slug' => 'berita-terbit', 'title' => 'Berita yang terbit', 'content' => '<p>Isi lengkap.</p><script>alert(1)</script>']);
    createPost(['slug' => 'berita-draf', 'title' => 'Berita draf', 'published_at' => null]);

    $this->get(route('post.show', ['slug' => 'berita-terbit']))
        ->assertOk()
        ->assertSee('Berita yang terbit')
        ->assertSee('Isi lengkap.')
        ->assertDontSee('<script>alert(1)</script>', false);

    $this->get(route('post.show', ['slug' => 'berita-draf']))->assertNotFound();
    $this->get(route('post.show', ['slug' => 'tidak-ada']))->assertNotFound();

    // Alamat lama berita CMS dialihkan permanen; draf tidak dialihkan.
    $this->get(route('publikasi.berita.show', ['slug' => 'berita-terbit']))
        ->assertRedirect(route('post.show', ['slug' => 'berita-terbit']))
        ->assertStatus(301);
    $this->get(route('publikasi.berita.show', ['slug' => 'berita-draf']))->assertNotFound();
});

test('multi-page navigation routes render their own views and breadcrumbs', function () {
    $this->seed(OrganizationSeeder::class);

    $pages = [
        ['route' => 'profil.sejarah', 'title' => 'Profil dan kelembagaan'],
        ['route' => 'profil.visi-misi', 'title' => 'Visi, misi, dan tujuan strategis'],
        ['route' => 'profil.struktur-organisasi', 'title' => 'Struktur organisasi'],
        ['route' => 'bidang.show', 'parameters' => ['slug' => 'sekretariat'], 'title' => 'Sekretariat'],
        ['route' => 'data-kinerja.statistik-komoditas', 'title' => 'Statistik komoditas'],
        ['route' => 'data-kinerja.capaian-kinerja', 'title' => 'Capaian kinerja'],
        ['route' => 'layanan.standar', 'title' => 'Standar pelayanan publik'],
        ['route' => 'layanan.pengajuan', 'title' => 'Pengajuan layanan daring'],
        ['route' => 'publikasi.dokumen', 'title' => 'Dokumen PPID'],
        ['route' => 'publikasi.berita.index', 'title' => 'Warta kegiatan'],
        ['route' => 'publikasi.berita.show', 'parameters' => ['slug' => 'gerakan-pasar-murah-2025'], 'title' => 'Gerakan Pasar Murah untuk Pengendalian Inflasi'],
        ['route' => 'kontak', 'title' => 'Kontak DKPP'],
    ];

    foreach ($pages as $page) {
        $response = $this->get(route($page['route'], $page['parameters'] ?? []));
        $response->assertOk()->assertSee($page['title']);
    }
});

test('organization chart displays the complete supplied hierarchy and service charter', function () {
    $this->seed(OrganizationSeeder::class);

    $response = $this->get(route('profil.struktur-organisasi'))
        ->assertOk()
        ->assertSee('GERARDUS IKANUBUN, S.Pi., M.Si.')
        ->assertSee('19751130 200212 1 006')
        ->assertSee('SALOMINA Y. FINGKREUW, S.Sos.')
        ->assertSee('ELNI JULAN BONAY, SP.')
        ->assertSee('Bidang Ketersediaan dan Distribusi Pangan')
        ->assertSee('11 Penyuluh Pertanian Lapangan')
        ->assertSee('MIKAEL FERDINAN GIAY, SP., MM.')
        ->assertSee('MARIA ELISABET DAAT, ST.')
        ->assertSee('MARSELINA ARON, S.Pt.')
        ->assertSee('HERMAN PATTIKAWA, SP., M.Si.')
        ->assertSee('SEFNAT M. SESERAY, SP.')
        ->assertSee('MARGRICE KRISTINA, S.Pt.')
        ->assertSee('organization-unit-filter', false)
        ->assertSee('Maklumat Pelayanan')
        ->assertSee("Hen Tecahi Yo Onomi T'mar Ni Hanased", false);

    expect(substr_count($response->getContent(), 'data-organization-unit='))
        ->toBe(10);
    expect(OrganizationUnit::query()->count())->toBe(11);
    expect(OrganizationPosition::query()->count())->toBe(28);
});

test('organization officials use local gender-specific avatar fallbacks with accessible labels', function () {
    $this->seed(OrganizationSeeder::class);

    $response = $this->get(route('profil.struktur-organisasi'))
        ->assertOk()
        ->assertSee('images/pejabat/dummy-male.svg', false)
        ->assertSee('images/pejabat/dummy-female.svg', false)
        ->assertSee('alt="Foto Plt. Kepala Dinas - GERARDUS IKANUBUN, S.Pi., M.Si."', false)
        ->assertSee('alt="Foto Sekretaris Dinas - SALOMINA Y. FINGKREUW, S.Sos."', false)
        ->assertSee('onerror="this.onerror=null;this.hidden=true;this.nextElementSibling.hidden=false"', false)
        ->assertSee('h-24 w-20', false)
        ->assertSee('h-20 w-16', false)
        ->assertSee('h-14 w-12', false);

    expect(OrganizationPosition::query()->whereNotNull('name')->whereNotNull('avatar_gender')->count())->toBe(27)
        ->and(OrganizationPosition::query()->where('avatar_gender', 'male')->count())->toBe(15)
        ->and(OrganizationPosition::query()->where('avatar_gender', 'female')->count())->toBe(12);

    OrganizationPosition::query()
        ->where('slug', 'kepala-dinas')
        ->update(['foto' => 'images/pejabat/gerardus-ikanubun.jpg']);

    $this->seed(OrganizationSeeder::class);

    $this->get(route('profil.struktur-organisasi'))
        ->assertOk()
        ->assertSee('images/pejabat/gerardus-ikanubun.jpg', false);

    $this->assertDatabaseHas('organization_positions', [
        'slug' => 'kepala-dinas',
        'foto' => 'images/pejabat/gerardus-ikanubun.jpg',
    ]);

    $this->get(route('bidang.show', ['slug' => 'sekretariat']))
        ->assertOk()
        ->assertSee('h-24 w-20', false)
        ->assertSee('alt="Foto Sekretaris Dinas - SALOMINA Y. FINGKREUW, S.Sos."', false)
        ->assertSee('alt="Foto Kepala Subbagian Umum dan Kepegawaian - HERLIEN YULIANTI SIBI, SP."', false);
});

test('organization unit pages show their leaders, direct reports, and legacy links redirect', function () {
    $this->seed(OrganizationSeeder::class);

    $units = [
        ['slug' => 'sekretariat', 'leader' => 'SALOMINA Y. FINGKREUW, S.Sos.', 'report' => 'HERLIEN YULIANTI SIBI, SP.'],
        ['slug' => 'ketersediaan-distribusi-pangan', 'leader' => 'ELNI JULAN BONAY, SP.', 'report' => 'ELNA KAPISA, SP., M.Sc.'],
        ['slug' => 'konsumsi-keamanan-pangan', 'leader' => 'MIKAEL FERDINAN GIAY, SP., MM.', 'report' => 'MUSA NAUW, SP.'],
        ['slug' => 'tanaman-pangan-hortikultura-perkebunan', 'leader' => 'MARIA ELISABET DAAT, ST.', 'report' => 'JOHN LOUIS MNUMBEFOR, S.Hut.'],
        ['slug' => 'peternakan', 'leader' => 'MARSELINA ARON, S.Pt.', 'report' => 'BUDI SULISTIJONO, S.Pt.'],
        ['slug' => 'prasarana-sarana-penyuluhan', 'leader' => 'HERMAN PATTIKAWA, SP., M.Si.', 'report' => 'EDUARD GIAY, SP.'],
        ['slug' => 'uptd-balai-perbenihan', 'leader' => 'SEFNAT M. SESERAY, SP.', 'report' => ''],
        ['slug' => 'uptd-rumah-potong-hewan', 'leader' => 'MARGRICE KRISTINA, S.Pt.', 'report' => ''],
    ];

    foreach ($units as $unit) {
        $response = $this->get(route('bidang.show', ['slug' => $unit['slug']]))
            ->assertOk()
            ->assertSee($unit['leader'])
            ->assertSee('Tugas pokok dan fungsi');

        if ($unit['report'] !== '') {
            $response->assertSee($unit['report']);
        }
    }

    $this->get(route('bidang.show', ['slug' => 'uptd']))
        ->assertOk()
        ->assertSee('UPTD Balai Perbenihan')
        ->assertSee('UPTD Rumah Potong Hewan (RPH)');

    $this->get(route('bidang.show', ['slug' => 'ketahanan-pangan']))
        ->assertRedirect(route('bidang.show', ['slug' => 'ketersediaan-distribusi-pangan']));

    $this->get(route('bidang.show', ['slug' => 'ketersediaan-kerawanan-pangan']))
        ->assertRedirect(route('bidang.show', ['slug' => 'ketersediaan-distribusi-pangan']));

    $this->get(route('bidang.show', ['slug' => 'uptd-balai-pembenihan']))
        ->assertRedirect(route('bidang.show', ['slug' => 'uptd-balai-perbenihan']));

    $this->get(route('bidang.show', ['slug' => 'tanaman-pangan-hortikultura']))
        ->assertRedirect(route('bidang.show', ['slug' => 'tanaman-pangan-hortikultura-perkebunan']));
});

test('chart library and production search are only loaded on the statistics page', function () {
    $this->get(route('data-kinerja.statistik-komoditas'))
        ->assertOk()
        ->assertSee('chart.umd.min.js', false)
        ->assertSee('id="commodityTableSearch"', false)
        ->assertSee('Kangkung')
        ->assertSee('29.540 kuintal')
        ->assertSee('data-state="loading"', false);

    $this->get(route('data-kinerja.capaian-kinerja'))
        ->assertOk()
        ->assertSee('5.317.337 ekor')
        ->assertSee('Rp 506.500')
        ->assertDontSee('chart.umd.min.js', false)
        ->assertDontSee('data-production-search', false);
});

test('interactive production map renders static district data and its navigation link', function () {
    $this->get(route('data-sektoral.peta-sebaran'))
        ->assertOk()
        ->assertSee('Peta sebaran produksi Kota Jayapura')
        ->assertSee('Muara Tami')
        ->assertSee('Jayapura Utara')
        ->assertSee('29.540 Kuintal')
        ->assertSee('5.317.337 Ekor')
        ->assertSee('id="production-map"', false)
        ->assertSee('data-map-filter="tanaman-pangan"', false)
        ->assertSee('leaflet@1.9.4/dist/leaflet.css', false)
        ->assertSee(route('data-sektoral.peta-sebaran'), false)
        ->assertSee('aria-current="page"', false)
        ->assertDontSee('chart.umd.min.js', false);
});

test('official LPPD profile, strategic plan, budget and programs are rendered from portal data', function () {
    $this->get(route('profil.sejarah'))
        ->assertOk()
        ->assertSee('Gerardus Ikanubun, S.Pi., M.Si.')
        ->assertSee('19751130 200212 1 006')
        ->assertSee('81 ASN')
        ->assertSee('66,67%');

    $this->get(route('profil.visi-misi'))
        ->assertOk()
        ->assertSee('Mewujudkan Pertanian Kota Jayapura yang Tangguh, Mandiri dan Sejahtera')
        ->assertSee('Meningkatkan ketahanan pangan')
        ->assertSee('Meningkatkan perekonomian yang bertumpu pada sektor ketahanan pangan dan pertanian');

    $this->get(route('publikasi.dokumen'))
        ->assertOk()
        ->assertSee('Rp 14.784.554.832')
        ->assertSee('Rp 14.181.258.357')
        ->assertSee('Rp 506.500');

    $this->get(route('publikasi.berita.index'))
        ->assertOk()
        ->assertSee('Pekarangan Pangan Lestari')
        ->assertSee('Gerakan Pasar Murah');

    $this->get(route('publikasi.berita.show', ['slug' => 'bantuan-sarana-bibit-2025']))
        ->assertOk()
        ->assertSee('Kelompok Tani Maju Bersama')
        ->assertSee('1.080 kg bibit padi');

    $this->get(route('publikasi.berita.show', ['slug' => 'pengawasan-keamanan-pangan-medik-veteriner-2025']))
        ->assertOk()
        ->assertSee('berstandar ASUH');
});

test('active route is exposed accessibly in the multi-page navigation', function () {
    $this->get(route('data-kinerja.statistik-komoditas'))
        ->assertOk()
        ->assertSee('id="data-menu-toggle"', false)
        ->assertSee('aria-expanded="false"', false)
        ->assertSee('id="data-menu"', false)
        ->assertSee('aria-current="page"', false)
        ->assertSee('class="nav-link nav-dropdown-toggle nav-link-active"', false)
        ->assertSee(route('data-kinerja.capaian-kinerja'), false);

    $this->seed(OrganizationSeeder::class);

    $response = $this->get(route('bidang.show', ['slug' => 'sekretariat']))
        ->assertOk()
        ->assertSee('id="bidang-menu-toggle"', false)
        ->assertSee('class="nav-link nav-dropdown-toggle nav-link-active"', false);

    foreach (['profil', 'bidang', 'data', 'layanan', 'publikasi'] as $dropdown) {
        $response
            ->assertSee("data-dropdown-toggle=\"{$dropdown}\" aria-controls=\"{$dropdown}-menu\" aria-expanded=\"false\"", false)
            ->assertSee("id=\"{$dropdown}-menu\" class=\"nav-dropdown-menu hidden\" hidden", false);
    }

    $response->assertDontSee('<details class="nav-dropdown"', false);
});

test('valid service requests receive a generated ticket number', function () {
    $this->post(route('layanan.store'), [
        'nama' => 'Warga Jayapura',
        'email' => 'warga@example.test',
        'telepon' => '081234567890',
        'jenis_layanan' => 'informasi-pangan',
        'uraian' => 'Permohonan informasi ketersediaan pangan.',
        'persetujuan' => '1',
    ])
        ->assertRedirect(route('layanan.pengajuan'))
        ->assertSessionHas('ticket_number');

    $ticket = LayananPublikTicket::query()->firstOrFail();

    $this->assertMatchesRegularExpression(
        '/^DKPP-\d{6}-[0-9A-HJKMNP-TV-Z]{26}$/',
        $ticket->ticket_number,
    );
    $this->assertDatabaseHas('layanan_publik_tickets', [
        'ticket_number' => $ticket->ticket_number,
        'status' => LayananPublikTicket::STATUS_RECEIVED,
    ]);
});

test('service requests require valid fields and consent', function () {
    $this->post(route('layanan.store'), [
        'email' => 'not-an-email',
        'jenis_layanan' => 'not-a-service',
    ])
        ->assertSessionHasErrors([
            'nama',
            'email',
            'telepon',
            'jenis_layanan',
            'uraian',
            'persetujuan',
        ]);

    $this->assertDatabaseCount('layanan_publik_tickets', 0);
});

test('ticket tracking returns status without disclosing applicant details', function () {
    $ticket = LayananPublikTicket::query()->create([
        'ticket_number' => 'DKPP-261201-01JXYZABCDEFGHJKMNPQRSTVW',
        'nama' => 'Warga Jayapura',
        'email' => 'private@example.test',
        'telepon' => '081234567890',
        'jenis_layanan' => 'informasi-pangan',
        'uraian' => 'Permohonan informasi.',
        'status' => LayananPublikTicket::STATUS_IN_PROGRESS,
    ]);

    $this->postJson(route('layanan.track'), [
        'ticket_number' => $ticket->ticket_number,
    ])
        ->assertOk()
        ->assertJsonPath('ticket_number', $ticket->ticket_number)
        ->assertJsonPath('status_label', 'Sedang diproses')
        ->assertJsonMissingPath('email')
        ->assertJsonMissingPath('telepon')
        ->assertJsonMissingPath('uraian');
});

test('tracking unknown ticket numbers returns not found', function () {
    $this->postJson(route('layanan.track'), [
        'ticket_number' => 'DKPP-261201-01JXYZABCDEFGHJKMNPQRSTVW',
    ])
        ->assertNotFound()
        ->assertJsonPath('message', 'Nomor tiket tidak ditemukan.');
});

test('application timezone is set for Jayapura', function () {
    expect(config('app.timezone'))->toBe('Asia/Jayapura');
});
