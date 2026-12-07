<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Profil perusahaan — satu baris data, dikelola lewat admin.
     */
    public function up(): void
    {
        Schema::create('profil_perusahaans', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('tagline')->nullable();
            $table->text('deskripsi')->nullable();
            $table->string('alamat')->nullable();
            $table->string('telepon')->nullable();
            $table->string('email')->nullable();
            $table->string('whatsapp')->nullable();      // format 62xxx untuk wa.me
            $table->string('instagram')->nullable();     // URL profil Instagram
            $table->string('jam_operasional')->nullable();
            $table->string('logo')->nullable();          // path logo di public/gambar/profil
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('profil_perusahaans');
    }
};
