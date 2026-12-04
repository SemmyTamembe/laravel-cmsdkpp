<?php

use App\Models\Document;
use App\Models\DocumentCategory;
use App\Models\Page;
use App\Models\PageCategory;
use App\Models\Post;
use App\Models\PostCategory;
use App\Settings\GeneralSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

// Konten yang dikelola admin (Filament) harus tampil di halaman publik.

function adminPage(array $attributes = []): Page
{
    $category = PageCategory::query()->firstOrCreate(['slug' => 'profile'], ['name' => 'Profile']);

    return Page::query()->create([
        'page_category_id' => $category->id,
        'title' => 'Tugas & Fungsi',
        'slug' => 'tugas-fungsi',
        'content' => '<p>Isi tugas dan fungsi.</p>',
        'published_at' => today(),
        ...$attributes,
    ]);
}

function adminDocument(array $attributes = []): Document
{
    $category = DocumentCategory::query()->firstOrCreate(['slug' => 'laporan'], ['name' => 'Laporan']);

    return Document::query()->create([
        'document_category_id' => $category->id,
        'title' => 'LAKIP DKPP Tahun 2025',
        'year' => '2025',
        'published_at' => today(),
        ...$attributes,
    ]);
}

function adminPost(string $category, array $attributes = []): Post
{
    $postCategory = PostCategory::query()->firstOrCreate(['slug' => str($category)->slug()->toString()], ['name' => $category]);

    return Post::query()->create([
        'post_category_id' => $postCategory->id,
        'title' => 'Berita uji',
        'slug' => 'berita-uji',
        'content' => '<p>Isi berita.</p>',
        'published_at' => today(),
        ...$attributes,
    ]);
}

test('published admin pages appear in the profile menu and have their own page', function () {
    adminPage();
    adminPage(['title' => 'Halaman draf', 'slug' => 'halaman-draf', 'published_at' => null]);

    $this->get(route('home'))
        ->assertOk()
        ->assertSee(route('page.show', ['slug' => 'tugas-fungsi']), false)
        ->assertSee('Tugas &amp; Fungsi', false)
        ->assertDontSee('Halaman draf');

    $this->get(route('page.show', ['slug' => 'tugas-fungsi']))
        ->assertOk()
        ->assertSee('Isi tugas dan fungsi.');

    $this->get(route('page.show', ['slug' => 'halaman-draf']))->assertNotFound();
    $this->get(route('page.show', ['slug' => 'tidak-ada']))->assertNotFound();

    // Alamat lama /profil/{slug} dialihkan permanen ke /page/{slug}.
    $this->get(route('profil.halaman', ['slug' => 'tugas-fungsi']))
        ->assertRedirect(route('page.show', ['slug' => 'tugas-fungsi']))
        ->assertStatus(301);
});

test('the admin visi-misi page replaces the built-in profile content', function () {
    $this->get(route('profil.visi-misi'))->assertOk()->assertSee('Visi, misi, dan tujuan strategis');

    adminPage(['title' => 'Visi Misi', 'slug' => 'visi-misi', 'content' => '<h2>Visi</h2><p>Visi dari admin.</p>']);

    $this->get(route('profil.visi-misi'))
        ->assertOk()
        ->assertSee('Visi dari admin.')
        ->assertDontSee('Visi, misi, dan tujuan strategis');

    // Menu Profil tetap memuat satu tautan Visi Misi (bawaan), bukan tambahan dari daftar halaman admin.
    $menu = $this->get(route('home'))->assertOk()->getContent();
    expect(substr_count($menu, 'href="'.route('profil.visi-misi').'"'))->toBe(1);
});

test('the PPID page lists published admin documents with a download link', function () {
    Storage::fake('public');

    adminDocument()
        ->addMediaFromString('%PDF-1.4 uji')
        ->usingFileName('lakip-2025.pdf')
        ->toMediaCollection('document-files');
    adminDocument(['title' => 'Renstra draf', 'published_at' => null]);

    $this->get(route('publikasi.dokumen'))
        ->assertOk()
        ->assertSee('LAKIP DKPP Tahun 2025')
        ->assertSee('Laporan')
        ->assertSee('lakip-2025.pdf')
        ->assertSee('Unduh PDF')
        ->assertDontSee('Renstra draf');
});

test('the PPID page shows an empty state without published documents', function () {
    $this->get(route('publikasi.dokumen'))
        ->assertOk()
        ->assertSee('Belum ada dokumen yang diterbitkan.');
});

test('the news index lists published posts and filters by category', function () {
    adminPost('Berita Dinas', ['title' => 'Kabar dinas', 'slug' => 'kabar-dinas']);
    adminPost('Program Pangan', ['title' => 'Kabar program', 'slug' => 'kabar-program']);
    adminPost('Berita Dinas', ['title' => 'Kabar draf', 'slug' => 'kabar-draf', 'published_at' => null]);

    $this->get(route('publikasi.berita.index'))
        ->assertOk()
        ->assertSee('Kabar dinas')
        ->assertSee('Kabar program')
        ->assertDontSee('Kabar draf')
        ->assertSee('Program unggulan LPPD 2025');

    $this->get(route('posts.category', ['slug' => 'program-pangan']))
        ->assertOk()
        ->assertSee('Kabar program')
        ->assertDontSee('Kabar dinas')
        ->assertDontSee('Program unggulan LPPD 2025');

    // Kategori berita muncul di menu Publikasi & PPID.
    $this->get(route('home'))->assertSee(route('posts.category', ['slug' => 'program-pangan']), false);

    // Filter lama ?kategori= dialihkan, kategori tak dikenal 404.
    $this->get(route('publikasi.berita.index', ['kategori' => 'program-pangan']))
        ->assertRedirect(route('posts.category', ['slug' => 'program-pangan']))
        ->assertStatus(301);
    $this->get(route('posts.category', ['slug' => 'tidak-ada']))->assertNotFound();
});

test('news listings paginate ten posts per page', function () {
    foreach (range(1, 12) as $number) {
        adminPost('Berita Dinas', [
            'title' => sprintf('Berita nomor %02d', $number),
            'slug' => "berita-nomor-{$number}",
            'published_at' => today()->subDays(12 - $number),
        ]);
    }

    $this->get(route('publikasi.berita.index'))
        ->assertOk()
        ->assertSee('Berita nomor 12')
        ->assertSee('Berita nomor 03')
        ->assertDontSee('Berita nomor 02')
        ->assertSee('page=2', false);

    $this->get(route('publikasi.berita.index', ['page' => 2]))
        ->assertOk()
        ->assertSee('Berita nomor 02')
        ->assertSee('Berita nomor 01')
        ->assertDontSee('Berita nomor 12');

    $this->get(route('posts.category', ['slug' => 'berita-dinas', 'page' => 2]))
        ->assertOk()
        ->assertSee('Berita nomor 01');
});

test('the homepage lists the latest published documents with download links', function () {
    Storage::fake('public');

    adminDocument(['title' => 'Dokumen lama', 'published_at' => today()->subDays(10)]);
    adminDocument(['title' => 'Dokumen baru', 'published_at' => today()])
        ->addMediaFromString('%PDF-1.4 uji')
        ->usingFileName('dokumen-baru.pdf')
        ->toMediaCollection('document-files');
    adminDocument(['title' => 'Dokumen draf', 'published_at' => null]);

    $this->get(route('home'))
        ->assertOk()
        ->assertSeeInOrder(['Dokumen terbaru', 'Dokumen baru', 'Dokumen lama'])
        ->assertSee('dokumen-baru.pdf')
        ->assertDontSee('Dokumen draf');
});

test('the JSON api routes are replaced by html pages', function () {
    $this->get('/api')->assertNotFound();
    $this->get('/api/post/apa-saja')->assertNotFound();
});

test('footer and contact page show the contact details from admin settings', function () {
    $settings = app(GeneralSetting::class);
    $settings->address = 'Jl. Uji Coba No. 1, Abepura';
    $settings->phone = '967533123';
    $settings->email = 'kontak@contoh.test';
    $settings->day_of_week = 'Senin - Jumat';
    $settings->open_at = '08:00';
    $settings->close_at = '16:00';
    $settings->links = [['label' => 'Situs Pemkot', 'url' => 'https://jayapurakota.go.id']];
    $settings->save();

    $this->get(route('kontak'))
        ->assertOk()
        ->assertSee('Jl. Uji Coba No. 1, Abepura')
        ->assertSee('+62 967533123')
        ->assertSee('tel:+62967533123', false)
        ->assertSee('mailto:kontak@contoh.test', false)
        ->assertSee('Senin - Jumat, 08.00–16.00 WIT')
        ->assertSee('Situs Pemkot');
});
