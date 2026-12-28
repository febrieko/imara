<?php

namespace App\Models;

use App\Models\Concerns\BelongsToMasjid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProgramMasjid extends Model
{
    use BelongsToMasjid;

    protected $fillable = [
        'masjid_id',
        'kode_program',
        'nama_program',
        'deskripsi',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function donasiNaturas(): HasMany
    {
        return $this->hasMany(DonasiNatura::class, 'program_masjid_id');
    }

    public function transaksis(): HasMany
    {
        return $this->hasMany(Transaksi::class, 'program_masjid_id');
    }

    public function hasTransactions(): bool
    {
        return $this->donasiNaturas()->exists() || $this->transaksis()->exists();
    }
}

