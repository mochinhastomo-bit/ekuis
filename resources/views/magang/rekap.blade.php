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
        .foto-thumb { width: 2.5rem; height: 2.5rem; object-fit: cover; display: block; }
        .foto-btn { width: 2.5rem; height: 2.5rem; flex-shrink: 0; border-radius: 0.375rem; overflow: hidden; cursor: pointer; border: 1px solid #e5e7eb; background: none; padding: 0; }
        .foto-btn:hover { border-color: #60a5fa; }
        .foto-placeholder { width: 2.5rem; height: 2.5rem; flex-shrink: 0; border-radius: 0.375rem; background: #f3f4f6; display: flex; align-items: center; justify-content: center; color: #d1d5db; font-size: 0.75rem; }
    </style>

    <div class="space-y-5" x-data="{ modalImg: null }">

        {{-- Header + Cetak --}}
        <div class="flex items-center justify-between no-print">
            <div>
                <h1 class="text-xl font-bold text-gray-900">Rekapitulasi Magang</h1>
                <p class="text-sm text-gray-500 mt-0.5">SMK Manbaul Ulum Kebomas · UMG</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('magang.rekap.export', request()->query()) }}"
                    class="px-4 py-1.5 bg-green-600 text-white text-sm font-medium rounded-lg hover:bg-green-700 transition flex items-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    Export CSV
                </a>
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
                            @endif
                            <th class="px-4 py-3 text-center">Jam</th>
                            <th class="px-4 py-3 text-center">Status</th>
                            <th class="px-4 py-3 text-left">Kegiatan</th>
                            <th class="px-4 py-3 text-center no-print">Foto</th>
                            @if(auth()->user()?->role === 'dosen')
                            <th class="px-4 py-3 text-center no-print">Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($absensi as $ab)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-4 py-2.5 text-gray-700 whitespace-nowrap">
                                {{ $ab->tanggal->translatedFormat('d M Y') }}
                            </td>
                            @if(!$pesertaId)
                            <td class="px-4 py-2.5">
                                <p class="font-medium text-gray-800">{{ $ab->peserta->nama ?? '-' }}</p>
                                <p class="text-xs text-gray-400">{{ $ab->peserta->departemen ?? '-' }}</p>
                            </td>
                            @endif
                            <td class="px-4 py-2.5 text-center text-gray-700 font-mono text-xs leading-relaxed">
                                {{ $ab->jam_masuk ? substr($ab->jam_masuk, 0, 5) : '—' }}<br>
                                {{ $ab->jam_pulang ? substr($ab->jam_pulang, 0, 5) : '—' }}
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
                            @if(auth()->user()?->role === 'dosen')
                            <td class="px-4 py-2.5 text-center no-print">
                                <form method="POST" action="{{ route('magang.absensi.destroy', $ab) }}"
                                      onsubmit="return confirm('Hapus absensi {{ $ab->peserta->nama ?? '' }} tanggal {{ $ab->tanggal->format('d/m/Y') }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-400 hover:text-red-600 transition" title="Hapus">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                            </td>
                            @endif
                        </tr>
                        @empty
                        <tr>
                            <td colspan="10" class="px-4 py-10 text-center text-gray-400 text-sm">Tidak ada data untuk filter ini.</td>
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

    </div>
</x-layouts.app>
