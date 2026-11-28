<?php

namespace App\Http\Controllers;

use App\Models\DataSawah;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $sawahList = DataSawah::with([
            'pemilik',
            'wilayah.kabupatenKota',
            'statusLahan',
            'kandidatLokasi',
            'infrastruktur',
        ])->get();

        $metrics = [
            'totalLuas' => round((float) $sawahList->sum('luas_hektar'), 2),
            'totalPetak' => $sawahList->count(),
            'layakDc' => $sawahList->filter(fn (DataSawah $s) => $s->kandidatLokasi?->status_penilaian === 'Layak')->count(),
            'lp2b' => $sawahList->filter(fn (DataSawah $s) => $s->statusLahan && ! $s->statusLahan->boleh_alih_fungsi)->count(),
            'dipertimbangkan' => $sawahList->filter(fn (DataSawah $s) => $s->kandidatLokasi?->status_penilaian === 'Dipertimbangkan')->count(),
        ];

        return view('dashboard', [
            'metrics' => $metrics,
        ]);
    }

    public function joined(): JsonResponse
    {
        $sawahRows = DataSawah::with([
            'pemilik',
            'wilayah.kabupatenKota',
            'statusLahan',
            'kandidatLokasi',
            'infrastruktur',
        ])->orderBy('id')->get();

        $data = $sawahRows->map(function (DataSawah $sawah): array {
            return [
                'id' => (string) $sawah->id,
                'nomor_persil' => $sawah->nomor_persil,
                'pemilik_id' => $sawah->pemilik_id,
                'wilayah_id' => $sawah->wilayah_id,
                'status_lahan_id' => $sawah->status_lahan_id,
                'luas_hektar' => (float) $sawah->luas_hektar,
                'jenis_sawah' => $sawah->jenis_sawah,
                'latitude' => (float) $sawah->latitude,
                'longitude' => (float) $sawah->longitude,
                'pemilikData' => $sawah->pemilik?->toArray() ?? (object) [],
                'wilayahData' => $sawah->wilayah?->only([
                    'id',
                    'kabupaten_kota_id',
                    'kecamatan',
                    'desa',
                    'total_lahan_baku_ha',
                    'risiko_banjir',
                    'risiko_gempa',
                    'risiko_longsor',
                ]) ?? (object) [],
                'kabupatenData' => $sawah->wilayah?->kabupatenKota?->toArray() ?? (object) [],
                'statusData' => $sawah->statusLahan ? [
                    'id' => $sawah->statusLahan->id,
                    'kategori' => $sawah->statusLahan->kategori,
                    'boleh_alih_fungsi' => (bool) $sawah->statusLahan->boleh_alih_fungsi,
                    'dasar_hukum' => $sawah->statusLahan->dasar_hukum,
                ] : (object) [],
                'kandidatData' => $sawah->kandidatLokasi ? [
                    'id' => $sawah->kandidatLokasi->id,
                    'sawah_id' => $sawah->kandidatLokasi->sawah_id,
                    'nama_blok' => $sawah->kandidatLokasi->nama_blok,
                    'skor_kelayakan' => (int) $sawah->kandidatLokasi->skor_kelayakan,
                    'status_penilaian' => $sawah->kandidatLokasi->status_penilaian,
                    'catatan' => $sawah->kandidatLokasi->catatan,
                    'tanggal_penilaian' => $sawah->kandidatLokasi->tanggal_penilaian?->format('Y-m-d'),
                ] : null,
                'infrastrukturList' => $sawah->infrastruktur->map(fn ($inf): array => [
                    'id' => $inf->id,
                    'nama' => $inf->nama,
                    'jenis' => $inf->jenis,
                    'kondisi' => $inf->kondisi,
                    'kapasitas' => $inf->kapasitas !== null ? (float) $inf->kapasitas : null,
                    'satuan_kapasitas' => $inf->satuan_kapasitas,
                    'wilayah_id' => $inf->wilayah_id,
                    'latitude' => (float) $inf->latitude,
                    'longitude' => (float) $inf->longitude,
                    'jarak_meter' => (int) $inf->pivot->jarak_meter,
                ])->values()->all(),
            ];
        })->values()->all();

        return response()->json([
            'status' => 'ok',
            'is_err' => false,
            'data' => $data,
        ]);
    }
}
