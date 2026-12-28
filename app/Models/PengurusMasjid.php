<?php

namespace App\Models;

use App\Models\Concerns\BelongsToMasjid;
use Illuminate\Database\Eloquent\Model;

class PengurusMasjid extends Model
{
    use BelongsToMasjid;

    protected $fillable = [
        'masjid_id',
        'nama',
        'peran',
        'jabatan',
        'no_hp',
        'honor_standar',
        'foto_path',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'honor_standar' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }
}

