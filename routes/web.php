<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;

use App\Models\Order;
use App\Services\ClickPesaService;

// Public & Customer Controllers
use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\ProductViewController;
use App\Http\Controllers\CategoryViewController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\AffiliateController;
use App\Http\Controllers\CommissionController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\AddressController;
use App\Http\Controllers\WithdrawalController;
use App\Http\Controllers\ReferralController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\TrackingController;
use App\Http\Controllers\CourierController;
use App\Http\Controllers\HomeController;

// Admin Controllers
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\CategoryShippingRateController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ShippingRateController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\CouponController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\VendorWithdrawalController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\PaymentController as AdminPaymentController;
use App\Http\Controllers\Admin\AddressController as AdminAddressController;

// Vendor Controllers (Wauzaji)
use App\Http\Controllers\Vendor\DashboardController as VendorDashboardController;
use App\Http\Controllers\Vendor\ReportController as VendorReportController;
use App\Http\Controllers\Vendor\ProductController as VendorProductController;
use App\Http\Controllers\Vendor\OrderController as VendorOrderController;
use App\Http\Controllers\Vendor\WalletController as VendorWalletController;
use App\Http\Controllers\Vendor\ProfileController as VendorProfileController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ========================
// PUBLIC / GUEST ROUTES
// ========================

Route::get('/', [WelcomeController::class, 'index'])->name('welcome');

Route::get('/products', [ProductViewController::class, 'index'])->name('products.index');
Route::get('/products/{slug}', [ProductViewController::class, 'show'])->name('products.show');

Route::get('/categories', [CategoryViewController::class, 'index'])->name('categories.index');
Route::get('/category/{slug}', [CategoryViewController::class, 'show'])->name('categories.show');

Route::get('/cart/count', [CartController::class, 'count'])->name('cart.count');
Route::post('/cart/update-quantity', [CartController::class, 'updateQuantity'])->name('cart.update-quantity');

Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
Route::post('/checkout/calculate-shipping', [CheckoutController::class, 'calculateShipping'])->name('checkout.calculate-shipping');

Route::get('/search', [SearchController::class, 'search'])->name('search');

Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'store']);

// ========================
// CLICKPESA PAYMENT ROUTES
// ========================

Route::post('/payment/process/{order}', [PaymentController::class, 'processClickPesa'])->name('payment.process');
Route::post('/payment/{order}/shipping', [CheckoutController::class, 'updateShipping'])
    ->name('payment.shipping');

Route::post('/payment/clickpesa/callback', [PaymentController::class, 'clickPesaCallback'])
    ->name('clickpesa.callback')
    ->withoutMiddleware([\App\Http\Middleware\VerifyCsrfToken::class]); // Ondoa CSRF kwa ajili ya external Webhook

Route::get('/payment/{order}/initiate', [PaymentController::class, 'initiate'])->name('payment.initiate');

Route::get('/payment/success/{order}', [PaymentController::class, 'success'])->name('payment.success');
Route::get('/payment/failed/{order}', [PaymentController::class, 'failed'])->name('payment.failed');

Route::get('/clickpesa/test-balance', function (ClickPesaService $clickPesa) {
    $token = $clickPesa->getAccessToken();

    $response = Http::withHeaders([
        'Authorization' => 'Bearer ' . $token,
        'Accept'        => 'application/json',
    ])->get('https://api.clickpesa.com/third-parties/account/balance');

    return response()->json([
        'status' => $response->status(),
        'body'   => $response->json() ?? $response->body(),
    ]);
});

// ========================
// AUTHENTICATION ROUTES
// ========================

Auth::routes(); 
Route::get('/home', [HomeController::class, 'index'])->name('home');

// ========================
// E-COMMERCE CART & CHECKOUT
// ========================

Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');

Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');
Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
Route::get('/orders/success/{id}', [OrderController::class, 'success'])->name('orders.success');

// Route ya kurudia malipo ya order ambayo haijalipwa
Route::get('/orders/{order}/re-pay', [PaymentController::class, 'rePay'])->name('payment.repay');

// Route ya moja kwa moja ya malipo kupitia Controller badala ya Closure
Route::post('/payment/clickpesa/{order}', [PaymentController::class, 'processClickPesa'])->name('clickpesa.pay');

// ========================
// PROTECTED ROUTES (Inahitaji Login)
// ========================

Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');
   
    // My Orders
    Route::get('/my-orders', [OrderController::class, 'myOrders'])->name('my-orders');

    // Affiliate Routes
    Route::prefix('affiliate')->name('affiliate.')->group(function () {
        Route::get('/dashboard', [AffiliateController::class, 'dashboard'])->name('dashboard');
        Route::get('/link', [AffiliateController::class, 'generateLink'])->name('link');
        Route::get('/commissions', [CommissionController::class, 'index'])->name('commissions');
        Route::get('/withdrawals', [WithdrawalController::class, 'index'])->name('withdrawals');
        Route::post('/withdrawals', [WithdrawalController::class, 'store'])->name('withdrawals.store');
        Route::get('/referrals', [ReferralController::class, 'index'])->name('referrals');
        Route::get('/products', [AffiliateController::class, 'products'])->name('products');
    });

    // Addresses
    Route::resource('addresses', AddressController::class)->except(['show', 'edit', 'update']);
    Route::post('/addresses/{address}/default', [AddressController::class, 'setDefault'])->name('addresses.default');
    Route::get('/notifications', [\App\Http\Controllers\NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/read', [\App\Http\Controllers\NotificationController::class, 'markAsRead'])->name('notifications.mark-read');
    Route::post('/notifications/mark-all-read', [\App\Http\Controllers\NotificationController::class, 'markAllAsRead'])->name('notifications.mark-all-read');
});

// ========================
// VENDOR ROUTES (Muuza Duka / Multi-Vendor)
// ========================

Route::prefix('vendor')->middleware(['auth', 'role:vendor'])->name('vendor.')->group(function () {
    // Vendor Dashboard & Analytics
    Route::get('/dashboard', [VendorDashboardController::class, 'index'])->name('dashboard');

    // Vendor Products Management
    Route::resource('products', VendorProductController::class);
    Route::delete('products/image/{image}', [\App\Http\Controllers\Vendor\ProductController::class, 'deleteImage'])
    ->name('products.delete-image');

    // Vendor Orders (Oda za bidhaa za vendor husika)
    Route::get('/orders', [VendorOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [VendorOrderController::class, 'show'])->name('orders.show');

    // Vendor Wallet, Earnings & Payouts (Mapato, Makato, na kutoa pesa)
    Route::get('/wallet', [VendorWalletController::class, 'index'])->name('wallet.index');
    Route::post('/wallet/payout', [VendorWalletController::class, 'requestPayout'])->name('wallet.payout');

    // Vendor Store Profile & Settings (Logo, Banner, na maelezo ya duka)
    Route::get('/profile', [VendorProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [VendorProfileController::class, 'update'])->name('profile.update');

    Route::get('/reports', [VendorReportController::class, 'index'])->name('reports.index');
});

// ========================
// ADMIN ROUTES (Admin/Sub-Admin Only)
// ========================

Route::prefix('admin')->middleware(['auth', 'role:admin|sub-admin'])->name('admin.')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Resource Controllers
    Route::resource('categories', CategoryController::class);
    Route::resource('products', ProductController::class);
    Route::delete('products/image/{image}', [ProductController::class, 'deleteImage'])->name('products.delete-image');
    Route::get('/products/{product}/duplicate', [ProductController::class, 'duplicate'])->name('products.duplicate');
    Route::resource('orders', AdminOrderController::class);
    Route::resource('users', UserController::class);
    Route::resource('roles', RoleController::class);
    Route::resource('permissions', PermissionController::class);
    Route::resource('banners', BannerController::class);
    Route::resource('coupons', CouponController::class);
    
    Route::get('/addresses', [AdminAddressController::class, 'index'])->name('addresses.index');
    Route::patch('/addresses/{order}/status', [AdminAddressController::class, 'updateStatus'])->name('addresses.update-status');
    Route::patch('/orders/{order}/complete', [AdminOrderController::class, 'complete'])->name('orders.complete');
    Route::patch('/orders/{order}/assign-courier', [AdminOrderController::class, 'assignCourier'])->name('orders.assign-courier');
    
    Route::get('/withdrawals/{withdrawal}', [WithdrawalController::class, 'adminShow'])->name('withdrawals.show');
    Route::post('/withdrawals/{withdrawal}/approve', [WithdrawalController::class, 'approve'])->name('withdrawals.approve');
    Route::get('/withdrawals', [WithdrawalController::class, 'adminIndex'])->name('withdrawals.index');

    Route::get('/reports/chart-data', [ReportController::class, 'chartData'])->name('reports.chartData');
    Route::get('/reports/sales-pdf', [ReportController::class, 'downloadSalesPDF'])->name('reports.salesPdf');
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/sales', [ReportController::class, 'sales'])->name('reports.sales');
    Route::get('/reports/commissions', [ReportController::class, 'commissions'])->name('reports.commissions');
    Route::get('/reports/affiliates', [ReportController::class, 'affiliates'])->name('reports.affiliates');

    Route::get('/commissions', [CommissionController::class, 'adminIndex'])->name('commissions.index');
    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
    Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');

    Route::resource('payments', AdminPaymentController::class)->only(['index', 'show']);
    Route::get('/notifications', [\App\Http\Controllers\Admin\NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/mark-read', [\App\Http\Controllers\Admin\NotificationController::class, 'markAsRead'])->name('notifications.mark-read');
    Route::post('/notifications/mark-all-read', [\App\Http\Controllers\Admin\NotificationController::class, 'markAllAsRead'])->name('notifications.mark-all-read');
    Route::delete('/notifications/{id}', [\App\Http\Controllers\Admin\NotificationController::class, 'destroy'])->name('notifications.destroy');
    Route::post('/notifications/send', [\App\Http\Controllers\Admin\NotificationController::class, 'adminSend'])->name('notifications.send');

    // Admin Messages Routes
    Route::get('/contacts', [\App\Http\Controllers\Admin\ContactController::class, 'index'])->name('contacts.index');
    Route::get('/contacts/{id}', [\App\Http\Controllers\Admin\ContactController::class, 'show'])->name('contacts.show');
    Route::delete('/contacts/{id}', [\App\Http\Controllers\Admin\ContactController::class, 'destroy'])->name('contacts.destroy');

    // Delivery & Shipping Rates Management Routes
    Route::resource('shipping-rates', ShippingRateController::class)->except(['create', 'show', 'edit']);
    Route::get('category-shipping-rates', [CategoryShippingRateController::class, 'index'])->name('category-shipping-rates.index');
    Route::put('category-shipping-rates/{category}', [CategoryShippingRateController::class, 'update'])->name('category-shipping-rates.update');
    Route::post('shipping-rates/free-delivery', [ShippingRateController::class, 'updateFreeDelivery'])
    ->name('shipping_rates.free_delivery');
    
    Route::get('/vendors/withdrawals', [VendorWithdrawalController::class, 'index'])->name('vendors.withdrawals');
    Route::post('/vendors/withdrawals/{withdrawal}/approve', [VendorWithdrawalController::class, 'approve'])->name('vendors.withdrawals.approve');
    Route::post('/vendors/withdrawals/{withdrawal}/pay', [VendorWithdrawalController::class, 'pay'])->name('vendors.withdrawals.pay');
Route::post('/vendors/withdrawals/{withdrawal}/reject', [VendorWithdrawalController::class, 'reject'])->name('vendors.withdrawals.reject');
Route::post('/vendors/withdrawals/{withdrawal}/revert', [VendorWithdrawalController::class, 'revert'])->name('vendors.withdrawals.revert');
});

// ========================
// UTILITY & LANGUAGE ROUTES
// ========================

// Test Route ya ClickPesa Token Integration
Route::get('/clickpesa/test-token', function (ClickPesaService $clickPesa) {
    try {
        $token = $clickPesa->getAccessToken();

        return response()->json([
            'status' => 'SUCCESS',
            'token'  => $token
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'status'  => 'FAILED',
            'message' => $e->getMessage()
        ], 500);
    }
});

// Route ya kubadilisha lugha
Route::get('/lang/{locale}', [LanguageController::class, 'switchLanguage'])->name('lang.switch');

Route::post('/log-gps-error', function (Request $request) {
    Log::error('GPS Frontend Error / Geocoder Failed: ' . json_encode($request->all()));
    return response()->json(['status' => 'logged']);
});

// Msafirishaji (courier) — anahitaji kuwa login na kuwa na role 'courier'
Route::middleware(['auth', 'role:courier'])->prefix('courier')->name('courier.')->group(function () {
    Route::get('/deliveries', [CourierController::class, 'myDeliveries'])->name('deliveries');
    Route::post('/orders/{order}/ping', [CourierController::class, 'pingLocation'])->name('ping');
});

// Ufuatiliaji wa umma — mteja anafuatilia kwa namba ya oda, hauhitaji login
Route::get('/fuatilia/{orderNumber}', [TrackingController::class, 'show'])->name('tracking.show');

Route::get('/fuatilia', [TrackingController::class, 'index'])->name('tracking.index');
Route::post('/fuatilia', [TrackingController::class, 'search'])
    ->middleware('throttle:10,1')
    ->name('tracking.search');