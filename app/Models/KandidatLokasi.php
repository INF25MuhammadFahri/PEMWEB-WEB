<?php

namespace App\Models;

use App\Models\Concerns\GeneratesPrefixedId;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KandidatLokasi extends Model
{
    use GeneratesPrefixedId;

    protected $table = 'kandidat_lokasi';

    public $incrementing = false;

    protected $keyType = 'string';

    public $timestamps = false;

    protected $fillable = [
        'id',
        'sawah_id',
        'nama_blok',
        'skor_kelayakan',
        'status_penilaian',
        'catatan',
        'tanggal_penilaian',
    ];

    protected function casts(): array
    {
        return [
            'skor_kelayakan' => 'integer',
            'tanggal_penilaian' => 'date:Y-m-d',
        ];
    }

    protected static function idPrefix(): string
    {
        return 'KAN-';
    }

    public function dataSawah(): BelongsTo
    {
        return $this->belongsTo(DataSawah::class, 'sawah_id', 'id');
    }
}
