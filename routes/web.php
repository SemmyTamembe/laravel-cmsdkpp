<?php

use App\Http\Middleware\AppendPortalSharedData;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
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
