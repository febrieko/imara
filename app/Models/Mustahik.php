<?php

namespace App\Models;

use App\Models\Concerns\BelongsToMasjid;
use Illuminate\Database\Eloquent\Model;

class Mustahik extends Model
{
    use BelongsToMasjid;

    protected $fillable = [
        'masjid_id',
        'nik_encrypted',
        'nik_hash',
        'nama_encrypted',
        'alamat_encrypted',
        'wilayah_agregat',
        'kategori_asnaf',
        'status_verifikasi',
        'diverifikasi_oleh',
    ];

    protected function casts(): array
    {
        return [
            'nik_encrypted' => 'encrypted',
            'nama_encrypted' => 'encrypted',
            'alamat_encrypted' => 'encrypted',
        ];
    }
}

