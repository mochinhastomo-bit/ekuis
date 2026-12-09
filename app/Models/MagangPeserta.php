<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MagangPeserta extends Model
{
    protected $table = 'magang_peserta';

    protected $fillable = ['nama', 'kelas', 'departemen', 'sekolah', 'pin', 'tgl_mulai', 'tgl_selesai', 'aktif'];

    protected $casts = ['tgl_mulai' => 'date', 'tgl_selesai' => 'date', 'aktif' => 'boolean'];

    public function absensi()
    {
        return $this->hasMany(MagangAbsensi::class, 'magang_peserta_id');
    }

    public function absensiHariIni()
    {
        return $this->absensi()->whereDate('tanggal', today());
    }
}
