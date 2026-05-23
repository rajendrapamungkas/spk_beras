<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RiceBatchController;
use App\Http\Controllers\MasterDataController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\SpkController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserManagementController;
use App\Http\Controllers\SettingController;

Route::get('/', [DashboardController::class, 'index']);

Route::get('/dashboard', [DashboardController::class, 'index']);

Route::resource('rice', RiceBatchController::class);

/*
|--------------------------------------------------------------------------
| MASTER DATA
|--------------------------------------------------------------------------
*/

Route::get('/jenis-beras', [MasterDataController::class, 'jenisBeras']);
Route::get('/gudang', [MasterDataController::class, 'gudang']);
Route::get('/kriteria', [MasterDataController::class, 'kriteria']);
Route::get('/lokasi', [MasterDataController::class, 'lokasi']);

/*
|--------------------------------------------------------------------------
| TRANSAKSI
|--------------------------------------------------------------------------
*/

Route::get('/penerimaan', [TransactionController::class, 'penerimaan']);
Route::get('/update', [TransactionController::class, 'update']);
Route::get('/pengeluaran', [TransactionController::class, 'pengeluaran']);

Route::post('/pengeluaran/rekomendasi',
    [TransactionController::class, 'rekomendasi']);

Route::post('/pengeluaran/simpan',
    [TransactionController::class, 'simpan']);

    Route::get(
    '/pengeluaran/rekomendasi',
    [TransactionController::class, 'rekomendasi']
);
Route::post(
    '/pengeluaran/simpan',
    [TransactionController::class, 'simpan']
);

/*
|--------------------------------------------------------------------------
| SPK
|--------------------------------------------------------------------------
*/

Route::get('/ahp', [SpkController::class, 'ahp']);
Route::post('/ahp/calculate', [SpkController::class, 'calculate'])
    ->name('ahp.calculate');
Route::get('/saw', [SpkController::class, 'saw']);

Route::get('/riwayat-spk', [
    SpkController::class,
    'riwayat'
]);
/*
|--------------------------------------------------------------------------
| LAPORAN
|--------------------------------------------------------------------------
*/

Route::get('/laporan', [ReportController::class, 'index']);
Route::get(
    '/laporan/{id}',
    [ReportController::class, 'detail']
);
/*
|--------------------------------------------------------------------------
| USER
|--------------------------------------------------------------------------
*/

Route::get('/users', [UserManagementController::class, 'index']);

/*
|--------------------------------------------------------------------------
| SETTINGS
|--------------------------------------------------------------------------
*/

Route::get('/settings', [SettingController::class, 'index']);
Route::get('/teslokasi', function () {
    return 'LOKASI BERHASIL';
});
