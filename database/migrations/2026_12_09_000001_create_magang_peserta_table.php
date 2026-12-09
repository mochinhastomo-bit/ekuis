<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('magang_peserta', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 100);
            $table->string('kelas', 30)->nullable();
            $table->string('departemen', 100)->nullable();
            $table->string('sekolah', 150)->nullable();
            $table->string('pin', 10);
            $table->date('tgl_mulai')->nullable();
            $table->date('tgl_selesai')->nullable();
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('magang_peserta');
    }
};
