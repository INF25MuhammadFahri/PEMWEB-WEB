<?php

namespace App\Models;

use App\Models\Concerns\GeneratesPrefixedId;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Wilayah extends Model
{
    use GeneratesPrefixedId;

    protected $table = 'wilayah';

    public $incrementing = false;

    protected $keyType = 'string';

    public $timestamps = false;

    protected $fillable = [
        'id',
        'kabupaten_kota_id',
        'kecamatan',
        'desa',
        'total_lahan_baku_ha',
        'risiko_banjir',
        'risiko_gempa',
        'risiko_longsor',
    ];

    protected function casts(): array
    {
        return [
            'total_lahan_baku_ha' => 'float',
        ];
    }

    protected static function idPrefix(): string
    {
        return 'WIL-';
    }

    public function kabupatenKota(): BelongsTo
    {
        return $this->belongsTo(KabupatenKota::class, 'kabupaten_kota_id', 'id');
    }

    public function dataSawah(): HasMany
    {
        return $this->hasMany(DataSawah::class, 'wilayah_id', 'id');
    }

    public function infrastruktur(): HasMany
    {
        return $this->hasMany(Infrastruktur::class, 'wilayah_id', 'id');
    }
}
