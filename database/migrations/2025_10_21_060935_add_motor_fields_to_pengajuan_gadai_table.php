<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengajuan_gadai', function (Blueprint $table) {
            $table->string('no_polisi')->after('tahun');
            $table->string('no_mesin')->after('no_polisi');
            $table->string('foto_motor')->nullable()->after('no_mesin');
        });
    }

    public function down(): void
    {
        Schema::table('pengajuan_gadai', function (Blueprint $table) {
            $table->dropColumn(['no_polisi', 'no_mesin', 'foto_motor']);
        });
    }
};  
