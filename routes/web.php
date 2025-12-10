<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\SharedLoginController;
use App\Http\Controllers\CustomerAuthController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\TestProductsController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\OrderChatController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CustomerRatingsController;
use App\Http\Controllers\FAQController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\CustomerOrdersController;
use App\Http\Controllers\NotificationPageController;

// Admin Controllers
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\InventoryController;
use App\Http\Controllers\Admin\SalesController;
use App\Http\Controllers\Admin\OrdersController;
use App\Http\Controllers\Admin\CustomersController;
use App\Http\Controllers\Admin\RatingsController;
use App\Http\Controllers\Admin\AdminOrderChatController;
use App\Http\Controllers\Admin\PaymentMethodController;

/*
|--------------------------------------------------------------------------
| Public / Guest routes
|--------------------------------------------------------------------------
*/
Route::view('/', 'home')->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [SharedLoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [SharedLoginController::class, 'login']);

    Route::get('/register', [CustomerAuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [CustomerAuthController::class, 'register'])->name('register.perform');
});

/*
|--------------------------------------------------------------------------
| Location / small APIs used by guest register or other pages
| (single canonical endpoints; avoid duplicates)
|--------------------------------------------------------------------------
*/
Route::get('/api/cities/{province}', [LocationController::class, 'cities'])->name('api.cities');
Route::get('/api/barangays/{city}', [LocationController::class, 'barangays'])->name('api.barangays');

Route::get('/cities/{province}', fn ($provinceId) =>
    \App\Models\City::where('province_id', $provinceId)->orderBy('name')->get(['id', 'name'])
);

Route::get('/barangays/{city}', fn ($cityId) =>
    \App\Models\Barangay::where('city_id', $cityId)->orderBy('name')->get(['id', 'name'])
);

/*
|--------------------------------------------------------------------------
| Authenticated customer routes
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::view('/home', 'home')->name('customer.home');

    // Logout
    Route::post('/logout', [SharedLoginController::class, 'logout'])->name('logout');

    // Profile
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // Cart
    Route::get('/cart', [CartController::class, 'viewCart'])->name('cart.index');
    Route::post('/cart/add', [CartController::class, 'addToCart'])->name('cart.add');

    // Update quantity (PUT or PATCH)
    Route::match(['put', 'patch'], '/cart/{product}', [CartController::class, 'updateCartQuantity'])
        ->name('cart.update');

    // Remove item
    Route::delete('/cart/{product}', [CartController::class, 'removeFromCart'])->name('cart.remove');

    // Checkout
    Route::get('/cart/checkout', [CartController::class, 'checkoutPage'])->name('cart.checkout.page');
    Route::post('/cart/checkout', [CartController::class, 'checkout'])->name('cart.checkout');

    // Shipping fee
    Route::post('/cart/shipping', [CartController::class, 'updateShipping'])->name('cart.shipping');

    // Customer order chat (customer side)
    Route::get('/orders/{order}/chat', [OrderChatController::class, 'show'])->name('orders.chat.show');
    Route::get('/orders/{order}/chat/messages', [OrderChatController::class, 'messages'])->name('orders.chat.messages');
    Route::post('/orders/{order}/chat', [OrderChatController::class, 'store'])->name('orders.chat.store');

    // Customer ratings
    Route::get('/my-ratings', [CustomerRatingsController::class, 'index'])->name('customer.ratings.index');
    Route::get('/my-ratings/{order}/create', [CustomerRatingsController::class, 'create'])->name('customer.ratings.create');
    Route::post('/my-ratings/{order}', [CustomerRatingsController::class, 'store'])->name('customer.ratings.store');

    // Show current customer's orders
    Route::get('/my-orders', [CustomerOrdersController::class, 'index'])->name('orders.index');

    // Customer cancel
    Route::post('/orders/{order}/cancel', [CustomerOrdersController::class, 'cancel'])
        ->name('orders.cancel');
});

/*
|--------------------------------------------------------------------------
| Shop & Public product pages
|--------------------------------------------------------------------------
*/
Route::get('/shop', [ShopController::class, 'index'])->name('shop.index');
Route::get('/shop/{product}', [ShopController::class, 'show'])->name('shop.show');

/* Test & FAQ */
Route::get('/test-products', [TestProductsController::class, 'index'])->name('test-products');
Route::get('/faq', [FAQController::class, 'index'])->name('faq.index');
Route::get('/frequently-asked-questions', [FAQController::class, 'faqs'])->name('faq.faqs');

/* Order completed page */
Route::get('/order-completed', fn () => view('orders.completed'))->name('orders.completed');

/*
|--------------------------------------------------------------------------
| Notifications (customer side)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    // page to view notifications
    Route::get('/notifications', [NotificationPageController::class, 'index'])->name('notifications.index');

    // mark single or all as read (POST)
    Route::post('/notifications/mark-as-read/{id?}', [NotificationPageController::class, 'markAsRead'])
        ->name('notifications.mark-read');

    // JSON endpoint for frontend badge
    Route::get('/notifications/json', function (\Illuminate\Http\Request $request) {
        $user = $request->user();

        return response()->json([
            'unread' => $user->unreadNotifications()->orderBy('created_at', 'desc')->get()->map(function ($n) {
                return [
                    'id'         => $n->id,
                    'data'       => $n->data,
                    'created_at' => $n->created_at,
                ];
            }),
            'read' => $user->readNotifications()->orderBy('created_at', 'desc')->get()->map(function ($n) {
                return [
                    'id'         => $n->id,
                    'data'       => $n->data,
                    'created_at' => $n->created_at,
                    'read_at'    => $n->read_at,
                ];
            }),
        ]);
    })->name('notifications.json');
});

/*
|--------------------------------------------------------------------------
| Admin area
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->group(function () {

    // Redirect /admin -> /admin/dashboard
    Route::redirect('/', '/admin/dashboard');

    // Admin guest routes
    Route::middleware('guest:admin')->group(function () {
        Route::get('/login', [AdminAuthController::class, 'showLoginForm'])->name('login');
        Route::post('/login', [AdminAuthController::class, 'login'])->name('login.post');
    });

    // Admin authenticated routes
    Route::middleware('auth:admin')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Orders, Sales, Reports
        Route::get('/orders', [OrdersController::class, 'index'])->name('orders.index');
        Route::get('/orders/{order}', [OrdersController::class, 'show'])->name('orders.show');
        Route::patch('/orders/{order}/status', [OrdersController::class, 'updateStatus'])->name('orders.status');

        // status API for polling
        Route::get('/orders/{order}/status', [OrdersController::class, 'statusApi'])->name('orders.status.api');

        Route::get('/sales', [SalesController::class, 'index'])->name('sales.index');

        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::post('/reports/generate', [ReportController::class, 'generate'])->name('reports.generate');

        // Admin payment methods (Gcash QR)
        Route::get('payment-methods/{key}/edit', [PaymentMethodController::class, 'edit'])->name('payment_methods.edit');
        Route::put('payment-methods/{key}', [PaymentMethodController::class, 'update'])->name('payment_methods.update');

        // Inventory
        Route::resource('inventory', InventoryController::class)
            ->except(['show'])
            ->names('inventory');

        Route::delete('/inventory/images/{image}', [InventoryController::class, 'destroyImage'])
            ->name('inventory.images.destroy');

        // Archived products
        Route::get('/inventory-archived', [InventoryController::class, 'archived'])
            ->name('inventory.archived');

        Route::post('inventory/{product}/restore', [InventoryController::class, 'restore'])
            ->name('inventory.restore');

        Route::delete('inventory/{product}/force-delete', [InventoryController::class, 'forceDelete'])
            ->name('inventory.force-delete');

        // Customers & Ratings
        Route::resource('customers', CustomersController::class)
            ->only(['index', 'show', 'edit', 'update', 'destroy'])
            ->names('customers');

        Route::resource('ratings', RatingsController::class)
            ->only(['index'])
            ->names('ratings');

        // Admin order chat (admin side)
        Route::get('/orders/{order}/chat', [AdminOrderChatController::class, 'show'])->name('orders.chat.show');
        Route::get('/orders/{order}/chat/messages', [AdminOrderChatController::class, 'messages'])->name('orders.chat.messages');
        Route::post('/orders/{order}/chat', [AdminOrderChatController::class, 'store'])->name('orders.chat.store');

        // Admin logout
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

        // Restore archived customer
        Route::post('customers/{customer}/restore', [CustomersController::class, 'restore'])
            ->name('customers.restore');

        // Permanently delete customer
        Route::delete('customers/{customer}/force-delete', [CustomersController::class, 'forceDelete'])
            ->name('customers.force-delete');
    });
});

/*
|--------------------------------------------------------------------------
| Reviews endpoint
|--------------------------------------------------------------------------
*/
Route::post('/products/{product}/reviews', [\App\Http\Controllers\ReviewController::class, 'store'])
    ->name('products.reviews.store')
    ->middleware('auth');
