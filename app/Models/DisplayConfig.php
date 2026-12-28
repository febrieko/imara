<?php

namespace App\Models;

use App\Models\Concerns\BelongsToMasjid;
use Illuminate\Database\Eloquent\Model;

class DisplayConfig extends Model
{
    use BelongsToMasjid;

    protected $fillable = [
        'masjid_id',
        'koreksi_hijriah',
        'durasi_iqomah_json',
        'durasi_khusyuk_menit',
        'running_text',
        'live_mode_aktif',
        'active_live_url',
        'version_hash',
    ];

    protected function casts(): array
    {
        return [
            'durasi_iqomah_json' => 'array',
            'live_mode_aktif' => 'boolean',
        ];
    }
}

