<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;

// Página inicial
Route::get('/', fn() => view('welcome'))->name('welcome');

// Painel comum
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

// Admin
Route::middleware(['auth', 'user_type:admin'])->group(function () {
    Route::get('/admin', fn() => view('admin.dashboard'))->name('admin.dashboard');
});

// Aluno
Route::middleware(['auth', 'user_type:aluno'])->group(function () {
    Route::get('/aluno', fn() => view('aluno.dashboard'))->name('aluno.dashboard');
});

// Empresa
Route::middleware(['auth', 'user_type:empresa'])->group(function () {
    Route::get('/empresa', fn() => view('empresa.dashboard'))->name('empresa.dashboard');
});

// Orientador
Route::middleware(['auth', 'user_type:orientador'])->group(function () {
    Route::get('/orientador', fn() => view('orientador.dashboard'))->name('orientador.dashboard');
});


require __DIR__ . '/auth.php';
