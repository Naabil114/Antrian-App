<?php

use App\Http\Controllers\LoketController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AntrianController;
use App\Http\Controllers\DashboardController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('tes', function () {
    return view('admin.index');
});
Route::get('/dashboard/petugas', [AntrianController::class, 'dashboardPetugas'])->name('dashboard.petugas');
Route::post('/antrian/{id}/panggil', [AntrianController::class, 'panggil'])->name('antrian.panggil');
Route::post('/antrian/{id}/selesai', [AntrianController::class, 'selesai'])->name('antrian.selesai');
Route::get('/', [AntrianController::class, 'layar'])->name('layar');

Route::get('dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');

Route::get('antrian', [AntrianController::class, 'antrian'])->name('antrian');

Route::get('loket', [LoketController::class, 'index'])->name('loket');
Route::post('/admin/loket', [LoketController::class, 'store'])->name('loket.store');
Route::put('/admin/loket/{loket}', [LoketController::class, 'update'])->name('loket.update');
Route::delete('/admin/loket/{loket}', [LoketController::class, 'destroy'])->name('loket.destroy');


Route::get('/ambil-antrian', [AntrianController::class, 'ambilForm'])->name('antrian.form');
Route::post('/ambil-antrian', [AntrianController::class, 'ambil'])->name('antrian.ambil');
Route::post('/antrian/{antrian_id}/panggil', [AntrianController::class, 'panggil'])->name('antrian.panggil');
Route::post('/antrian/{antrian_id}/selesai', [AntrianController::class, 'selesai'])->name('antrian.selesai');
Route::post('/admin/antrian/reset', [AntrianController::class, 'resetAntrian'])->name('antrian.reset');


