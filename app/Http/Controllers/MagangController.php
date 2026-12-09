<?php

namespace App\Http\Controllers;

use App\Models\MagangAbsensi;
use App\Models\MagangPeserta;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MagangController extends Controller
{
    // ── Dashboard (authenticated) ──────────────────────────────────────────

    public function dashboard()
    {
        $today    = today();
        $peserta  = MagangPeserta::where('aktif', true)->orderBy('nama')->get();
        $totalPeserta = $peserta->count();

        // Status hari ini per peserta
        $absensiHariIni = MagangAbsensi::whereDate('tanggal', $today)
            ->with('peserta')
            ->get()
            ->keyBy('magang_peserta_id');

        $hadirHariIni = $absensiHariIni->count();

        // Kehadiran bulan ini per peserta
        $bulan = $today->month;
        $tahun = $today->year;

        $kehadiranBulan = MagangAbsensi::whereYear('tanggal', $tahun)
            ->whereMonth('tanggal', $bulan)
            ->select('magang_peserta_id', DB::raw('COUNT(*) as total'))
            ->groupBy('magang_peserta_id')
            ->pluck('total', 'magang_peserta_id');

        // Data grafik 4 minggu terakhir
        $grafikLabels = [];
        $grafikData   = [];
        for ($i = 3; $i >= 0; $i--) {
            $minggu = $today->copy()->subWeeks($i);
            $mulai  = $minggu->copy()->startOfWeek();
            $akhir  = $minggu->copy()->endOfWeek();
            $grafikLabels[] = $mulai->format('d M') . ' – ' . $akhir->format('d M');
            $grafikData[]   = MagangAbsensi::whereBetween('tanggal', [$mulai, $akhir])->count();
        }

        return view('magang.dashboard', compact(
            'peserta', 'totalPeserta', 'hadirHariIni',
            'absensiHariIni', 'kehadiranBulan',
            'grafikLabels', 'grafikData', 'today'
        ));
    }

    // ── Rekapitulasi (authenticated) ───────────────────────────────────────

    public function rekap(Request $request)
    {
        $pesertaList = MagangPeserta::where('aktif', true)->orderBy('nama')->get();
        $today       = today();

        $bulan      = (int) $request->get('bulan', $today->month);
        $tahun      = (int) $request->get('tahun', $today->year);
        $pesertaId  = $request->get('peserta_id');

        $query = MagangAbsensi::with('peserta')
            ->whereYear('tanggal', $tahun)
            ->whereMonth('tanggal', $bulan)
            ->orderBy('tanggal')
            ->orderBy('magang_peserta_id');

        if ($pesertaId) {
            $query->where('magang_peserta_id', $pesertaId);
        }

        $absensi = $query->get();

        // Ringkasan per peserta untuk bulan ini
        $ringkasan = MagangAbsensi::with('peserta')
            ->whereYear('tanggal', $tahun)
            ->whereMonth('tanggal', $bulan)
            ->get()
            ->groupBy('magang_peserta_id')
            ->map(fn($rows) => [
                'nama'    => $rows->first()->peserta->nama ?? '-',
                'hadir'   => $rows->count(),
                'lengkap' => $rows->filter(fn($r) => $r->jam_masuk && $r->jam_pulang)->count(),
            ]);

        $bulanList = collect(range(1, 12))->mapWithKeys(fn($m) => [
            $m => Carbon::create($tahun, $m)->locale('id')->monthName,
        ]);

        return view('magang.rekap', compact(
            'absensi', 'pesertaList', 'pesertaId',
            'bulan', 'tahun', 'bulanList', 'ringkasan'
        ));
    }

    // ── Absen publik ───────────────────────────────────────────────────────

    public function absenForm()
    {
        $peserta = MagangPeserta::where('aktif', true)->orderBy('nama')->get();
        $verified = session('magang_verified');
        $absensi  = null;

        if ($verified) {
            $absensi = MagangAbsensi::where('magang_peserta_id', $verified['id'])
                ->whereDate('tanggal', today())
                ->first();
        }

        return view('magang.absen', compact('peserta', 'verified', 'absensi'));
    }

    public function absenVerify(Request $request)
    {
        $request->validate([
            'peserta_id' => 'required|exists:magang_peserta,id',
            'pin'        => 'required',
        ]);

        $peserta = MagangPeserta::findOrFail($request->peserta_id);

        if ($peserta->pin !== $request->pin) {
            return back()->withErrors(['pin' => 'PIN salah.'])->withInput();
        }

        session(['magang_verified' => ['id' => $peserta->id, 'nama' => $peserta->nama, 'departemen' => $peserta->departemen]]);

        return redirect()->route('magang.absen');
    }

    public function absenMasuk(Request $request)
    {
        $verified = session('magang_verified');
        if (!$verified) return redirect()->route('magang.absen');

        $today = today();

        $absensi = MagangAbsensi::firstOrCreate(
            ['magang_peserta_id' => $verified['id'], 'tanggal' => $today],
            ['jam_masuk' => null, 'jam_pulang' => null, 'kegiatan' => null]
        );

        if ($absensi->jam_masuk) {
            return back()->with('error', 'Sudah absen masuk hari ini.');
        }

        $absensi->update(['jam_masuk' => now()->format('H:i:s')]);

        return back()->with('success', 'Absen masuk berhasil pukul ' . now()->format('H:i') . '.');
    }

    public function absenPulang(Request $request)
    {
        $verified = session('magang_verified');
        if (!$verified) return redirect()->route('magang.absen');

        $request->validate(['kegiatan' => 'required|string|max:1000']);

        $absensi = MagangAbsensi::where('magang_peserta_id', $verified['id'])
            ->whereDate('tanggal', today())
            ->first();

        if (!$absensi) {
            $absensi = MagangAbsensi::create([
                'magang_peserta_id' => $verified['id'],
                'tanggal'           => today(),
                'jam_masuk'         => null,
            ]);
        }

        if ($absensi->jam_pulang) {
            return back()->with('error', 'Sudah absen pulang hari ini.');
        }

        $absensi->update([
            'jam_pulang' => now()->format('H:i:s'),
            'kegiatan'   => $request->kegiatan,
        ]);

        return back()->with('success', 'Absen pulang berhasil pukul ' . now()->format('H:i') . '.');
    }

    public function absenLogout()
    {
        session()->forget('magang_verified');
        return redirect()->route('magang.absen');
    }
}
