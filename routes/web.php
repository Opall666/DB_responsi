<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EventController as EventAdminController;
use App\Http\Controllers\Admin\TransactionController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\PartnerController;
use App\Http\Controllers\ProfileController;

/*
|--------------------------------------------------------------------------
| Public Routes (Bisa diakses semua orang)
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/event/{id}', [EventController::class, 'show'])->name('events.show');

// TAMBAHKAN INI UNTUK KATEGORI DAN TENTANG KAMI
Route::get('/kategori', [HomeController::class, 'kategori'])->name('kategori');
Route::get('/tentang-kami', [HomeController::class, 'tentangKami'])->name('tentang-kami');
// Tambahkan route untuk syarat ketentuan dan kebijakan privasi
Route::get('/syarat-ketentuan', [HomeController::class, 'syaratKetentuan'])->name('syarat-ketentuan');
Route::get('/kebijakan-privasi', [HomeController::class, 'kebijakanPrivasi'])->name('kebijakan-privasi');

// TAMBAHKAN INI UNTUK CARA KERJA
Route::get('/cara-kerja', [HomeController::class, 'caraKerja'])->name('cara-kerja');

/*
|--------------------------------------------------------------------------
| Authentication Routes (Hanya untuk guest)
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
});

/*
|--------------------------------------------------------------------------
| Authenticated Routes (Harus login)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    // Logout
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    
    // My Tickets (List semua tiket user)
    Route::get('/my-tickets', [EventController::class, 'myTickets'])->name('tickets.index');
    
    // Checkout (GET untuk form, POST untuk memproses)
    Route::get('/checkout/{event}', [EventController::class, 'checkout'])->name('checkout');
    Route::post('/checkout/process', [EventController::class, 'processCheckout'])->name('checkout.process');
    
    // Ticket (Menampilkan tiket berdasarkan Order ID)
    Route::get('/my-ticket/{order_id}', [EventController::class, 'ticket'])->name('ticket');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

/*
|--------------------------------------------------------------------------
| Admin Routes (Harus login + role: admin)
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    
    Route::resource('events', EventAdminController::class);
    Route::resource('categories', CategoryController::class);
    Route::resource('partners', PartnerController::class);
    
    // Transactions (bukan resource, karena hanya index, show, update)
    Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');
    Route::get('/transactions/{transaction}', [TransactionController::class, 'show'])->name('transactions.show');
    Route::put('/transactions/{transaction}/status', [TransactionController::class, 'updateStatus'])->name('transactions.updateStatus');
});
