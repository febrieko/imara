<?php

namespace App\Models;

use App\Models\Concerns\BelongsToMasjid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KategoriPenggunaan extends Model
{
    use BelongsToMasjid;

    protected $fillable = [
        'masjid_id',
        'pos_dana_id',
        'jenis_pengeluaran',
        'nama_kategori',
        'field_schema_json',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'field_schema_json' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function posDana(): BelongsTo
    {
        return $this->belongsTo(PosDana::class);
    }
}

