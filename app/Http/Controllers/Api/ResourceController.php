<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DataSawah;
use App\Models\Infrastruktur;
use App\Models\JenisPengairan;
use App\Models\KabupatenKota;
use App\Models\KandidatLokasi;
use App\Models\Pemilik;
use App\Models\StatusLahan;
use App\Models\Wilayah;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ResourceController extends Controller
{
    /**
     * Map resource route names to Eloquent models and searchable columns.
     *
     * @var array<string, array{model: class-string<Model>, search: array<int, string>}>
     */
    private const RESOURCES = [
        'data_sawah' => [
            'model' => DataSawah::class,
            'search' => ['id', 'nomor_persil', 'jenis_sawah'],
        ],
        'wilayah' => [
            'model' => Wilayah::class,
            'search' => ['id', 'kecamatan', 'desa'],
        ],
        'infrastruktur' => [
            'model' => Infrastruktur::class,
            'search' => ['id', 'nama', 'jenis', 'kondisi'],
        ],
        'kandidat_lokasi' => [
            'model' => KandidatLokasi::class,
            'search' => ['id', 'sawah_id', 'nama_blok', 'status_penilaian'],
        ],
        'status_lahan' => [
            'model' => StatusLahan::class,
            'search' => ['id', 'kategori', 'dasar_hukum'],
        ],
        'pemilik' => [
            'model' => Pemilik::class,
            'search' => ['id', 'nama', 'jenis', 'kontak'],
        ],
        'kabupaten_kota' => [
            'model' => KabupatenKota::class,
            'search' => ['id', 'nama', 'jenis'],
        ],
        'jenis_pengairan' => [
            'model' => JenisPengairan::class,
            'search' => ['id', 'nama', 'deskripsi'],
        ],
    ];

    public function index(Request $request, string $resource): JsonResponse
    {
        $config = $this->resolveConfig($resource);
        $modelClass = $config['model'];

        $query = $modelClass::query()->orderBy('id');

        $search = trim((string) $request->query('search', ''));
        if ($search !== '') {
            $columns = $config['search'];
            $query->where(function ($q) use ($columns, $search): void {
                foreach ($columns as $col) {
                    $q->orWhere($col, 'like', "%{$search}%");
                }
            });
        }

        if ($request->has('size')) {
            $size = max(1, (int) $request->query('size'));
            $page = max(0, (int) $request->query('page', 0));
            $query->skip($page * $size)->take($size);
        }

        $rows = $query->get();

        if ($rows->isEmpty()) {
            return response()->json([
                'status' => 'not found',
                'is_err' => false,
                'data' => [],
            ], 404);
        }

        return response()->json([
            'status' => 'ok',
            'is_err' => false,
            'data' => $rows,
        ]);
    }

    public function store(Request $request, string $resource): JsonResponse
    {
        $config = $this->resolveConfig($resource);
        $modelClass = $config['model'];

        $payload = $request->json()->all();
        $items = array_is_list($payload) ? $payload : [$payload];

        if (empty($items)) {
            return response()->json(['status' => 'bad format', 'is_err' => true, 'data' => []], 400);
        }

        $conflicts = [];
        foreach ($items as $item) {
            if (! is_array($item)) {
                continue;
            }

            if (! empty($item['id']) && $modelClass::query()->whereKey($item['id'])->exists()) {
                $conflicts[] = (string) $item['id'];
                continue;
            }

            $modelClass::create($item);
        }

        if (! empty($conflicts)) {
            return response()->json([
                'status' => 'conflict',
                'is_err' => false,
                'data' => $conflicts,
            ], 409);
        }

        return response()->json([
            'status' => 'ok',
            'is_err' => false,
            'data' => [],
        ], 201);
    }

    public function update(Request $request, string $resource): JsonResponse
    {
        $config = $this->resolveConfig($resource);
        $modelClass = $config['model'];

        $payload = $request->json()->all();
        $items = array_is_list($payload) ? $payload : [$payload];

        $missing = [];
        foreach ($items as $item) {
            if (! is_array($item) || empty($item['id'])) {
                continue;
            }

            $record = $modelClass::query()->find($item['id']);
            if (! $record) {
                $missing[] = (string) $item['id'];
                continue;
            }

            $record->update($item);
        }

        if (! empty($missing)) {
            return response()->json([
                'status' => 'not found',
                'is_err' => false,
                'data' => $missing,
            ], 404);
        }

        return response()->json([
            'status' => 'ok',
            'is_err' => false,
            'data' => [],
        ]);
    }

    public function destroy(Request $request, string $resource): JsonResponse
    {
        $config = $this->resolveConfig($resource);
        $modelClass = $config['model'];

        $payload = $request->json()->all();
        $ids = array_is_list($payload) ? $payload : ($payload['ids'] ?? []);

        if (! is_array($ids) || empty($ids)) {
            return response()->json(['status' => 'bad format', 'is_err' => true, 'data' => []], 400);
        }

        $missing = [];
        foreach ($ids as $id) {
            $record = $modelClass::query()->find($id);
            if (! $record) {
                $missing[] = (string) $id;
                continue;
            }

            $record->delete();
        }

        if (! empty($missing)) {
            return response()->json([
                'status' => 'not found',
                'is_err' => false,
                'data' => $missing,
            ], 404);
        }

        return response()->json([
            'status' => 'ok',
            'is_err' => false,
            'data' => [],
        ]);
    }

    /**
     * @return array{model: class-string<Model>, search: array<int, string>}
     */
    private function resolveConfig(string $resource): array
    {
        if (! isset(self::RESOURCES[$resource])) {
            abort(404, "Resource {$resource} tidak ditemukan.");
        }

        return self::RESOURCES[$resource];
    }
}
