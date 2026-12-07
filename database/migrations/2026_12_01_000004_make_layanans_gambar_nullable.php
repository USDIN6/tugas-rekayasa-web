<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Kolom gambar layanan dibolehkan kosong agar layanan baru
     * tanpa foto tetap bisa disimpan dari admin.
     */
    public function up(): void
    {
        Schema::table('layanans', function (Blueprint $table) {
            $table->string('gambar')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('layanans', function (Blueprint $table) {
            $table->string('gambar')->nullable(false)->change();
        });
    }
};
