<?php

namespace App\Models;

use App\Models\Concerns\BelongsToMasjid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MusafirKunjungan extends Model
{
    use BelongsToMasjid;

    protected $fillable = [
        'masjid_id',
        'musafir_profile_id',
        'petugas_id',
        'keperluan',
        'tujuan_perjalanan',
        'foto_identitas_path',
        'foto_wajah_path',
        'ocr_raw_encrypted',
        'check_in_at',
        'check_out_at',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'ocr_raw_encrypted' => 'encrypted',
            'check_in_at' => 'datetime',
            'check_out_at' => 'datetime',
        ];
    }

    public function profile(): BelongsTo
    {
        return $this->belongsTo(MusafirProfile::class, 'musafir_profile_id');
    }
}

