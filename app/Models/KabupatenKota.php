<?php

namespace App\Models;

use App\Models\Concerns\GeneratesPrefixedId;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KabupatenKota extends Model
{
    use GeneratesPrefixedId;

    protected $table = 'kabupaten_kota';

    public $incrementing = false;

    protected $keyType = 'string';

    public $timestamps = false;

    protected $fillable = ['id', 'nama', 'jenis'];

    protected static function idPrefix(): string
    {
        return 'KAB-';
    }

    public function wilayah(): HasMany
    {
        return $this->hasMany(Wilayah::class, 'kabupaten_kota_id', 'id');
    }
}
