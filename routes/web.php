<?php

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CheckoutController;
use App\Models\Product;
use Illuminate\Support\Facades\Route;

use Symfony\Component\Routing\Loader\Configurator\Routes;

// home routes
Route::get('/', function () {
    $products = Product::all();

    return view('frontend.home', compact('products'));
})->name('home');


//  About route
Route::get('/about', function(){
    return view('frontend.pages.about');
});

// account
Route::get('/account', [AccountController::class, 'index'])
    ->middleware('auth')
    ->name('account');
Route::patch('/account/password', [AccountController::class, 'updatePassword'])
    ->middleware('auth')
    ->name('account.password.update');

// Contact
Route::get('/contact', [ContactController::class, 'index'])
    ->name('contact.index');
Route::post('/contact', [ContactController::class, 'store'])
    ->name('contact.store');

// Login-Register
Route::get('/login-register', function () {
    return view('frontend.pages.login-register');
})->name('login');

Route::post('/register', [AuthController::class, 'register'])->name('register');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


// privacy-policy
Route::get('privacy-policy', function(){
    return view('frontend.pages.privacy-policy');
});


// products
Route::get('/shop-card', [CartController::class, 'index'])->name('cart.index');
Route::post('/shop-card/{product}', [CartController::class, 'store'])->name('cart.store');
Route::patch('/shop-card/{product}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/shop-card/{product}', [CartController::class, 'destroy'])->name('cart.destroy');
Route::delete('/shop-card', [CartController::class, 'clear'])->name('cart.clear');

Route::get('/shop-product', function(){
    return redirect('/shop');
});

Route::get('/shop-product/{product}', function(Product $product){
    return view('frontend.pages.shop-product', compact('product'));
})->name('shop-product.show');

Route::get('/shop', function(){
    $products = Product::all();

    return view('frontend.pages.shop', compact('products'));
});


// shop-checkout
Route::get('/shop-checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/shop-checkout', [CheckoutController::class, 'store'])->name('checkout.store');
Route::get('/order-success/{order}', [CheckoutController::class, 'success'])->name('checkout.success');
Route::get('/stripe/cancel/{order}', [CheckoutController::class, 'cancelStripe'])->name('checkout.stripe.cancel');
Route::post('/stripe/webhook', [CheckoutController::class, 'stripeWebhook'])->name('stripe.webhook');





// Admin auth routes
Route::get('/admin-login', [AdminAuthController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin-login', [AdminAuthController::class, 'login'])->name('admin.login.submit');
Route::post('/admin-logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

// admin routes
Route::middleware('admin.only')->group(function () {
    Route::get('/admin-dashboard', [AdminDashboardController::class, 'index'])
        ->name('admin.dashboard');

    // Contacts
    Route::get('/admin-dashboard/contacts', [ContactController::class, 'adminContacts']);

     // orders
    Route::get('/admin-dashboard/users', [UserController::class, 'adminUsers']);
    Route::get('/admin-dashboard/orders', [OrderController::class, 'adminOrders'])->name('admin.orders.index');
    Route::patch('/admin-dashboard/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('admin.orders.status.update');

    Route::get('/admin-dashboard/order-items', [OrderController::class, 'orderItems'])->name('admin.order-items.index');


    // Products
    Route::prefix('admin-dashboard')->name('admin.')->group(function () {
        Route::resource('products', ProductController::class)->names([
            'index' => 'products.index',
            'store' => 'products.store',
            'show' => 'products.show',
            'update' => 'products.update',
            'destroy' => 'products.destroy',
        ]);
    });
});
