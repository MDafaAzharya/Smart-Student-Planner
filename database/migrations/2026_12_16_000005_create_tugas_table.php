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
        Schema::create('tugas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();
            $table->foreignId('id_matkul')
                ->constrained('mata_kuliah', 'id_mata_kuliah')
                ->cascadeOnDelete();
            $table->string('nama_tugas');
            $table->string('jenis_tugas', 50);
            $table->string('tempat_pengumpulan')->nullable();
            $table->dateTime('deadline');
            $table->text('notes')->nullable();
            $table->string('file_tugas')->nullable();
            $table->string('file_jawaban_tugas')->nullable();
            $table->string('status', 30)->default('Belum');
            $table->timestamps();

            $table->index(['user_id', 'status']);
            $table->index(['user_id', 'deadline']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tugas');
    }
};
