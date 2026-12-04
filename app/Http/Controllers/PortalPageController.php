<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\OrganizationUnit;
use App\Models\Page;
use App\Models\Post;
use App\Models\PostCategory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PortalPageController extends Controller
{
    /** Slug yang sudah punya halaman Profil sendiri; halaman admin lain tampil di /profil/{slug}. */
    public const BUILT_IN_PROFILE_SLUGS = ['sejarah', 'visi-misi', 'struktur-organisasi'];

    private const UNIT_SLUGS = [
        'sekretariat',
        'ketersediaan-distribusi-pangan',
        'konsumsi-keamanan-pangan',
        'tanaman-pangan-hortikultura-perkebunan',
        'peternakan',
        'prasarana-sarana-penyuluhan',
        'uptd',
        'uptd-balai-perbenihan',
        'uptd-rumah-potong-hewan',
    ];

    private const LEGACY_UNIT_SLUGS = [
        'ketahanan-pangan' => 'ketersediaan-distribusi-pangan',
        'ketersediaan-kerawanan-pangan' => 'ketersediaan-distribusi-pangan',
        'tanaman-pangan-hortikultura' => 'tanaman-pangan-hortikultura-perkebunan',
        'peternakan-kesehatan-hewan' => 'peternakan',
        'uptd-balai-pembenihan' => 'uptd-balai-perbenihan',
    ];

    public static function unitRouteSlugs(): array
    {
        return [...self::UNIT_SLUGS, ...array_keys(self::LEGACY_UNIT_SLUGS)];
    }

    public function organizationStructure(): View
    {
        $organization = OrganizationUnit::query()
            ->with([
                'positions',
                'children.positions.children',
                'children.children.positions.children',
            ])
            ->where('slug', 'dkpp')
            ->firstOrFail();

        $organizationFilterUnits = OrganizationUnit::query()
            ->whereNotIn('type', ['root', 'functional'])
            ->orderBy('sort_order')
            ->get();

        return view('pages.profil.struktur-organisasi', compact('organization', 'organizationFilterUnits'));
    }

    public function profileHistory(): View
    {
        return view('pages.profil.sejarah', [
            'profile' => config('portal.profile'),
        ]);
    }

    public function visionMission(): View
    {
        // Halaman "visi-misi" yang diterbitkan admin menggantikan isi bawaan dari config.
        $page = Page::query()->published()->where('slug', 'visi-misi')->first();

        if ($page !== null) {
            return view('pages.profil.halaman', compact('page'));
        }

        return view('pages.profil.visi-misi', [
            'profile' => config('portal.profile'),
        ]);
    }

    /** Halaman CMS (menu Pages di admin) dengan template generik; draf tidak dapat diakses publik. */
    public function cmsPage(string $slug): View
    {
        $page = Page::query()
            ->published()
            ->with('pageCategory')
            ->where('slug', $slug)
            ->firstOrFail();

        return view('pages.profil.halaman', compact('page'));
    }

    public function statistics(): View
    {
        return view('pages.data-kinerja.statistik-komoditas', [
            'lppd' => config('portal.lppd_2025'),
            'dataProduksiTerverifikasi' => [],
        ]);
    }

    public function performance(): View
    {
        return view('pages.data-kinerja.capaian-kinerja', [
            'lppd' => config('portal.lppd_2025'),
        ]);
    }

    public function documents(): View
    {
        return view('pages.publikasi-ppid.dokumen', [
            'documents' => Document::query()
                ->published()
                ->with(['documentCategory', 'media'])
                ->orderByDesc('year')
                ->orderByDesc('published_at')
                ->orderBy('title')
                ->get(),
            'budget' => config('portal.lppd_2025.budget'),
        ]);
    }

    /** Semua berita terbit. Filter lama `?kategori=` dialihkan ke /posts/category/{slug}. */
    public function newsIndex(Request $request): View|RedirectResponse
    {
        if (filled($request->query('kategori'))) {
            return redirect()->route('posts.category', ['slug' => $request->query('kategori')], 301);
        }

        return $this->newsListing(null);
    }

    public function postsByCategory(string $slug): View
    {
        return $this->newsListing(PostCategory::query()->where('slug', $slug)->firstOrFail());
    }

    public function postShow(string $slug): View
    {
        return view('pages.publikasi-ppid.post-detail', [
            'post' => Post::query()
                ->published()
                ->with(['postCategory', 'media'])
                ->where('slug', $slug)
                ->firstOrFail(),
        ]);
    }

    public function newsDetail(string $slug): View|RedirectResponse
    {
        // Alamat lama berita CMS dialihkan ke /post/{slug}; slug lain adalah ringkasan program LPPD.
        if (Post::query()->published()->where('slug', $slug)->exists()) {
            return redirect()->route('post.show', ['slug' => $slug], 301);
        }

        $program = collect(config('portal.lppd_2025.programs'))->firstWhere('slug', $slug);

        abort_if($program === null, 404);

        return view('pages.publikasi-ppid.berita-detail', compact('program'));
    }

    /** Daftar berita terbit (10 per halaman), opsional terfilter satu kategori. */
    private function newsListing(?PostCategory $category): View
    {
        return view('pages.publikasi-ppid.berita', [
            'posts' => Post::query()
                ->published()
                ->with(['postCategory', 'media'])
                ->when($category, fn ($query) => $query->whereBelongsTo($category, 'postCategory'))
                ->orderByDesc('published_at')
                ->orderByDesc('id')
                ->paginate(10)
                ->withQueryString(),
            'category' => $category,
            'categories' => PostCategory::query()
                ->whereHas('posts', fn ($query) => $query->published())
                ->orderBy('name')
                ->get(['id', 'name', 'slug']),
            'programs' => config('portal.lppd_2025.programs'),
        ]);
    }

    public function unit(string $slug): View|RedirectResponse
    {
        if (isset(self::LEGACY_UNIT_SLUGS[$slug])) {
            return redirect()->route('bidang.show', ['slug' => self::LEGACY_UNIT_SLUGS[$slug]]);
        }

        $unit = OrganizationUnit::query()
            ->with([
                'positions.children',
                'children.positions.children',
                'children.children.positions.children',
            ])
            ->where('slug', $slug)
            ->whereIn('slug', self::UNIT_SLUGS)
            ->firstOrFail();

        $unitNavigation = OrganizationUnit::query()
            ->whereNotIn('type', ['root', 'functional'])
            ->orderBy('sort_order')
            ->get();

        return view('pages.bidang.unit', compact('unit', 'unitNavigation'));
    }

    public function serviceIndex(): View
    {
        return view('pages.layanan-publik.index', [
            'serviceTypes' => LayananPublikController::SERVICE_TYPES,
        ]);
    }

    public function serviceRequest(): View
    {
        return view('pages.layanan-publik.pengajuan-daring', [
            'serviceTypes' => LayananPublikController::SERVICE_TYPES,
        ]);
    }
}
