<?php

use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\IntegrationConfigController;
use App\Http\Controllers\ItemMasterController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PurchaseRequestController;
use App\Http\Controllers\VendorMasterController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('purchase-requests', PurchaseRequestController::class);
    Route::post('/purchase-requests/{purchaseRequest}/approve', [PurchaseRequestController::class, 'approve'])->name('purchase-requests.approve');
    Route::post('/purchase-requests/{purchaseRequest}/reject', [PurchaseRequestController::class, 'reject'])->name('purchase-requests.reject');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::middleware(['admin'])->group(function () {
        Route::resource('vendor-master', VendorMasterController::class)->only(['index', 'create', 'store', 'edit', 'update', 'show']);
        Route::resource('item-master', ItemMasterController::class)->only(['index', 'create', 'store', 'edit', 'update', 'show']);

        Route::prefix('admin')->name('admin.')->group(function () {
            Route::resource('users', AdminUserController::class);

            Route::get('integration', [IntegrationConfigController::class, 'index'])->name('integration.index');
            Route::put('integration', [IntegrationConfigController::class, 'update'])->name('integration.update');
        });
    });
});

require __DIR__.'/auth.php';
