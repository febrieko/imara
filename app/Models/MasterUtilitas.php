<?php

namespace App\Models;

use App\Models\Concerns\BelongsToMasjid;
use Illuminate\Database\Eloquent\Model;

class MasterUtilitas extends Model
{
    use BelongsToMasjid;

    protected $table = 'master_utilitas';

    protected $fillable = [
        'masjid_id',
        'jenis',
        'nama_label',
        'nomor_pelanggan',
        'provider_info',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }
}

