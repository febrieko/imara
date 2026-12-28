<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('masjids', function (Blueprint $table) {
            $table->id();
            $table->string('kode_masjid', 32)->unique();
            $table->string('slug', 100)->unique();
            $table->string('nama');
            $table->text('alamat')->nullable();
            $table->string('kota', 100)->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->string('logo_path')->nullable();
            $table->json('tema_warna')->nullable();
            $table->boolean('fitur_musafir_24j')->default(true);
            $table->timestamps();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('masjid_id')->nullable()->after('id')->constrained('masjids')->cascadeOnDelete();
            $table->string('no_hp', 30)->nullable()->after('email');
            $table->string('role', 30)->default('takmir')->after('no_hp'); // superadmin, takmir, marbot, khatib, donatur, mustahik
            $table->boolean('is_active')->default(true)->after('role');

            $table->index(['masjid_id', 'role']);
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['masjid_id']);
            $table->dropIndex(['masjid_id', 'role']);
            $table->dropColumn(['masjid_id', 'no_hp', 'role', 'is_active']);
        });

        Schema::dropIfExists('masjids');
    }
};

