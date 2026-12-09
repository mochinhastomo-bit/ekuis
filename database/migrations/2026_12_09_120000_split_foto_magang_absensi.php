<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('magang_absensi', function (Blueprint $table) {
            if (Schema::hasColumn('magang_absensi', 'foto')) {
                $table->dropColumn('foto');
            }
        });

        if (!Schema::hasColumn('magang_absensi', 'foto_masuk')) {
            Schema::table('magang_absensi', function (Blueprint $table) {
                $table->string('foto_masuk')->nullable()->after('kegiatan');
            });
        }

        if (!Schema::hasColumn('magang_absensi', 'foto_pulang')) {
            Schema::table('magang_absensi', function (Blueprint $table) {
                $table->string('foto_pulang')->nullable()->after('foto_masuk');
            });
        }
    }

    public function down(): void
    {
        Schema::table('magang_absensi', function (Blueprint $table) {
            if (Schema::hasColumn('magang_absensi', 'foto_pulang')) {
                $table->dropColumn('foto_pulang');
            }
            if (!Schema::hasColumn('magang_absensi', 'foto')) {
                $table->string('foto')->nullable()->after('kegiatan');
            }
        });
    }
};
