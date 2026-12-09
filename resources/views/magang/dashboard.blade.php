<x-layouts.app title="Dashboard Magang">
    <div class="space-y-6">

        {{-- Header --}}
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-xl font-bold text-gray-900">Dashboard Magang</h1>
                <p class="text-sm text-gray-500 mt-0.5">SMK Manbaul Ulum Kebomas · UMG · {{ $today->translatedFormat('l, d F Y') }}</p>
            </div>
            <a href="{{ route('magang.rekap') }}" class="text-sm font-medium text-blue-700 hover:text-blue-900 transition">Rekapitulasi →</a>
        </div>

        {{-- Stat Cards --}}
        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 sm:gap-4">
            <div class="bg-white rounded-xl border border-gray-200 p-4">
                <p class="text-xs text-gray-500 font-medium">Total Peserta</p>
                <p class="text-2xl font-bold text-gray-900 mt-1">{{ $totalPeserta }}</p>
                <p class="text-xs text-gray-400 mt-0.5">aktif</p>
            </div>
            <div class="bg-white rounded-xl border border-gray-200 p-4">
                <p class="text-xs text-gray-500 font-medium">Hadir Hari Ini</p>
                <p class="text-2xl font-bold text-green-600 mt-1">{{ $hadirHariIni }}</p>
                <p class="text-xs text-gray-400 mt-0.5">dari {{ $totalPeserta }} peserta</p>
            </div>
            <div class="bg-white rounded-xl border border-gray-200 p-4 col-span-2 sm:col-span-1">
                <p class="text-xs text-gray-500 font-medium">Link Absen</p>
                <p class="text-sm font-mono text-blue-700 mt-1 truncate">/magang/absen</p>
                <a href="{{ route('magang.absen') }}" target="_blank" class="text-xs text-blue-500 hover:underline mt-0.5 inline-block">Buka halaman →</a>
            </div>
        </div>

        {{-- Status Hari Ini --}}
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden" x-data="{ lightbox: null }">
            <div class="px-4 py-3 border-b border-gray-100">
                <h2 class="text-sm font-semibold text-gray-700">Status Hari Ini</h2>
            </div>
            <div class="divide-y divide-gray-50">
                @foreach($peserta as $p)
                    @php $ab = $absensiHariIni[$p->id] ?? null; @endphp
                    <div class="flex items-center justify-between px-4 py-3 gap-3">
                        <div class="min-w-0">
                            <p class="text-sm font-medium text-gray-800">{{ $p->nama }}</p>
                            <p class="text-xs text-gray-400">{{ $p->departemen }} · {{ $p->kelas }}</p>
                        </div>
                        <div class="flex items-center gap-3 shrink-0">
                            {{-- Thumbnail foto masuk --}}
                            @if($ab && $ab->foto_masuk)
                                <button @click="lightbox = '{{ asset('storage/' . $ab->foto_masuk) }}'"
                                    class="relative group" title="Foto Masuk">
                                    <img src="{{ asset('storage/' . $ab->foto_masuk) }}"
                                        class="w-10 h-10 rounded-lg object-cover border-2 border-yellow-300 hover:border-yellow-500 transition">
                                    <span class="absolute -bottom-1 -right-1 text-[9px] bg-yellow-400 text-white rounded px-0.5 font-bold leading-tight">M</span>
                                </button>
                            @else
                                <div class="w-10 h-10 rounded-lg bg-gray-100 border-2 border-dashed border-gray-200 flex items-center justify-center" title="Belum ada foto masuk">
                                    <span class="text-[9px] text-gray-300 font-bold">M</span>
                                </div>
                            @endif
                            {{-- Thumbnail foto pulang --}}
                            @if($ab && $ab->foto_pulang)
                                <button @click="lightbox = '{{ asset('storage/' . $ab->foto_pulang) }}'"
                                    class="relative group" title="Foto Pulang">
                                    <img src="{{ asset('storage/' . $ab->foto_pulang) }}"
                                        class="w-10 h-10 rounded-lg object-cover border-2 border-blue-300 hover:border-blue-500 transition">
                                    <span class="absolute -bottom-1 -right-1 text-[9px] bg-blue-500 text-white rounded px-0.5 font-bold leading-tight">P</span>
                                </button>
                            @else
                                <div class="w-10 h-10 rounded-lg bg-gray-100 border-2 border-dashed border-gray-200 flex items-center justify-center" title="Belum ada foto pulang">
                                    <span class="text-[9px] text-gray-300 font-bold">P</span>
                                </div>
                            @endif
                            {{-- Status badge --}}
                            <div class="text-right">
                                @if($ab)
                                    <div class="flex flex-col items-end gap-0.5">
                                        <span class="text-xs text-gray-500">
                                            {{ $ab->jam_masuk ? substr($ab->jam_masuk, 0, 5) : '--:--' }}
                                            → {{ $ab->jam_pulang ? substr($ab->jam_pulang, 0, 5) : '--:--' }}
                                        </span>
                                        @if($ab->jam_masuk && $ab->jam_pulang)
                                            <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-700">Lengkap</span>
                                        @elseif($ab->jam_masuk)
                                            <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-700">Masuk</span>
                                        @else
                                            <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-700">Pulang</span>
                                        @endif
                                    </div>
                                @else
                                    <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-500">Belum</span>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Lightbox --}}
            <div x-show="lightbox" x-cloak
                class="fixed inset-0 z-50 flex items-center justify-center bg-black/70"
                @click="lightbox = null" @keydown.escape.window="lightbox = null">
                <img :src="lightbox" class="rounded-xl shadow-2xl" style="max-width: min(90vw, 28rem); max-height: 70vh; object-fit: contain;">
            </div>
        </div>

        {{-- Grafik + Kehadiran Bulan Ini --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

            {{-- Grafik 4 minggu --}}
            <div class="bg-white rounded-xl border border-gray-200 p-4">
                <h2 class="text-sm font-semibold text-gray-700 mb-3">Kehadiran 4 Minggu Terakhir</h2>
                <div class="relative h-48">
                    <canvas id="grafikMinggu"></canvas>
                </div>
            </div>

            {{-- Kehadiran bulan ini per peserta --}}
            <div class="bg-white rounded-xl border border-gray-200 p-4">
                <h2 class="text-sm font-semibold text-gray-700 mb-3">Kehadiran Bulan Ini</h2>
                <div class="space-y-2.5">
                    @foreach($peserta as $p)
                        @php $jml = $kehadiranBulan[$p->id] ?? 0; @endphp
                        <div>
                            <div class="flex justify-between text-xs text-gray-600 mb-1">
                                <span class="truncate max-w-[140px]">{{ $p->nama }}</span>
                                <span class="font-medium">{{ $jml }} hari</span>
                            </div>
                            <div class="h-2 bg-gray-100 rounded-full overflow-hidden">
                                <div class="h-full bg-blue-500 rounded-full transition-all"
                                    style="width: {{ $jml > 0 ? min(100, ($jml / 26) * 100) : 0 }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script>
        new Chart(document.getElementById('grafikMinggu'), {
            type: 'bar',
            data: {
                labels: @json($grafikLabels),
                datasets: [{
                    label: 'Total Absensi',
                    data: @json($grafikData),
                    backgroundColor: '#3b82f6',
                    borderRadius: 6,
                }]
            },
            options: {
                responsive: true, maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, ticks: { stepSize: 1 }, grid: { color: '#f1f5f9' } },
                    x: { grid: { display: false }, ticks: { font: { size: 10 } } }
                }
            }
        });
    </script>
    @endpush
</x-layouts.app>
