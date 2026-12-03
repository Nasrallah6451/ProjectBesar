<?php

namespace App\Http\Controllers\Transaksi;

use App\Http\Controllers\Controller;
use App\Models\ModelKebun;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ControllerLaporan extends Controller
{
    private function filteredQuery(Request $request)
    {
        $query = ModelKebun::with('penanggungJawab')->latest();

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->string('kategori')->toString());
        }

        if ($request->filled('komoditas')) {
            $query->where('komoditas', $request->string('komoditas')->toString());
        }

        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }

        return $query;
    }

    /**
     * @return Collection<int, array<string, mixed>>
     */
    private function buildRekapKomoditas(Collection $kebuns): Collection
    {
        return $kebuns
            ->groupBy(fn ($item) => (string) ($item->komoditas ?: 'Lainnya'))
            ->map(function (Collection $items, string $komoditas): array {
                return [
                    'komoditas' => $komoditas,
                    'jumlah_wilayah' => $items->count(),
                    'total_luas' => (float) $items->sum(fn ($row) => (float) ($row->luas_hektar ?? 0)),
                ];
            })
            ->values();
    }

    /**
     * @return Collection<int, array<string, mixed>>
     */
    private function buildRekapStatus(Collection $kebuns): Collection
    {
        return $kebuns
            ->groupBy(fn ($item) => (string) ($item->status ?: 'Aktif'))
            ->map(function (Collection $items, string $status): array {
                return [
                    'status' => $status,
                    'jumlah_wilayah' => $items->count(),
                    'total_luas' => (float) $items->sum(fn ($row) => (float) ($row->luas_hektar ?? 0)),
                ];
            })
            ->values();
    }

    public function index(Request $request): View
    {
        $kebuns = $this->filteredQuery($request)->get();
        $totalWilayah = $kebuns->count();
        $totalLuas = (float) $kebuns->sum(fn ($row) => (float) ($row->luas_hektar ?? 0));

        return view('laporan.index', [
            'kebuns' => $kebuns,
            'totalWilayah' => $totalWilayah,
            'totalLuas' => $totalLuas,
            'rekapKomoditas' => $this->buildRekapKomoditas($kebuns),
            'rekapStatus' => $this->buildRekapStatus($kebuns),
        ]);
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $kebuns = $this->filteredQuery($request)->get();
        $filename = 'rekap-laporan-smartkebun-' . now()->format('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($kebuns): void {
            $handle = fopen('php://output', 'w');
            if ($handle === false) {
                return;
            }

            fputcsv($handle, [
                'Kode',
                'Nama Wilayah / Kawasan',
                'Lokasi',
                'Luas (Ha)',
                'Kategori',
                'Komoditas',
                'Status',
                'Penanggung Jawab',
            ]);

            foreach ($kebuns as $kebun) {
                fputcsv($handle, [
                    (string) ($kebun->kode_wilayah ?? ''),
                    (string) ($kebun->nama_wilayah ?? ''),
                    (string) ($kebun->lokasi ?? ''),
                    number_format((float) ($kebun->luas_hektar ?? 0), 2, '.', ''),
                    (string) ($kebun->kategori ?? 'Perkebunan'),
                    (string) ($kebun->komoditas ?? ''),
                    (string) ($kebun->status ?? ''),
                    (string) ($kebun->penanggungJawab->name ?? '-'),
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}