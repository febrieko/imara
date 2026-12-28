<?php

namespace App\Models;

use App\Models\Concerns\BelongsToMasjid;
use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    use BelongsToMasjid;

    public $timestamps = false;

    protected $fillable = [
        'masjid_id',
        'user_id',
        'aksi',
        'target_tabel',
        'target_id',
        'ip_address',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
        ];
    }
}

