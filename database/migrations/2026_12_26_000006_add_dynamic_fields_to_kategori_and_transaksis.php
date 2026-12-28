<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kategori_penggunaans', function (Blueprint $table) {
            $table->string('jenis_pengeluaran', 80)->default('Umum')->after('pos_dana_id');
            $table->json('field_schema_json')->nullable()->after('nama_kategori');
        });

        Schema::table('transaksis', function (Blueprint $table) {
            $table->json('detail_penggunaan_json')->nullable()->after('penerima_ringkasan_publik');
        });
    }

    public function down(): void
    {
        Schema::table('transaksis', function (Blueprint $table) {
            $table->dropColumn('detail_penggunaan_json');
        });

        Schema::table('kategori_penggunaans', function (Blueprint $table) {
            $table->dropColumn(['jenis_pengeluaran', 'field_schema_json']);
        });
    }
};

