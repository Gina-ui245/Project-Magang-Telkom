<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\FileController;
use App\Http\Controllers\ImageController;
use App\Http\Controllers\ImageExportController;
use App\Exports\ImagesExport;
use Maatwebsite\Excel\Facades\Excel;

// ========================
// ROUTE LOGIN & REGISTER
// ========================
Route::get('/login', [AuthController::class, 'showLogin'])->name('login.form');
Route::post('/login', [AuthController::class, 'login'])->name('login');

Route::get('/register', [AuthController::class, 'showRegister'])->name('register.form');
Route::post('/register', [AuthController::class, 'register'])->name('register');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ========================
// ROUTE DOWNLOAD TANPA LOGIN
// ========================
Route::get('/images/export', [UserController::class, 'exportImages'])->name('images.export');
Route::get('/user/export-images', [UserController::class, 'exportImages'])->name('user.export.images');
Route::get('/export-users', [UserController::class, 'exportExcel'])->name('users.export');

// ========================
// PROTECTED ROUTE (HARUS LOGIN MANUAL)
// ========================
Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/', [UserController::class, 'index'])->name('dashboard');

    // CRUD User
    Route::get('/user', [UserController::class, 'index'])->name('user.index');
    Route::get('/user/create', [UserController::class, 'create'])->name('user.create');
    Route::post('/user', [UserController::class, 'store'])->name('user.store');
    Route::get('/user/{id}', [UserController::class, 'show'])->name('user.show');
    Route::get('/user/{id}/edit', [UserController::class, 'edit'])->name('user.edit');
    Route::put('/user/{id}', [UserController::class, 'update'])->name('user.update');
    Route::delete('/user/{id}', [UserController::class, 'destroy'])->name('user.destroy');
    Route::get('/images/upload', [ImageController::class, 'create'])->name('images.upload');
    Route::post('/images/upload', [ImageController::class, 'store'])->name('images.store');

    // File Upload
    Route::get('/file/create', [FileController::class, 'create'])->name('file.create');
    Route::post('/file/store', [FileController::class, 'store'])->name('file.store');
});

// ========================
// ROUTE TEST CEK
// ========================
Route::get('/cek', function () {
    return 'ROUTE CEK BERHASIL';
});
