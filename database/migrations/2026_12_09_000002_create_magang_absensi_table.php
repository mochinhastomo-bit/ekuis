<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('magang_absensi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('magang_peserta_id')->constrained('magang_peserta')->cascadeOnDelete();
            $table->date('tanggal');
            $table->time('jam_masuk')->nullable();
            $table->time('jam_pulang')->nullable();
            $table->text('kegiatan')->nullable();
            $table->timestamps();

            $table->unique(['magang_peserta_id', 'tanggal']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('magang_absensi');
    }
};
