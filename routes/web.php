<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Frontend\ShopController;
use App\Http\Controllers\Frontend\UserController;

/*
|--------------------------------------------------------------------------
| Storefront (Frontend User Side) Routes - Hidden for now
|--------------------------------------------------------------------------
*/
Route::get('/', fn () => redirect()->route('admin.login'))->name('home');

/*
Route::get('/shop', [ShopController::class, 'index'])->name('shop');
Route::get('/product/{slug}', [ShopController::class, 'show'])->name('product.show');
Route::get('/cart', [ShopController::class, 'cart'])->name('cart');
Route::get('/checkout', [ShopController::class, 'checkout'])->name('checkout');
Route::post('/checkout', [ShopController::class, 'checkoutProcess'])->name('checkout.process');
Route::get('/checkout/success', [ShopController::class, 'checkoutSuccess'])->name('checkout.success');
Route::get('/track-order', [ShopController::class, 'trackOrder'])->name('track-order.index');
Route::post('/track-order', [ShopController::class, 'trackOrder'])->name('track-order.submit');
Route::post('/subscribe', [ShopController::class, 'subscribe'])->name('subscribe');
Route::get('/lang/{code}', [ShopController::class, 'switchLanguage'])->name('lang.switch');
Route::get('/page/{slug}', [ShopController::class, 'showPage'])->name('page.show');

// User Auth & Customer Dashboard Routes
Route::prefix('user')->name('user.')->group(function () {
    Route::get('/login', [UserController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [UserController::class, 'login'])->name('login.submit');
    Route::get('/register', [UserController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [UserController::class, 'register'])->name('register.submit');
    Route::get('/forgot-password', [UserController::class, 'forgotPassword'])->name('forgot-password');

    // Customer Account
    Route::get('/dashboard', [UserController::class, 'dashboard'])->name('dashboard');
    Route::get('/orders', [UserController::class, 'orders'])->name('orders');
    Route::get('/addresses', [UserController::class, 'addresses'])->name('addresses');
    Route::get('/profile', [UserController::class, 'profile'])->name('profile');
    Route::get('/wishlist', [UserController::class, 'wishlist'])->name('wishlist');
});

// Additional Aliases & Form Actions
Route::post('/user/profile', [UserController::class, 'updateProfile'])->name('profile.update');
Route::post('/user/addresses', [UserController::class, 'storeAddress'])->name('addresses.store');
Route::post('/user/addresses/{id}/default', [UserController::class, 'setDefaultAddress'])->name('addresses.setDefault');
*/

Route::name('admin.')->group(function () {
    // Guest Admin Auth Routes
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

    // Public POS Receipt Route
    Route::get('/pos/receipt/{id}', [\App\Http\Controllers\Admin\PosController::class, 'receipt'])->name('pos.receipt');

    // Authenticated Admin Routes
    Route::middleware('auth:admin,store')->group(function () {
        Route::get('/dashboard', function (\Illuminate\Http\Request $request) {
            $user = auth('admin')->user();
            $isStaff = $user && $user->id !== 1 && !$user->is_it_team;

            $activeRange = $request->get('range', 'year');
            if ($request->filled('start_date') && $request->filled('end_date')) {
                $startDate = \Carbon\Carbon::parse($request->start_date)->startOfDay();
                $endDate = \Carbon\Carbon::parse($request->end_date)->endOfDay();
                $activeRange = 'custom';
            } else {
                $now = now();
                switch ($activeRange) {
                    case 'today':
                        $startDate = $now->copy()->startOfDay();
                        $endDate = $now->copy()->endOfDay();
                        break;
                    case 'yesterday':
                        $startDate = $now->copy()->subDay()->startOfDay();
                        $endDate = $now->copy()->subDay()->endOfDay();
                        break;
                    case '7days':
                        $startDate = $now->copy()->subDays(6)->startOfDay();
                        $endDate = $now->copy()->endOfDay();
                        break;
                    case 'month':
                        $startDate = $now->copy()->startOfMonth();
                        $endDate = $now->copy()->endOfDay();
                        break;
                    case 'year':
                    default:
                        $activeRange = 'year';
                        $startDate = $now->copy()->startOfYear();
                        $endDate = $now->copy()->endOfDay();
                        break;
                }
            }

            $startDateStr = $startDate->format('Y-m-d');
            $endDateStr = $endDate->format('Y-m-d');

            $salesBase = \App\Models\Sale::whereBetween('sale_date', [$startDate, $endDate]);
            if (auth('store')->check()) {
                $salesBase->where('store_id', auth('store')->id());
            }
            if ($user && $user->is_it_team) {
                if ($user->store_id) {
                    $salesBase->where('store_id', $user->store_id);
                }
                $salesBase->where(function ($q) {
                    $q->whereNull('customer_type')->orWhere('customer_type', '!=', 'online');
                })->where(function ($q) {
                    $q->whereNull('customer_name')->orWhere('customer_name', '!=', 'Online Customer');
                });
            }
            if ($isStaff) {
                $salesBase->where('created_by', $user->id);
            }
            $totalSalesAmount = (clone $salesBase)->sum('grand_total');
            $totalSalesCount = (clone $salesBase)->count();
            $totalProducts = \App\Models\Product::count();
            $activeProducts = \App\Models\Product::where('status', true)->count();
            $totalStaff = \App\Models\Admin::where('id', '!=', 1)->count();
            $totalSalesPersons = $isStaff
                ? \App\Models\SalesPerson::where('created_by', $user->id)->count()
                : \App\Models\SalesPerson::count();
            $totalCustomers = \App\Models\Customer::count();
            $totalBulkProducts = \App\Models\BulkProduct::count();
            $lowStockCount = \App\Models\Product::where('opening_stock', '<=', 5)->count();

            $incentivePercent = 0;
            $incentiveEarned = 0;
            if ($isStaff && !empty($user->incentives) && is_array($user->incentives)) {
                foreach ($user->incentives as $slab) {
                    $from = (float) ($slab['from_amount'] ?? $slab['target_from'] ?? 0);
                    $rawTo = $slab['to_amount'] ?? $slab['target_to'] ?? null;
                    $to = ($rawTo !== null && $rawTo !== '') ? (float) $rawTo : null;
                    $pct = (float) ($slab['percent'] ?? $slab['incentive_percent'] ?? 0);
                    if ($totalSalesAmount >= $from && ($to === null || $totalSalesAmount <= $to)) {
                        $incentivePercent = $pct;
                        break;
                    }
                }
                $incentiveEarned = ($totalSalesAmount * $incentivePercent) / 100;
            }

            $recentSales = (clone $salesBase)->with('salesPerson')->latest('sale_date')->take(5)->get();
            $lowStockProducts = \App\Models\Product::where('opening_stock', '<=', 5)->orderBy('opening_stock')->take(5)->get();

            $paymentBreakdown = [
                'cash' => (float) (clone $salesBase)->where('payment_method', 'cash')->sum('grand_total'),
                'upi' => (float) (clone $salesBase)->where('payment_method', 'upi')->sum('grand_total'),
                'card' => (float) (clone $salesBase)->where('payment_method', 'card')->sum('grand_total'),
                'bank' => (float) (clone $salesBase)->where('payment_method', 'bank')->sum('grand_total'),
            ];

            $splitSales = (clone $salesBase)->where('payment_method', 'split')->get(['payment_details']);
            foreach ($splitSales as $splitSale) {
                if (is_array($splitSale->payment_details)) {
                    foreach ($splitSale->payment_details as $detail) {
                        $method = strtolower((string) ($detail['method'] ?? ''));
                        $amount = (float) ($detail['amount'] ?? 0);
                        if (isset($paymentBreakdown[$method]) && $amount > 0) {
                            $paymentBreakdown[$method] += $amount;
                        }
                    }
                }
            }

            $dailySalesLabels = [];
            $dailySalesData = [];
            for ($i = 6; $i >= 0; $i--) {
                $date = $endDate->copy()->subDays($i);
                $dailySalesLabels[] = $date->format('d M');
                $dailyQuery = \App\Models\Sale::whereDate('sale_date', $date->toDateString());
                if (auth('store')->check()) {
                    $dailyQuery->where('store_id', auth('store')->id());
                }
                if ($user && $user->is_it_team) {
                    $dailyQuery->where(function ($q) {
                        $q->whereNull('customer_type')->orWhere('customer_type', '!=', 'online');
                    })->where(function ($q) {
                        $q->whereNull('customer_name')->orWhere('customer_name', '!=', 'Online Customer');
                    });
                }
                if ($isStaff) {
                    $dailyQuery->where('created_by', $user->id);
                }
                $dailySalesData[] = (float) $dailyQuery->sum('grand_total');
            }

            return view('admin.dashboard', compact(
                'isStaff',
                'totalSalesAmount',
                'totalSalesCount',
                'totalProducts',
                'activeProducts',
                'totalStaff',
                'totalSalesPersons',
                'totalCustomers',
                'totalBulkProducts',
                'lowStockCount',
                'recentSales',
                'lowStockProducts',
                'paymentBreakdown',
                'dailySalesLabels',
                'dailySalesData',
                'activeRange',
                'startDateStr',
                'endDateStr',
                'incentivePercent',
                'incentiveEarned'
            ));
        })->name('dashboard');

        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

        // Sidebar Navigation Route Placeholders (for UI preview without missing-route errors)
        // Parties - Customers & Suppliers
        Route::prefix('parties')->name('parties.')->group(function () {
            // Customers
            Route::get('/customers', [\App\Http\Controllers\Admin\CustomerController::class, 'index'])->name('customers');
            Route::get('/customers/create', [\App\Http\Controllers\Admin\CustomerController::class, 'create'])->name('customers.create');
            Route::post('/customers', [\App\Http\Controllers\Admin\CustomerController::class, 'store'])->name('customers.store');
            Route::get('/customers/{customer}', [\App\Http\Controllers\Admin\CustomerController::class, 'show'])->name('customers.show');
            Route::get('/customers/{customer}/edit', [\App\Http\Controllers\Admin\CustomerController::class, 'edit'])->name('customers.edit');
            Route::put('/customers/{customer}', [\App\Http\Controllers\Admin\CustomerController::class, 'update'])->name('customers.update');
            Route::delete('/customers/{customer}', [\App\Http\Controllers\Admin\CustomerController::class, 'destroy'])->name('customers.destroy');
            Route::get('/api/customers', [\App\Http\Controllers\Admin\CustomerController::class, 'apiIndex'])->name('customers.api');

            // Suppliers
            Route::get('/suppliers', [\App\Http\Controllers\Admin\SupplierController::class, 'index'])->name('suppliers');
            Route::get('/suppliers/create', [\App\Http\Controllers\Admin\SupplierController::class, 'create'])->name('suppliers.create');
            Route::post('/suppliers', [\App\Http\Controllers\Admin\SupplierController::class, 'store'])->name('suppliers.store');
            Route::get('/suppliers/{supplier}', [\App\Http\Controllers\Admin\SupplierController::class, 'show'])->name('suppliers.show');
            Route::get('/suppliers/{supplier}/edit', [\App\Http\Controllers\Admin\SupplierController::class, 'edit'])->name('suppliers.edit');
            Route::put('/suppliers/{supplier}', [\App\Http\Controllers\Admin\SupplierController::class, 'update'])->name('suppliers.update');
            Route::delete('/suppliers/{supplier}', [\App\Http\Controllers\Admin\SupplierController::class, 'destroy'])->name('suppliers.destroy');
            Route::get('/api/suppliers', [\App\Http\Controllers\Admin\SupplierController::class, 'apiIndex'])->name('suppliers.api');
        });

        Route::prefix('products')->name('products.')->group(function () {
            // 1. Brands
            Route::get('/brands', [\App\Http\Controllers\Admin\BrandController::class, 'index'])->name('brands');
            Route::post('/brands', [\App\Http\Controllers\Admin\BrandController::class, 'store'])->name('brands.store');
            Route::put('/brands/{id}', [\App\Http\Controllers\Admin\BrandController::class, 'update'])->name('brands.update');
            Route::post('/brands/{id}/toggle-status', [\App\Http\Controllers\Admin\BrandController::class, 'toggleStatus'])->name('brands.toggle-status');
            Route::delete('/brands/{id}', [\App\Http\Controllers\Admin\BrandController::class, 'destroy'])->name('brands.destroy');
            Route::get('/api/brands', [\App\Http\Controllers\Admin\BrandController::class, 'apiIndex'])->name('brands.api');

            // 2. Categories
            Route::get('/categories', [\App\Http\Controllers\Admin\CategoryController::class, 'index'])->name('categories');
            Route::post('/categories', [\App\Http\Controllers\Admin\CategoryController::class, 'store'])->name('categories.store');
            Route::put('/categories/{id}', [\App\Http\Controllers\Admin\CategoryController::class, 'update'])->name('categories.update');
            Route::post('/categories/{id}/toggle-status', [\App\Http\Controllers\Admin\CategoryController::class, 'toggleStatus'])->name('categories.toggle-status');
            Route::delete('/categories/{id}', [\App\Http\Controllers\Admin\CategoryController::class, 'destroy'])->name('categories.destroy');
            Route::get('/api/categories', [\App\Http\Controllers\Admin\CategoryController::class, 'apiIndex'])->name('categories.api');

            // 3. Variations
            Route::get('/variations', [\App\Http\Controllers\Admin\VariationController::class, 'index'])->name('variations');
            Route::post('/variations', [\App\Http\Controllers\Admin\VariationController::class, 'store'])->name('variations.store');
            Route::get('/variations/{id}', [\App\Http\Controllers\Admin\VariationController::class, 'show'])->name('variations.show');
            Route::put('/variations/{id}', [\App\Http\Controllers\Admin\VariationController::class, 'update'])->name('variations.update');
            Route::delete('/variations/{id}', [\App\Http\Controllers\Admin\VariationController::class, 'destroy'])->name('variations.destroy');

            // 4. Products
            Route::get('/', fn () => redirect()->route('admin.products.index'));
            Route::get('/index', [\App\Http\Controllers\Admin\ProductController::class, 'index'])->name('index');
            Route::get('/create', [\App\Http\Controllers\Admin\ProductController::class, 'create'])->name('create');
            Route::post('/', [\App\Http\Controllers\Admin\ProductController::class, 'store'])->name('store');
            Route::get('/{product}/edit', [\App\Http\Controllers\Admin\ProductController::class, 'edit'])->name('edit');
            Route::put('/{product}', [\App\Http\Controllers\Admin\ProductController::class, 'update'])->name('update');
            Route::post('/{id}/toggle-status', [\App\Http\Controllers\Admin\ProductController::class, 'toggleStatus'])->name('toggle-status');
            Route::delete('/{id}', [\App\Http\Controllers\Admin\ProductController::class, 'destroy'])->name('destroy');

            // 5. Print Barcode
            Route::get('/print-barcode', [\App\Http\Controllers\Admin\ProductController::class, 'printBarcode'])->name('print-barcode');

            // Products JSON API (Search, Barcode picker, etc.)
            Route::get('/api/products', [\App\Http\Controllers\Admin\ProductController::class, 'apiIndex'])->name('api');

            // Product Details (JSON for modal)
            Route::get('/{id}', [\App\Http\Controllers\Admin\ProductController::class, 'show'])->name('show');
        });

        // Bulk Products
        Route::prefix('bulk-products')->name('bulk-products.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\BulkProductController::class, 'index'])->name('index');
            Route::get('/create', [\App\Http\Controllers\Admin\BulkProductController::class, 'create'])->name('create');
            Route::post('/', [\App\Http\Controllers\Admin\BulkProductController::class, 'store'])->name('store');
            Route::get('/{id}/edit', [\App\Http\Controllers\Admin\BulkProductController::class, 'edit'])->name('edit');
            Route::put('/{id}', [\App\Http\Controllers\Admin\BulkProductController::class, 'update'])->name('update');
            Route::post('/{id}/toggle-status', [\App\Http\Controllers\Admin\BulkProductController::class, 'toggleStatus'])->name('toggle-status');
            Route::delete('/{id}', [\App\Http\Controllers\Admin\BulkProductController::class, 'destroy'])->name('destroy');
        });

        Route::prefix('sales')->name('sales.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\SaleController::class, 'index'])->name('index');
            Route::put('/{id}/payment', [\App\Http\Controllers\Admin\SaleController::class, 'updatePayment'])->name('update-payment');
            Route::delete('/{id}', [\App\Http\Controllers\Admin\SaleController::class, 'destroy'])->name('destroy');
            Route::get('/payment-in', fn () => redirect()->route('admin.dashboard'))->name('payment-in');
        });
        Route::get('/sales-return', fn () => redirect()->route('admin.dashboard'))->name('sales-return.index');
        Route::get('/quotations', fn () => redirect()->route('admin.dashboard'))->name('quotations.index');

        Route::prefix('purchases')->name('purchases.')->group(function () {
            Route::get('/', fn () => redirect()->route('admin.dashboard'))->name('index');
            Route::get('/payment-out', fn () => redirect()->route('admin.dashboard'))->name('payment-out');
        });
        Route::get('/purchase-return', fn () => redirect()->route('admin.dashboard'))->name('purchase-return.index');

        // Stock Transfer Routes
        Route::get('/stock-transfer', [\App\Http\Controllers\StockTransferController::class, 'index'])->name('stock-transfer');
        Route::get('/stock-transfer/create', [\App\Http\Controllers\StockTransferController::class, 'create'])->name('stock-transfer.create');
        Route::get('/stock-transfer/{id}', [\App\Http\Controllers\StockTransferController::class, 'show'])->name('stock-transfer.show');
        Route::post('/stock-transfer', [\App\Http\Controllers\StockTransferController::class, 'store'])->name('stock-transfer.store');
        Route::delete('/stock-transfer/{id}', [\App\Http\Controllers\StockTransferController::class, 'destroy'])->name('stock-transfer.destroy');

        // Stock Adjustment Routes
        Route::get('/stock-adjustment', [\App\Http\Controllers\StockAdjustmentController::class, 'index'])->name('stock-adjustment');
        Route::post('/stock-adjustment', [\App\Http\Controllers\StockAdjustmentController::class, 'store'])->name('stock-adjustment.store');
        Route::delete('/stock-adjustment/{id}', [\App\Http\Controllers\StockAdjustmentController::class, 'destroy'])->name('stock-adjustment.destroy');
        // Stock Overview
        Route::get('/stock', [\App\Http\Controllers\Admin\StockController::class, 'index'])->name('stock');
        Route::post('/stock/bulk/{id}', [\App\Http\Controllers\Admin\StockController::class, 'updateBulk'])->name('stock.update-bulk');
        Route::post('/stock/product/{id}', [\App\Http\Controllers\Admin\StockController::class, 'updateProduct'])->name('stock.update-product');

        // Inventory (Combine Bulk Oil + Essence into Product Stock)
        Route::get('/inventory', [\App\Http\Controllers\Admin\InventoryController::class, 'index'])->name('inventory.index');
        Route::get('/inventory/create', [\App\Http\Controllers\Admin\InventoryController::class, 'create'])->name('inventory.create');
        Route::post('/inventory', [\App\Http\Controllers\Admin\InventoryController::class, 'store'])->name('inventory.store');
        Route::get('/inventory/{id}/edit', [\App\Http\Controllers\Admin\InventoryController::class, 'edit'])->name('inventory.edit');
        Route::put('/inventory/{id}', [\App\Http\Controllers\Admin\InventoryController::class, 'update'])->name('inventory.update');
        Route::post('/inventory/{id}/toggle-status', [\App\Http\Controllers\Admin\InventoryController::class, 'toggleStatus'])->name('inventory.toggle-status');
        Route::delete('/inventory/{id}', [\App\Http\Controllers\Admin\InventoryController::class, 'destroy'])->name('inventory.destroy');

        // IT Team Management & Separate Dashboard
        Route::get('/it-team', [\App\Http\Controllers\Admin\ItTeamController::class, 'index'])->name('it-team.index');
        Route::post('/it-team', [\App\Http\Controllers\Admin\ItTeamController::class, 'store'])->name('it-team.store');
        Route::post('/it-team/{id}/toggle-status', [\App\Http\Controllers\Admin\ItTeamController::class, 'toggleStatus'])->name('it-team.toggle-status');
        Route::put('/it-team/{id}', [\App\Http\Controllers\Admin\ItTeamController::class, 'update'])->name('it-team.update');
        Route::delete('/it-team/{id}', [\App\Http\Controllers\Admin\ItTeamController::class, 'destroy'])->name('it-team.destroy');
        Route::get('/it-dashboard', [\App\Http\Controllers\Admin\ItTeamController::class, 'dashboard'])->name('it-team.dashboard');

        // POS (Point of Sale) Routes
        Route::get('/pos', [\App\Http\Controllers\Admin\PosController::class, 'index'])->name('pos');
        Route::post('/pos/store', [\App\Http\Controllers\Admin\PosController::class, 'store'])->name('pos.store');
        Route::get('/pos-customers', [\App\Http\Controllers\Admin\PosController::class, 'customers'])->name('pos-customers.index');
        Route::get('/pos-customers/search', [\App\Http\Controllers\Admin\PosController::class, 'searchCustomers'])->name('pos-customers.search');

        // Offers
        Route::prefix('offers')->name('offers.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\OfferController::class, 'index'])->name('index');
            Route::post('/', [\App\Http\Controllers\Admin\OfferController::class, 'store'])->name('store');
            Route::put('/{id}', [\App\Http\Controllers\Admin\OfferController::class, 'update'])->name('update');
            Route::post('/{id}/toggle-status', [\App\Http\Controllers\Admin\OfferController::class, 'toggleStatus'])->name('toggle-status');
            Route::delete('/{id}', [\App\Http\Controllers\Admin\OfferController::class, 'destroy'])->name('destroy');
        });

        // Coupons
        Route::prefix('coupons')->name('coupons.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\CouponController::class, 'index'])->name('index');
            Route::post('/', [\App\Http\Controllers\Admin\CouponController::class, 'store'])->name('store');
            Route::put('/{id}', [\App\Http\Controllers\Admin\CouponController::class, 'update'])->name('update');
            Route::post('/{id}/toggle-status', [\App\Http\Controllers\Admin\CouponController::class, 'toggleStatus'])->name('toggle-status');
            Route::delete('/{id}', [\App\Http\Controllers\Admin\CouponController::class, 'destroy'])->name('destroy');
        });

        Route::get('/performance', [\App\Http\Controllers\Admin\PerformanceController::class, 'index'])->name('performance');

        // Sales Persons (No login)
        Route::prefix('sales-persons')->name('sales-persons.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\SalesPersonController::class, 'index'])->name('index');
            Route::get('/create', [\App\Http\Controllers\Admin\SalesPersonController::class, 'create'])->name('create');
            Route::post('/', [\App\Http\Controllers\Admin\SalesPersonController::class, 'store'])->name('store');
            Route::get('/{id}', [\App\Http\Controllers\Admin\SalesPersonController::class, 'show'])->name('show');
            Route::get('/{id}/edit', [\App\Http\Controllers\Admin\SalesPersonController::class, 'edit'])->name('edit');
            Route::put('/{id}', [\App\Http\Controllers\Admin\SalesPersonController::class, 'update'])->name('update');
            Route::post('/{id}/toggle-status', [\App\Http\Controllers\Admin\SalesPersonController::class, 'toggleStatus'])->name('toggle-status');
            Route::post('/{id}/assign-store', [\App\Http\Controllers\Admin\SalesPersonController::class, 'assignStore'])->name('assign-store');
            Route::delete('/{id}', [\App\Http\Controllers\Admin\SalesPersonController::class, 'destroy'])->name('destroy');
        });

        Route::prefix('expenses')->name('expenses.')->group(function () {
            Route::get('/', fn () => redirect()->route('admin.dashboard'))->name('index');
            Route::get('/categories', fn () => redirect()->route('admin.dashboard'))->name('categories');
        });

        Route::prefix('stores')->name('stores.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\StoreController::class, 'index'])->name('index');
            Route::get('/create', [\App\Http\Controllers\Admin\StoreController::class, 'create'])->name('create');
            Route::post('/', [\App\Http\Controllers\Admin\StoreController::class, 'store'])->name('store');
            Route::get('/{id}/stock', [\App\Http\Controllers\Admin\StoreController::class, 'stock'])->name('stock');
            Route::get('/{id}/edit', [\App\Http\Controllers\Admin\StoreController::class, 'edit'])->name('edit');
            Route::put('/{id}', [\App\Http\Controllers\Admin\StoreController::class, 'update'])->name('update');
            Route::delete('/{id}', [\App\Http\Controllers\Admin\StoreController::class, 'destroy'])->name('destroy');
        });

        Route::get('/online-orders', fn () => redirect()->route('admin.dashboard'))->name('online-orders');

        Route::prefix('settings')->name('settings.')->group(function () {
            // General Settings Hub (Cards Dashboard)
            Route::get('/', fn () => view('admin.settings.index'))->name('index');

            // Inner Settings Pages
            Route::get('/company', [\App\Http\Controllers\Admin\CompanySettingController::class, 'edit'])->name('company');
            Route::post('/company', [\App\Http\Controllers\Admin\CompanySettingController::class, 'update'])->name('company.update');

            Route::get('/profile', [\App\Http\Controllers\Admin\ProfileController::class, 'edit'])->name('profile');
            Route::post('/profile', [\App\Http\Controllers\Admin\ProfileController::class, 'update'])->name('profile.update');

            Route::prefix('roles')->name('roles.')->group(function () {
                Route::get('/', [\App\Http\Controllers\Admin\RoleController::class, 'index'])->name('index');
                Route::get('/create', [\App\Http\Controllers\Admin\RoleController::class, 'create'])->name('create');
                Route::post('/', [\App\Http\Controllers\Admin\RoleController::class, 'store'])->name('store');
                Route::get('/{role}/edit', [\App\Http\Controllers\Admin\RoleController::class, 'edit'])->name('edit');
                Route::put('/{role}', [\App\Http\Controllers\Admin\RoleController::class, 'update'])->name('update');
                Route::delete('/{role}', [\App\Http\Controllers\Admin\RoleController::class, 'destroy'])->name('destroy');
            });
            // Compatibility alias for admin.settings.roles
            Route::get('/roles-alias', fn () => redirect()->route('admin.settings.roles.index'))->name('roles');
            Route::get('/currencies', [\App\Http\Controllers\Admin\CurrencyController::class, 'index'])->name('currencies');
            Route::post('/currencies', [\App\Http\Controllers\Admin\CurrencyController::class, 'store'])->name('currencies.store');
            Route::put('/currencies/{currency}', [\App\Http\Controllers\Admin\CurrencyController::class, 'update'])->name('currencies.update');
            Route::delete('/currencies/{currency}', [\App\Http\Controllers\Admin\CurrencyController::class, 'destroy'])->name('currencies.destroy');

            Route::get('/taxes', [\App\Http\Controllers\Admin\TaxController::class, 'index'])->name('taxes');
            Route::post('/taxes', [\App\Http\Controllers\Admin\TaxController::class, 'store'])->name('taxes.store');
            Route::put('/taxes/{tax}', [\App\Http\Controllers\Admin\TaxController::class, 'update'])->name('taxes.update');
            Route::delete('/taxes/{tax}', [\App\Http\Controllers\Admin\TaxController::class, 'destroy'])->name('taxes.destroy');

            Route::get('/units', [\App\Http\Controllers\Admin\UnitController::class, 'index'])->name('units');
            Route::post('/units', [\App\Http\Controllers\Admin\UnitController::class, 'store'])->name('units.store');
            Route::put('/units/{unit}', [\App\Http\Controllers\Admin\UnitController::class, 'update'])->name('units.update');
            Route::delete('/units/{unit}', [\App\Http\Controllers\Admin\UnitController::class, 'destroy'])->name('units.destroy');

            // Frontend CMS Settings
            Route::get('/frontend-hub', fn () => redirect()->route('admin.settings.frontend.index'))->name('frontend');
            Route::prefix('frontend')->name('frontend.')->group(function () {
                Route::get('/', fn () => view('admin.settings.frontend'))->name('index');

                // Header
                Route::get('/header', [\App\Http\Controllers\Admin\FrontendHeaderController::class, 'index'])->name('header');
                Route::post('/header', [\App\Http\Controllers\Admin\FrontendHeaderController::class, 'update'])->name('header.update');

                // Hero Banner
                Route::get('/hero-banner', [\App\Http\Controllers\Admin\SliderController::class, 'page'])->name('hero-banner');

                // Service Highlights
                Route::get('/service-highlights', [\App\Http\Controllers\Admin\FrontendHighlightsController::class, 'index'])->name('service-highlights');
                Route::post('/service-highlights', [\App\Http\Controllers\Admin\FrontendHighlightsController::class, 'update'])->name('service-highlights.update');

                // Homepage Builder
                Route::get('/homepage-builder', [\App\Http\Controllers\Admin\FrontendHomepageBuilderController::class, 'index'])->name('homepage-builder');
                Route::post('/homepage-builder', [\App\Http\Controllers\Admin\FrontendHomepageBuilderController::class, 'update'])->name('homepage-builder.update');

                // Homepage Banners
                Route::get('/homepage-banners', [\App\Http\Controllers\Admin\FrontendHomepageBuilderController::class, 'bannersPage'])->name('homepage-banners');

                // Social & Payment Icons
                Route::get('/social-payment-icons', [\App\Http\Controllers\Admin\FrontendSocialIconsController::class, 'index'])->name('social-payment-icons');
                Route::post('/social-payment-icons/social', [\App\Http\Controllers\Admin\FrontendSocialIconsController::class, 'updateSocial'])->name('social-payment-icons.social.update');
                Route::post('/social-payment-icons/payment', [\App\Http\Controllers\Admin\FrontendSocialIconsController::class, 'updatePayment'])->name('social-payment-icons.payment.update');

                // Brand & Colors
                Route::get('/brand-colors', [\App\Http\Controllers\Admin\FrontendBrandController::class, 'brandColors'])->name('brand-colors');
                Route::post('/brand-colors', [\App\Http\Controllers\Admin\FrontendBrandController::class, 'updateBrandColors'])->name('brand-colors.update');

                // Store Details
                Route::get('/store-details', [\App\Http\Controllers\Admin\FrontendBrandController::class, 'storeDetails'])->name('store-details');
                Route::post('/store-details', [\App\Http\Controllers\Admin\FrontendBrandController::class, 'updateStoreDetails'])->name('store-details.update');

                // Sliders API
                Route::prefix('api/sliders')->name('api.sliders.')->group(function () {
                    Route::get('/', [\App\Http\Controllers\Admin\SliderController::class, 'index'])->name('index');
                    Route::post('/', [\App\Http\Controllers\Admin\SliderController::class, 'store'])->name('store');
                    Route::put('/{id}', [\App\Http\Controllers\Admin\SliderController::class, 'update'])->name('update');
                    Route::delete('/{id}', [\App\Http\Controllers\Admin\SliderController::class, 'destroy'])->name('destroy');
                });

                // Homepage Banners API
                Route::get('/api/homepage-banners', [\App\Http\Controllers\Admin\FrontendHomepageBuilderController::class, 'getBanners'])->name('api.homepage-banners.index');
                Route::post('/api/homepage-banners', [\App\Http\Controllers\Admin\FrontendHomepageBuilderController::class, 'updateBanners'])->name('api.homepage-banners.update');
            });
        });
    });
});

// Store Panel Dashboard
Route::middleware('auth:store')->group(function () {
    Route::get('/store-dashboard', function () {
        return redirect()->route('admin.dashboard');
    })->name('store.dashboard');

    Route::get('/store-stock', function () {
        $store = \Illuminate\Support\Facades\Auth::guard('store')->user();
        $stocks = \App\Models\StoreStock::with('bulkProduct.unit')
            ->where('store_id', $store->id)
            ->orderByDesc('updated_at')
            ->paginate(15);
        return view('store.stock', compact('store', 'stocks'));
    })->name('store.stock');

    Route::post('/store-stock/{id}/toggle-status', function ($id) {
        $store = \Illuminate\Support\Facades\Auth::guard('store')->user();
        $stock = \App\Models\StoreStock::where('store_id', $store->id)->findOrFail($id);
        $stock->update(['is_active' => !$stock->is_active]);
        return back()->with('success', 'Stock status updated.');
    })->name('store.stock.toggle-status');

    Route::get('/store-transferred-stock', function () {
        $store = \Illuminate\Support\Facades\Auth::guard('store')->user();
        $transfers = \App\Models\StockTransfer::with(['items.bulkProduct'])
            ->where('store_id', $store->id)
            ->latest('transfer_date')
            ->paginate(15);
        return view('store.transferred-stock', compact('store', 'transfers'));
    })->name('store.transferred-stock');

    Route::get('/store-transferred-stock/{id}', function ($id) {
        $store = \Illuminate\Support\Facades\Auth::guard('store')->user();
        $transfer = \App\Models\StockTransfer::with(['items.bulkProduct.unit'])
            ->where('store_id', $store->id)
            ->findOrFail($id);
        return view('store.transferred-stock-show', compact('store', 'transfer'));
    })->name('store.transferred-stock.show');

    Route::post('/store-transferred-stock/{id}/accept', function (\Illuminate\Http\Request $request, $id) {
        $store = \Illuminate\Support\Facades\Auth::guard('store')->user();
        $transfer = \App\Models\StockTransfer::with('items')
            ->where('store_id', $store->id)
            ->where('status', 'pending')
            ->findOrFail($id);

        $validated = $request->validate([
            'received_quantities' => 'required|array',
            'received_quantities.*' => 'required|numeric|min:0',
        ]);

        \Illuminate\Support\Facades\DB::transaction(function () use ($transfer, $store, $validated) {
            foreach ($transfer->items as $item) {
                $received = (float) ($validated['received_quantities'][$item->id] ?? $item->quantity);
                $item->update(['received_quantity' => $received]);

                if ($item->bulk_product_id && $received > 0) {
                    $storeStock = \App\Models\StoreStock::firstOrCreate(
                        ['store_id' => $store->id, 'bulk_product_id' => $item->bulk_product_id],
                        ['quantity' => 0]
                    );
                    $storeStock->increment('quantity', $received);
                }
            }

            $transfer->update(['status' => 'completed']);
        });

        return redirect()->route('store.transferred-stock')->with('success', "Transfer {$transfer->invoice_number} accepted and added to your store stock.");
    })->name('store.transferred-stock.accept');

    Route::post('/store-transferred-stock/item/{itemId}/accept', function (\Illuminate\Http\Request $request, $itemId) {
        $store = \Illuminate\Support\Facades\Auth::guard('store')->user();
        $item = \App\Models\StockTransferItem::with('stockTransfer')
            ->whereHas('stockTransfer', fn ($q) => $q->where('store_id', $store->id))
            ->findOrFail($itemId);

        if ($item->received_quantity !== null) {
            return redirect()->route('store.transferred-stock')->with('success', 'Item already accepted.');
        }

        $validated = $request->validate([
            'received_quantity' => 'required|numeric|min:0',
            'missing_quantity' => 'nullable|numeric|min:0',
            'damaged_quantity' => 'nullable|numeric|min:0',
            'received_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'remark' => 'nullable|string|max:1000',
        ]);

        $imagePath = null;
        if ($request->hasFile('received_image')) {
            $imagePath = $request->file('received_image')->store('stock-transfers/received', 'public');
        }

        \Illuminate\Support\Facades\DB::transaction(function () use ($item, $store, $validated, $imagePath) {
            $received = (float) $validated['received_quantity'];
            $item->update([
                'received_quantity' => $received,
                'missing_quantity' => (float) ($validated['missing_quantity'] ?? 0),
                'damaged_quantity' => (float) ($validated['damaged_quantity'] ?? 0),
                'received_image' => $imagePath,
                'remark' => $validated['remark'] ?? null,
            ]);

            if ($item->bulk_product_id && $received > 0) {
                $storeStock = \App\Models\StoreStock::firstOrCreate(
                    ['store_id' => $store->id, 'bulk_product_id' => $item->bulk_product_id],
                    ['quantity' => 0]
                );
                $storeStock->increment('quantity', $received);
            }

            $transfer = $item->stockTransfer;
            if ($transfer && !$transfer->items()->whereNull('received_quantity')->exists()) {
                $transfer->update(['status' => 'completed']);
            }
        });

        return back()->with('success', 'Item accepted and added to your store stock.');
    })->name('store.transferred-stock.item.accept');

    Route::get('/store-stock-requests', function () {
        $store = \Illuminate\Support\Facades\Auth::guard('store')->user();
        $requests = \App\Models\StockRequest::withCount('items')
            ->where('store_id', $store->id)
            ->latest()
            ->get();

        return view('store.stock-requests.index', compact('store', 'requests'));
    })->name('store.stock-requests');

    Route::get('/store-stock-requests/create', function () {
        $store = \Illuminate\Support\Facades\Auth::guard('store')->user();
        $bulkProducts = \App\Models\BulkProduct::with('unit')->where('status', 1)->orderBy('name')->get();

        return view('store.stock-requests.create', compact('store', 'bulkProducts'));
    })->name('store.stock-requests.create');

    Route::post('/store-stock-requests', function (\Illuminate\Http\Request $request) {
        $store = \Illuminate\Support\Facades\Auth::guard('store')->user();

        $validated = $request->validate([
            'items' => 'required|array|min:1',
            'items.*.bulk_product_id' => 'required|exists:bulk_products,id',
            'items.*.quantity' => 'required|numeric|min:0.01',
            'notes' => 'nullable|string|max:1000',
        ]);

        \Illuminate\Support\Facades\DB::transaction(function () use ($store, $validated) {
            $stockRequest = \App\Models\StockRequest::create([
                'request_number' => 'SR-' . strtoupper(substr(uniqid(), -8)),
                'store_id' => $store->id,
                'status' => 'pending',
                'notes' => $validated['notes'] ?? null,
            ]);

            foreach ($validated['items'] as $item) {
                $stockRequest->items()->create([
                    'bulk_product_id' => $item['bulk_product_id'],
                    'quantity' => $item['quantity'],
                ]);
            }
        });

        return redirect()->route('store.stock-requests')->with('success', 'Stock request submitted to admin.');
    })->name('store.stock-requests.store');

    Route::get('/store-stock-requests/{id}', function ($id) {
        $store = \Illuminate\Support\Facades\Auth::guard('store')->user();
        $stockRequest = \App\Models\StockRequest::with(['items.bulkProduct.unit'])
            ->where('store_id', $store->id)
            ->findOrFail($id);

        return view('store.stock-requests.show', compact('store', 'stockRequest'));
    })->name('store.stock-requests.show');
});

Route::middleware(['auth:admin'])->prefix('admin')->group(function () {
    Route::get('/stock-requests', function () {
        $requests = \App\Models\StockRequest::with('store')
            ->withCount('items')
            ->latest()
            ->get();

        return view('admin.stock.requests', compact('requests'));
    })->name('admin.stock-requests');

    Route::get('/stock-requests/{id}', function ($id) {
        $stockRequest = \App\Models\StockRequest::with(['store', 'items.bulkProduct.unit'])
            ->findOrFail($id);

        return view('admin.stock.request-show', compact('stockRequest'));
    })->name('admin.stock-requests.show');

    Route::post('/stock-requests/{id}/status', function (\Illuminate\Http\Request $request, $id) {
        $stockRequest = \App\Models\StockRequest::findOrFail($id);

        $validated = $request->validate([
            'status' => 'required|in:approved,rejected,fulfilled',
            'admin_notes' => 'nullable|string|max:1000',
        ]);

        $stockRequest->update([
            'status' => $validated['status'],
            'admin_notes' => $validated['admin_notes'] ?? $stockRequest->admin_notes,
        ]);

        return back()->with('success', 'Stock request status updated to ' . ucfirst($validated['status']) . '.');
    })->name('admin.stock-requests.status');
});
