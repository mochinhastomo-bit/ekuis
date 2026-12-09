<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MagangAbsensi extends Model
{
    protected $table = 'magang_absensi';

    protected $fillable = ['magang_peserta_id', 'tanggal', 'jam_masuk', 'jam_pulang', 'kegiatan', 'foto_masuk', 'foto_pulang', 'tipe'];

    protected $casts = ['tanggal' => 'date'];

    public function peserta()
    {
        return $this->belongsTo(MagangPeserta::class, 'magang_peserta_id');
    }

    public function getDurasiAttribute(): ?string
    {
        if (!$this->jam_masuk || !$this->jam_pulang) return null;
        $masuk  = \Carbon\Carbon::parse($this->jam_masuk);
        $pulang = \Carbon\Carbon::parse($this->jam_pulang);
        $menit  = $masuk->diffInMinutes($pulang);
        return sprintf('%d j %02d m', intdiv($menit, 60), $menit % 60);
    }

    public function getStatusAttribute(): string
    {
        if ($this->jam_masuk && $this->jam_pulang) return 'lengkap';
        if ($this->tipe === 'masuk_saja' && $this->jam_masuk) return 'lengkap';
        if ($this->tipe === 'pulang_saja' && $this->jam_pulang) return 'lengkap';
        if ($this->jam_masuk) return 'masuk';
        if ($this->jam_pulang) return 'pulang';
        return 'kosong';
    }
}
