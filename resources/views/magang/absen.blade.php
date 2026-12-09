<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Absen Magang · Mochin-Kuis</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 min-h-screen flex flex-col">

    <header class="bg-blue-900 text-white px-4 py-3 flex items-center justify-between">
        <div>
            <p class="text-xs text-blue-300">SMK Manbaul Ulum Kebomas · UMG</p>
            <p class="font-semibold text-sm">Absen Prakerin</p>
        </div>
        <div class="text-right text-xs text-blue-200" id="jam-live">--:--</div>
    </header>

    <main class="flex-1 px-4 py-6 max-w-md mx-auto w-full space-y-4">

        {{-- Toast --}}
        @if(session('success') || session('error'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
             x-transition class="rounded-xl px-4 py-3 text-sm font-medium flex items-center gap-2
             {{ session('error') ? 'bg-red-50 border border-red-200 text-red-700' : 'bg-green-50 border border-green-200 text-green-700' }}">
            @if(session('error'))
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            @else
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            @endif
            {{ session('success') ?? session('error') }}
        </div>
        @endif

        @if(!$verified)
        {{-- Form Verifikasi PIN --}}
        <div class="bg-white rounded-2xl border border-gray-200 p-5 shadow-sm">
            <h2 class="text-base font-semibold text-gray-800 mb-1">Masuk dengan PIN</h2>
            <p class="text-xs text-gray-400 mb-4">Pilih nama dan masukkan PIN 4 digit kamu.</p>

            <form method="POST" action="{{ route('magang.absen.verify') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="text-xs font-medium text-gray-600 block mb-1.5">Nama</label>
                    <select name="peserta_id" required
                        class="w-full border border-gray-300 rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('peserta_id') border-red-400 @enderror">
                        <option value="">-- Pilih nama --</option>
                        @foreach($peserta as $p)
                            <option value="{{ $p->id }}" @selected(old('peserta_id') == $p->id)>{{ $p->nama }} ({{ $p->departemen }})</option>
                        @endforeach
                    </select>
                    @error('peserta_id')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="text-xs font-medium text-gray-600 block mb-1.5">PIN</label>
                    <input type="password" name="pin" inputmode="numeric" maxlength="10" required
                        placeholder="••••"
                        class="w-full border border-gray-300 rounded-xl px-3 py-2.5 text-sm text-center tracking-widest focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('pin') border-red-400 @enderror">
                    @error('pin')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                </div>

                <button type="submit" class="w-full bg-blue-700 hover:bg-blue-800 text-white font-semibold py-2.5 rounded-xl transition text-sm">
                    Masuk
                </button>
            </form>
        </div>

        @else
        {{-- Sudah verifikasi --}}
        <div class="bg-white rounded-2xl border border-gray-200 p-5 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <p class="font-semibold text-gray-800">{{ $verified['nama'] }}</p>
                    <p class="text-xs text-gray-400">{{ $verified['departemen'] }} · {{ now()->translatedFormat('l, d F Y') }}</p>
                </div>
                <form method="POST" action="{{ route('magang.absen.logout') }}">
                    @csrf
                    <button type="submit" class="text-xs text-gray-400 hover:text-red-500 transition">Ganti</button>
                </form>
            </div>

            @if($absensi)
                {{-- Status hari ini --}}
                <div class="grid grid-cols-2 gap-3 mb-4">
                    <div class="bg-gray-50 rounded-xl p-3 text-center">
                        <p class="text-xs text-gray-400 mb-1">Jam Masuk</p>
                        <p class="text-lg font-bold {{ $absensi->jam_masuk ? 'text-green-600' : 'text-gray-300' }}">
                            {{ $absensi->jam_masuk ? substr($absensi->jam_masuk, 0, 5) : '--:--' }}
                        </p>
                    </div>
                    <div class="bg-gray-50 rounded-xl p-3 text-center">
                        <p class="text-xs text-gray-400 mb-1">Jam Pulang</p>
                        <p class="text-lg font-bold {{ $absensi->jam_pulang ? 'text-blue-600' : 'text-gray-300' }}">
                            {{ $absensi->jam_pulang ? substr($absensi->jam_pulang, 0, 5) : '--:--' }}
                        </p>
                    </div>
                </div>

                @if($absensi->tipe !== 'biasa')
                <div class="mb-4 bg-amber-50 border border-amber-200 rounded-xl px-3 py-2 text-xs text-amber-700 text-center">
                    @if($absensi->tipe === 'masuk_saja')
                        Hari ini hanya masuk (siang ke sekolah)
                    @else
                        Hari ini hanya pulang (pagi ujian sekolah)
                    @endif
                </div>
                @endif

                @if($absensi->status === 'lengkap')
                    <div class="bg-green-50 border border-green-200 rounded-xl px-4 py-3 text-center">
                        <p class="text-sm font-semibold text-green-700">Absensi hari ini sudah lengkap</p>
                        @if($absensi->kegiatan)
                        <p class="text-xs text-green-600 mt-1 line-clamp-2">{{ $absensi->kegiatan }}</p>
                        @endif
                        @if($absensi->foto_masuk || $absensi->foto_pulang)
                        <div class="flex justify-center gap-3 mt-3">
                            @if($absensi->foto_masuk)
                            <div class="text-center">
                                <img src="{{ asset('storage/' . $absensi->foto_masuk) }}" alt="Foto masuk" class="max-h-32 rounded-lg border border-green-200">
                                <p class="text-xs text-green-600 mt-1">Masuk</p>
                            </div>
                            @endif
                            @if($absensi->foto_pulang)
                            <div class="text-center">
                                <img src="{{ asset('storage/' . $absensi->foto_pulang) }}" alt="Foto pulang" class="max-h-32 rounded-lg border border-green-200">
                                <p class="text-xs text-green-600 mt-1">Pulang</p>
                            </div>
                            @endif
                        </div>
                        @endif
                    </div>
                @elseif(!$absensi->jam_masuk)
                    {{-- Belum masuk --}}
                    <form method="POST" action="{{ route('magang.absen.masuk') }}" enctype="multipart/form-data"
                          x-data="{ preview: null, masukSaja: false }" class="space-y-3">
                        @csrf
                        <div>
                            <label class="text-xs font-medium text-gray-600 block mb-1.5">Foto <span class="text-red-400">*</span></label>
                            <input type="file" name="foto" accept="image/*" capture="environment" required
                                @change="preview = $event.target.files[0] ? URL.createObjectURL($event.target.files[0]) : null"
                                class="w-full text-sm text-gray-500 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-gray-100 file:text-gray-700 hover:file:bg-gray-200">
                            @error('foto')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                            <img x-show="preview" :src="preview" class="mt-2 max-h-40 rounded-lg border border-gray-200">
                        </div>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="masuk_saja" value="1" x-model="masukSaja"
                                class="rounded border-gray-300 text-amber-500 focus:ring-amber-400">
                            <span class="text-xs text-gray-600">Hari ini hanya masuk (siang ke sekolah)</span>
                        </label>
                        <div x-show="masukSaja" x-transition>
                            <label class="text-xs font-medium text-gray-600 block mb-1.5">Kegiatan hari ini</label>
                            <textarea name="kegiatan" rows="2" maxlength="1000" placeholder="Tuliskan kegiatan..."
                                class="w-full border border-gray-300 rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent resize-none"></textarea>
                        </div>
                        <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white font-semibold py-3 rounded-xl transition text-sm">
                            Absen Masuk Sekarang
                        </button>
                    </form>
                @elseif(!$absensi->jam_pulang)
                    {{-- Sudah masuk, perlu pulang + kegiatan --}}
                    <form method="POST" action="{{ route('magang.absen.pulang') }}" enctype="multipart/form-data"
                          x-data="{ preview: null }" class="space-y-3">
                        @csrf
                        <div>
                            <label class="text-xs font-medium text-gray-600 block mb-1.5">Kegiatan hari ini <span class="text-red-400">*</span></label>
                            <textarea name="kegiatan" rows="3" required maxlength="1000" placeholder="Tuliskan kegiatan yang kamu lakukan hari ini..."
                                class="w-full border border-gray-300 rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent resize-none @error('kegiatan') border-red-400 @enderror">{{ old('kegiatan') }}</textarea>
                            @error('kegiatan')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="text-xs font-medium text-gray-600 block mb-1.5">Foto <span class="text-red-400">*</span></label>
                            <input type="file" name="foto" accept="image/*" capture="environment" required
                                @change="preview = $event.target.files[0] ? URL.createObjectURL($event.target.files[0]) : null"
                                class="w-full text-sm text-gray-500 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-gray-100 file:text-gray-700 hover:file:bg-gray-200">
                            @error('foto')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                            <img x-show="preview" :src="preview" class="mt-2 max-h-40 rounded-lg border border-gray-200">
                        </div>
                        <button type="submit" class="w-full bg-blue-700 hover:bg-blue-800 text-white font-semibold py-3 rounded-xl transition text-sm">
                            Absen Pulang Sekarang
                        </button>
                    </form>
                @endif

            @else
                {{-- Belum ada record hari ini --}}
                <div x-data="{ mode: null }" class="space-y-3">
                    <div class="grid grid-cols-2 gap-3">
                        <button @click="mode = 'masuk'" :class="mode==='masuk' ? 'ring-2 ring-green-400 bg-green-50' : 'bg-gray-50 hover:bg-gray-100'"
                            class="rounded-xl p-4 text-center transition">
                            <p class="text-2xl mb-1">🏢</p>
                            <p class="text-sm font-semibold text-gray-700">Absen Masuk</p>
                        </button>
                        <button @click="mode = 'pulang'" :class="mode==='pulang' ? 'ring-2 ring-blue-400 bg-blue-50' : 'bg-gray-50 hover:bg-gray-100'"
                            class="rounded-xl p-4 text-center transition">
                            <p class="text-2xl mb-1">🏠</p>
                            <p class="text-sm font-semibold text-gray-700">Absen Pulang</p>
                        </button>
                    </div>

                    <div x-show="mode === 'masuk'" x-transition>
                        <form method="POST" action="{{ route('magang.absen.masuk') }}" enctype="multipart/form-data"
                              x-data="{ preview: null, masukSaja: false }" class="space-y-3">
                            @csrf
                            <div>
                                <label class="text-xs font-medium text-gray-600 block mb-1.5">Foto <span class="text-red-400">*</span></label>
                                <input type="file" name="foto" accept="image/*" capture="environment" required
                                    @change="preview = $event.target.files[0] ? URL.createObjectURL($event.target.files[0]) : null"
                                    class="w-full text-sm text-gray-500 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-gray-100 file:text-gray-700 hover:file:bg-gray-200">
                                @error('foto')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                                <img x-show="preview" :src="preview" class="mt-2 max-h-40 rounded-lg border border-gray-200">
                            </div>
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" name="masuk_saja" value="1" x-model="masukSaja"
                                    class="rounded border-gray-300 text-amber-500 focus:ring-amber-400">
                                <span class="text-xs text-gray-600">Hari ini hanya masuk (siang ke sekolah)</span>
                            </label>
                            <div x-show="masukSaja" x-transition>
                                <label class="text-xs font-medium text-gray-600 block mb-1.5">Kegiatan hari ini</label>
                                <textarea name="kegiatan" rows="2" maxlength="1000" placeholder="Tuliskan kegiatan..."
                                    class="w-full border border-gray-300 rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent resize-none"></textarea>
                            </div>
                            <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white font-semibold py-3 rounded-xl transition text-sm">
                                Konfirmasi Absen Masuk
                            </button>
                        </form>
                    </div>

                    <div x-show="mode === 'pulang'" x-transition>
                        <form method="POST" action="{{ route('magang.absen.pulang') }}" enctype="multipart/form-data"
                              x-data="{ preview: null, pulangSaja: false }" class="space-y-3">
                            @csrf
                            <div>
                                <label class="text-xs font-medium text-gray-600 block mb-1.5">Kegiatan hari ini <span class="text-red-400">*</span></label>
                                <textarea name="kegiatan" rows="3" required maxlength="1000" placeholder="Tuliskan kegiatan hari ini..."
                                    class="w-full border border-gray-300 rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent resize-none"></textarea>
                            </div>
                            <div>
                                <label class="text-xs font-medium text-gray-600 block mb-1.5">Foto <span class="text-red-400">*</span></label>
                                <input type="file" name="foto" accept="image/*" capture="environment" required
                                    @change="preview = $event.target.files[0] ? URL.createObjectURL($event.target.files[0]) : null"
                                    class="w-full text-sm text-gray-500 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-gray-100 file:text-gray-700 hover:file:bg-gray-200">
                                @error('foto')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                                <img x-show="preview" :src="preview" class="mt-2 max-h-40 rounded-lg border border-gray-200">
                            </div>
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" name="pulang_saja" value="1" x-model="pulangSaja"
                                    class="rounded border-gray-300 text-amber-500 focus:ring-amber-400">
                                <span class="text-xs text-gray-600">Hari ini hanya pulang (pagi ujian sekolah)</span>
                            </label>
                            <button type="submit" class="w-full bg-blue-700 hover:bg-blue-800 text-white font-semibold py-3 rounded-xl transition text-sm">
                                Konfirmasi Absen Pulang
                            </button>
                        </form>
                    </div>
                </div>
            @endif
        </div>
        @endif

    </main>

    <script>
        function updateJam() {
            const el = document.getElementById('jam-live');
            if (el) el.textContent = new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
        }
        updateJam();
        setInterval(updateJam, 1000);
    </script>
</body>
</html>
