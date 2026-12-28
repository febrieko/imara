<?php

namespace App\Models;

use App\Models\Concerns\BelongsToMasjid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaksi extends Model
{
    use BelongsToMasjid;

    protected $fillable = [
        'masjid_id',
        'pos_dana_id',
        'program_masjid_id',
        'koreksi_dari_id',
        'kategori_penggunaan_id',
        'mustahik_id',
        'asnaf_kategori',
        'jumlah_penerima',
        'penerima_ringkasan_publik',
        'detail_penggunaan_json',
        'user_id',
        'tipe',
        'akad',
        'nominal_pokok',
        'biaya_admin',
        'penanggung_admin',
        'metode_bayar',
        'referensi_gateway',
        'status',
        'is_dikoreksi',
        'keterangan',
        'tanggal_transaksi',
    ];

    protected function casts(): array
    {
        return [
            'nominal_pokok' => 'decimal:2',
            'biaya_admin' => 'decimal:2',
            'is_dikoreksi' => 'boolean',
            'detail_penggunaan_json' => 'array',
            'tanggal_transaksi' => 'datetime',
        ];
    }

    public function posDana(): BelongsTo
    {
        return $this->belongsTo(PosDana::class);
    }

    public function kategoriPenggunaan(): BelongsTo
    {
        return $this->belongsTo(KategoriPenggunaan::class);
    }

    public function mustahik(): BelongsTo
    {
        return $this->belongsTo(Mustahik::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

