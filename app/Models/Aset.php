<?php

namespace App\Models;

use App\Models\Concerns\BelongsToMasjid;
use Illuminate\Database\Eloquent\Model;

class Aset extends Model
{
    use BelongsToMasjid;

    protected $fillable = [
        'masjid_id',
        'kode_aset',
        'nama_barang',
        'kategori',
        'lokasi',
        'jumlah',
        'kondisi',
        'foto_path',
        'nilai_perolehan',
        'tanggal_perolehan',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'nilai_perolehan' => 'decimal:2',
            'tanggal_perolehan' => 'date',
        ];
    }
}

