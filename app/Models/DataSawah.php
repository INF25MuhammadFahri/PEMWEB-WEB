<?php

namespace App\Models;

use App\Models\Concerns\GeneratesPrefixedId;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class DataSawah extends Model
{
    use GeneratesPrefixedId;

    protected $table = 'data_sawah';

    public $incrementing = false;

    protected $keyType = 'string';

    public $timestamps = false;

    protected $fillable = [
        'id',
        'nomor_persil',
        'pemilik_id',
        'wilayah_id',
        'status_lahan_id',
        'luas_hektar',
        'jenis_sawah',
        'latitude',
        'longitude',
    ];

    protected function casts(): array
    {
        return [
            'luas_hektar' => 'float',
            'latitude' => 'float',
            'longitude' => 'float',
        ];
    }

    protected static function idPrefix(): string
    {
        return 'SW-';
    }

    protected static function idPadLength(): int
    {
        return 3;
    }

    public function pemilik(): BelongsTo
    {
        return $this->belongsTo(Pemilik::class, 'pemilik_id', 'id');
    }

    public function wilayah(): BelongsTo
    {
        return $this->belongsTo(Wilayah::class, 'wilayah_id', 'id');
    }

    public function statusLahan(): BelongsTo
    {
        return $this->belongsTo(StatusLahan::class, 'status_lahan_id', 'id');
    }

    public function kandidatLokasi(): HasOne
    {
        return $this->hasOne(KandidatLokasi::class, 'sawah_id', 'id');
    }

    public function infrastruktur(): BelongsToMany
    {
        return $this->belongsToMany(
            Infrastruktur::class,
            'sawah_infrastruktur',
            'sawah_id',
            'infrastruktur_id'
        )->withPivot('jarak_meter');
    }
}
