<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pos_danas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('masjid_id')->constrained('masjids')->cascadeOnDelete();
            $table->string('kategori_syariah', 30); // operasional, zakat, wakaf, sosial
            $table->string('nama_pos', 120);
            $table->string('deskripsi_aturan')->nullable();
            $table->decimal('saldo_saat_ini', 16, 2)->default(0);
            $table->boolean('terkunci_asnaf')->default(false);
            $table->boolean('pokok_abadi')->default(false);
            $table->timestamps();

            $table->unique(['masjid_id', 'kategori_syariah', 'nama_pos'], 'pos_danas_unique_per_masjid');
            $table->index(['masjid_id', 'kategori_syariah']);
        });

        Schema::create('transaksis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('masjid_id')->constrained('masjids')->cascadeOnDelete();
            $table->foreignId('pos_dana_id')->constrained('pos_danas')->restrictOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('tipe', 15); // masuk, keluar
            $table->string('akad', 150);
            $table->decimal('nominal_pokok', 16, 2);
            $table->decimal('biaya_admin', 12, 2)->default(0);
            $table->string('penanggung_admin', 30)->default('donatur'); // donatur, dipotong_donasi, tidak_ada
            $table->string('metode_bayar', 40)->default('tunai'); // tunai, qris, transfer
            $table->string('referensi_gateway', 100)->nullable();
            $table->string('status', 20)->default('terverifikasi'); // pending, terverifikasi, batal
            $table->text('keterangan')->nullable();
            $table->timestamp('tanggal_transaksi')->useCurrent();
            $table->timestamps();

            $table->index(['masjid_id', 'pos_dana_id', 'tanggal_transaksi'], 'tx_masjid_pos_tgl_idx');
            $table->index(['masjid_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksis');
        Schema::dropIfExists('pos_danas');
    }
};

