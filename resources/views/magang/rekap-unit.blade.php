<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Rekap {{ $departemen ?? 'Semua Unit' }} · Mochin-Kuis</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .foto-thumb { width: 3rem; height: 3rem; object-fit: cover; border-radius: 0.5rem; }
        .foto-btn { width: 3rem; height: 3rem; flex-shrink: 0; border-radius: 0.5rem; overflow: hidden; cursor: pointer; border: 1px solid #e5e7eb; background: none; padding: 0; }
        .foto-btn:hover { border-color: #60a5fa; }
        .foto-placeholder { width: 3rem; height: 3rem; flex-shrink: 0; border-radius: 0.5rem; background: #f3f4f6; display: flex; align-items: center; justify-content: center; color: #d1d5db; font-size: 0.7rem; font-weight: 600; }
    </style>
</head>
<body class="bg-slate-100 min-h-screen">

    <header class="bg-blue-900 text-white px-4 py-3">
        <p class="text-xs text-blue-300">SMK Manbaul Ulum Kebomas · UMG</p>
        <p class="font-semibold text-sm">Rekap Prakerin — {{ $departemen ?? 'Semua Unit' }}</p>
    </header>

    <main class="max-w-2xl mx-auto px-4 py-5 space-y-4" x-data="{ modalImg: null }">

        {{-- Filter Unit --}}
        <div class="flex flex-wrap gap-2 items-center" x-data="{ unit: '{{ strtolower($departemen ?? '') }}' }">
            <a href="{{ route('magang.rekap.unit') }}"
               class="px-3 py-1.5 rounded-full text-xs font-medium transition {{ !$departemen ? 'bg-blue-700 text-white' : 'bg-white text-gray-600 border border-gray-200 hover:bg-gray-50' }}">
                Semua
            </a>
            @foreach($deptList as $d)
                <a href="{{ route('magang.rekap.unit', strtolower($d)) }}"
                   class="px-3 py-1.5 rounded-full text-xs font-medium transition {{ $departemen === $d ? 'bg-blue-700 text-white' : 'bg-white text-gray-600 border border-gray-200 hover:bg-gray-50' }}">
                    {{ $d }}
                </a>
            @endforeach
        </div>

        {{-- Cards --}}
        <div class="space-y-3">
            @forelse($pesertaAll as $p)
                @php $ab = $absensi->get($p->id); @endphp
                <div class="bg-white rounded-xl border border-gray-200 p-4">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex-1 min-w-0">
                            <p class="font-semibold text-gray-900">{{ $p->nama }}</p>
                            <p class="text-xs text-gray-400">{{ $p->kelas ?? '' }} · {{ $p->departemen }}</p>
                        </div>
                        @if($ab)
                            @if($ab->status === 'lengkap')
                                <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-700 whitespace-nowrap">
                                    {{ $ab->tipe === 'masuk_saja' ? 'Masuk Saja' : ($ab->tipe === 'pulang_saja' ? 'Pulang Saja' : 'Lengkap') }}
                                </span>
                            @elseif($ab->status === 'masuk')
                                <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-700">Masuk</span>
                            @elseif($ab->status === 'pulang')
                                <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-700">Pulang</span>
                            @endif
                        @else
                            <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-400">Belum Absen</span>
                        @endif
                    </div>

                    @if($ab)
                    <div class="mt-3 pt-3 border-t border-gray-100">
                        <div class="flex items-center gap-4 text-xs text-gray-500">
                            <span>{{ $ab->tanggal->translatedFormat('d M Y') }}</span>
                            <span class="font-mono">
                                {{ $ab->jam_masuk ? substr($ab->jam_masuk, 0, 5) : '—' }}
                                →
                                {{ $ab->jam_pulang ? substr($ab->jam_pulang, 0, 5) : '—' }}
                            </span>
                        </div>
                        @if($ab->kegiatan)
                            <p class="text-xs text-gray-500 mt-1.5">{{ $ab->kegiatan }}</p>
                        @endif
                        <div class="flex items-center gap-2 mt-2">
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
                    </div>
                    @endif
                </div>
            @empty
                <div class="text-center text-gray-400 text-sm py-10">Tidak ada peserta aktif.</div>
            @endforelse
        </div>

        <div class="text-center text-xs text-gray-400 py-2">{{ $pesertaAll->count() }} peserta</div>

        {{-- Modal Foto --}}
        <div x-show="modalImg" x-transition.opacity
             @click="modalImg = null" @keydown.escape.window="modalImg = null"
             class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-6">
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
