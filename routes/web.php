<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RentalController;
use App\Http\Controllers\VerificationController;
use App\Http\Controllers\AdminController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $products = \App\Models\Product::all();
    $unreadCount = \App\Models\Rental::where('user_id', auth()->id())
        ->where('status', 'confirmed')
        ->whereNull('user_notified_at')
        ->count();
    return view('dashboard', compact('products', 'unreadCount'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/product-detail/{id}', function ($id) {
    $product = \App\Models\Product::findOrFail($id);
    return view('product-detail', compact('product'));
})->name('product.detail');

Route::middleware(['auth'])->group(function () {
    Route::post('/rental/initiate', [RentalController::class, 'initiate'])->name('rental.initiate');
    Route::get('/order/{id}', [RentalController::class, 'show'])->name('order.show');
    Route::delete('/order/{id}/cancel', [RentalController::class, 'cancel'])->name('order.cancel');
    Route::post('/verification/upload', [VerificationController::class, 'store'])->name('verification.upload');
    Route::post('/checkout/{id}', [RentalController::class, 'checkout'])->name('checkout.show');
    Route::post('/checkout/{id}/payment', [RentalController::class, 'payment'])->name('checkout.payment');
    Route::post('/checkout/{id}/confirm', [RentalController::class, 'confirm'])->name('checkout.confirm');
    Route::get('/order/{id}/receipt', [RentalController::class, 'receipt'])->name('order.receipt');
    Route::get('/order/{id}/thankyou', [RentalController::class, 'thankyou'])->name('order.thankyou');
    Route::post('/order/{id}/return', [RentalController::class, 'returnItem'])->name('order.return');

    // Notifications page
    Route::get('/notifications', function () {
        $rentals = \App\Models\Rental::with('product')
            ->where('user_id', auth()->id())
            ->where('payment_method', '!=', null)
            ->latest()
            ->get();

        // Mark confirmed rentals as notified
        \App\Models\Rental::where('user_id', auth()->id())
            ->where('status', 'confirmed')
            ->whereNull('user_notified_at')
            ->update(['user_notified_at' => now()]);

        return view('notifications', compact('rentals'));
    })->name('notifications');
});

// Admin Routes
Route::get('/admin/login', function () {
    // Jika admin sudah login lewat admin guard, redirect ke admin dashboard
    if (\Illuminate\Support\Facades\Auth::guard('admin')->check()) {
        return redirect()->route('admin.dashboard');
    }
    return view('auth.admin-login');
})->name('admin.login');

Route::post('/admin/login', [App\Http\Controllers\Auth\AuthenticatedSessionController::class, 'storeAdmin'])->name('admin.login.submit');

Route::middleware(['admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
    Route::get('/products', [AdminController::class, 'products'])->name('products');
    Route::post('/products', [AdminController::class, 'storeProduct'])->name('products.store');
    Route::post('/products/{id}', [AdminController::class, 'updateProduct'])->name('products.update');
    Route::delete('/products/{id}', [AdminController::class, 'deleteProduct'])->name('products.delete');
    Route::get('/orders', [AdminController::class, 'orders'])->name('orders');
    Route::get('/orders/print', [AdminController::class, 'printOrders'])->name('orders.print');
    Route::post('/orders/{id}/status', [AdminController::class, 'updateOrderStatus'])->name('orders.status');
    Route::get('/settings', [AdminController::class, 'settings'])->name('settings');
    Route::post('/settings', [AdminController::class, 'updateSettings'])->name('settings.update');
    Route::post('/logout', [App\Http\Controllers\Auth\AuthenticatedSessionController::class, 'destroyAdmin'])->name('logout');
});

require __DIR__.'/auth.php';
