<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MasterItemsController;
use App\Http\Controllers\KategoriItemsController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::prefix('master-items')->name('master-items.')->controller(MasterItemsController::class)->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/export', 'exportExcel')->name('export');
    Route::get('/search', 'search')->name('search');
    Route::get('/create', 'create')->name('create');
    Route::post('/', 'store')->name('store');
    Route::get('/view/{kode}', 'show')->name('show');
    Route::get('/{id}/edit', 'edit')->name('edit');
    Route::put('/{id}', 'update')->name('update');
    Route::delete('/{id}', 'destroy')->name('destroy');
    Route::get('/update-random-data', 'updateRandomData')->name('update-random-data');
});

Route::prefix('kategori-items')->name('kategori-items.')->controller(KategoriItemsController::class)->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/create', 'create')->name('create');
    Route::post('/', 'store')->name('store');
    Route::get('/{kategoriItem}/pdf', 'downloadPdf')->name('pdf');
    Route::get('/{kategoriItem}', 'show')->name('show');
    Route::get('/{kategoriItem}/edit', 'edit')->name('edit');
    Route::put('/{kategoriItem}', 'update')->name('update');
    Route::delete('/{kategoriItem}', 'destroy')->name('destroy');
});
