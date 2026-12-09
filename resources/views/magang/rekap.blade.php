<x-layouts.app title="Rekapitulasi Magang">

    <style>
        @media print {
            nav, header, .no-print { display: none !important; }
            body { background: white !important; }
            .print-header { display: block !important; }
            table { font-size: 11px; }
            th, td { padding: 6px 8px !important; }
            .badge-print { border: 1px solid #ccc; border-radius: 4px; padding: 1px 4px; }
        }
        .print-header { display: none; }
    </style>

    <div class="space-y-5">

        {{-- Header + Cetak --}}
        <div class="flex items-center justify-between no-print">
            <div>
                <h1 class="text-xl font-bold text-gray-900">Rekapitulasi Magang</h1>
                <p class="text-sm text-gray-500 mt-0.5">SMK Manbaul Ulum Kebomas · UMG</p>
            </div>
            <div class="flex items-center gap-3">
                <button type="button" onclick="window.print()"
                    class="px-4 py-1.5 bg-blue-900 text-white text-sm font-medium rounded-lg hover:bg-blue-950 transition flex items-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                    </svg>
                    Cetak PDF
                </button>
                <a href="{{ route('magang.dashboard') }}" class="text-sm font-medium text-blue-700 hover:text-blue-900 transition">← Dashboard</a>
            </div>
        </div>

        {{-- Filter --}}
        <form method="GET" class="bg-white rounded-xl border border-gray-200 p-4 flex flex-wrap gap-3 items-end no-print">
            <div>
                <label class="text-xs font-medium text-gray-500 block mb-1">Nama Peserta</label>
                <select name="peserta_id" class="text-sm border border-gray-300 rounded-lg px-3 py-1.5 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">Semua Peserta</option>
                    @foreach($pesertaList as $p)
                        <option value="{{ $p->id }}" @selected($pesertaId == $p->id)>{{ $p->nama }}</option>
                    @endforeach
                </select>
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
        </form>

        {{-- Print Header (hanya tampil saat cetak) --}}
        <div class="print-header">
            <p class="font-bold text-lg">Rekapitulasi Absensi Prakerin</p>
            <p class="text-sm">SMK Manbaul Ulum Kebomas · Universitas Muhammadiyah Gresik (UMG)</p>
            <p class="text-sm">
                {{ $pesertaId ? ($pesertaList->find($pesertaId)?->nama ?? '') : 'Semua Peserta' }} ·
                {{ $bulan ? ($bulanList[$bulan] . ' ' . $tahun) : 'Semua Bulan ' . $tahun }}
            </p>
            <hr class="my-2">
        </div>

        {{-- Tabel --}}
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-gray-50 text-xs font-semibold text-gray-500 uppercase tracking-wide">
                            <th class="px-4 py-3 text-left">Tanggal</th>
                            @if(!$pesertaId)
                            <th class="px-4 py-3 text-left">Nama</th>
                            <th class="px-4 py-3 text-left hidden sm:table-cell">Departemen</th>
                            @endif
                            <th class="px-4 py-3 text-center">Masuk</th>
                            <th class="px-4 py-3 text-center">Pulang</th>
                            <th class="px-4 py-3 text-center hidden sm:table-cell">Durasi</th>
                            <th class="px-4 py-3 text-center">Status</th>
                            <th class="px-4 py-3 text-left">Kegiatan</th>
                            <th class="px-4 py-3 text-center no-print">Foto</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($absensi as $ab)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-4 py-2.5 text-gray-700 whitespace-nowrap">
                                {{ $ab->tanggal->translatedFormat('d M Y') }}
                            </td>
                            @if(!$pesertaId)
                            <td class="px-4 py-2.5 font-medium text-gray-800">{{ $ab->peserta->nama ?? '-' }}</td>
                            <td class="px-4 py-2.5 text-gray-500 hidden sm:table-cell">{{ $ab->peserta->departemen ?? '-' }}</td>
                            @endif
                            <td class="px-4 py-2.5 text-center text-gray-700 font-mono text-xs">
                                {{ $ab->jam_masuk ? substr($ab->jam_masuk, 0, 5) : '—' }}
                            </td>
                            <td class="px-4 py-2.5 text-center text-gray-700 font-mono text-xs">
                                {{ $ab->jam_pulang ? substr($ab->jam_pulang, 0, 5) : '—' }}
                            </td>
                            <td class="px-4 py-2.5 text-center text-gray-500 text-xs hidden sm:table-cell">
                                {{ $ab->durasi ?? '—' }}
                            </td>
                            <td class="px-4 py-2.5 text-center">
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
                            <td class="px-4 py-2.5 text-gray-500 text-xs" title="{{ $ab->kegiatan }}">
                                {{ $ab->kegiatan ?? '—' }}
                            </td>
                            <td class="px-4 py-2.5 text-center no-print">
                                @if($ab->foto)
                                    <a href="{{ asset('storage/' . $ab->foto) }}" target="_blank" class="text-blue-600 hover:text-blue-800">
                                        <svg class="w-5 h-5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    </a>
                                @else
                                    <span class="text-gray-300">—</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="px-4 py-10 text-center text-gray-400 text-sm">Tidak ada data untuk filter ini.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($absensi->count())
            <div class="px-4 py-2 border-t border-gray-100 bg-gray-50 text-xs text-gray-400 text-right no-print">
                {{ $absensi->count() }} record
            </div>
            @endif
        </div>

    </div>
</x-layouts.app>
