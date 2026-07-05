<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\LandingController; // <-- Pastikan ini benar lokasinya
use App\Http\Controllers\UserController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\BidController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\RekapController;
use App\Http\Controllers\DepositController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\TitipLelangController;
use App\Http\Controllers\RajaOngkirController;

/*
|--------------------------------------------------------------------------
| Landing Page (Halaman Depan - Bisa diakses siapa saja)
|--------------------------------------------------------------------------
*/
Route::get('/', [LandingController::class, 'index'])->name('landing');
Route::get('/lelang/{id}', [LandingController::class, 'show'])->name('lelang.show');

/*
|--------------------------------------------------------------------------
| AUTH ROUTES
|--------------------------------------------------------------------------
*/
Route::get('backend/login', [LoginController::class, 'loginBackend'])->name('backend.login');
Route::post('backend/login', [LoginController::class, 'authenticateBackend'])->name('backend.login.post');
Route::post('/logout', [LogoutController::class, 'logout'])->name('backend.logout');


// ROUTE GUEST (Orang belum login)
Route::middleware(['guest'])->group(function () {
    // Route Login Anda yang sudah ada...
    // Route::get('/login', ...);
    
    // Route Register Baru
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register'])->name('register.process');
});
// =================================================================
// 1. GRUP UMUM (Bisa diakses oleh semua yang sudah Login, termasuk Pelelang)
// =================================================================
Route::middleware(['auth'])->group(function () {
    
    // Penawaran (Bid) - Pelelang butuh akses ke sini untuk ngebid!
    Route::post('backend/bid', [BidController::class, 'store'])->name('bid.store');
    Route::post('/transaksi/bayar-dp', [TransactionController::class, 'payDP'])->name('transaction.dp');
    Route::post('/transaksi/pelunasan', [TransactionController::class, 'completePayment'])->name('transaction.complete');

    Route::get('/titip-lelang', [TitipLelangController::class, 'create'])->name('titip.create');
Route::post('/titip-lelang', [TitipLelangController::class, 'store'])->name('titip.store');

Route::get('/customer/titip-lelang', [App\Http\Controllers\CustomerDashboardController::class, 'titipLelang'])->name('customer.titip.index');
    Route::get('/customer/lelang-diikuti', [App\Http\Controllers\CustomerDashboardController::class, 'lelangDiikuti'])->name('customer.bid.index');

    // ================= ROUTE DOMPET CUSTOMER =================
// Bungkus dengan middleware 'auth' agar aman
Route::middleware(['auth'])->group(function () {
    Route::get('/dompet', [App\Http\Controllers\DompetController::class, 'index'])->name('customer.dompet.index');
    Route::post('/dompet/tarik', [App\Http\Controllers\DompetController::class, 'tarikDana'])->name('customer.dompet.tarik');
});
});

Route::post('/titip/kirim-resi/{id}', [App\Http\Controllers\TitipLelangController::class, 'kirimResi'])->name('customer.titip.kirim_resi');


// =================================================================
// 2. GRUP KHUSUS ADMIN (Hanya bisa diakses oleh Role 0 dan 1)
// =================================================================
Route::middleware(['auth', 'admin'])->group(function () {
    
    // Dashboard Beranda
    Route::get('backend/beranda', [HomeController::class, 'index'])->name('backend.beranda');

    // User Management
    Route::resource('backend/user', UserController::class, ['as' => 'backend']);

    // Item/Barang Management
    Route::resource('backend/item', ItemController::class, ['as' => 'backend']);

    // Kategori Management
    Route::resource('backend/kategori', KategoriController::class, ['as' => 'backend']);

    // Rekap & Laporan
    Route::get('backend/rekap', [RekapController::class, 'index'])->name('backend.rekap.index');
    Route::get('backend/rekap/pdf', [RekapController::class, 'exportPdf'])->name('backend.rekap.pdf');

});

Route::post('/deposit/bayar', [App\Http\Controllers\DepositController::class, 'store'])->name('deposit.store');

// Route untuk Admin menyetujui (ACC) pembayaran
Route::post('/admin/transaksi/{id}/acc', [App\Http\Controllers\TransactionController::class, 'approvePayment'])->name('backend.transaction.acc');

// Route Halaman Verifikasi Pembayaran (Admin)
Route::get('/admin/verifikasi-pembayaran', [App\Http\Controllers\TransactionController::class, 'adminIndex'])->name('backend.transaksi.index');

// Route Kelola Titip Lelang (Admin)
Route::get('/admin/titip-lelang', [App\Http\Controllers\TitipLelangController::class, 'adminIndex'])->name('backend.titip.index');
Route::post('/admin/titip-lelang/{id}/acc', [App\Http\Controllers\TitipLelangController::class, 'approve'])->name('backend.titip.approve');
Route::post('/admin/titip-lelang/{id}/tolak', [App\Http\Controllers\TitipLelangController::class, 'reject'])->name('backend.titip.reject');

// Taruh di dalam middleware auth untuk admin
Route::post('/admin/titip/approve-dokumen/{id}', [App\Http\Controllers\TitipLelangController::class, 'approveDokumen'])->name('backend.titip.approve_dokumen');
Route::post('/admin/titip/approve-final/{id}', [App\Http\Controllers\TitipLelangController::class, 'approveFinal'])->name('backend.titip.approve_final');
Route::post('/admin/titip/reject/{id}', [App\Http\Controllers\TitipLelangController::class, 'reject'])->name('backend.titip.reject');


// Route RajaOngkir
// Route::get('/rajaongkir/provinces', [App\Http\Controllers\RajaOngkirController::class, 'getProvinces']);
// Route::get('/rajaongkir/cities/{province_id}', [App\Http\Controllers\RajaOngkirController::class, 'getCities']);
// Route::post('/rajaongkir/cost', [App\Http\Controllers\RajaOngkirController::class, 'checkOngkir']);
