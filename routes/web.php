<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\HistoryStockController;
use App\Http\Controllers\StockReportController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BackupController;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Mail\Mailable;
use App\Http\Controllers\PasswordResetOtpController;


Route::get('/login', [AuthController::class, 'checkLoginSession'])->name('login');
Route::get('/reset-password', [PasswordResetOtpController::class, 'checkLoginSession'])->name('reset_password');

Route::post('/login', [AuthController::class, 'login']);

Route::post('/request-otp', [PasswordResetOtpController::class, 'requestOtp']);
Route::post('/verify-otp', [PasswordResetOtpController::class, 'verifyOtp']);
Route::post('/reset-password', [PasswordResetOtpController::class, 'resetPassword']);


// User auth
Route::middleware(['auth'])->group(function () {
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

Route::get('/account', [UserController::class, 'index']);

Route::put('/account/{id}', [UserController::class, 'update']);

Route::get('/stock-input', function () {
    return view('stock_input', [
        'title' => 'Input Stok Barang',
        'meta_robots' => 'noindex,nofollow'
    ]);
});
Route::get('/list-of-items', function () {
    return view('list_of_items', [
        'title' => 'Daftar Barang',
        'meta_robots' => 'noindex,nofollow'
    ]);
});
Route::get('/item-category', function () {
    return view('item_category', [
        'title' => 'Daftar Kategori Barang',
        'meta_robots' => 'noindex,nofollow'
    ]);
});
Route::get('/stock-report', [StockReportController::class, 'index']);

Route::get('/search-for-items', function () {
    return view('search_for_items', [
        'title' => 'Pencarian Barang',
        'meta_robots' => 'noindex,nofollow'
    ]);
});


Route::get('/backup-and-restore', [BackupController::class, 'index'])->name('backup.index');

Route::post('/backup/now', [BackupController::class, 'backupNow'])->name('backup.now');

Route::get('/backup/download/{id}', [BackupController::class, 'downloadBackup'])->name('backup.download');

Route::post('/backup/restore', [BackupController::class, 'restore'])->name('backup.restore');

Route::delete('/backup/{id}', [BackupController::class, 'deleteBackup'])->name('backup.delete');

Route::get('/categories', [CategoryController::class, 'index']);
Route::post('/categories', [CategoryController::class, 'store']);
Route::put('/categories/{id}', [CategoryController::class, 'update']);
Route::delete('/categories/{id}', [CategoryController::class, 'destroy']);
Route::get('/categories/{id}', [CategoryController::class, 'show']);


// Items web
Route::get('/items', [ItemController::class, 'index']); 
Route::get('/items/{item}', [ItemController::class, 'show']);
Route::post('/items', [ItemController::class, 'store']);

Route::put('/items/{item}', [ItemController::class, 'update']);

Route::delete('/items/{item}', [ItemController::class, 'destroy']);

// History stock web
Route::get('/history-stock', [HistoryStockController::class, 'index']); 
Route::post('/history-stock', [HistoryStockController::class, 'store']);

});