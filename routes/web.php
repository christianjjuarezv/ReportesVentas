<?php

use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Http\Controllers\AuthenticatedSessionController;
use Illuminate\Http\Request;
use App\Http\Controllers\BalanzaController;
use App\Http\Controllers\EdoresController;
use App\Http\Controllers\BalancegController;
use App\Http\Controllers\VentassemController;
use App\Http\Controllers\VentaskilosController;
use App\Http\Controllers\CompraventasemController;
use App\Http\Controllers\CompraventacumController;

/* Route::get('/', function () {
    return view('welcome');
}); */
Route::get('/', [AuthenticatedSessionController::class, 'create'])
    ->middleware(['guest'])
    ->name('login');
Route::post('/login', [AuthenticatedSessionController::class, 'store'])
    ->middleware(['guest'])
    ->name('login.store');
Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});
Route::get('/balanza', [BalanzaController::class, 'index'])
    ->middleware(['auth'])
    ->name('balanza.index');
Route::get('/edores', [EdoresController::class, 'index'])
    ->middleware(['auth'])
    ->name('edores.index');    
Route::get('/balanceg', [BalancegController::class, 'index'])
    ->middleware(['auth'])
    ->name('balanceg.index');        
Route::get('/ventassem', [VentassemController::class, 'index'])
    ->middleware(['auth'])
    ->name('ventassem.index');            
Route::get('/ventaskilos', [VentaskilosController::class, 'index'])
    ->middleware(['auth'])
    ->name('ventaskilos.index');                
Route::get('/compraventasem', [CompraventasemController::class, 'index'])
    ->middleware(['auth'])
    ->name('compraventasem.index');                
Route::get('/compraventacum', [CompraventacumController::class, 'index'])
    ->middleware(['auth'])
    ->name('compraventacum.index');                    