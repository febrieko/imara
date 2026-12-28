<?php

namespace App\Models;

use App\Models\Concerns\BelongsToMasjid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MusafirProfile extends Model
{
    use BelongsToMasjid;

    protected $fillable = [
        'masjid_id',
        'nik_encrypted',
        'nik_hash',
        'nama_encrypted',
        'ttl_encrypted',
        'jenis_kelamin',
        'kota_asal',
        'alamat_encrypted',
        'no_hp_encrypted',
    ];

    protected function casts(): array
    {
        return [
            'nik_encrypted' => 'encrypted',
            'nama_encrypted' => 'encrypted',
            'ttl_encrypted' => 'encrypted',
            'alamat_encrypted' => 'encrypted',
            'no_hp_encrypted' => 'encrypted',
        ];
    }

    public function kunjungans(): HasMany
    {
        return $this->hasMany(MusafirKunjungan::class);
    }
}

