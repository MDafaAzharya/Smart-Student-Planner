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
        Schema::create('jadwal_belajar', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();
            $table->foreignId('id_matakuliah')
                ->constrained('mata_kuliah', 'id_mata_kuliah')
                ->cascadeOnDelete();
            $table->string('materi');
            $table->date('tanggal_belajar');
            $table->unsignedInteger('durasi_belajar');
            $table->string('status', 30)->default('Belum');
            $table->timestamps();

            $table->index(['user_id', 'tanggal_belajar']);
            $table->index(['user_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jadwal_belajar');
    }
};
