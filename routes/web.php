<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductAdminController;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return view('welcome');
});

// === CÁC ROUTE ĐĂNG NHẬP (KHÔNG BỊ CHẶN BỞI AUTH) ===
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// === CÁC ROUTE QUẢN TRỊ (BẮT BUỘC PHẢI ĐĂNG NHẬP MỚI VÀO ĐƯỢC) ===
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    
    // Thùng rác & các thao tác đặc biệt
    Route::get('products/trash', [ProductAdminController::class, 'trash'])->name('products.trash');
    Route::post('products/{id}/restore', [ProductAdminController::class, 'restore'])->name('products.restore');
    Route::delete('products/{id}/force-delete', [ProductAdminController::class, 'forceDelete'])->name('products.force_delete');
    
    // Tải tài liệu
    Route::get('products/{id}/download', [ProductAdminController::class, 'downloadDocument'])->name('products.download');

    // CRUD sản phẩm
    Route::resource('products', ProductAdminController::class);
    
    Route::post('products/import', [ProductAdminController::class, 'importExcel'])->name('products.import');
    
});