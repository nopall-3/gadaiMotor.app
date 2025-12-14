<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Kolom Baru
            $table->string('no_mesin', 50)->nullable()->after('no_hp');
            $table->string('no_polisi', 15)->unique()->nullable()->after('no_mesin');
            $table->string('foto_motor')->nullable()->after('no_polisi');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Membatalkan penambahan kolom (wajib saat rollback)
            $table->dropColumn(['no_mesin', 'no_polisi', 'foto_motor']);
        });
    }
};
