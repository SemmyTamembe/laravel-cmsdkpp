<?php

namespace App\Http\Controllers;

use App\Models\OrganizationUnit;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class PortalPageController extends Controller
{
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
        return view('pages.profil.visi-misi', [
            'profile' => config('portal.profile'),
        ]);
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
            'documents' => config('portal.ppid_documents'),
            'budget' => config('portal.lppd_2025.budget'),
        ]);
    }

    public function newsIndex(): View
    {
        return view('pages.publikasi-ppid.berita', [
            'programs' => config('portal.lppd_2025.programs'),
        ]);
    }

    public function newsDetail(string $slug): View
    {
        $program = collect(config('portal.lppd_2025.programs'))->firstWhere('slug', $slug);

        abort_if($program === null, 404);

        return view('pages.publikasi-ppid.berita-detail', compact('program'));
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
