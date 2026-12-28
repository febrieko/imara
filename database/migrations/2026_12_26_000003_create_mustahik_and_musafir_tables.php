<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mustahiks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('masjid_id')->constrained('masjids')->cascadeOnDelete();
            $table->text('nik_encrypted');
            $table->string('nik_hash', 64);
            $table->text('nama_encrypted');
            $table->text('alamat_encrypted')->nullable();
            $table->string('wilayah_agregat', 100); // contoh: RW 03 Gadang (untuk laporan publik)
            $table->string('kategori_asnaf', 30); // fakir, miskin, amil, mualaf, riqab, gharimin, fisabilillah, ibnu_sabil
            $table->string('status_verifikasi', 25)->default('menunggu'); // menunggu, disetujui, ditolak
            $table->foreignId('diverifikasi_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['masjid_id', 'nik_hash']);
            $table->index(['masjid_id', 'status_verifikasi']);
        });

        Schema::create('penyaluran_bantuans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('masjid_id')->constrained('masjids')->cascadeOnDelete();
            $table->foreignId('mustahik_id')->constrained('mustahiks')->restrictOnDelete();
            $table->foreignId('transaksi_id')->nullable()->constrained('transaksis')->nullOnDelete();
            $table->string('kode_kupon_qr', 64)->unique();
            $table->string('nama_program', 150);
            $table->decimal('nominal_bantuan', 16, 2)->default(0);
            $table->timestamp('jadwal_ambil')->nullable();
            $table->timestamp('diambil_pada')->nullable();
            $table->string('status', 25)->default('terjadwal'); // terjadwal, diambil, batal
            $table->timestamps();

            $table->index(['masjid_id', 'status']);
        });

        Schema::create('musafir_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('masjid_id')->constrained('masjids')->cascadeOnDelete();
            $table->text('nik_encrypted');
            $table->string('nik_hash', 64);
            $table->text('nama_encrypted');
            $table->text('ttl_encrypted')->nullable();
            $table->string('jenis_kelamin', 20)->nullable();
            $table->string('kota_asal', 120)->nullable();
            $table->text('alamat_encrypted')->nullable();
            $table->text('no_hp_encrypted')->nullable();
            $table->timestamps();

            $table->index(['masjid_id', 'nik_hash']);
            $table->index(['masjid_id', 'kota_asal']);
        });

        Schema::create('musafir_kunjungans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('masjid_id')->constrained('masjids')->cascadeOnDelete();
            $table->foreignId('musafir_profile_id')->constrained('musafir_profiles')->restrictOnDelete();
            $table->foreignId('petugas_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('keperluan', 30)->default('menginap'); // istirahat_singkat, menginap
            $table->string('tujuan_perjalanan', 150)->nullable();
            $table->string('foto_identitas_path')->nullable(); // private storage terenkripsi AES-256
            $table->string('foto_wajah_path')->nullable(); // private storage terenkripsi AES-256
            $table->text('ocr_raw_encrypted')->nullable();
            $table->timestamp('check_in_at')->useCurrent();
            $table->timestamp('check_out_at')->nullable();
            $table->string('status', 20)->default('aktif'); // aktif, selesai
            $table->timestamps();

            $table->index(['masjid_id', 'status', 'check_in_at'], 'musafir_masjid_status_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('musafir_kunjungans');
        Schema::dropIfExists('musafir_profiles');
        Schema::dropIfExists('penyaluran_bantuans');
        Schema::dropIfExists('mustahiks');
    }
};

