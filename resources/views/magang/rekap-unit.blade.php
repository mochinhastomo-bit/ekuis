<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Rekap {{ $departemen ?? 'Semua Unit' }} · Mochin-Kuis</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @media print {
            .no-print { display: none !important; }
            body { background: white !important; }
            table { font-size: 11px; }
            th, td { padding: 6px 8px !important; }
            .badge-print { border: 1px solid #ccc; border-radius: 4px; padding: 1px 4px; }
        }
        .foto-thumb { width: 2.5rem; height: 2.5rem; object-fit: cover; display: block; }
        .foto-btn { width: 2.5rem; height: 2.5rem; flex-shrink: 0; border-radius: 0.375rem; overflow: hidden; cursor: pointer; border: 1px solid #e5e7eb; background: none; padding: 0; }
        .foto-btn:hover { border-color: #60a5fa; }
        .foto-placeholder { width: 2.5rem; height: 2.5rem; flex-shrink: 0; border-radius: 0.375rem; background: #f3f4f6; display: flex; align-items: center; justify-content: center; color: #d1d5db; font-size: 0.75rem; }
    </style>
</head>
<body class="bg-slate-100 min-h-screen">

    <header class="bg-blue-900 text-white px-4 py-3">
        <p class="text-xs text-blue-300">SMK Manbaul Ulum Kebomas · UMG</p>
        <p class="font-semibold text-sm">Rekap Prakerin — {{ $departemen ?? 'Semua Unit' }}</p>
    </header>

    <main class="max-w-4xl mx-auto px-4 py-6 space-y-4" x-data="{ modalImg: null }">

        {{-- Filter --}}
        <form method="GET" action="{{ route('magang.rekap.unit', $departemen ? ['departemen' => $departemen] : []) }}"
              class="bg-white rounded-xl border border-gray-200 p-4 flex flex-wrap gap-3 items-end no-print"
              x-data="{ unit: '{{ $departemen ?? '' }}' }"
              @submit.prevent="window.location.href = '{{ url('magang/rekap-publik') }}/' + (unit || '') + '?' + new URLSearchParams(new FormData($el)).toString()">
            <div>
                <label class="text-xs font-medium text-gray-500 block mb-1">Unit</label>
                <select x-model="unit" class="text-sm border border-gray-300 rounded-lg px-3 py-1.5 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">Semua Unit</option>
                    @foreach($deptList as $d)
                        <option value="{{ strtolower($d) }}" @selected($departemen === $d)>{{ $d }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="text-xs font-medium text-gray-500 block mb-1">Tanggal</label>
                <input type="date" name="tanggal" value="{{ $tanggal ?? '' }}"
                    class="text-sm border border-gray-300 rounded-lg px-3 py-1.5 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
            <div>
                <label class="text-xs font-medium text-gray-500 block mb-1">Bulan</label>
                <select name="bulan" class="text-sm border border-gray-300 rounded-lg px-3 py-1.5 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="" @selected(!$bulan)>Semua Bulan</option>
                    @foreach($bulanList as $n => $nama)
                        <option value="{{ $n }}" @selected($bulan == $n)>{{ $nama }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="text-xs font-medium text-gray-500 block mb-1">Tahun</label>
                <select name="tahun" class="text-sm border border-gray-300 rounded-lg px-3 py-1.5 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    @foreach([2026, 2027] as $y)
                        <option value="{{ $y }}" @selected($tahun == $y)>{{ $y }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="px-4 py-1.5 bg-blue-700 text-white text-sm font-medium rounded-lg hover:bg-blue-800 transition">Tampilkan</button>
            <button type="button" onclick="window.print()" class="px-4 py-1.5 bg-gray-600 text-white text-sm font-medium rounded-lg hover:bg-gray-700 transition no-print">Cetak</button>
        </form>

        {{-- Tabel --}}
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-gray-50 text-xs font-semibold text-gray-500 uppercase tracking-wide">
                            <th class="px-4 py-3 text-left">Tanggal</th>
                            <th class="px-4 py-3 text-left">Nama</th>
                            <th class="px-4 py-3 text-center">Jam</th>
                            <th class="px-4 py-3 text-left">Kegiatan</th>
                            <th class="px-4 py-3 text-center no-print">Foto</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($absensi as $ab)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-4 py-2.5 whitespace-nowrap">
                                <p class="text-gray-700">{{ $ab->tanggal->translatedFormat('d M Y') }}</p>
                                @if($ab->status === 'lengkap')
                                    <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-700 badge-print">
                                        {{ $ab->tipe === 'masuk_saja' ? 'Masuk Saja' : ($ab->tipe === 'pulang_saja' ? 'Pulang Saja' : 'Lengkap') }}
                                    </span>
                                @elseif($ab->status === 'masuk')
                                    <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-700 badge-print">Masuk</span>
                                @elseif($ab->status === 'pulang')
                                    <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-700 badge-print">Pulang</span>
                                @endif
                            </td>
                            <td class="px-4 py-2.5">
                                <p class="font-medium text-gray-800">{{ $ab->peserta->nama ?? '-' }}</p>
                                <p class="text-xs text-gray-400">{{ $ab->peserta->kelas ?? '' }}</p>
                            </td>
                            <td class="px-4 py-2.5 text-center text-gray-700 font-mono text-xs leading-relaxed">
                                {{ $ab->jam_masuk ? substr($ab->jam_masuk, 0, 5) : '—' }}<br>
                                {{ $ab->jam_pulang ? substr($ab->jam_pulang, 0, 5) : '—' }}
                            </td>
                            <td class="px-4 py-2.5 text-gray-500 text-xs">
                                {{ $ab->kegiatan ?? '—' }}
                            </td>
                            <td class="px-4 py-2.5 no-print">
                                <div class="flex items-center justify-center gap-1.5">
                                    @if($ab->foto_masuk)
                                        <button type="button" @click="modalImg = '{{ asset('storage/' . $ab->foto_masuk) }}'" title="Foto Masuk" class="foto-btn">
                                            <img src="{{ asset('storage/' . $ab->foto_masuk) }}" alt="Masuk" class="foto-thumb">
                                        </button>
                                    @else
                                        <span class="foto-placeholder">M</span>
                                    @endif
                                    @if($ab->foto_pulang)
                                        <button type="button" @click="modalImg = '{{ asset('storage/' . $ab->foto_pulang) }}'" title="Foto Pulang" class="foto-btn">
                                            <img src="{{ asset('storage/' . $ab->foto_pulang) }}" alt="Pulang" class="foto-thumb">
                                        </button>
                                    @else
                                        <span class="foto-placeholder">P</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-4 py-10 text-center text-gray-400 text-sm">Tidak ada data untuk filter ini.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($absensi->count())
            <div class="px-4 py-2 border-t border-gray-100 bg-gray-50 text-xs text-gray-400 text-right">
                {{ $absensi->count() }} record
            </div>
            @endif
        </div>

        {{-- Modal Foto --}}
        <div x-show="modalImg" x-transition.opacity
             @click="modalImg = null" @keydown.escape.window="modalImg = null"
             class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-6 no-print">
            <div @click.stop class="relative">
                <img :src="modalImg" class="rounded-xl shadow-2xl" style="max-width: min(90vw, 28rem); max-height: 70vh; object-fit: contain;">
                <button @click="modalImg = null"
                    class="absolute -top-3 -right-3 w-8 h-8 bg-white rounded-full shadow-lg flex items-center justify-center text-gray-500 hover:text-gray-800 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        </div>

    </main>
</body>
</html>
