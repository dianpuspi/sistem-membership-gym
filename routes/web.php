<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\PricingController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\FacilitiesController;
use App\Http\Controllers\TestimonialsController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\AdminLoginController;
use App\Http\Controllers\RecoverPwController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\Admin\MemberController;
use App\Http\Controllers\UserDashboardController;
use App\Http\Controllers\Admin\PaketController;
use App\Http\Controllers\Admin\TransaksiController;
use App\Http\Controllers\MidtransCallbackController;
use App\Http\Controllers\User\MembershipUserController;
use App\Http\Controllers\User\BayarUserController;
use App\Http\Controllers\User\StatusPembayaranUserController;
use App\Http\Controllers\User\InvoiceUserController;
use App\Http\Controllers\User\RiwayatPembayaranUserController;
use App\Http\Controllers\User\KartuMemberUserController;
use App\Http\Controllers\User\ProfilUserController;
use App\Http\Middleware\IsAdmin;
use App\Http\Middleware\IsMember;
use Illuminate\Support\Facades\Route;

// Publik
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/pricing', [PricingController::class, 'index'])->name('pricing');
Route::get('/about', [AboutController::class, 'index'])->name('about');
Route::get('/facilities', [FacilitiesController::class, 'index'])->name('facilities');
Route::get('/testimonials', [TestimonialsController::class, 'index'])->name('testimonials');

// Belum login
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'index'])->name('login');
    Route::post('/login', [LoginController::class, 'authenticate'])->name('login.process');
    Route::get('/register', [RegisterController::class, 'index'])->name('register');
    Route::post('/register', [RegisterController::class, 'store'])->name('register.process');
    Route::get('/admin-login', [AdminLoginController::class, 'index'])->name('admin.login');
    Route::post('/admin-login', [AdminLoginController::class, 'authenticate'])->name('admin.login.process');
    Route::get('/recover-password', [RecoverPwController::class, 'index'])->name('password.request');
});

Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');

// Webhook Midtrans
Route::post('/midtrans/callback', [MidtransCallbackController::class, 'handle'])->name('midtrans.callback');

// Member
Route::middleware(['auth', IsMember::class])->group(function () {
    Route::get('/user/dashboard', [UserDashboardController::class, 'index'])->name('user.dashboard');
    Route::get('/user/profil', [ProfilUserController::class, 'index'])->name('user.profil');
    Route::get('/user/profil/edit', [ProfilUserController::class, 'edit'])->name('user.profil.edit');
    Route::put('/user/profil', [ProfilUserController::class, 'update'])->name('user.profil.update');
    Route::get('/user/profil/ganti-password', [ProfilUserController::class, 'gantiPassword'])->name('user.profil.ganti-password');
    Route::put('/user/profil/password', [ProfilUserController::class, 'updatePassword'])->name('user.profil.password');
    Route::get('/user/membership', [MembershipUserController::class, 'index'])->name('user.membership');
    Route::post('/user/bayar', [BayarUserController::class, 'store'])->name('user.bayar.store');
    Route::get('/user/bayar/{transaksi}', [BayarUserController::class, 'show'])->name('user.bayar');
    Route::get('/user/status-pembayaran/{transaksi}', [StatusPembayaranUserController::class, 'show'])->name('user.status-pembayaran');
    Route::get('/user/invoice/{transaksi}', [InvoiceUserController::class, 'show'])->name('user.invoice');
    Route::get('/user/riwayat-pembayaran', [RiwayatPembayaranUserController::class, 'index'])->name('user.riwayat-pembayaran');
    Route::get('/user/riwayat-pembayaran/{transaksi}', [RiwayatPembayaranUserController::class, 'show'])->name('user.riwayat-pembayaranshow');
    Route::get('/user/kartu-member', [KartuMemberUserController::class, 'index'])->name('user.kartu-member');
});

// Admin
Route::middleware(['auth', IsAdmin::class])->group(function () {
    Route::get('/admin-dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
    Route::resource('data-member', MemberController::class);
    Route::resource('admin-paket', PaketController::class);
    Route::resource('admin-transaksi', TransaksiController::class)->only(['index', 'show']);
    Route::get('admin-transaksi/{id}/invoice', [TransaksiController::class, 'invoice'])->name('admin-transaksi.invoice');
});