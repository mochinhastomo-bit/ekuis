<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Masukkan PIN · Mochin-Kuis</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .pin-box {
            width: 3.5rem;
            height: 3.5rem;
            text-align: center;
            font-size: 1.5rem;
            font-weight: 700;
            border: 2px solid #d1d5db;
            border-radius: 0.75rem;
            outline: none;
            transition: border-color 0.15s;
        }
        .pin-box:focus { border-color: #2563eb; box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15); }
        .pin-box.error { border-color: #ef4444; }
    </style>
</head>
<body class="bg-slate-100 min-h-screen flex items-center justify-center px-4">

    <div class="bg-white rounded-2xl shadow-lg p-8 w-full max-w-sm text-center" x-data="pinGate()">
        <div class="w-14 h-14 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <svg class="w-7 h-7 text-blue-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
            </svg>
        </div>
        <h1 class="text-lg font-bold text-gray-900 mb-1">Rekap Prakerin</h1>
        <p class="text-sm text-gray-500 mb-6">Masukkan PIN untuk melihat data</p>

        <form method="POST" action="{{ route('magang.rekap.unit.pin') }}" @submit.prevent="submit($event)">
            @csrf
            <input type="hidden" name="pin" :value="digits.join('')">
            <input type="hidden" name="redirect" value="{{ $redirect }}">

            <div class="flex justify-center gap-3 mb-4">
                <template x-for="(_, i) in 4" :key="i">
                    <input type="text" inputmode="numeric" maxlength="1" autocomplete="off"
                           class="pin-box" :class="error && 'error'"
                           x-ref="pin"
                           @input="onInput(i, $event)"
                           @keydown.backspace="onBackspace(i, $event)"
                           @paste.prevent="onPaste($event)">
                </template>
            </div>

            @if(session('pin_error'))
                <p class="text-red-500 text-sm mb-3">{{ session('pin_error') }}</p>
            @endif
            <p x-show="error" x-cloak class="text-red-500 text-sm mb-3" x-text="error"></p>

            <button type="submit"
                class="w-full px-4 py-2.5 bg-blue-700 text-white font-medium rounded-xl hover:bg-blue-800 transition disabled:opacity-40"
                :disabled="digits.join('').length < 4">
                Masuk
            </button>
        </form>

        <p class="text-xs text-gray-400 mt-6">{{ $departemen ?? 'Semua Unit' }}</p>
    </div>

    <script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('pinGate', () => ({
            digits: ['', '', '', ''],
            error: '',
            get boxes() { return this.$refs.pin ? [...document.querySelectorAll('[x-ref="pin"]')] : []; },
            onInput(i, e) {
                const v = e.target.value.replace(/\D/g, '');
                this.digits[i] = v.slice(-1);
                e.target.value = this.digits[i];
                this.error = '';
                if (v && i < 3) this.boxes[i + 1]?.focus();
            },
            onBackspace(i, e) {
                if (!this.digits[i] && i > 0) {
                    this.digits[i - 1] = '';
                    this.boxes[i - 1].value = '';
                    this.boxes[i - 1]?.focus();
                }
                this.digits[i] = '';
                e.target.value = '';
            },
            onPaste(e) {
                const text = (e.clipboardData.getData('text') || '').replace(/\D/g, '').slice(0, 4);
                text.split('').forEach((c, i) => {
                    this.digits[i] = c;
                    if (this.boxes[i]) this.boxes[i].value = c;
                });
                this.boxes[Math.min(text.length, 3)]?.focus();
            },
            submit(e) {
                if (this.digits.join('').length < 4) {
                    this.error = 'Masukkan 4 digit PIN';
                    return;
                }
                e.target.submit();
            }
        }));
    });
    </script>
</body>
</html>
