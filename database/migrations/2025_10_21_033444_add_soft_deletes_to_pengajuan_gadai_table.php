<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Menambahkan kolom `deleted_at` yang diperlukan oleh SoftDeletes.
     */
    public function up(): void
    {
        Schema::table('pengajuan_gadai', function (Blueprint $table) {
            // Menggunakan helper softDeletes() untuk menambahkan kolom timestamp nullable 'deleted_at'
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     * Menghapus kolom `deleted_at` saat rollback.
     */
    public function down(): void
    {
        Schema::table('pengajuan_gadai', function (Blueprint $table) {
            // Menggunakan helper dropSoftDeletes() untuk menghapus kolom 'deleted_at'
            $table->dropSoftDeletes();
        });
    }
};
