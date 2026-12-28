<?php

namespace App\Models;

use App\Models\Concerns\BelongsToMasjid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DonasiNatura extends Model
{
    use BelongsToMasjid;

    protected $fillable = [
        'masjid_id',
        'petugas_id',
        'program_masjid_id',
        'program',
        'kategori_barang',
        'nama_item',
        'jumlah',
        'satuan',
        'nama_donatur',
        'no_hp_donatur',
        'estimasi_nilai',
        'status',
        'catatan_penyaluran',
        'diterima_pada',
        'disalurkan_pada',
    ];

    protected function casts(): array
    {
        return [
            'jumlah' => 'float',
            'estimasi_nilai' => 'decimal:2',
            'diterima_pada' => 'datetime',
            'disalurkan_pada' => 'datetime',
        ];
    }

    public function programMasjid(): BelongsTo
    {
        return $this->belongsTo(ProgramMasjid::class, 'program_masjid_id');
    }
}

