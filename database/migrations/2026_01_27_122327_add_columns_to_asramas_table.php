<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('asramas', function (Blueprint $table) {
            $table->string('whatsapp_number')->nullable()->after('name');
            $table->string('google_drive_link')->nullable()->after('whatsapp_number');
        });
    }

    public function down(): void
    {
        Schema::table('asramas', function (Blueprint $table) {
            $table->dropColumn(['whatsapp_number', 'google_drive_link']);
        });
    }
};