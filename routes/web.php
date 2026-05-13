<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\FacturesController;
use App\Http\Controllers\ProduitsController;
use App\Http\Controllers\ClientsController;
use Illuminate\Support\Facades\Route;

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

Route::get('/', function () {
    return view('welcome');
});

Route::resource('factures', FacturesController::class)->middleware('auth');
Route::get('factures/{id}/pdf', [FacturesController::class, 'downloadPDF'])->name('factures.pdf')->middleware('auth');
Route::get('factures/{id}/send-email', [FacturesController::class, 'sendEmail'])->name('factures.send-email')->middleware('auth');

Route::resource('produits', ProduitsController::class)->middleware('auth');
Route::resource('clients', ClientsController::class)->middleware('auth');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
