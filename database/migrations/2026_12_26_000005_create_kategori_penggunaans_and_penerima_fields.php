<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kategori_penggunaans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('masjid_id')->constrained('masjids')->cascadeOnDelete();
            $table->foreignId('pos_dana_id')->constrained('pos_danas')->cascadeOnDelete();
            $table->string('nama_kategori', 120);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['masjid_id', 'pos_dana_id', 'nama_kategori'], 'kat_penggunaan_unique');
            $table->index(['masjid_id', 'pos_dana_id']);
        });

        Schema::table('transaksis', function (Blueprint $table) {
            $table->foreignId('kategori_penggunaan_id')
                ->nullable()
                ->after('pos_dana_id')
                ->constrained('kategori_penggunaans')
                ->nullOnDelete();
            $table->foreignId('mustahik_id')
                ->nullable()
                ->after('kategori_penggunaan_id')
                ->constrained('mustahiks')
                ->nullOnDelete();
            $table->string('asnaf_kategori', 30)->nullable()->after('mustahik_id');
            $table->unsignedInteger('jumlah_penerima')->nullable()->after('asnaf_kategori');
            $table->string('penerima_ringkasan_publik', 180)->nullable()->after('jumlah_penerima');
        });
    }

    public function down(): void
    {
        Schema::table('transaksis', function (Blueprint $table) {
            $table->dropForeign(['kategori_penggunaan_id']);
            $table->dropForeign(['mustahik_id']);
            $table->dropColumn([
                'kategori_penggunaan_id',
                'mustahik_id',
                'asnaf_kategori',
                'jumlah_penerima',
                'penerima_ringkasan_publik',
            ]);
        });

        Schema::dropIfExists('kategori_penggunaans');
    }
};

