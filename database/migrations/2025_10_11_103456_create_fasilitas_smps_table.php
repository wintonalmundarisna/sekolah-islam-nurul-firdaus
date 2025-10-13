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
        Schema::create('fasilitas_smps', function (Blueprint $table) {
            $table->id();
            $table->string('nama_fasilitas', 100);
            $table->integer('jumlah');
            $table->string('foto_fasilitas', 255);
            $table->string('kategori', 100);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fasilitas_smps');
    }
};
