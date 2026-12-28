<?php

namespace App\Models;

use App\Models\Concerns\BelongsToMasjid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PosDana extends Model
{
    use BelongsToMasjid;

    protected $fillable = [
        'masjid_id',
        'kategori_syariah',
        'nama_pos',
        'deskripsi_aturan',
        'saldo_saat_ini',
        'terkunci_asnaf',
        'pokok_abadi',
    ];

    protected function casts(): array
    {
        return [
            'saldo_saat_ini' => 'decimal:2',
            'terkunci_asnaf' => 'boolean',
            'pokok_abadi' => 'boolean',
        ];
    }

    public function transaksis(): HasMany
    {
        return $this->hasMany(Transaksi::class);
    }

    public function kategoriPenggunaans(): HasMany
    {
        return $this->hasMany(KategoriPenggunaan::class)->where('is_active', true)->orderBy('nama_kategori');
    }
}

