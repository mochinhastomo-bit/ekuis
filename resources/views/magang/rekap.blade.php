<x-layouts.app title="Rekapitulasi Magang">
    <div class="space-y-5">

        {{-- Header --}}
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-xl font-bold text-gray-900">Rekapitulasi Magang</h1>
                <p class="text-sm text-gray-500 mt-0.5">SMK Muhammadiyah · UMG</p>
            </div>
            <a href="{{ route('magang.dashboard') }}" class="text-sm font-medium text-blue-700 hover:text-blue-900 transition">← Dashboard</a>
        </div>

        {{-- Filter --}}
        <form method="GET" class="bg-white rounded-xl border border-gray-200 p-4 flex flex-wrap gap-3 items-end">
            <div>
                <label class="text-xs font-medium text-gray-500 block mb-1">Peserta</label>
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

        {{-- Ringkasan --}}
        @if($ringkasan->count())
        <div class="grid grid-cols-2 sm:grid-cols-{{ min(5, $ringkasan->count()) }} gap-3">
            @foreach($ringkasan as $pid => $r)
            <div class="bg-white rounded-xl border border-gray-200 p-3 text-center">
                <p class="text-xs text-gray-500 truncate">{{ $r['nama'] }}</p>
                <p class="text-xl font-bold text-blue-700 mt-1">{{ $r['hadir'] }}</p>
                <p class="text-xs text-gray-400">{{ $r['lengkap'] }} lengkap</p>
            </div>
            @endforeach
        </div>
        @endif

        {{-- Tabel --}}
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-gray-50 text-xs font-semibold text-gray-500 uppercase tracking-wide">
                            <th class="px-4 py-3 text-left">Tanggal</th>
                            <th class="px-4 py-3 text-left">Nama</th>
                            <th class="px-4 py-3 text-left hidden sm:table-cell">Departemen</th>
                            <th class="px-4 py-3 text-center">Masuk</th>
                            <th class="px-4 py-3 text-center">Pulang</th>
                            <th class="px-4 py-3 text-center hidden sm:table-cell">Durasi</th>
                            <th class="px-4 py-3 text-center">Status</th>
                            <th class="px-4 py-3 text-left hidden lg:table-cell">Kegiatan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($absensi as $ab)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-4 py-2.5 text-gray-700 whitespace-nowrap">
                                {{ $ab->tanggal->translatedFormat('d M Y') }}
                            </td>
                            <td class="px-4 py-2.5 font-medium text-gray-800">{{ $ab->peserta->nama ?? '-' }}</td>
                            <td class="px-4 py-2.5 text-gray-500 hidden sm:table-cell">{{ $ab->peserta->departemen ?? '-' }}</td>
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
                                    <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-700">Lengkap</span>
                                @elseif($ab->status === 'masuk')
                                    <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-700">Masuk</span>
                                @elseif($ab->status === 'pulang')
                                    <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-700">Pulang</span>
                                @endif
                            </td>
                            <td class="px-4 py-2.5 text-gray-500 text-xs max-w-xs truncate hidden lg:table-cell" title="{{ $ab->kegiatan }}">
                                {{ $ab->kegiatan ?? '—' }}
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
            <div class="px-4 py-2 border-t border-gray-100 bg-gray-50 text-xs text-gray-400 text-right">
                {{ $absensi->count() }} record
            </div>
            @endif
        </div>

    </div>
</x-layouts.app>
