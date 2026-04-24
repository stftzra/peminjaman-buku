<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\KategoriController;

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

// Redirect root to login
Route::get('/', function () {
    return redirect()->route('login');
});

// Debug route tanpa middleware
Route::get('/test-kategori', function() {
    try {
        $kategoris = App\Models\Kategori::active()->ordered()->get();
        return response()->json([
            'status' => 'success',
            'count' => $kategoris->count(),
            'kategoris' => $kategoris->pluck('nama_kategori')
        ]);
    } catch (Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => $e->getMessage()
        ]);
    }
});

// Admin Routes - Full access
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    
    // CRUD Kelola Anggota (Admin only dengan approve/reject)
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::post('/users/{user}/approve', [AdminController::class, 'approveUser'])->name('users.approve');
    Route::post('/users/{user}/reject', [AdminController::class, 'rejectUser'])->name('users.reject');
    
    // CRUD Data Buku (Admin only)
    Route::resource('buku', BukuController::class);
    
    // CRUD Kategori (Admin only)
    Route::resource('kategori', KategoriController::class);
    
    // Debug route
    Route::get('/debug-kategori', function() {
        return 'Kategori count: ' . App\Models\Kategori::count() . ', Admin users: ' . App\Models\User::where('role', 'admin')->count();
    });
    
    // CRUD Transaksi (Admin only dengan approve/reject)
    Route::get('/transactions', [AdminController::class, 'transactions'])->name('transactions');
    Route::post('/transactions/{transaction}/approve', [AdminController::class, 'approveTransaction'])->name('transactions.approve');
    Route::post('/transactions/{transaction}/reject', [AdminController::class, 'rejectTransaction'])->name('transactions.reject');
    Route::post('/transactions/{transaction}/approve-return', [AdminController::class, 'approveReturn'])->name('transactions.approve-return');
});

// User Routes - Limited access sesuai spesifikasi
Route::prefix('user')->name('user.')->middleware(['auth'])->group(function () {
    Route::get('/dashboard', [UserController::class, 'dashboard'])->name('dashboard');
    
    // Pencarian untuk Kondisi Tertentu (User bisa search buku)
    Route::get('/books', [UserController::class, 'books'])->name('books');
    Route::get('/books/{buku}', [UserController::class, 'showBook'])->name('books.show');
    
    // CRUD Transaksi (User bisa Create - pinjam buku, Update - kembalikan buku, Read - lihat riwayat)
    Route::get('/transactions', [UserController::class, 'transactions'])->name('transactions');
    Route::post('/transactions', [UserController::class, 'borrowBook'])->name('transactions.store'); // Create pinjaman
    Route::put('/transactions/{transaction}/return', [UserController::class, 'returnBook'])->name('transactions.update'); // Update kembalikan
    
    // Profile User
    Route::get('/profile', [UserController::class, 'profile'])->name('profile');
    Route::put('/profile', [UserController::class, 'updateProfile'])->name('profile.update');
});