<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\BookController as AdminBookController;
use App\Http\Controllers\Admin\MemberController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

// Landing page (public / member home)
Route::get('/', [HomeController::class, 'index'])->name('home');

// Public book catalog
Route::get('/buku', [BookController::class, 'index'])->name('books.index');
Route::get('/buku/{book}', [BookController::class, 'show'])->name('books.show');

// Admin routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/members/delete-success', [MemberController::class, 'deleteSuccess'])->name('members.delete-success');
    Route::get('/members/{member}/success', [MemberController::class, 'success'])->name('members.success');
    Route::resource('/members', MemberController::class);
    Route::get('/books/delete-success', [AdminBookController::class, 'deleteSuccess'])->name('books.delete-success');
    Route::get('/books/{book}/success', [AdminBookController::class, 'success'])->name('books.success');
    Route::resource('/books', AdminBookController::class);
});

// Member authenticated routes
Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Rak Buku (My Shelf)
    Route::get('/rak-buku', [PeminjamanController::class, 'index'])->name('rak-buku.index');

    // Peminjaman (Borrowing)
    Route::get('/peminjaman/konfirmasi/{book}', [PeminjamanController::class, 'confirm'])->name('peminjaman.confirm');
    Route::post('/peminjaman', [PeminjamanController::class, 'store'])->name('peminjaman.store');
    Route::get('/peminjaman/{peminjaman}/sukses', [PeminjamanController::class, 'success'])->name('peminjaman.success');

    // Pengembalian (Return)
    Route::get('/pengembalian/{peminjaman}/konfirmasi', [PeminjamanController::class, 'returnConfirm'])->name('pengembalian.confirm');
    Route::post('/pengembalian/{peminjaman}', [PeminjamanController::class, 'returnStore'])->name('pengembalian.store');
    Route::get('/pengembalian/{peminjaman}/sukses', [PeminjamanController::class, 'returnSuccess'])->name('pengembalian.success');

    // Review / Rating
    Route::get('/rating', [ReviewController::class, 'index'])->name('reviews.index');
    Route::get('/rating/buku/{book}', [ReviewController::class, 'create'])->name('reviews.create');
    Route::post('/rating', [ReviewController::class, 'store'])->name('reviews.store');
    Route::get('/rating/{review}/edit', [ReviewController::class, 'edit'])->name('reviews.edit');
    Route::put('/rating/{review}', [ReviewController::class, 'update'])->name('reviews.update');
    Route::delete('/rating/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');
    Route::get('/rating/{review}/sukses', [ReviewController::class, 'thanks'])->name('reviews.thanks');
});

require __DIR__.'/auth.php';
