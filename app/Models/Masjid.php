<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Masjid extends Model
{
    protected $fillable = [
        'kode_masjid',
        'slug',
        'nama',
        'alamat',
        'kota',
        'no_telp',
        'email',
        'website',
        'nama_bank',
        'no_rekening',
        'atas_nama_rekening',
        'latitude',
        'longitude',
        'logo_path',
        'qris_image_path',
        'tema_warna',
        'fitur_musafir_24j',
    ];

    protected function casts(): array
    {
        return [
            'tema_warna' => 'array',
            'fitur_musafir_24j' => 'boolean',
            'latitude' => 'float',
            'longitude' => 'float',
        ];
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function posDanas(): HasMany
    {
        return $this->hasMany(PosDana::class);
    }

    public function transaksis(): HasMany
    {
        return $this->hasMany(Transaksi::class);
    }

    public function mustahiks(): HasMany
    {
        return $this->hasMany(Mustahik::class);
    }

    public function musafirKunjungans(): HasMany
    {
        return $this->hasMany(MusafirKunjungan::class);
    }

    public function displayConfig(): HasOne
    {
        return $this->hasOne(DisplayConfig::class);
    }
}

