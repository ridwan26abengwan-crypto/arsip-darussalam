<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ArsipController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\PegawaiSekolahController;

// Portal publik guru (tanpa login admin)
Route::get('/kirim-arsip', [\App\Http\Controllers\KirimArsipController::class, 'form'])->name('kirim-arsip');
Route::post('/kirim-arsip', [\App\Http\Controllers\KirimArsipController::class, 'store'])
    ->middleware('throttle:10,1')->name('kirim-arsip.store');

Route::get('/', fn() => redirect('/login'));
Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', fn() => view('dashboard.index'))->name('dashboard');

    Route::get('/pembayaran/rekap', [PembayaranController::class, 'rekap'])->name('pembayaran.rekap');
    Route::get('/pembayaran/rekap/export', [PembayaranController::class, 'rekapExport'])->name('pembayaran.rekap.export');
    Route::get('/pembayaran/cetak-nota', [PembayaranController::class, 'cetakNota'])->name('pembayaran.cetak_nota');
    Route::get('/pembayaran/{id}/nota', [PembayaranController::class, 'nota'])->name('pembayaran.nota');

    Route::resource('arsip', ArsipController::class)->except(['edit', 'update']);
    Route::resource('pembayaran', PembayaranController::class)->except(['show', 'edit', 'create']);

    Route::get('/pegawai', [PegawaiSekolahController::class, 'index'])->name('pegawai.index');
    Route::post('/pegawai', [PegawaiSekolahController::class, 'store'])->name('pegawai.store');
    Route::put('/pegawai/{pegawai}', [PegawaiSekolahController::class, 'update'])->name('pegawai.update');
    Route::delete('/pegawai/{pegawai}', [PegawaiSekolahController::class, 'destroy'])->name('pegawai.destroy');

    Route::get('/pengaturan', [SettingController::class, 'index'])->name('setting.index');
    Route::post('/pengaturan', [SettingController::class, 'update'])->name('setting.update');
    Route::post('/pengaturan/portal-guru', [SettingController::class, 'updatePortal'])->name('setting.portal');
    Route::post('/pengaturan/akun', [SettingController::class, 'updateAccount'])->name('setting.account');
});

// Menu Data Siswa Terpisah
Route::get('/siswa', [\App\Http\Controllers\SiswaController::class, 'index'])->name('siswa.index');
Route::post('/siswa', [\App\Http\Controllers\SiswaController::class, 'store'])->name('siswa.store');
Route::put('/siswa/{siswa}', [\App\Http\Controllers\SiswaController::class, 'update'])->name('siswa.update');
Route::delete('/siswa/{siswa}', [\App\Http\Controllers\SiswaController::class, 'destroy'])->name('siswa.destroy');