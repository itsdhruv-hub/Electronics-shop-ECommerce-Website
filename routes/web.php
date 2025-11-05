<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\AdminController;

Route::get('/', [ShopController::class, 'home'])->name('home');
Route::get('/about', [ShopController::class, 'about'])->name('about');
Route::get('/services', [ShopController::class, 'services'])->name('services');
Route::get('/shop', [ShopController::class, 'shop'])->name('shop');
Route::get('/product/{id}', [ShopController::class, 'showProduct'])->name('product.show');
Route::get('/cart', [ShopController::class, 'cart'])->name('cart');
Route::get('/confirmation', [ShopController::class, 'confirmation'])->name('confirmation');
Route::get('/wishlist', [ShopController::class, 'wishlist'])->name('wishlist');
// Admin Routes
Route::get('/admin', [AdminController::class, 'login'])->name('admin.login');
Route::post('/admin', [AdminController::class, 'login'])->name('admin.login.post');
Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
Route::get('/admin/orders', [AdminController::class, 'orders'])->name('admin.orders');
Route::get('/admin/requests', [AdminController::class, 'requests'])->name('admin.requests');
Route::get('/admin/analytics', [AdminController::class, 'analytics'])->name('admin.analytics');
Route::get('/admin/categories', [AdminController::class, 'categories'])->name('admin.categories');
Route::post('/admin/categories', [AdminController::class, 'addCategory'])->name('admin.categories.add');
Route::get('/admin/categories/edit/{id}', [AdminController::class, 'editCategory'])->name('admin.categories.edit');
Route::put('/admin/categories/edit/{id}', [AdminController::class, 'editCategory'])->name('admin.categories.update');
Route::delete('/admin/categories/delete/{id}', [AdminController::class, 'deleteCategory'])->name('admin.categories.delete');
Route::get('/admin/products', [AdminController::class, 'products'])->name('admin.products');
Route::post('/admin/products', [AdminController::class, 'addProduct'])->name('admin.products.add');
Route::get('/admin/products/edit/{id}', [AdminController::class, 'editProduct'])->name('admin.products.edit');
Route::put('/admin/products/edit/{id}', [AdminController::class, 'editProduct'])->name('admin.products.update');
Route::delete('/admin/products/delete/{id}', [AdminController::class, 'deleteProduct'])->name('admin.products.delete');
Route::post('/admin/logout', [AdminController::class, 'logout'])->name('admin.logout');


// Cart Routes
Route::post('/cart/add', [ShopController::class, 'addToCart'])->name('cart.add');
Route::delete('/cart/remove/{id}', [ShopController::class, 'removeFromCart'])->name('cart.remove');
Route::post('/cart/update-quantity', [ShopController::class, 'updateCartQuantity'])->name('cart.update.quantity');
Route::post('/cart/checkout', [ShopController::class, 'checkout'])->name('cart.checkout');

// Wishlist Routes
Route::post('/wishlist/add', [ShopController::class, 'addToWishlist'])->name('wishlist.add');
Route::delete('/wishlist/remove/{id}', [ShopController::class, 'removeFromWishlist'])->name('wishlist.remove');
Route::post('/service-request', [ShopController::class, 'submitServiceRequest'])->name('service.request');

// API Routes for Admin
Route::prefix('api')->group(function () {
    Route::post('/products', [ShopController::class, 'addProduct']);
    Route::get('/products', [ShopController::class, 'getProducts']);
    Route::get('/orders', [ShopController::class, 'getOrders']);
    Route::get('/service-requests', [ShopController::class, 'getServiceRequests']);
    Route::put('/service-requests/{id}', [ShopController::class, 'updateServiceRequestStatus']);
});
