<?php

namespace App\Http\Controllers;

use App\Models\LayananPublikTicket;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class LayananPublikController extends Controller
{
    public const SERVICE_TYPES = [
        'informasi-pangan' => 'Informasi ketahanan pangan',
        'konsultasi-pertanian' => 'Konsultasi pertanian',
        'tanaman-hortikultura' => 'Tanaman pangan dan hortikultura',
        'peternakan-kesehatan-hewan' => 'Peternakan dan kesehatan hewan',
        'informasi-publik' => 'Permohonan informasi publik',
    ];

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:120'],
            'email' => ['nullable', 'email', 'max:255'],
            'telepon' => ['required', 'string', 'max:30'],
            'jenis_layanan' => ['required', Rule::in(array_keys(self::SERVICE_TYPES))],
            'uraian' => ['required', 'string', 'max:5000'],
            'persetujuan' => ['accepted'],
        ]);

        $ticket = LayananPublikTicket::create([
            'ticket_number' => 'DKPP-'.now()->format('ymd').'-'.Str::upper((string) Str::ulid()),
            'nama' => $validated['nama'],
            'email' => $validated['email'] ?? null,
            'telepon' => $validated['telepon'],
            'jenis_layanan' => $validated['jenis_layanan'],
            'uraian' => $validated['uraian'],
            'status' => LayananPublikTicket::STATUS_RECEIVED,
        ]);

        return redirect()
            ->route('layanan.pengajuan')
            ->with('ticket_number', $ticket->ticket_number);
    }

    public function track(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'ticket_number' => ['required', 'string', 'max:40', 'regex:/^DKPP-[A-Z0-9-]+$/'],
        ]);

        $ticket = LayananPublikTicket::query()
            ->where('ticket_number', $validated['ticket_number'])
            ->first();

        if (! $ticket) {
            return response()->json([
                'message' => 'Nomor tiket tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'ticket_number' => $ticket->ticket_number,
            'status' => $ticket->status,
            'status_label' => $ticket->status_label,
            'created_at' => $ticket->created_at->toIso8601String(),
            'updated_at' => $ticket->updated_at->toIso8601String(),
        ]);
    }
}
