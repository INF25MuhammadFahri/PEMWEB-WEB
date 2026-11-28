<?php

namespace App\Models;

use App\Models\Concerns\GeneratesPrefixedId;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Infrastruktur extends Model
{
    use GeneratesPrefixedId;

    protected $table = 'infrastruktur';

    public $incrementing = false;

    protected $keyType = 'string';

    public $timestamps = false;

    protected $fillable = [
        'id',
        'nama',
        'jenis',
        'kondisi',
        'kapasitas',
        'satuan_kapasitas',
        'wilayah_id',
        'latitude',
        'longitude',
    ];

    protected function casts(): array
    {
        return [
            'kapasitas' => 'float',
            'latitude' => 'float',
            'longitude' => 'float',
        ];
    }

    protected static function idPrefix(): string
    {
        return 'INF-';
    }

    public function wilayah(): BelongsTo
    {
        return $this->belongsTo(Wilayah::class, 'wilayah_id', 'id');
    }

    public function dataSawah(): BelongsToMany
    {
        return $this->belongsToMany(
            DataSawah::class,
            'sawah_infrastruktur',
            'infrastruktur_id',
            'sawah_id'
        )->withPivot('jarak_meter');
    }
}
