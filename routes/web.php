<?php

use App\Http\Controllers\Admin\AkunController;
use App\Http\Controllers\Admin\DiagnosaController as AdminDiagnosaController;
use App\Http\Controllers\Admin\HapusStrukController;
use App\Http\Controllers\Admin\KategoriHpController;
use App\Http\Controllers\Admin\MerkController;
use App\Http\Controllers\Admin\PengaturanPersentaseController;
use App\Http\Controllers\Admin\ResetPasswordPelangganController;
use App\Http\Controllers\Admin\ServisController as AdminServisController;
use App\Http\Controllers\Admin\SparepartController;
use App\Http\Controllers\Admin\StokMutasiController;
use App\Http\Controllers\Admin\StrukAwalController;
use App\Http\Controllers\Admin\TipeHpController;
use App\Http\Controllers\Admin\ToggleMerkStatusController;
use App\Http\Controllers\DashboardRedirectController;
use App\Http\Controllers\Pelanggan\ServisController as PelangganServisController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ServisFotoAwalController;
use App\Http\Controllers\ServisFotoDiagnosaController;
use App\Http\Controllers\Teknisi\DiagnosaController as TeknisiDiagnosaController;
use App\Http\Controllers\Teknisi\TugasController;
use App\Http\Controllers\TrackingController;
use Illuminate\Support\Facades\Route;

Route::get('/', TrackingController::class)->name('home');
Route::get('/tracking', TrackingController::class)->name('tracking.index');

Route::get('/dashboard', DashboardRedirectController::class)
    ->middleware(['auth', 'password.changed'])
    ->name('dashboard');

Route::middleware(['auth', 'password.changed'])->group(function () {
    Route::get('/servis/{servis}/foto-awal', ServisFotoAwalController::class)->name('servis.foto-awal');
    Route::get('/servis/{servis}/foto-diagnosa/{index}', ServisFotoDiagnosaController::class)->name('servis.foto-diagnosa');

    Route::prefix('admin')->name('admin.')->middleware('role:admin')->group(function () {
        Route::get('/dashboard', fn () => view('admin.dashboard'))->name('dashboard');

        Route::prefix('servis')->name('servis.')->group(function () {
            Route::get('/', [AdminServisController::class, 'index'])->name('index');
            Route::get('/penerimaan', [AdminServisController::class, 'create'])->name('create');
            Route::post('/penerimaan', [AdminServisController::class, 'store'])->name('store');
            Route::get('/{servis}/struk-awal', [StrukAwalController::class, 'show'])->name('struk-awal');
            Route::post('/{servis}/reset-password-pelanggan', ResetPasswordPelangganController::class)->name('reset-password-pelanggan');
            Route::get('/{servis}/diagnosa', [AdminDiagnosaController::class, 'show'])->name('diagnosa');
            Route::delete('/{servis}/hapus-struk', [HapusStrukController::class, 'destroy'])->name('hapus-struk');

            Route::get('/persetujuan', fn () => view('admin.servis.persetujuan'))->name('persetujuan');
            Route::get('/part-tambahan', fn () => view('admin.servis.part-tambahan'))->name('part-tambahan');
            Route::get('/perbaikan-qc', fn () => view('admin.servis.perbaikan-qc'))->name('perbaikan-qc');
            Route::get('/penyerahan', fn () => view('admin.servis.penyerahan'))->name('penyerahan');
            Route::get('/batal', fn () => view('admin.servis.batal'))->name('batal');
        });

        Route::resource('akun', AkunController::class)->only(['index', 'store', 'update']);

        Route::get('/kategori-hp', [KategoriHpController::class, 'index'])->name('kategori-hp.index');
        Route::resource('merks', MerkController::class)->only(['store', 'update']);
        Route::patch('/merks/{merk}/toggle-status', ToggleMerkStatusController::class)->name('merks.toggle-status');
        Route::resource('tipe-hps', TipeHpController::class)->only(['store', 'update']);

        Route::resource('stok-sparepart', SparepartController::class)
            ->parameters(['stok-sparepart' => 'sparepart'])
            ->only(['index', 'store', 'update', 'destroy']);
        Route::post('/stok-sparepart/{sparepart}/mutasi', [StokMutasiController::class, 'store'])->name('stok-sparepart.mutasi.store');

        Route::get('/laporan', fn () => view('admin.laporan.index'))->name('laporan.index');
        Route::get('/pengaturan-persentase', [PengaturanPersentaseController::class, 'index'])->name('pengaturan.index');
        Route::put('/pengaturan-persentase', [PengaturanPersentaseController::class, 'update'])->name('pengaturan.update');
    });

    Route::prefix('teknisi')->name('teknisi.')->middleware('role:teknisi')->group(function () {
        Route::get('/dashboard', [TugasController::class, 'index'])->name('dashboard');
        Route::get('/servis/{servis}/diagnosa', [TeknisiDiagnosaController::class, 'show'])->name('servis.diagnosa');
        Route::post('/servis/{servis}/diagnosa', [TeknisiDiagnosaController::class, 'store'])->name('servis.diagnosa.store');
        Route::get('/servis/persetujuan', fn () => view('teknisi.servis.persetujuan'))->name('servis.persetujuan');
        Route::get('/servis/perbaikan', fn () => view('teknisi.servis.perbaikan'))->name('servis.perbaikan');
        Route::get('/servis/qc-penyerahan', fn () => view('teknisi.servis.qc-penyerahan'))->name('servis.qc-penyerahan');
        Route::get('/laporan', fn () => view('teknisi.laporan.index'))->name('laporan.index');
    });

    Route::prefix('pelanggan')->name('pelanggan.')->middleware('role:pelanggan')->group(function () {
        Route::get('/dashboard', [PelangganServisController::class, 'index'])->name('dashboard');
        Route::get('/servis/{servis}/diagnosa', [PelangganServisController::class, 'showDiagnosa'])->name('servis.diagnosa');
        Route::get('/servis/persetujuan', fn () => view('pelanggan.servis.persetujuan'))->name('servis.persetujuan');
        Route::get('/servis/perbaikan-qc', fn () => view('pelanggan.servis.perbaikan-qc'))->name('servis.perbaikan-qc');
        Route::get('/servis/penyerahan', fn () => view('pelanggan.servis.penyerahan'))->name('servis.penyerahan');
        Route::get('/servis/batal', fn () => view('pelanggan.servis.batal'))->name('servis.batal');
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
