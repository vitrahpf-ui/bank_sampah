<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jenis_sampahs', function (Blueprint $table) {
            $table->id();
            $table->string('nama')->unique();
            $table->enum('satuan', ['kg', 'pcs', 'liter'])->default('kg');
            $table->unsignedInteger('harga');
            $table->boolean('aktif')->default(true);
            $table->timestamp('harga_diperbarui_at')->useCurrent();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jenis_sampahs');
    }
};