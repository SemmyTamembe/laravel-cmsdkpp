<?php

use App\Http\Middleware\AppendPortalSharedData;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LayananPublikController;
use App\Http\Controllers\PetaSebaranController;
use App\Http\Controllers\PortalPageController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::redirect('/profil', '/profil/sejarah')->name('profil.index');
Route::prefix('profil')->name('profil.')->group(function () {
    Route::get('/sejarah', [PortalPageController::class, 'profileHistory'])->name('sejarah');
    Route::get('/visi-misi', [PortalPageController::class, 'visionMission'])->name('visi-misi');
    Route::get('/struktur-organisasi', [PortalPageController::class, 'organizationStructure'])->name('struktur-organisasi');
});

// tolong tambahkan 4 view untuk tiap halaman yang ada di route api ini. nanti previx api di hapus sj kalau sda ada halamannya.
Route::prefix('api')
    ->middleware(AppendPortalSharedData::class)
    ->group(function (): void {

        // ini data untuk di halaman beranda 
        Route::get('/', function () {
            // Dokumen
            $data['documents'] = \App\Models\Document::query()
                ->with('media')
                ->where('published_at', '<=', now())
                ->limit(4)
                ->get()
                ->map(function ($document) {
                    $documentData = $document->toArray();
                    $media = $document->getFirstMedia('document-files');

                    $documentData['original_url'] = $media?->getUrl() ?? '';

                    return $documentData;
                })
                ->toArray();

            // Berita Terbaru
            $data['posts'] = \App\Models\Post::query()
                ->with('media')
                ->where('published_at', '<=', now())
                ->orderByDesc('published_at')
                ->limit(4)
                ->get()
                ->map(function ($document) {
                    $documentData = $document->toArray();
                    $media = $document->getFirstMedia('document-files');

                    $documentData['original_url'] = $media?->getUrl() ?? '';

                    return $documentData;
                })
                ->toArray();

            return $data;
        });

        // ini data halaman yang bisa di edit (visi, misi, sejarah, struktur organisasi, dll)
        Route::get('/page/{slug}', function (string $slug) {
            $data['page'] = \App\Models\Page::with('pageCategory')
                ->where('slug', $slug)
                ->orderByDesc('published_at')
                ->firstOrFail()
                ->toArray();

            return $data;
        });

        // ini data halaman berita
        Route::get('/post/{slug}', function (string $slug) {

            $data['post'] = \App\Models\Post::with('postCategory')
                ->where('slug', $slug)
                ->orderByDesc('published_at')
                ->firstOrFail()
                ->toArray();
            
            return $data;
        });

        // ini data halaman daftar berita berdasarkan kategori
        Route::get('/posts/category/{slug}', function (string $slug) {

            $data['posts'] = \App\Models\Post::with('postCategory')
                ->where('published_at', '<=', now())
                ->whereHas('postCategory', fn ($query) => $query->where('slug', $slug))
                ->orderByDesc('published_at')
                ->paginate(10)
                ->withQueryString()
                ->toArray();

            return $data;
        });
    });
Route::redirect('/bidang', '/bidang/sekretariat')->name('bidang.index');
Route::get('/bidang/{slug}', [PortalPageController::class, 'unit'])
    ->where('slug', implode('|', PortalPageController::unitRouteSlugs()))
    ->name('bidang.show');

Route::redirect('/data-kinerja', '/data-kinerja/statistik-komoditas')->name('data-kinerja.index');
Route::prefix('data-kinerja')->name('data-kinerja.')->group(function () {
    Route::get('/statistik-komoditas', [PortalPageController::class, 'statistics'])->name('statistik-komoditas');
    Route::get('/capaian-kinerja', [PortalPageController::class, 'performance'])->name('capaian-kinerja');
});
Route::get('/data-sektoral/peta-sebaran', PetaSebaranController::class)->name('data-sektoral.peta-sebaran');

Route::get('/layanan-publik', [PortalPageController::class, 'serviceIndex'])->name('layanan.index');
Route::prefix('layanan-publik')->name('layanan.')->group(function () {
    Route::view('/standar-pelayanan', 'pages.layanan-publik.standar')->name('standar');
    Route::get('/pengajuan-daring', [PortalPageController::class, 'serviceRequest'])->name('pengajuan');
    Route::post('/pengajuan-daring', [LayananPublikController::class, 'store'])
        ->middleware('throttle:10,1')
        ->name('store');
    Route::post('/lacak-tiket', [LayananPublikController::class, 'track'])
        ->middleware('throttle:30,1')
        ->name('track');
});

Route::redirect('/publikasi-ppid', '/publikasi-ppid/dokumen')->name('publikasi.index');
Route::prefix('publikasi-ppid')->name('publikasi.')->group(function () {
    Route::get('/dokumen', [PortalPageController::class, 'documents'])->name('dokumen');
    Route::get('/berita', [PortalPageController::class, 'newsIndex'])->name('berita.index');
    Route::get('/berita/{slug}', [PortalPageController::class, 'newsDetail'])
        ->where('slug', '[A-Za-z0-9-]+')
        ->name('berita.show');
});

Route::view('/kontak', 'pages.kontak')->name('kontak');
