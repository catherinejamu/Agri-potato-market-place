<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\FarmerController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CheckoutController;

// Public Routes
Route::get('/', function () {
    return view('index');
})->name('home');

Route::get('/home', function () {
    return view('index');
})->name('home');

Route::get('/aboutus', function () {
    return view('aboutus');
})->name('aboutus');

Route::get('/login', [\App\Http\Controllers\Auth\AuthenticatedSessionController::class, 'create'])->name('login');
Route::post('/login', [\App\Http\Controllers\Auth\AuthenticatedSessionController::class, 'store']);

Route::get('/signup', function () {
    return view('signup');
})->name('signup');

Route::post('/register', [\App\Http\Controllers\Auth\RegisteredUserController::class, 'store']);
Route::get('/register', [\App\Http\Controllers\Auth\RegisteredUserController::class, 'create'])->name('register');

// Authenticated Routes
Route::middleware(['auth', 'verified'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Customer Routes
    Route::get('/buy', [ProductController::class, 'index'])->name('buy');
    Route::post('/cart/add', [ProductController::class, 'addToCart'])->name('cart.add');
    Route::get('/cart', [ProductController::class, 'cart'])->name('cart');
    Route::post('/cart/update', [ProductController::class, 'updateCart'])->name('cart.update');
    Route::post('/cart/remove', [ProductController::class, 'removeFromCart'])->name('cart.remove');
    Route::get('/checkout', [ProductController::class, 'checkout'])->name('checkout');
    Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
    Route::get('/myorders', [OrderController::class, 'myOrders'])->name('myorders');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');




    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');
    Route::post('/checkout/proceed', [CheckoutController::class, 'proceed'])->name('checkout.proceed');
    Route::get('/payment', [PaymentController::class, 'page'])->name('payment.page');

    // Farmer Routes
    Route::get('/farmer', [FarmerController::class, 'index'])->name('farmer.dashboard');
    Route::get('/farmer/index', [FarmerController::class, 'index'])->name('farmer.index');
    Route::post('/farmer/details', [FarmerController::class, 'updateDetails'])->name('farmer.update.details');
    Route::get('/farmer/sales', [FarmerController::class, 'sales'])->name('farmer.sales');
    Route::get('/farmer/reports', [FarmerController::class, 'reports'])->name('farmer.reports');
    Route::get('/sell', [FarmerController::class, 'createProduct'])->name('sell');
    Route::post('/products', [FarmerController::class, 'storeProduct'])->name('products.store');

    // Driver Routes
    Route::get('/driver', [DashboardController::class, 'driverDashboard'])->name('driver.dashboard');
    Route::post('/driver/assignments/{assignment}/status', [UsersController::class, 'updateAssignmentStatus'])
        ->name('driver.delivery.updateStatus');

    // Admin Routes
    Route::get('/admin', [UsersController::class, 'index'])->name('admin.dashboard');
    Route::get('/admin/index', [UsersController::class, 'index'])->name('admin.index');
    Route::get('/admin/users', [UsersController::class, 'users'])->name('admin.users');
    Route::post('/admin/users', [UsersController::class, 'store'])->name('users.store');
    Route::get('/admin/farmers', [UsersController::class, 'farmers'])->name('admin.farmers');
    Route::patch('/admin/farmers/{user}', [UsersController::class, 'update'])->name('users.update');
    Route::patch('/admin/farmers/{user}/suspend', [UsersController::class, 'suspendFarmer'])->name('users.suspend');
    Route::get('/admin/products', [ProductController::class, 'adminIndex'])->name('admin.products');
    Route::post('/admin/products', [ProductController::class, 'adminStore'])->name('products.admin.store');
    Route::patch('/admin/products/{product}', [ProductController::class, 'adminUpdate'])->name('products.admin.update');
    Route::patch('/admin/products/{product}/delist', [ProductController::class, 'adminDelist'])->name('products.admin.delist');
    Route::get('/admin/orders', [OrderController::class, 'index'])->name('admin.orders');
    Route::post('/admin/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.updateStatus');
    Route::get('/admin/reports', [OrderController::class, 'reports'])->name('admin.reports');
    Route::get('/admin/reports/export-pdf', [AdminController::class, 'exportReportsPdf'])
    ->name('admin.reports.exportPdf');

    Route::get('/admin/delivery', [UsersController::class, 'deliveryOverview'])->name('admin.delivery');
    Route::post('/admin/delivery/vehicles', [UsersController::class, 'storeVehicle'])->name('admin.delivery.vehicles.store');
    Route::post('/admin/delivery/assignments', [UsersController::class, 'storeAssignment'])->name('admin.delivery.assignments.store');
    Route::post('/admin/delivery/assignments/{assignment}/status', [UsersController::class, 'updateAssignmentStatus'])->name('admin.delivery.assignments.updateStatus');

    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{notification}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');

    // Profile Routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Logout
    Route::post('/logout', [\App\Http\Controllers\Auth\AuthenticatedSessionController::class, 'destroy'])->name('logout');
});

Route::get('/payment/success', [PaymentController::class, 'success'])
    ->name('payment.success');
Route::get('/payment/failed', [PaymentController::class, 'failed'])
    ->name('payment.failed');
Route::match(['get', 'post'], '/payment/callback', [PaymentController::class, 'callback'])
    ->name('payment.callback');

require __DIR__.'/auth.php';