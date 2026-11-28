<?php

namespace App\Models;

use App\Models\Concerns\GeneratesPrefixedId;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pemilik extends Model
{
    use GeneratesPrefixedId;

    protected $table = 'pemilik';

    public $incrementing = false;

    protected $keyType = 'string';

    public $timestamps = false;

    protected $fillable = ['id', 'nama', 'jenis', 'kontak'];

    protected static function idPrefix(): string
    {
        return 'PMK-';
    }

    protected static function idPadLength(): int
    {
        return 3;
    }

    public function dataSawah(): HasMany
    {
        return $this->hasMany(DataSawah::class, 'pemilik_id', 'id');
    }
}
