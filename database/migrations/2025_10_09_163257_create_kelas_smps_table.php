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
        Schema::create('kelas_smps', function (Blueprint $table) {
            $table->id();
             $table->string('nama_kelas')->nullable();
            $table->string('tingkatan');
            $table->string('rombel');
            // $table->string('wali_kelas');
            $table->foreignId('guru_smp_id')
                ->nullable()
                ->constrained('guru_smps')
                ->onDelete('set null');
            $table->integer('jumlah_siswa')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kelas_smps');
    }
};
