<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Absen Magang · Mochin-Kuis</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .foto-file-hidden { position: absolute; width: 1px; height: 1px; overflow: hidden; clip: rect(0,0,0,0); opacity: 0; }
        .foto-file-btn { display: flex; align-items: center; gap: 0.5rem; padding: 0.75rem 1rem; border: 2px dashed #d1d5db; border-radius: 0.75rem; cursor: pointer; font-size: 0.875rem; color: #6b7280; background: #f9fafb; width: 100%; }
        .foto-file-btn:active { background: #e5e7eb; border-color: #9ca3af; }
        .foto-file-btn svg { width: 1.25rem; height: 1.25rem; flex-shrink: 0; }
        .foto-file-btn.has-file { border-color: #22c55e; background: #f0fdf4; color: #16a34a; }
        .foto-preview { margin-top: 0.5rem; max-height: 10rem; border-radius: 0.5rem; border: 1px solid #e5e7eb; }
        .pin-box { width: 3.5rem; height: 3.5rem; text-align: center; font-size: 1.5rem; font-weight: 700; border: 2px solid #d1d5db; border-radius: 0.75rem; background: #f9fafb; outline: none; }
        .pin-box:focus { border-color: #3b82f6; box-shadow: 0 0 0 3px rgba(59,130,246,.15); background: #fff; }
    </style>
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

                <div x-data="{
                    digits: ['','','',''],
                    focus(i) { $nextTick(() => $refs['d'+i]?.focus()) },
                    handle(i, e) {
                        let v = e.target.value.replace(/\D/g,'');
                        if (v.length > 1) {
                            v.split('').forEach((c, j) => { if (i+j < 4) this.digits[i+j] = c; });
                            this.focus(Math.min(i + v.length, 3));
                        } else {
                            this.digits[i] = v;
                            if (v && i < 3) this.focus(i+1);
                        }
                        e.target.value = this.digits[i];
                    },
                    back(i, e) {
                        if (e.key === 'Backspace' && !this.digits[i] && i > 0) this.focus(i-1);
                    },
                    get pin() { return this.digits.join(''); }
                }">
                    <label class="text-xs font-medium text-gray-600 block mb-1.5">PIN</label>
                    <input type="hidden" name="pin" :value="pin">
                    <div class="flex justify-center gap-3">
                        <input type="password" inputmode="numeric" maxlength="4" x-ref="d0" @input="handle(0,$event)" @keydown="back(0,$event)" @focus="$event.target.select()" class="pin-box">
                        <input type="password" inputmode="numeric" maxlength="1" x-ref="d1" @input="handle(1,$event)" @keydown="back(1,$event)" @focus="$event.target.select()" class="pin-box">
                        <input type="password" inputmode="numeric" maxlength="1" x-ref="d2" @input="handle(2,$event)" @keydown="back(2,$event)" @focus="$event.target.select()" class="pin-box">
                        <input type="password" inputmode="numeric" maxlength="1" x-ref="d3" @input="handle(3,$event)" @keydown="back(3,$event)" @focus="$event.target.select()" class="pin-box">
                    </div>
                    @error('pin')<p class="text-xs text-red-500 mt-1 text-center">{{ $message }}</p>@enderror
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
                          x-data="{ preview: null, fileName: '', masukSaja: false }" class="space-y-3">
                        @csrf
                        <div>
                            <p class="text-xs font-medium text-gray-600 mb-1.5">Foto <span class="text-red-400">*</span></p>
                            <input type="file" name="foto" id="foto-masuk-1" accept="image/*" required
                                @change="fileName = $event.target.files[0]?.name || ''; preview = $event.target.files[0] ? URL.createObjectURL($event.target.files[0]) : null"
                                class="foto-file-hidden">
                            <label for="foto-masuk-1" class="foto-file-btn" :class="fileName && 'has-file'">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                <span x-text="fileName || 'Ambil Foto / Pilih File'"></span>
                            </label>
                            @error('foto')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                            <img x-show="preview" :src="preview" class="foto-preview">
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
                          x-data="{ preview: null, fileName: '' }" class="space-y-3">
                        @csrf
                        <div>
                            <label class="text-xs font-medium text-gray-600 block mb-1.5">Kegiatan hari ini <span class="text-red-400">*</span></label>
                            <textarea name="kegiatan" rows="3" required maxlength="1000" placeholder="Tuliskan kegiatan yang kamu lakukan hari ini..."
                                class="w-full border border-gray-300 rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent resize-none @error('kegiatan') border-red-400 @enderror">{{ old('kegiatan') }}</textarea>
                            @error('kegiatan')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <p class="text-xs font-medium text-gray-600 mb-1.5">Foto <span class="text-red-400">*</span></p>
                            <input type="file" name="foto" id="foto-pulang-1" accept="image/*" required
                                @change="fileName = $event.target.files[0]?.name || ''; preview = $event.target.files[0] ? URL.createObjectURL($event.target.files[0]) : null"
                                class="foto-file-hidden">
                            <label for="foto-pulang-1" class="foto-file-btn" :class="fileName && 'has-file'">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                <span x-text="fileName || 'Ambil Foto / Pilih File'"></span>
                            </label>
                            @error('foto')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                            <img x-show="preview" :src="preview" class="foto-preview">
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
                              x-data="{ preview: null, fileName: '', masukSaja: false }" class="space-y-3">
                            @csrf
                            <div>
                                <p class="text-xs font-medium text-gray-600 mb-1.5">Foto <span class="text-red-400">*</span></p>
                                <input type="file" name="foto" id="foto-masuk-2" accept="image/*" required
                                    @change="fileName = $event.target.files[0]?.name || ''; preview = $event.target.files[0] ? URL.createObjectURL($event.target.files[0]) : null"
                                    class="foto-file-hidden">
                                <label for="foto-masuk-2" class="foto-file-btn" :class="fileName && 'has-file'">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    <span x-text="fileName || 'Ambil Foto / Pilih File'"></span>
                                </label>
                                @error('foto')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                                <img x-show="preview" :src="preview" class="foto-preview">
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
                              x-data="{ preview: null, fileName: '', pulangSaja: false }" class="space-y-3">
                            @csrf
                            <div>
                                <label class="text-xs font-medium text-gray-600 block mb-1.5">Kegiatan hari ini <span class="text-red-400">*</span></label>
                                <textarea name="kegiatan" rows="3" required maxlength="1000" placeholder="Tuliskan kegiatan hari ini..."
                                    class="w-full border border-gray-300 rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent resize-none"></textarea>
                            </div>
                            <div>
                                <p class="text-xs font-medium text-gray-600 mb-1.5">Foto <span class="text-red-400">*</span></p>
                                <input type="file" name="foto" id="foto-pulang-2" accept="image/*" required
                                    @change="fileName = $event.target.files[0]?.name || ''; preview = $event.target.files[0] ? URL.createObjectURL($event.target.files[0]) : null"
                                    class="foto-file-hidden">
                                <label for="foto-pulang-2" class="foto-file-btn" :class="fileName && 'has-file'">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    <span x-text="fileName || 'Ambil Foto / Pilih File'"></span>
                                </label>
                                @error('foto')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                                <img x-show="preview" :src="preview" class="foto-preview">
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
