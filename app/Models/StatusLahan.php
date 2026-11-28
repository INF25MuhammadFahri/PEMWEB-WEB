<?php

namespace App\Models;

use App\Models\Concerns\GeneratesPrefixedId;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StatusLahan extends Model
{
    use GeneratesPrefixedId;

    protected $table = 'status_lahan';

    public $incrementing = false;

    protected $keyType = 'string';

    public $timestamps = false;

    protected $fillable = ['id', 'kategori', 'boleh_alih_fungsi', 'dasar_hukum'];

    protected function casts(): array
    {
        return [
            'boleh_alih_fungsi' => 'boolean',
        ];
    }

    protected static function idPrefix(): string
    {
        return 'ST-';
    }

    public function dataSawah(): HasMany
    {
        return $this->hasMany(DataSawah::class, 'status_lahan_id', 'id');
    }
}
