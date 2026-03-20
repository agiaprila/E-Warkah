<?php
use App\Http\Controllers\LandingController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WarkahController;
use App\Http\Controllers\BukuTanahController;
use App\Http\Controllers\HistoryController;

// ── Landing ───────────────────────────────────────────────
Route::get('/', [LandingController::class, 'index'])->name('landing');
Route::get('/history-peminjaman', [HistoryController::class, 'index'])->name('history-peminjaman');

// ── Auth ──────────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login',  [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ── Admin ─────────────────────────────────────────────────
Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
    Route::redirect('/', '/admin/dashboard');
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // Warkah — export harus sebelum {id}
    Route::get('/warkah/export',  [WarkahController::class, 'export'])->name('warkah.export');
    Route::get('/warkah',         [WarkahController::class, 'index'])->name('warkah.index');
    Route::post('/warkah',        [WarkahController::class, 'store'])->name('warkah.store');
    Route::put('/warkah/{id}',    [WarkahController::class, 'update'])->name('warkah.update');
    Route::delete('/warkah/{id}', [WarkahController::class, 'destroy'])->name('warkah.destroy');

    // Buku Tanah — export harus sebelum {id}
    Route::get('/buku-tanah/export',  [BukuTanahController::class, 'export'])->name('buku.export');
    Route::get('/buku-tanah',         [BukuTanahController::class, 'index'])->name('buku.index');
    Route::post('/buku-tanah',        [BukuTanahController::class, 'store'])->name('buku.store');
    Route::put('/buku-tanah/{id}',    [BukuTanahController::class, 'update'])->name('buku.update');
    Route::delete('/buku-tanah/{id}', [BukuTanahController::class, 'destroy'])->name('buku.destroy');
});