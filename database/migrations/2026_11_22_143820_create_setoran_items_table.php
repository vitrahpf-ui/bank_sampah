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
        Schema::create('setoran_items', function (Blueprint $table) {
          $table->id();
            $table->foreignId('setoran_id')->constrained('setoran')->cascadeOnDelete();
            $table->foreignId('jenis_sampah_id')->constrained('jenis_sampahs')->restrictOnDelete();
            $table->decimal('berat_kg', 8, 2); // mendukung pecahan kg, misal 1.50 kg
            $table->unsignedBigInteger('harga_satuan'); // mengunci harga aktif saat transaksi
            $table->unsignedBigInteger('subtotal'); // berat_kg * harga_satuan (dibulatkan/disimpan)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('setoran_items');
    }
};
