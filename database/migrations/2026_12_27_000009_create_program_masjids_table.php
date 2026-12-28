<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('program_masjids', function (Blueprint $table) {
            $table->id();
            $table->foreignId('masjid_id')->constrained('masjids')->cascadeOnDelete();
            $table->string('kode_program', 80);
            $table->string('nama_program', 120);
            $table->string('deskripsi', 255)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['masjid_id', 'kode_program'], 'program_masjid_kode_unique');
            $table->index(['masjid_id', 'is_active']);
        });

        Schema::table('donasi_naturas', function (Blueprint $table) {
            $table->foreignId('program_masjid_id')
                ->nullable()
                ->after('petugas_id')
                ->constrained('program_masjids')
                ->restrictOnDelete();
        });

        Schema::table('transaksis', function (Blueprint $table) {
            $table->foreignId('program_masjid_id')
                ->nullable()
                ->after('pos_dana_id')
                ->constrained('program_masjids')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('transaksis', function (Blueprint $table) {
            $table->dropForeign(['program_masjid_id']);
            $table->dropColumn('program_masjid_id');
        });

        Schema::table('donasi_naturas', function (Blueprint $table) {
            $table->dropForeign(['program_masjid_id']);
            $table->dropColumn('program_masjid_id');
        });

        Schema::dropIfExists('program_masjids');
    }
};

