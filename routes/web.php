<?php

use App\Http\Controllers\Customer\FCMTokenController;
use App\Http\Controllers\Customer\FirebaseTokenController;
use App\Http\Controllers\Customer\NotificationController;
use App\Http\Controllers\Customer\TokenController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\UserInfoController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\AdminOrderController;
use App\Http\Controllers\SocialAuthController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SizeController;
use App\Http\Controllers\ColorController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CustomerAuthController;
use App\Http\Controllers\CartController;

// ✅ Home redirects to customer login
Route::get('/', [CustomerAuthController::class, 'showLogin'])->name('home');

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

// ...

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('login', [AdminAuthController::class, 'showLoginForm'])->name('login');
    Route::post('login', [AdminAuthController::class, 'login'])->name('login.submit');
    Route::post('logout', [AdminAuthController::class, 'logout'])->name('logout');

    Route::get('register', [AdminAuthController::class, 'showRegisterForm'])->name('register');
    Route::post('register', [AdminAuthController::class, 'register'])->name('register.submit');

    Route::middleware('admin.auth')->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        // ✅ Product routes
        Route::get('/', [ProductController::class, 'index'])->name('products.index');
        Route::resource('products', ProductController::class)->except(['index'])->names('products');
        Route::post('/products/import', [ProductController::class, 'import'])->name('products.import');
        Route::get('/products-export', [ProductController::class, 'export'])->name('products.export');

        // ✅ Resource routes
        Route::resource('sizes', SizeController::class);
        Route::resource('categories', CategoryController::class);
        Route::resource('colors', ColorController::class);

        // ✅ Orders
        Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{id}', [AdminOrderController::class, 'show'])->name('orders.show');
        Route::patch('/orders/{id}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.updateStatus');

        // ✅ Users Info — FIXED routes
        Route::resource('usersinfo', UserInfoController::class)->names('usersinfo');
        Route::post('usersinfo/{id}/add-points', [UserInfoController::class, 'addPoints'])->name('usersinfo.addpoints');

    });
});


/*
|--------------------------------------------------------------------------
| Customer Auth + OTP Routes
|--------------------------------------------------------------------------
*/
Route::prefix('customer')->name('customer.')->group(function () {
    Route::get('/register', [CustomerAuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [CustomerAuthController::class, 'register']);
    Route::get('/login', [CustomerAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [CustomerAuthController::class, 'login']);
    Route::get('/logout', [CustomerAuthController::class, 'logout'])->name('logout');

    // ✅ OTP login routes
    Route::post('/send-otp', [CustomerAuthController::class, 'sendOtp'])->name('send.otp');
    Route::get('/verify-otp/{id}', [CustomerAuthController::class, 'showOtpForm'])->name('otp.form');
    Route::post('/verify-otp', [CustomerAuthController::class, 'verifyOtp'])->name('verify.otp');
    Route::post('/resend-otp/{id}', [CustomerAuthController::class, 'resendOtp'])->name('resend.otp');
    // Route::post('/customer/save-fcm-token', [CustomerAuthController::class, 'saveToken'])->name('saveToken');
    Route::post('/customer/save-token', [CustomerController::class, 'saveToken'])->name('saveToken');

    // Route::post('save-fcm-token', [CustomerAuthController::class, 'saveToken']);







    // Optional separate OTP login page
    Route::get('/login-with-otp', function () {
        return view('customer.otp_login');
    })->name('otp.login.form');

});

/*
|--------------------------------------------------------------------------
| Captcha Routes
|--------------------------------------------------------------------------
*/
Route::get('/captcha', function () {
    return captcha_src('flat');
});
Route::get('/reload-captcha', function () {
    return response()->json(['captcha' => captcha_img('flat')]);
})->name('reload.captcha');

/*
|--------------------------------------------------------------------------
| Social Auth Routes
|--------------------------------------------------------------------------
*/
Route::prefix('customer/login')->group(function () {
    Route::get('/{provider}', [SocialAuthController::class, 'redirectToProvider']);
    Route::get('/{provider}/callback', [SocialAuthController::class, 'handleProviderCallback']);
    Route::get('google', [SocialAuthController::class, 'redirectToGoogle'])->name('google.login');
    Route::get('google/callback', [SocialAuthController::class, 'handleGoogleCallback']);
});

/*
|--------------------------------------------------------------------------
| Customer Dashboard (after login)
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', function () {
    if (!session()->has('customer')) {
        return redirect()->route('customer.login')->with('error', 'Please login first.');
    }
    return view('customer.dashboard');
})->name('dashboard');

/*
|--------------------------------------------------------------------------
| Customer Product View
|--------------------------------------------------------------------------
*/
Route::get('/customer/products', [ProductController::class, 'customerIndex'])->name('customer.products');

/*
|--------------------------------------------------------------------------
| Cart Routes
|--------------------------------------------------------------------------
*/
Route::prefix('cart')->name('cart.')->group(function () {
    Route::get('/', [CartController::class, 'view'])->name('view');
    Route::post('/add/{id}', [CartController::class, 'add'])->name('add');
    Route::delete('/remove/{id}', [CartController::class, 'remove'])->name('remove');
    Route::post('/clear', [CartController::class, 'clear'])->name('clear');
});

/*
|--------------------------------------------------------------------------
| Checkout Routes
|--------------------------------------------------------------------------
*/
Route::prefix('checkout')->name('checkout.')->group(function () {
    Route::get('/address', [CheckoutController::class, 'selectAddress'])->name('address');
    Route::post('/address', [CheckoutController::class, 'storeAddress'])->name('address.store');

    Route::get('/payment', [PaymentController::class, 'show'])->name('payment');
    Route::post('/place-order', [PaymentController::class, 'placeOrder'])->name('placeOrder');
    Route::get('/confirmation', [PaymentController::class, 'confirmation'])->name('confirmation');


});

/*
|--------------------------------------------------------------------------
| Customer Orders
|--------------------------------------------------------------------------
*/
Route::get('/orders', [OrderController::class, 'index'])->name('customer.orders');
// Route::post('/customer/save-token', [OrderController::class, 'saveToken'])->name('customer.saveToken');
// Route::post('/customer/save-token', [NotificationController::class, 'saveToken'])->name('customer.saveToken');


