<?php
// routes/web.php — Complete (Batches 1–7)

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CollectionController;
use App\Http\Controllers\Admin\ColorController;
use App\Http\Controllers\Admin\CouponController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\InventoryController;
use App\Http\Controllers\Admin\InvoiceController;
use App\Http\Controllers\Admin\LoyaltyController;
use App\Http\Controllers\Admin\MaterialController;
use App\Http\Controllers\Admin\MetalController;
use App\Http\Controllers\Admin\NotificationAnalyticsController;

use App\Http\Controllers\Admin\NotificationController;
use App\Http\Controllers\Admin\NotificationTemplateController;
use App\Http\Controllers\Admin\NotificationTriggerController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\PurchaseController;
use App\Http\Controllers\Admin\PurityController;
use App\Http\Controllers\Admin\ReferralController;
use App\Http\Controllers\Admin\ReturnController;
use App\Http\Controllers\Admin\ReviewController;
use App\Http\Controllers\Admin\SalesAnalyticsController;
use App\Http\Controllers\Admin\SeoanalyticsController;
use App\Http\Controllers\Admin\SizeController;
use App\Http\Controllers\Admin\StoneController;
use Illuminate\Support\Facades\Route;

















Route::get('/', fn() => redirect()->route('admin.login'));

Route::prefix('admin')->name('admin.')->group(function () {

    Route::get('/login',  [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

    Route::middleware('auth:admin')->group(function () {

        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('/sales-analytics',      [SalesAnalyticsController::class, 'index'])->name('sales.analytics');
        Route::get('/sales-analytics/data', [SalesAnalyticsController::class, 'getAnalyticsData'])->name('sales.analytics.data');

        Route::get('/products-analytics', [ProductController::class, 'analytics'])->name('products.analytics');
        Route::resource('products', ProductController::class);

        // Route::patch('/collections/{collection}/toggle-status', [CollectionController::class, 'toggleStatus'])->name('collections.toggle-status');
        // Route::resource('collections', CollectionController::class);
            Route::resource('collections', CollectionController::class);

    /* CATEGORY ROUTES */

    Route::resource('categories', CategoryController::class);

    /* PRODUCT ROUTES */

    Route::resource('products', ProductController::class);

        Route::resource('categories', CategoryController::class);
        
        Route::post('/orders/{id}/confirm',          [OrderController::class, 'confirm'])->name('orders.confirm');
        Route::post('/orders/{id}/cancel',           [OrderController::class, 'cancel'])->name('orders.cancel');
        Route::post('/orders/{id}/create-shipment',  [OrderController::class, 'createShipment'])->name('orders.create-shipment');
        Route::get('/orders/{id}/download-label',    [OrderController::class, 'downloadLabel'])->name('orders.download-label');
        Route::post('/orders/{id}/ready-for-pickup', [OrderController::class, 'readyForPickup'])->name('orders.ready-for-pickup');
        Route::post('/orders/{id}/picked-up',        [OrderController::class, 'pickedUp'])->name('orders.picked-up');
        Route::post('/orders/{id}/start-processing', [OrderController::class, 'startProcessing'])->name('orders.start-processing');
        Route::post('/orders/{id}/out-for-delivery', [OrderController::class, 'outForDelivery'])->name('orders.out-for-delivery');
        Route::post('/orders/{id}/mark-delivered',   [OrderController::class, 'markDelivered'])->name('orders.mark-delivered');
        Route::get('/orders/bulk',                   [OrderController::class, 'bulk'])->name('orders.bulk');
        Route::get('/orders/bulk/{id}',              [OrderController::class, 'bulkShow'])->name('orders.bulk-show');
        Route::delete('/orders/bulk/{id}',           [OrderController::class, 'bulkDestroy'])->name('orders.bulk-destroy');
        Route::resource('orders', OrderController::class)->only(['index', 'show']);

        Route::get('/payments/export', [PaymentController::class, 'export'])->name('payments.export');
        Route::get('/payments',        [PaymentController::class, 'index'])->name('payments.index');
        Route::get('/payments/{id}',   [PaymentController::class, 'show'])->name('payments.show');

        Route::resource('purchases', PurchaseController::class)->only(['index', 'show', 'edit', 'destroy']);
        Route::resource('returns',   ReturnController::class)->only(['index', 'edit', 'destroy']);

        Route::patch('/customers/{id}/toggle-status', [CustomerController::class, 'toggleStatus'])->name('customers.toggle-status');
        Route::post('/customers/add-points',          [CustomerController::class, 'addPoints'])->name('customers.add-points');
        Route::resource('customers', CustomerController::class)->only(['index', 'show', 'edit', 'update', 'destroy']);
        Route::get('/inventory', [InventoryController::class, 'index'])->name('inventory.index'); 

        // age-groups
        // AGE GROUPS
Route::get('/age-groups', [CategoryController::class,'ageGroups'])
    ->name('age-groups.index');

Route::get('/age-groups/create', [CategoryController::class,'createAgeGroup'])
    ->name('age-groups.create');

Route::post('/age-groups', [CategoryController::class,'storeAgeGroup'])
    ->name('age-groups.store');

Route::get('/age-groups/{id}/edit', [CategoryController::class,'editAgeGroup'])
    ->name('age-groups.edit');

Route::put('/age-groups/{id}', [CategoryController::class,'updateAgeGroup'])
    ->name('age-groups.update');

// ----- COLORS -----
Route::get('/colors',          [ColorController::class, 'index'])  ->name('colors.index');
Route::post('/colors',         [ColorController::class, 'store'])  ->name('colors.store');
Route::get('/colors/{id}/edit',[ColorController::class, 'edit'])   ->name('colors.edit');
Route::put('/colors/{id}',     [ColorController::class, 'update']) ->name('colors.update');

// ----- MATERIALS -----
Route::get('/materials',        [MaterialController::class, 'index'])  ->name('materials.index');
Route::post('/materials',       [MaterialController::class, 'store'])  ->name('materials.store');
Route::delete('/materials/{id}',[MaterialController::class, 'destroy'])->name('materials.destroy');
// ----- METALS -----
Route::get('/metals', [MetalController::class, 'index'])->name('metals.index');
Route::post('/metals', [MetalController::class, 'store'])->name('metals.store');
Route::get('/metals/{id}/edit', [MetalController::class, 'edit'])->name('metals.edit');
Route::put('/metals/{id}', [MetalController::class, 'update'])->name('metals.update');
Route::delete('/metals/{id}', [MetalController::class, 'destroy'])->name('metals.destroy');


// ----- PURITY -----
Route::get('/purities', [PurityController::class, 'index'])->name('purities.index');
Route::post('/purities', [PurityController::class, 'store'])->name('purities.store');
Route::get('/purities/{id}/edit', [PurityController::class, 'edit'])->name('purities.edit');
Route::put('/purities/{id}', [PurityController::class, 'update'])->name('purities.update');
Route::delete('/purities/{id}', [PurityController::class, 'destroy'])->name('purities.destroy');


// ----- STONES -----
Route::get('/stones', [StoneController::class, 'index'])->name('stones.index');
Route::post('/stones', [StoneController::class, 'store'])->name('stones.store');
Route::get('/stones/{id}/edit', [StoneController::class, 'edit'])->name('stones.edit');
Route::put('/stones/{id}', [StoneController::class, 'update'])->name('stones.update');
Route::delete('/stones/{id}', [StoneController::class, 'destroy'])->name('stones.destroy');


// ----- SIZES -----
Route::get('/sizes', [SizeController::class, 'index'])->name('sizes.index');
Route::post('/sizes', [SizeController::class, 'store'])->name('sizes.store');
Route::get('/sizes/{id}/edit', [SizeController::class, 'edit'])->name('sizes.edit');
Route::put('/sizes/{id}', [SizeController::class, 'update'])->name('sizes.update');
Route::delete('/sizes/{id}', [SizeController::class, 'destroy'])->name('sizes.destroy');

        // ── Invoices ───────────── 
     Route::get('/invoices',              [InvoiceController::class, 'index'])->name('invoices.index');
    Route::get('/invoices/export',       [InvoiceController::class, 'export'])->name('invoices.export');
    Route::get('/invoices/{invoice}/view', [InvoiceController::class, 'view'])->name('invoices.view');
       Route::get('invoices', [InvoiceController::class, 'index'])->name('invoices.index');

    Route::get('invoices/export', [InvoiceController::class, 'export'])->name('invoices.export');

    Route::get('invoices/{id}/view', [InvoiceController::class, 'view']);

    Route::delete('invoices/{id}', [InvoiceController::class, 'destroy']);
    
//         Route::get('/banners/dashboard', [BannerController::class, 'dashboard'])->name('banners.dashboard'); Route::post('/banners/dashboard', [BannerController::class, 'dashboardUpdate'])->name('banners.dashboard.update'); Route::resource('banners', BannerController::class)->only(['index','create','store','edit','update','destroy']);
     
// Route::get('/banners',[BannerController::class,'index'])->name('banners.index');

// Route::get('/admin/delay-banners',[BannerController::class,'delayBanners'])->name('banners.delay');


    Route::get('/banners', [BannerController::class, 'index'])->name('banners.index');

    Route::get('/banner-add-edit', [BannerController::class, 'create'])->name('banners.create');
    Route::post('/banner-store', [BannerController::class, 'store'])->name('banners.store');

    Route::get('/banners/edit/{id}', [BannerController::class, 'edit'])->name('banners.edit');
    Route::put('/banners/update/{id}', [BannerController::class, 'update'])->name('banners.update');

    Route::delete('/banners/delete/{id}', [BannerController::class, 'destroy'])->name('banners.delete');

    Route::get('/delay-banners', [BannerController::class, 'delay'])->name('banners.delay');
    Route::post('/delay-banners', [BannerController::class, 'updateDelay'])->name('banners.delay.update');


 Route::resource('coupons', CouponController::class);
// notification


    Route::resource('notifications', NotificationController::class);

Route::get('/notification-logger', [NotificationTemplateController::class, 'index'])
    ->name('notifications.logger');
    Route::get('notifications/send/{id}', [NotificationController::class,'send'])
        ->name('notifications.send');
 
    Route::resource('notification-templates',NotificationTemplateController::class);
    Route::get('notification-triggers', [NotificationTriggerController::class, 'index'])
    ->name('notification-triggers.index');

Route::post('notification-triggers/store', [NotificationTriggerController::class, 'store'])
    ->name('notification-triggers.store');

Route::get('notification-triggers/toggle/{id}', [NotificationTriggerController::class, 'toggle']);

Route::delete('notification-triggers/{id}', [NotificationTriggerController::class, 'destroy'])
    ->name('notification-triggers.destroy');
    Route::get('notification-analytics', 
    [NotificationAnalyticsController::class, 'index']
)->name('notification.analytics');
// review
Route::get('/review',[ReviewController::class,'index'])->name('reviews.index');


Route::get('/admin/profile', [ProfileController::class, 'index'])
    ->name('profile');
// seo
  Route::get('/seo-analytics', [SeoanalyticsController::class, 'index'])
        ->name('seo.analytics');


Route::get('/coupon-analytics',[CouponController::class,'analytics'])->name('coupons.analytics');


// blog
       Route::resource('blogs', BlogController::class);

        Route::get('/loyalty',                            [LoyaltyController::class, 'index'])->name('loyalty.index');
        Route::get('/loyalty/{customerId}/transactions',  [LoyaltyController::class, 'transactions'])->name('loyalty.transactions');

        Route::get('/referral',           [ReferralController::class, 'index'])->name('referral.index');
        Route::post('/referral/settings', [ReferralController::class, 'updateSettings'])->name('referral.settings');

      
        // admin-index
Route::get('/admin/admin', [AdminController::class,'index'])
    ->name('rbac');

    });
});


