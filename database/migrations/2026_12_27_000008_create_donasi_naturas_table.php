<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('donasi_naturas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('masjid_id')->constrained('masjids')->cascadeOnDelete();
            $table->foreignId('petugas_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('program', 60); // makan_siang_gratis, buka_bersama, musafir_24j, sembako_dhuafa, lainnya
            $table->string('kategori_barang', 40); // makanan_jadi, minuman, bahan_masakan, lainnya
            $table->string('nama_item', 150);
            $table->decimal('jumlah', 10, 2);
            $table->string('satuan', 30); // Porsi, Box, Kg, Dus, Ikat, Karung, Liter
            $table->string('nama_donatur', 120)->default('Hamba Allah');
            $table->string('no_hp_donatur', 30)->nullable();
            $table->decimal('estimasi_nilai', 14, 2)->default(0); // opsional, tidak masuk saldo uang kas
            $table->string('status', 25)->default('diterima'); // diterima, diolah, disalurkan
            $table->string('catatan_penyaluran', 250)->nullable();
            $table->timestamp('diterima_pada')->useCurrent();
            $table->timestamp('disalurkan_pada')->nullable();
            $table->timestamps();

            $table->index(['masjid_id', 'program', 'status']);
            $table->index(['masjid_id', 'diterima_pada']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('donasi_naturas');
    }
};

