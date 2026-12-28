<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('master_utilitas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('masjid_id')->constrained('masjids')->cascadeOnDelete();
            $table->string('jenis', 30); // listrik, pdam, internet, lainnya
            $table->string('nama_label', 120); // mis: Meteran Utama Masjid, PDAM Tempat Wudhu
            $table->string('nomor_pelanggan', 80);
            $table->string('provider_info', 120)->nullable(); // mis: PLN 13.200 VA / Biznet 100 Mbps
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['masjid_id', 'jenis']);
        });

        Schema::create('pengurus_masjids', function (Blueprint $table) {
            $table->id();
            $table->foreignId('masjid_id')->constrained('masjids')->cascadeOnDelete();
            $table->string('nama', 150);
            $table->string('peran', 30); // takmir, marbot, khatib, imam
            $table->string('jabatan', 100); // mis: Ketua Takmir, Bendahara, Marbot Shift Malam
            $table->string('no_hp', 30)->nullable();
            $table->decimal('honor_standar', 14, 2)->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['masjid_id', 'peran']);
        });

        Schema::create('asets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('masjid_id')->constrained('masjids')->cascadeOnDelete();
            $table->string('kode_aset', 40);
            $table->string('nama_barang', 150);
            $table->string('kategori', 60); // Elektronik, Audio/Sound, Pendingin/AC, Furnitur, Fasilitas Musafir
            $table->string('lokasi', 100); // Ruang Utama, Serambi, Lantai 2, Ruang Musafir
            $table->unsignedInteger('jumlah')->default(1);
            $table->string('kondisi', 30)->default('baik'); // baik, perlu_perbaikan, rusak
            $table->decimal('nilai_perolehan', 16, 2)->default(0);
            $table->date('tanggal_perolehan')->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->unique(['masjid_id', 'kode_aset']);
            $table->index(['masjid_id', 'kondisi']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('asets');
        Schema::dropIfExists('pengurus_masjids');
        Schema::dropIfExists('master_utilitas');
    }
};

