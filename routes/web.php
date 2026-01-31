<?php

use Illuminate\Support\Facades\Route;

Route::get('/', \App\Livewire\Home::class)->name('home');

// API Routes
Route::get('/api/search-suggestions', [\App\Http\Controllers\SearchController::class, 'suggestions']);

// Shop Routes
Route::prefix('shop')->as('shop.')->group(function (): void {
    Route::get('/', \App\Livewire\Shop\ProductCatalog::class)->name('index');
    Route::get('/search', \App\Livewire\Shop\Search::class)->name('search');
    Route::get('/product/{product}', \App\Livewire\Shop\ProductDetail::class)->name('product');
    Route::get('/cart', \App\Livewire\Shop\ShoppingCart::class)->name('cart');
    Route::get('/checkout', \App\Livewire\Shop\Checkout::class)->name('checkout');
    Route::get('/payment/{order}', \App\Livewire\Shop\PaymentPage::class)->name('payment');
    Route::get('/payment/success/{order_id}', fn($orderId) => app(\App\Livewire\Shop\PaymentStatus::class, ['orderId' => $orderId, 'status' => 'success']))->name('payment.success');
    Route::get('/payment/pending/{order_id}', fn($orderId) => app(\App\Livewire\Shop\PaymentStatus::class, ['orderId' => $orderId, 'status' => 'pending']))->name('payment.pending');
    Route::get('/payment/failed/{order_id}', fn($orderId) => app(\App\Livewire\Shop\PaymentStatus::class, ['orderId' => $orderId, 'status' => 'failed']))->name('payment.failed');
    Route::get('/order/{order}/confirmation', \App\Livewire\Shop\OrderConfirmation::class)->name('order.confirmation');
});

// Midtrans Payment Routes
Route::prefix('api/midtrans')->as('midtrans.')->group(function (): void {
    Route::post('/notification', [\App\Http\Controllers\MidtransController::class, 'notification'])->name('notification');
});

Route::get('/shop/payment/finish', [\App\Http\Controllers\MidtransController::class, 'finish'])->name('shop.payment.finish');
Route::get('/shop/payment/unfinish', [\App\Http\Controllers\MidtransController::class, 'unfinish'])->name('shop.payment.unfinish');
Route::get('/shop/payment/error', [\App\Http\Controllers\MidtransController::class, 'error'])->name('shop.payment.error');

Route::get('/dashboard', \App\Livewire\Dashboard::class)->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth'])->group(function (): void {

    // Impersonations
    Route::post('/impersonate/{user}', [\App\Http\Controllers\ImpersonationController::class, 'store'])->name('impersonate.store')->middleware('can:impersonate');
    Route::delete('/impersonate/stop', [\App\Http\Controllers\ImpersonationController::class, 'destroy'])->name('impersonate.destroy');

    // Settings
    Route::redirect('settings', 'settings/profile');
    Route::get('settings/profile', \App\Livewire\Settings\Profile::class)->name('settings.profile');
    Route::get('settings/password', \App\Livewire\Settings\Password::class)->name('settings.password');
    Route::get('settings/appearance', \App\Livewire\Settings\Appearance::class)->name('settings.appearance');
    Route::get('settings/locale', \App\Livewire\Settings\Locale::class)->name('settings.locale');
    Route::get('settings/payment', \App\Livewire\Settings\PaymentSettings::class)->name('settings.payment')->middleware('can:access dashboard');

    // Cashier / POS
    Route::prefix('cashier')->as('cashier.')->group(function (): void {
        Route::get('/pos', \App\Livewire\Cashier\Pos::class)->name('pos')->middleware('can:access pos');
        Route::get('/orders', \App\Livewire\Cashier\Orders::class)->name('orders')->middleware('can:view orders');
        Route::get('/orders/{order}', \App\Livewire\Cashier\OrderDetail::class)->name('orders.show')->middleware('can:view orders');
        Route::get('/receipt-print/{order}', function (\App\Models\Order $order) {
            $order->load(['items.product', 'user']);
            return view('livewire.cashier.receipt', compact('order'));
        })->name('receipt.print')->middleware('can:view orders');
    });

    // Admin
    Route::prefix('admin')->as('admin.')->group(function (): void {
        Route::get('/', \App\Livewire\Admin\Index::class)->middleware(['auth', 'verified'])->name('index')->middleware('can:access dashboard');
        Route::get('/users', \App\Livewire\Admin\Users::class)->name('users.index')->middleware('can:view users');
        Route::get('/users/create', \App\Livewire\Admin\Users\CreateUser::class)->name('users.create')->middleware('can:create users');
        Route::get('/users/{user}', \App\Livewire\Admin\Users\ViewUser::class)->name('users.show')->middleware('can:view users');
        Route::get('/users/{user}/edit', \App\Livewire\Admin\Users\EditUser::class)->name('users.edit')->middleware('can:update users');
        Route::get('/roles', \App\Livewire\Admin\Roles::class)->name('roles.index')->middleware('can:view roles');
        Route::get('/roles/create', \App\Livewire\Admin\Roles\CreateRole::class)->name('roles.create')->middleware('can:create roles');
        Route::get('/roles/{role}/edit', \App\Livewire\Admin\Roles\EditRole::class)->name('roles.edit')->middleware('can:update roles');
        Route::get('/permissions', \App\Livewire\Admin\Permissions::class)->name('permissions.index')->middleware('can:view permissions');
        Route::get('/permissions/create', \App\Livewire\Admin\Permissions\CreatePermission::class)->name('permissions.create')->middleware('can:create permissions');
        Route::get('/permissions/{permission}/edit', \App\Livewire\Admin\Permissions\EditPermission::class)->name('permissions.edit')->middleware('can:update permissions');
        Route::get('/products', \App\Livewire\Admin\Products::class)->name('products.index')->middleware('can:view products');
        Route::get('/products/create', \App\Livewire\Admin\Products\CreateProduct::class)->name('products.create')->middleware('can:create products');
        Route::get('/products/{product}/edit', \App\Livewire\Admin\Products\EditProduct::class)->name('products.edit')->middleware('can:update products');
        Route::get('/categories', \App\Livewire\Admin\Categories::class)->name('categories.index')->middleware('can:view categories');
        Route::get('/categories/{category}/edit', \App\Livewire\Admin\Categories\EditCategory::class)->name('categories.edit')->middleware('can:update categories');
        Route::get('/customers', \App\Livewire\Admin\Customers::class)->name('customers.index')->middleware('can:view users');
        Route::get('/customers/{customer}', \App\Livewire\Admin\Customers\ViewCustomer::class)->name('customers.show')->middleware('can:view users');
        Route::get('/reports', \App\Livewire\Admin\Reports::class)->name('reports.index')->middleware('can:view orders');
    });
});

require __DIR__.'/auth.php';
