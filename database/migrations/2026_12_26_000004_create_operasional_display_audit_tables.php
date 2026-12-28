<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jadwal_dakwahs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('masjid_id')->constrained('masjids')->cascadeOnDelete();
            $table->foreignId('ustadz_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('nama_ustadz', 150);
            $table->string('jenis', 30); // khutbah_jumat, imam, kajian_rutin, kajian_akbar
            $table->string('judul_tema', 200);
            $table->timestamp('waktu_mulai');
            $table->text('ringkasan_materi')->nullable();
            $table->decimal('ujroh_nominal', 14, 2)->default(0);
            $table->boolean('wa_h3_terkirim')->default(false);
            $table->boolean('wa_h1_terkirim')->default(false);
            $table->boolean('is_live')->default(false);
            $table->string('live_stream_url')->nullable();
            $table->timestamps();

            $table->index(['masjid_id', 'waktu_mulai']);
        });

        Schema::create('display_configs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('masjid_id')->unique()->constrained('masjids')->cascadeOnDelete();
            $table->tinyInteger('koreksi_hijriah')->default(0);
            $table->json('durasi_iqomah_json')->nullable();
            $table->unsignedTinyInteger('durasi_khusyuk_menit')->default(12);
            $table->text('running_text')->nullable();
            $table->boolean('live_mode_aktif')->default(false);
            $table->string('active_live_url')->nullable();
            $table->string('version_hash', 64)->nullable(); // untuk Smart Polling ringan di cPanel
            $table->timestamps();
        });

        Schema::create('display_slides', function (Blueprint $table) {
            $table->id();
            $table->foreignId('masjid_id')->constrained('masjids')->cascadeOnDelete();
            $table->string('tipe_slide', 30)->default('poster'); // kas_syariah, agenda, poster, qris
            $table->string('judul', 180);
            $table->string('media_path')->nullable();
            $table->unsignedInteger('urutan')->default(1);
            $table->boolean('is_active')->default(true);
            $table->timestamp('tayang_mulai')->nullable();
            $table->timestamp('tayang_selesai')->nullable();
            $table->timestamps();

            $table->index(['masjid_id', 'is_active', 'urutan']);
        });

        Schema::create('marbot_checklists', function (Blueprint $table) {
            $table->id();
            $table->foreignId('masjid_id')->constrained('masjids')->cascadeOnDelete();
            $table->foreignId('marbot_id')->nullable()->constrained('users')->nullOnDelete();
            $table->date('tanggal');
            $table->json('daftar_tugas_json');
            $table->unsignedTinyInteger('persen_selesai')->default(0);
            $table->timestamps();

            $table->index(['masjid_id', 'tanggal']);
        });

        Schema::create('laporan_kerusakans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('masjid_id')->constrained('masjids')->cascadeOnDelete();
            $table->foreignId('pelapor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('nama_aset', 150);
            $table->text('deskripsi');
            $table->string('foto_path')->nullable();
            $table->string('status', 25)->default('dilaporkan'); // dilaporkan, diproses, selesai
            $table->timestamps();

            $table->index(['masjid_id', 'status']);
        });

        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('masjid_id')->constrained('masjids')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('aksi', 100);
            $table->string('target_tabel', 60)->nullable();
            $table->unsignedBigInteger('target_id')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index(['masjid_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('laporan_kerusakans');
        Schema::dropIfExists('marbot_checklists');
        Schema::dropIfExists('display_slides');
        Schema::dropIfExists('display_configs');
        Schema::dropIfExists('jadwal_dakwahs');
    }
};

