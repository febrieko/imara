<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('masjids', function (Blueprint $table) {
            $table->string('no_telp', 40)->nullable()->after('kota');
            $table->string('email', 120)->nullable()->after('no_telp');
            $table->string('website', 150)->nullable()->after('email');
            $table->string('nama_bank', 80)->nullable()->after('website');
            $table->string('no_rekening', 60)->nullable()->after('nama_bank');
            $table->string('atas_nama_rekening', 120)->nullable()->after('no_rekening');
            $table->string('qris_image_path')->nullable()->after('logo_path');
        });

        Schema::table('pengurus_masjids', function (Blueprint $table) {
            $table->string('foto_path')->nullable()->after('honor_standar');
        });

        Schema::table('asets', function (Blueprint $table) {
            $table->string('foto_path')->nullable()->after('kondisi');
        });

        Schema::table('transaksis', function (Blueprint $table) {
            $table->foreignId('koreksi_dari_id')
                ->nullable()
                ->after('program_masjid_id')
                ->constrained('transaksis')
                ->nullOnDelete();
            $table->boolean('is_dikoreksi')->default(false)->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('transaksis', function (Blueprint $table) {
            $table->dropForeign(['koreksi_dari_id']);
            $table->dropColumn(['koreksi_dari_id', 'is_dikoreksi']);
        });

        Schema::table('asets', function (Blueprint $table) {
            $table->dropColumn('foto_path');
        });

        Schema::table('pengurus_masjids', function (Blueprint $table) {
            $table->dropColumn('foto_path');
        });

        Schema::table('masjids', function (Blueprint $table) {
            $table->dropColumn([
                'no_telp',
                'email',
                'website',
                'nama_bank',
                'no_rekening',
                'atas_nama_rekening',
                'qris_image_path',
            ]);
        });
    }
};

