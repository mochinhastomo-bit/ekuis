<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('magang_absensi', function (Blueprint $table) {
            $table->string('foto_masuk')->nullable()->after('kegiatan');
        });
    }

    public function down(): void
    {
        Schema::table('magang_absensi', function (Blueprint $table) {
            $table->dropColumn('foto_masuk');
        });
    }
};
