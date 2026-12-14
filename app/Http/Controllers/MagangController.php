<?php

namespace App\Http\Controllers;

use App\Models\MagangAbsensi;
use App\Models\MagangPeserta;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class MagangController extends Controller
{
    private function compressAndStore($file, string $dir = 'magang'): string
    {
        $img = match ($file->getMimeType()) {
            'image/png'  => imagecreatefrompng($file->getRealPath()),
            'image/gif'  => imagecreatefromgif($file->getRealPath()),
            'image/webp' => imagecreatefromwebp($file->getRealPath()),
            default      => imagecreatefromjpeg($file->getRealPath()),
        };

        $w = imagesx($img);
        $h = imagesy($img);
        $maxW = 1200;

        if ($w > $maxW) {
            $newH = (int) ($h * $maxW / $w);
            $resized = imagecreatetruecolor($maxW, $newH);
            imagecopyresampled($resized, $img, 0, 0, 0, 0, $maxW, $newH, $w, $h);
            imagedestroy($img);
            $img = $resized;
        }

        $name = $dir . '/' . uniqid() . '.jpg';
        $path = storage_path('app/public/' . $name);

        if (!is_dir(dirname($path))) {
            mkdir(dirname($path), 0755, true);
        }

        imagejpeg($img, $path, 75);
        imagedestroy($img);

        return $name;
    }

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

        $tanggal    = $request->get('tanggal');
        $bulan      = $request->get('bulan') !== null && $request->get('bulan') !== '' ? (int) $request->get('bulan') : null;
        $tahun      = (int) $request->get('tahun', $today->year);
        $pesertaId  = $request->get('peserta_id');

        $query = MagangAbsensi::with('peserta')
            ->orderByDesc('tanggal')
            ->orderBy('magang_peserta_id');

        if ($tanggal) {
            $query->whereDate('tanggal', $tanggal);
        } else {
            $query->whereYear('tanggal', $tahun)
                  ->when($bulan, fn($q) => $q->whereMonth('tanggal', $bulan));
        }

        if ($pesertaId) {
            $query->where('magang_peserta_id', $pesertaId);
        }

        $absensi = $query->get();

        $bulanList = collect(range(1, 12))->mapWithKeys(fn($m) => [
            $m => Carbon::create($tahun, $m)->locale('id')->monthName,
        ]);

        return view('magang.rekap', compact(
            'absensi', 'pesertaList', 'pesertaId',
            'tanggal', 'bulan', 'tahun', 'bulanList'
        ));
    }

    public function rekapExport(Request $request)
    {
        $today      = today();
        $tanggal    = $request->get('tanggal');
        $bulan      = $request->get('bulan') !== null && $request->get('bulan') !== '' ? (int) $request->get('bulan') : null;
        $tahun      = (int) $request->get('tahun', $today->year);
        $pesertaId  = $request->get('peserta_id');

        $query = MagangAbsensi::with('peserta')
            ->orderByDesc('tanggal')
            ->orderBy('magang_peserta_id');

        if ($tanggal) {
            $query->whereDate('tanggal', $tanggal);
        } else {
            $query->whereYear('tanggal', $tahun)
                  ->when($bulan, fn($q) => $q->whereMonth('tanggal', $bulan));
        }

        if ($pesertaId) {
            $query->where('magang_peserta_id', $pesertaId);
        }

        $absensi = $query->get();

        $fileSuffix = $tanggal ?: ($bulan ? Carbon::create($tahun, $bulan)->locale('id')->monthName . "-{$tahun}" : "Semua-{$tahun}");
        $filename   = "rekap-magang-{$fileSuffix}.csv";

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($absensi) {
            $out = fopen('php://output', 'w');
            fprintf($out, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($out, ['Tanggal', 'Nama', 'Departemen', 'Jam Masuk', 'Jam Pulang', 'Status', 'Kegiatan']);

            foreach ($absensi as $ab) {
                fputcsv($out, [
                    $ab->tanggal->format('d/m/Y'),
                    $ab->peserta->nama ?? '-',
                    $ab->peserta->departemen ?? '-',
                    $ab->jam_masuk ? substr($ab->jam_masuk, 0, 5) : '-',
                    $ab->jam_pulang ? substr($ab->jam_pulang, 0, 5) : '-',
                    $ab->status === 'lengkap' ? ($ab->tipe === 'masuk_saja' ? 'Masuk Saja' : ($ab->tipe === 'pulang_saja' ? 'Pulang Saja' : 'Lengkap')) : ucfirst($ab->status),
                    $ab->kegiatan ?? '-',
                ]);
            }

            fclose($out);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function rekapUnitPin(Request $request)
    {
        $pin = $request->input('pin');
        if ($pin === config('magang.rekap_pin')) {
            $request->session()->put('rekap_pin_verified', true);
            return redirect($request->input('redirect', route('magang.rekap.unit')));
        }

        return back()->with('pin_error', 'PIN salah');
    }

    public function rekapUnit(Request $request, ?string $departemen = null)
    {
        if (!$request->session()->get('rekap_pin_verified')) {
            $deptList = MagangPeserta::where('aktif', true)
                ->distinct()->orderBy('departemen')->pluck('departemen');
            return view('magang.rekap-unit-pin', [
                'departemen' => $departemen ? strtoupper($departemen) : null,
                'deptList'   => $deptList,
                'redirect'   => $request->fullUrl(),
            ]);
        }

        $departemen = $departemen ? strtoupper($departemen) : null;
        $deptList   = MagangPeserta::where('aktif', true)
            ->distinct()->orderBy('departemen')->pluck('departemen');

        if ($departemen && !$deptList->contains($departemen)) {
            abort(404, 'Unit tidak ditemukan.');
        }

        $today   = today();
        $tanggal = $request->get('tanggal');
        $bulan   = $request->get('bulan') !== null && $request->get('bulan') !== '' ? (int) $request->get('bulan') : null;
        $tahun   = (int) $request->get('tahun', $today->year);

        $query = MagangAbsensi::with('peserta')
            ->whereHas('peserta', fn($q) => $q->where('aktif', true))
            ->orderByDesc('tanggal')
            ->orderBy('magang_peserta_id');

        if ($departemen) {
            $pesertaIds = MagangPeserta::where('aktif', true)
                ->where('departemen', $departemen)->pluck('id');
            $query->whereIn('magang_peserta_id', $pesertaIds);
        }

        if ($tanggal) {
            $query->whereDate('tanggal', $tanggal);
        } else {
            $query->whereYear('tanggal', $tahun)
                  ->when($bulan, fn($q) => $q->whereMonth('tanggal', $bulan));
        }

        $absensi = $query->get();

        $bulanList = collect(range(1, 12))->mapWithKeys(fn($m) => [
            $m => Carbon::create($tahun, $m)->locale('id')->monthName,
        ]);

        return view('magang.rekap-unit', compact(
            'absensi', 'departemen', 'deptList', 'tanggal', 'bulan', 'tahun', 'bulanList'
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

        $request->validate([
            'foto'        => ['required', 'image', 'max:5120'],
            'masuk_saja'  => ['nullable', 'boolean'],
            'kegiatan'    => ['nullable', 'string', 'max:1000'],
        ]);

        $today = today();

        $absensi = MagangAbsensi::firstOrCreate(
            ['magang_peserta_id' => $verified['id'], 'tanggal' => $today],
            ['jam_masuk' => null, 'jam_pulang' => null, 'kegiatan' => null]
        );

        if ($absensi->jam_masuk) {
            return back()->with('error', 'Sudah absen masuk hari ini.');
        }

        $data = [
            'jam_masuk'  => now()->format('H:i:s'),
            'foto_masuk' => $this->compressAndStore($request->file('foto')),
        ];

        if ($request->boolean('masuk_saja')) {
            $data['tipe'] = 'masuk_saja';
            $data['kegiatan'] = $request->kegiatan;
        }

        $absensi->update($data);

        return back()->with('success', 'Absen masuk berhasil pukul ' . now()->format('H:i') . '.');
    }

    public function absenPulang(Request $request)
    {
        $verified = session('magang_verified');
        if (!$verified) return redirect()->route('magang.absen');

        $request->validate([
            'kegiatan'     => 'required|string|max:1000',
            'foto'         => ['required', 'image', 'max:5120'],
            'pulang_saja'  => ['nullable', 'boolean'],
        ]);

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

        $data = [
            'jam_pulang'   => now()->format('H:i:s'),
            'kegiatan'     => $request->kegiatan,
            'foto_pulang'  => $this->compressAndStore($request->file('foto')),
        ];

        if ($request->boolean('pulang_saja')) {
            $data['tipe'] = 'pulang_saja';
        }

        $absensi->update($data);

        return back()->with('success', 'Absen pulang berhasil pukul ' . now()->format('H:i') . '.');
    }

    public function destroy(MagangAbsensi $absensi)
    {
        if ($absensi->foto_masuk) {
            Storage::disk('public')->delete($absensi->foto_masuk);
        }
        if ($absensi->foto_pulang) {
            Storage::disk('public')->delete($absensi->foto_pulang);
        }

        $absensi->delete();

        return back()->with('success', 'Data absensi berhasil dihapus.');
    }

    public function absenLogout()
    {
        session()->forget('magang_verified');
        return redirect()->route('magang.absen');
    }
}
