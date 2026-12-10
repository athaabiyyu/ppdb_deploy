<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Mengubah kolom 'text' dari string ke longText
     * ⚠️ DATA YANG ADA TIDAK AKAN HILANG
     */
    public function up(): void
    {
        Schema::table('registration_requirements', function (Blueprint $table) {
            // Mengubah kolom 'text' dari VARCHAR(255) ke LONGTEXT
            // LONGTEXT bisa menampung hingga 4GB
            $table->longText('text')->change();
        });
    }

    /**
     * Reverse the migrations.
     * 
     * Jika perlu rollback, akan kembali ke string
     */
    public function down(): void
    {
        Schema::table('registration_requirements', function (Blueprint $table) {
            // Kembalikan ke string jika rollback
            $table->string('text')->change();
        });
    }
};