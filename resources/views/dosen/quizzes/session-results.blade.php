<x-layouts.app title="Hasil {{ $session->name }} - Mochin-Kuis">
    <div class="max-w-4xl mx-auto"
        x-data="{
            isActive: {{ $session->is_active ? 'true' : 'false' }},
            countdown: 10,
            total: {{ $session->attempts->count() }},
            selesai: {{ $session->attempts->whereNotNull('completed_at')->count() }},
            belumSelesai: {{ $session->attempts->whereNull('completed_at')->count() }},
            attempts: @js($session->attempts->sortByDesc('score')->values()->map(fn ($a) => [
                'id' => $a->id,
                'name' => $a->mahasiswa->name,
                'nim' => $a->mahasiswa->nim,
                'score' => $a->score,
                'total_questions' => $a->total_questions,
                'score_percentage' => $a->scorePercentage(),
                'started_at' => $a->started_at?->format('d M Y H:i'),
                'completed_at' => $a->completed_at?->format('d M Y H:i'),
                'result_url' => route('quiz.result', $a),
                'delete_url' => route('quizzes.sessions.attempts.destroy', [$quiz, $session, $a]),
            ])),
            csrfToken: '{{ csrf_token() }}',
            interval: null,

            init() {
                if (this.isActive) {
                    this.interval = setInterval(() => {
                        this.countdown--;
                        if (this.countdown <= 0) {
                            this.countdown = 10;
                            this.fetchData();
                        }
                    }, 1000);
                }
            },

            async fetchData() {
                try {
                    const res = await fetch('{{ route('quizzes.sessions.results.json', [$quiz, $session]) }}', {
                        headers: { 'Accept': 'application/json' }
                    });
                    const data = await res.json();
                    this.attempts = data.attempts;
                    this.total = data.total;
                    this.selesai = data.selesai;
                    this.belumSelesai = data.belum_selesai;
                    this.isActive = data.is_active;
                    if (!data.is_active && this.interval) {
                        clearInterval(this.interval);
                        this.interval = null;
                    }
                } catch (e) {}
            },

            scoreColor(pct) {
                if (pct >= 70) return 'text-green-600';
                if (pct >= 50) return 'text-yellow-600';
                return 'text-red-600';
            },

            async deleteAttempt(attempt) {
                if (!confirm('Hapus data peserta ' + attempt.name + '?')) return;
                try {
                    const res = await fetch(attempt.delete_url, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': this.csrfToken,
                            'Accept': 'application/json',
                        },
                    });
                    if (res.ok) {
                        this.attempts = this.attempts.filter(a => a.id !== attempt.id);
                        this.total = this.attempts.length;
                        this.selesai = this.attempts.filter(a => a.completed_at).length;
                        this.belumSelesai = this.attempts.filter(a => !a.completed_at).length;
                    }
                } catch (e) {}
            }
        }">

        {{-- Header --}}
        <div class="bg-white rounded-2xl border border-gray-200 p-4 sm:p-6 mb-4 sm:mb-6 shadow-sm">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <h1 class="text-lg sm:text-2xl font-bold text-gray-900">{{ $session->name }}</h1>
                    <p class="text-sm text-gray-500 mt-1">{{ $quiz->title }}</p>
                    <div class="flex flex-wrap gap-x-4 gap-y-1 mt-2 text-xs text-gray-500">
                        @if($quiz->periode)
                            <span>Periode: <strong class="text-gray-700">{{ $quiz->periode->nama }}</strong></span>
                        @endif
                        @if($quiz->prodi)
                            <span>Prodi: <strong class="text-gray-700">{{ $quiz->prodi->nama }}</strong></span>
                        @endif
                        @if($quiz->matakuliah)
                            <span>MK: <strong class="text-gray-700">{{ $quiz->matakuliah->nama }}</strong></span>
                        @endif
                    </div>
                    <div class="flex flex-wrap gap-x-4 gap-y-1 mt-2 text-xs text-gray-500">
                        <span>Mulai: <strong class="text-gray-700">{{ $session->started_at?->format('d M Y H:i') }}</strong></span>
                        @if($session->ended_at)
                            <span>Selesai: <strong class="text-gray-700">{{ $session->ended_at->format('d M Y H:i') }}</strong></span>
                        @endif
                        <span>Peserta: <strong class="text-gray-700" x-text="total">{{ $session->attempts->count() }}</strong></span>
                    </div>
                </div>
                <div class="flex flex-col items-end gap-1.5">
                    <span class="inline-flex items-center px-2 py-0.5 rounded-lg text-xs font-medium"
                        :class="isActive ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-600'"
                        x-text="isActive ? 'Aktif' : 'Selesai'"></span>
                    <span x-show="isActive" class="text-xs text-gray-400 flex items-center gap-1">
                        <svg class="w-3 h-3 animate-spin" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                        </svg>
                        Refresh <span x-text="countdown"></span>s
                    </span>
                </div>
            </div>
        </div>

        {{-- Status Ringkasan --}}
        <div x-show="isActive && total > 0" class="bg-amber-50 border border-amber-200 rounded-2xl p-4 sm:p-5 mb-4 sm:mb-6 shadow-sm">
            <div class="flex items-center gap-2 mb-3">
                <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <h2 class="font-bold text-amber-900 text-sm sm:text-base">Status Pengerjaan</h2>
            </div>
            <div class="grid grid-cols-3 gap-3 text-center">
                <div class="bg-white rounded-xl p-3 border border-amber-100">
                    <p class="text-2xl font-bold text-gray-900" x-text="total"></p>
                    <p class="text-xs text-gray-500 mt-0.5">Total Peserta</p>
                </div>
                <div class="bg-white rounded-xl p-3 border border-green-100">
                    <p class="text-2xl font-bold text-green-600" x-text="selesai"></p>
                    <p class="text-xs text-gray-500 mt-0.5">Selesai</p>
                </div>
                <div class="bg-white rounded-xl p-3 border border-red-100">
                    <p class="text-2xl font-bold" :class="belumSelesai > 0 ? 'text-red-600' : 'text-gray-400'" x-text="belumSelesai"></p>
                    <p class="text-xs text-gray-500 mt-0.5">Sedang Mengerjakan</p>
                </div>
            </div>
            <p x-show="belumSelesai > 0" class="text-xs text-amber-700 mt-3 flex items-center gap-1">
                <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                Masih ada <span x-text="belumSelesai"></span> peserta yang belum selesai mengerjakan kuis.
            </p>
            <p x-show="belumSelesai === 0" class="text-xs text-green-700 mt-3 flex items-center gap-1">
                <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                </svg>
                Semua peserta sudah selesai mengerjakan kuis. Aman untuk mengakhiri sesi.
            </p>
        </div>

        {{-- Hasil Peserta --}}
        <div class="mb-4 sm:mb-6">
            <div class="flex items-center gap-2 mb-3 sm:mb-4">
                <svg class="w-5 h-5 text-blue-900" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                <h2 class="text-base sm:text-lg font-bold text-gray-900">Hasil Peserta (<span x-text="total"></span>)</h2>
            </div>

            <template x-if="attempts.length === 0">
                <div class="bg-white rounded-2xl border border-gray-200 p-6 sm:p-8 text-center shadow-sm">
                    <svg class="w-12 h-12 text-gray-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <p class="text-gray-500 font-medium">Belum ada peserta di sesi ini</p>
                </div>
            </template>

            <template x-if="attempts.length > 0">
                <div>
                    {{-- Mobile: Card layout --}}
                    <div class="sm:hidden space-y-2">
                        <template x-for="(attempt, ri) in attempts" :key="attempt.id">
                            <div class="bg-white rounded-xl border border-gray-200 p-3 shadow-sm">
                                <a :href="attempt.result_url" class="flex items-center justify-between gap-3">
                                    <div class="flex items-center gap-2 flex-1 min-w-0">
                                        <span class="shrink-0 w-6 h-6 rounded-full bg-gray-100 text-gray-500 flex items-center justify-center text-xs font-bold" x-text="ri + 1"></span>
                                        <div class="min-w-0">
                                            <p class="font-medium text-gray-900 text-sm truncate" x-text="attempt.name"></p>
                                            <p class="text-xs text-gray-400" x-text="attempt.nim"></p>
                                        </div>
                                    </div>
                                    <div class="text-right shrink-0">
                                        <template x-if="attempt.completed_at">
                                            <div>
                                                <span class="text-lg font-bold blur-sm hover:blur-none transition-all duration-200 cursor-pointer select-none" :class="scoreColor(attempt.score_percentage)" x-text="attempt.score_percentage + '%'"></span>
                                                <p class="text-xs text-gray-400 blur-sm hover:blur-none transition-all duration-200" x-text="attempt.score + '/' + attempt.total_questions"></p>
                                            </div>
                                        </template>
                                        <template x-if="!attempt.completed_at">
                                            <span class="inline-flex items-center gap-1 text-xs text-amber-600 font-medium">
                                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                                Mengerjakan
                                            </span>
                                        </template>
                                    </div>
                                </a>
                                <div class="flex items-center justify-between mt-2 pt-2 border-t border-gray-100">
                                    <span class="text-xs text-gray-400" x-text="attempt.started_at || ''"></span>
                                    <button type="button" @click="deleteAttempt(attempt)"
                                        class="text-xs text-red-500 hover:text-red-700 font-medium cursor-pointer flex items-center gap-1">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                        Hapus
                                    </button>
                                </div>
                            </div>
                        </template>
                    </div>

                    {{-- Desktop: Table layout --}}
                    <div class="hidden sm:block bg-white rounded-2xl border border-gray-200 overflow-hidden shadow-sm">
                        <table class="w-full text-sm">
                            <thead class="bg-gray-50 border-b border-gray-200">
                                <tr>
                                    <th class="text-center px-3 py-3 font-semibold text-gray-700 w-12">No</th>
                                    <th class="text-left px-4 py-3 font-semibold text-gray-700">Nama</th>
                                    <th class="text-left px-4 py-3 font-semibold text-gray-700">NIM</th>
                                    <th class="text-center px-4 py-3 font-semibold text-gray-700">Skor</th>
                                    <th class="text-center px-4 py-3 font-semibold text-gray-700">Waktu Mulai</th>
                                    <th class="text-center px-4 py-3 font-semibold text-gray-700">Waktu Selesai</th>
                                    <th class="text-center px-4 py-3 font-semibold text-gray-700"></th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                <template x-for="(attempt, ri) in attempts" :key="attempt.id">
                                    <tr class="hover:bg-gray-50 transition">
                                        <td class="px-3 py-3 text-center text-gray-400" x-text="ri + 1"></td>
                                        <td class="px-4 py-3 font-medium text-gray-900" x-text="attempt.name"></td>
                                        <td class="px-4 py-3 text-gray-500" x-text="attempt.nim"></td>
                                        <td class="px-4 py-3 text-center">
                                            <template x-if="attempt.completed_at">
                                                <span class="font-bold blur-sm hover:blur-none transition-all duration-200 cursor-pointer select-none" :class="scoreColor(attempt.score_percentage)" x-text="attempt.score + '/' + attempt.total_questions + ' (' + attempt.score_percentage + '%)'"></span>
                                            </template>
                                            <template x-if="!attempt.completed_at">
                                                <span class="inline-flex items-center gap-1 text-amber-600 font-medium">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                                    Mengerjakan
                                                </span>
                                            </template>
                                        </td>
                                        <td class="px-4 py-3 text-center text-gray-500" x-text="attempt.started_at || '-'"></td>
                                        <td class="px-4 py-3 text-center">
                                            <template x-if="attempt.completed_at">
                                                <span class="text-gray-500" x-text="attempt.completed_at"></span>
                                            </template>
                                            <template x-if="!attempt.completed_at">
                                                <span class="inline-flex items-center gap-1 text-amber-600 font-medium">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                                    Sedang mengerjakan
                                                </span>
                                            </template>
                                        </td>
                                        <td class="px-4 py-3 text-center">
                                            <div class="flex items-center justify-center gap-2">
                                                <a :href="attempt.result_url" class="text-blue-900 hover:text-blue-700 text-xs font-semibold">Detail</a>
                                                <button type="button" @click="deleteAttempt(attempt)" class="text-red-400 hover:text-red-600 cursor-pointer" title="Hapus peserta">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                    </svg>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>
            </template>
        </div>

        <div class="mt-4 sm:mt-6">
            <a href="{{ route('quizzes.show', $quiz) }}" class="inline-flex items-center gap-2 text-sm text-blue-900 hover:text-blue-700 font-semibold transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 17l-5-5m0 0l5-5m-5 5h12"/>
                </svg>
                Kembali ke Detail Kuis
            </a>
        </div>
    </div>
</x-layouts.app>
