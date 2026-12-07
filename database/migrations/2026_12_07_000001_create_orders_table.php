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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('kode')->unique();                 // Kode order, mis. ORD-20261207-AB12
            $table->string('nama_pelanggan', 100);
            $table->string('email', 150);
            $table->string('telepon', 30);
            $table->string('perangkat', 100);
            $table->text('keluhan')->nullable();              // Catatan keluhan pelanggan
            $table->foreignId('layanan_id')->constrained('layanans')->cascadeOnDelete();
            $table->decimal('harga', 10, 2);                  // Snapshot harga layanan saat order dibuat
            $table->string('status')->default('menunggu');    // menunggu | diproses | selesai | dibatalkan
            $table->text('catatan_admin')->nullable();        // Catatan internal dari admin
            $table->timestamp('tanggal_selesai')->nullable(); // Diisi otomatis saat status jadi "selesai"
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
