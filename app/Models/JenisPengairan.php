<?php

namespace App\Models;

use App\Models\Concerns\GeneratesPrefixedId;
use Illuminate\Database\Eloquent\Model;

class JenisPengairan extends Model
{
    use GeneratesPrefixedId;

    protected $table = 'jenis_pengairan';

    public $incrementing = false;

    protected $keyType = 'string';

    public $timestamps = false;

    protected $fillable = ['id', 'nama', 'deskripsi'];

    protected static function idPrefix(): string
    {
        return 'JP-';
    }

    protected static function idPadLength(): int
    {
        return 2;
    }
}
