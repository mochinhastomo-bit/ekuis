<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MagangController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\MasterDataController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\QuizPlayController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));

// Auth
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Dosen Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'role:dosen'])->name('dashboard');
Route::get('/backup-all', [DashboardController::class, 'backupAll'])->middleware(['auth', 'role:dosen'])->name('backup.all');

// Dosen
Route::middleware(['auth', 'role:dosen'])->group(function () {
    // Quiz CRUD
    Route::get('/quizzes/create', [QuizController::class, 'create'])->name('quizzes.create');
    Route::post('/quizzes', [QuizController::class, 'store'])->name('quizzes.store');
    Route::get('/quizzes/{quiz}', [QuizController::class, 'show'])->name('quizzes.show');
    Route::get('/quizzes/{quiz}/edit', [QuizController::class, 'edit'])->name('quizzes.edit');
    Route::put('/quizzes/{quiz}', [QuizController::class, 'update'])->name('quizzes.update');
    Route::delete('/quizzes/{quiz}', [QuizController::class, 'destroy'])->name('quizzes.destroy');
    Route::post('/quizzes/{quiz}/duplicate', [QuizController::class, 'duplicate'])->name('quizzes.duplicate');

    // Mahasiswa Tokens
    Route::post('/mahasiswa/tokens/generate-all', [MahasiswaController::class, 'generateAllTokens'])->name('mahasiswa.tokens.generate-all');
    Route::post('/mahasiswa/{mahasiswa}/regenerate-token', [MahasiswaController::class, 'regenerateToken'])->name('mahasiswa.tokens.regenerate');

    // Quiz Sessions
    Route::post('/quizzes/{quiz}/sessions', [QuizController::class, 'startSession'])->name('quizzes.sessions.start');
    Route::post('/quizzes/{quiz}/sessions/{session}/end', [QuizController::class, 'endSession'])->name('quizzes.sessions.end');
    Route::get('/quizzes/{quiz}/sessions/{session}/results', [QuizController::class, 'sessionResults'])->name('quizzes.sessions.results');
    Route::get('/quizzes/{quiz}/sessions/{session}/results/json', [QuizController::class, 'sessionResultsJson'])->name('quizzes.sessions.results.json');
    Route::delete('/quizzes/{quiz}/sessions/{session}/attempts/{attempt}', [QuizController::class, 'deleteAttempt'])->name('quizzes.sessions.attempts.destroy');

    // Questions
    Route::get('/quizzes/{quiz}/questions/create', [QuestionController::class, 'create'])->name('questions.create');
    Route::post('/quizzes/{quiz}/questions', [QuestionController::class, 'store'])->name('questions.store');
    Route::get('/quizzes/{quiz}/questions/{question}/edit', [QuestionController::class, 'edit'])->name('questions.edit');
    Route::put('/quizzes/{quiz}/questions/{question}', [QuestionController::class, 'update'])->name('questions.update');
    Route::delete('/quizzes/{quiz}/questions/{question}', [QuestionController::class, 'destroy'])->name('questions.destroy');

    // Master Data
    Route::get('/master-data', [MasterDataController::class, 'index'])->name('master-data.index');
    Route::post('/master-data/{type}', [MasterDataController::class, 'store'])->name('master-data.store');
    Route::delete('/master-data/{type}/{id}', [MasterDataController::class, 'destroy'])->name('master-data.destroy');

    // Guru Pembimbing
    Route::post('/guru-pembimbing', [MasterDataController::class, 'storeGuru'])->name('guru.store');
    Route::delete('/guru-pembimbing/{id}', [MasterDataController::class, 'destroyGuru'])->name('guru.destroy');

    // Mahasiswa
    Route::get('/mahasiswa', [MahasiswaController::class, 'index'])->name('mahasiswa.index');
    Route::post('/mahasiswa', [MahasiswaController::class, 'store'])->name('mahasiswa.store');
});

// Mahasiswa
Route::middleware('mahasiswa')->group(function () {
    Route::get('/mahasiswa/dashboard', [QuizPlayController::class, 'dashboard'])->name('mahasiswa.dashboard');
    Route::post('/quiz/join', [QuizPlayController::class, 'join'])->name('quiz.join');
    Route::get('/quiz/{quiz}/play', [QuizPlayController::class, 'play'])->name('quiz.play');
    Route::post('/quiz/{quiz}/attempt/{attempt}/answer', [QuizPlayController::class, 'answer'])->name('quiz.answer');
});

// Result - accessible by both dosen and mahasiswa
Route::get('/quiz/result/{attempt}', [QuizPlayController::class, 'result'])->name('quiz.result');

// Magang - publik (absen peserta)
Route::get('/magang/absen', [MagangController::class, 'absenForm'])->name('magang.absen');
Route::post('/magang/absen/verify', [MagangController::class, 'absenVerify'])->name('magang.absen.verify');
Route::post('/magang/absen/masuk', [MagangController::class, 'absenMasuk'])->name('magang.absen.masuk');
Route::post('/magang/absen/pulang', [MagangController::class, 'absenPulang'])->name('magang.absen.pulang');
Route::post('/magang/absen/logout', [MagangController::class, 'absenLogout'])->name('magang.absen.logout');
Route::get('/magang/rekap-publik/{departemen?}', [MagangController::class, 'rekapUnit'])->name('magang.rekap.unit');
Route::post('/magang/rekap-publik/pin', [MagangController::class, 'rekapUnitPin'])->name('magang.rekap.unit.pin');

// Magang - dosen (authenticated)
Route::middleware('auth')->group(function () {
    Route::get('/magang', [MagangController::class, 'dashboard'])->name('magang.dashboard');
    Route::get('/magang/rekap', [MagangController::class, 'rekap'])->name('magang.rekap');
    Route::get('/magang/rekap/export', [MagangController::class, 'rekapExport'])->name('magang.rekap.export');
});
Route::middleware(['auth', 'role:dosen'])->group(function () {
    Route::delete('/magang/absensi/{absensi}', [MagangController::class, 'destroy'])->name('magang.absensi.destroy');
});
