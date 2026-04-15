<?php

use App\Http\Controllers\Admin\BannerController as AdminBannerController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\FaqController as AdminFaqController;
use App\Http\Controllers\Admin\PackageController as AdminPackageController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\PromoController as AdminPromoController;
use App\Http\Controllers\Admin\RentalController as AdminRentalController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Auth\AdminAuthenticatedSessionController;
use App\Http\Controllers\Auth\SocialAuthController;
use App\Http\Controllers\AvailabilityController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PromoController;
use App\Http\Controllers\RentalController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\WebhookController;
use App\Http\Controllers\WishlistController;
use App\Models\Banner;
use App\Models\Category;
use App\Models\Faq;
use App\Models\Notification;
use App\Models\Product;
use App\Models\ProductPackage;
use App\Models\Promo;
use App\Models\User;
use App\Models\Wishlist;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Inertia\Inertia;

/*
|--------------------------------------------------------------------------
| Small Helpers
|--------------------------------------------------------------------------
*/

$emptyPaginated = fn() => [
    'data' => [],
    'links' => [],
];

$formatMoney = fn($value) => 'Rp ' . number_format((float) ($value ?? 0), 0, ',', '.');

$paginateForInertia = function ($paginator, callable $transform) {
    return [
        'data' => $paginator->getCollection()->map($transform)->values()->all(),
        'links' => $paginator->linkCollection()->values()->all(),
    ];
};

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    $banners = Banner::query()
        ->where('is_active', true)
        ->orderBy('sort_order')
        ->take(5)
        ->get();

    $categories = Category::query()
        ->where('is_active', true)
        ->withCount('products')
        ->orderBy('sort_order')
        ->take(8)
        ->get();

    $featuredProducts = Product::query()
        ->with(['category:id,name,slug', 'images'])
        ->where('is_active', true)
        ->where('is_featured', true)
        ->latest()
        ->take(8)
        ->get();

    $packages = ProductPackage::query()
        ->where('is_active', true)
        ->latest()
        ->take(3)
        ->get();

    $promos = Promo::query()
        ->where('is_active', true)
        ->where(function ($query) {
            $query->whereNull('valid_until')
                ->orWhere('valid_until', '>=', now());
        })
        ->latest()
        ->take(3)
        ->get();

    $faqs = Faq::query()
        ->where('is_active', true)
        ->orderBy('sort_order')
        ->take(5)
        ->get();

    return Inertia::render('Welcome/Index', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'banners' => $banners,
        'categories' => $categories,
        'featuredProducts' => $featuredProducts,
        'packages' => $packages,
        'promos' => $promos,
        'faqs' => $faqs,
    ]);
})->name('home');

/*
|--------------------------------------------------------------------------
| Public Core Pages
|--------------------------------------------------------------------------
*/

Route::get('/catalog', [ProductController::class, 'index'])
    ->name('catalog.index');

Route::get('/products/{slug}', [ProductController::class, 'show'])
    ->name('products.show');

Route::get('/packages', [PackageController::class, 'index'])
    ->name('packages.index');

Route::get('/packages/{slug}', [PackageController::class, 'show'])
    ->name('packages.show');

Route::get('/promos', [PromoController::class, 'index'])
    ->name('promos.index');

Route::post('/promos/{code}/check', function (string $code) {
    abort(501, 'Pengecekan promo publik belum diaktifkan.');
})->name('promos.check');

Route::get('/availability', [AvailabilityController::class, 'index'])
    ->name('availability.index');

Route::get('/faq', [FaqController::class, 'index'])
    ->name('faq.index');

Route::get('/search/autocomplete', [SearchController::class, 'autocomplete'])
    ->name('search.autocomplete');

/*
|--------------------------------------------------------------------------
| Public Static Pages
|--------------------------------------------------------------------------
*/

Route::get('/how-to-rent', function () {
    return Inertia::render('HowToRent/Index');
})->name('how-to-rent.index');

Route::get('/contact', function () {
    return Inertia::render('Contact/Index');
})->name('contact.index');

Route::get('/booking-schedule', function () {
    return Inertia::render('BookingSchedule/Index', [
        'calendarData' => [],
    ]);
})->name('booking-schedule.index');

/*
|--------------------------------------------------------------------------
| Midtrans Webhook
|--------------------------------------------------------------------------
*/

Route::post('/webhooks/midtrans', [WebhookController::class, 'midtrans'])
    ->withoutMiddleware([VerifyCsrfToken::class])
    ->name('webhooks.midtrans');

/*
|--------------------------------------------------------------------------
| Guest Routes
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/auth/google/redirect', [SocialAuthController::class, 'redirect'])
        ->name('auth.google.redirect');

    Route::get('/auth/google/callback', [SocialAuthController::class, 'callback'])
        ->name('auth.google.callback');

    Route::get('/admin/login', [AdminAuthenticatedSessionController::class, 'create'])
        ->name('admin.login');

    Route::post('/admin/login', [AdminAuthenticatedSessionController::class, 'store'])
        ->middleware('throttle:login')
        ->name('admin.login.store');
});

Route::post('/admin/logout', [AdminAuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('admin.logout');

/*
|--------------------------------------------------------------------------
| User Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified', 'active'])->group(function () {
    Route::get('/dashboard', function () {
        return redirect()->route('home');
    })->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | Cart
    |--------------------------------------------------------------------------
    */

    Route::get('/cart', [CartController::class, 'index'])
        ->name('cart.index');

    Route::post('/cart', [CartController::class, 'store'])
        ->name('cart.store');

    Route::patch('/cart/{cartItem}', [CartController::class, 'update'])
        ->name('cart.update');

    Route::delete('/cart/{cartItem}', [CartController::class, 'destroy'])
        ->name('cart.destroy');

    /*
    |--------------------------------------------------------------------------
    | Checkout
    |--------------------------------------------------------------------------
    */

    Route::get('/checkout', function () {
        return Inertia::render('Checkout/Index');
    })->name('checkout.index');

    Route::post('/checkout', [RentalController::class, 'store'])
        ->middleware('throttle:checkout')
        ->name('checkout.store');

    /*
    |--------------------------------------------------------------------------
    | Payment
    |--------------------------------------------------------------------------
    */

    Route::get('/payment/success', [PaymentController::class, 'success'])
        ->name('payment.success');

    Route::get('/payment/failed', [PaymentController::class, 'failed'])
        ->name('payment.failed');

    Route::get('/payment/{code}', [PaymentController::class, 'show'])
        ->name('payment.show');

    Route::post('/payment/{code}/retry', [PaymentController::class, 'retry'])
        ->middleware('throttle:payment-retry')
        ->name('payment.retry');

    /*
    |--------------------------------------------------------------------------
    | My Rentals
    |--------------------------------------------------------------------------
    */

    Route::get('/my-rentals', [RentalController::class, 'index'])
        ->name('my-rentals.index');

    Route::get('/my-rentals/{code}', [RentalController::class, 'show'])
        ->name('my-rentals.show');

    Route::post('/my-rentals/{code}/cancel', [RentalController::class, 'cancel'])
        ->name('my-rentals.cancel');

    Route::get('/my-rentals/{code}/reorder', function (string $code) {
        abort(501, 'Reorder belum diaktifkan.');
    })->name('my-rentals.reorder');

    Route::get('/rentals', function () {
        return redirect()->route('my-rentals.index');
    })->name('rentals.index');

    Route::get('/rentals/{code}', function (string $code) {
        return redirect()->route('my-rentals.show', $code);
    })->name('rentals.show');

    Route::post('/rentals/{code}/cancel', function (string $code) {
        return redirect()->route('my-rentals.cancel', $code);
    })->name('rentals.cancel');

    /*
    |--------------------------------------------------------------------------
    | Invoice & Review
    |--------------------------------------------------------------------------
    */

    Route::get('/invoices/{code}', function (string $code) {
        abort(501, 'Download invoice belum diaktifkan.');
    })->name('invoices.download');

    Route::get('/reviews', function () {
        abort(501, 'Halaman review belum diaktifkan.');
    })->name('reviews.index');

    Route::post('/reviews', function () {
        abort(501, 'Submit review belum diaktifkan.');
    })->name('reviews.store');

    /*
    |--------------------------------------------------------------------------
    | Wishlist
    |--------------------------------------------------------------------------
    */

    Route::get('/wishlist', function () {
        $products = Wishlist::query()
            ->with([
                'product.category:id,name,slug',
                'product.images',
            ])
            ->where('user_id', Auth::id())
            ->latest('created_at')
            ->get()
            ->pluck('product')
            ->filter()
            ->unique('id')
            ->values();

        return Inertia::render('Wishlist/Index', [
            'products' => $products,
        ]);
    })->name('wishlist.index');

    Route::post('/wishlist', [WishlistController::class, 'store'])
        ->name('wishlist.toggle');

    Route::delete('/wishlist/{product}', function ($product) {
        abort(501, 'Hapus wishlist langsung belum diaktifkan.');
    })->name('wishlist.destroy');

    /*
    |--------------------------------------------------------------------------
    | User Notifications
    |--------------------------------------------------------------------------
    */

    Route::get('/notifications', function () {
        $notifications = Notification::query()
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return Inertia::render('Notifications/Index', [
            'notifications' => $notifications,
        ]);
    })->name('notifications.index');

    Route::post('/notifications/mark-all-read', function () {
        Notification::query()
            ->where('user_id', Auth::id())
            ->where('is_read', false)
            ->update([
                'is_read' => true,
            ]);

        return back();
    })->name('notifications.mark-all-read');

    Route::post('/notifications/{notification}/read', function (Notification $notification) {
        abort_if((int) $notification->user_id !== (int) Auth::id(), 403);

        $notification->update([
            'is_read' => true,
        ]);

        return back();
    })->name('notifications.read');

    /*
    |--------------------------------------------------------------------------
    | Profile
    |--------------------------------------------------------------------------
    */

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin', 'active'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () use ($emptyPaginated, $formatMoney, $paginateForInertia) {
        /*
        |--------------------------------------------------------------------------
        | Dashboard
        |--------------------------------------------------------------------------
        */

        Route::get('/dashboard', function () {
            $stats = [
                'rentals_today' => 0,
                'revenue_month' => 0,
                'active_rentals' => 0,
                'low_stock_count' => 0,
            ];

            $revenueChart = [
                'labels' => [],
                'values' => [],
            ];

            $statusChart = [
                'labels' => [],
                'values' => [],
            ];

            $lowStockThreshold = 2;
            $settingModel = \App\Models\Setting::class;
            $rentalModel = \App\Models\Rental::class;
            $paymentModel = \App\Models\Payment::class;
            $productModel = \App\Models\Product::class;

            if (class_exists($settingModel)) {
                $settingInstance = new $settingModel();
                $settingsTable = $settingInstance->getTable();

                if (Schema::hasTable($settingsTable)) {
                    $storedThreshold = DB::table($settingsTable)
                        ->where('key', 'low_stock_threshold')
                        ->value('value');

                    if (is_numeric($storedThreshold)) {
                        $lowStockThreshold = (int) $storedThreshold;
                    }
                }
            }

            if (class_exists($rentalModel)) {
                $rentalInstance = new $rentalModel();
                $rentalsTable = $rentalInstance->getTable();

                if (Schema::hasTable($rentalsTable)) {
                    $stats['rentals_today'] = $rentalModel::query()
                        ->whereDate('created_at', now()->toDateString())
                        ->count();

                    $stats['active_rentals'] = $rentalModel::query()
                        ->where('status', 'active')
                        ->count();

                    $statusCounts = $rentalModel::query()
                        ->select('status', DB::raw('COUNT(*) as total'))
                        ->groupBy('status')
                        ->pluck('total', 'status');

                    $statusChart = [
                        'labels' => $statusCounts->keys()
                            ->map(fn($status) => ucwords(str_replace('_', ' ', (string) $status)))
                            ->values()
                            ->all(),
                        'values' => $statusCounts->values()
                            ->map(fn($count) => (int) $count)
                            ->values()
                            ->all(),
                    ];
                }
            }

            if (class_exists($paymentModel)) {
                $paymentInstance = new $paymentModel();
                $paymentsTable = $paymentInstance->getTable();

                if (Schema::hasTable($paymentsTable)) {
                    $paymentDateColumn = Schema::hasColumn($paymentsTable, 'paid_at')
                        ? 'paid_at'
                        : 'created_at';

                    $stats['revenue_month'] = (float) $paymentModel::query()
                        ->where('status', 'paid')
                        ->whereBetween($paymentDateColumn, [
                            now()->copy()->startOfMonth(),
                            now()->copy()->endOfMonth(),
                        ])
                        ->sum('amount');

                    $chartStart = now()->copy()->subDays(6)->startOfDay();
                    $chartEnd = now()->copy()->endOfDay();

                    $payments = $paymentModel::query()
                        ->where('status', 'paid')
                        ->whereBetween($paymentDateColumn, [$chartStart, $chartEnd])
                        ->get();

                    $period = collect(range(0, 6))
                        ->map(fn($offset) => now()->copy()->subDays(6 - $offset)->format('Y-m-d'));

                    $revenueMap = $payments
                        ->groupBy(function ($payment) use ($paymentDateColumn) {
                            $date = $payment->{$paymentDateColumn} ?? $payment->created_at;

                            return $date
                                ? Carbon::parse($date)->format('Y-m-d')
                                : null;
                        })
                        ->map(fn($group) => (float) $group->sum('amount'));

                    $revenueChart = [
                        'labels' => $period
                            ->map(fn($date) => Carbon::parse($date)->translatedFormat('d M'))
                            ->values()
                            ->all(),
                        'values' => $period
                            ->map(fn($date) => (float) ($revenueMap[$date] ?? 0))
                            ->values()
                            ->all(),
                    ];
                }
            }

            if (class_exists($productModel)) {
                $productInstance = new $productModel();
                $productsTable = $productInstance->getTable();

                if (
                    Schema::hasTable($productsTable) &&
                    Schema::hasColumn($productsTable, 'stock_available')
                ) {
                    $stats['low_stock_count'] = $productModel::query()
                        ->when(Schema::hasColumn($productsTable, 'is_active'), function ($query) {
                            $query->where('is_active', true);
                        })
                        ->where('stock_available', '<=', $lowStockThreshold)
                        ->count();
                }
            }

            return Inertia::render('Admin/Dashboard/Index', [
                'stats' => $stats,
                'revenueChart' => $revenueChart,
                'statusChart' => $statusChart,
            ]);
        })->name('dashboard');

        /*
        |--------------------------------------------------------------------------
        | Admin Rentals
        |--------------------------------------------------------------------------
        */

        Route::get('/rentals', [AdminRentalController::class, 'index'])
            ->name('rentals.index');

        Route::get('/rentals/{rental}', [AdminRentalController::class, 'show'])
            ->name('rentals.show');

        Route::post('/rentals/{rental}/guarantee', [AdminRentalController::class, 'saveGuarantee'])
            ->name('rentals.guarantee.save');

        Route::post('/rentals/{rental}/confirm', [AdminRentalController::class, 'confirm'])
            ->name('rentals.confirm');

        Route::post('/rentals/{rental}/activate', [AdminRentalController::class, 'activate'])
            ->name('rentals.activate');

        Route::post('/rentals/{rental}/return', [AdminRentalController::class, 'processReturn'])
            ->name('rentals.return');

        /*
        |--------------------------------------------------------------------------
        | Admin CRUD
        |--------------------------------------------------------------------------
        */

        Route::resource('products', AdminProductController::class);

        Route::resource('categories', AdminCategoryController::class)
            ->except(['create', 'show', 'edit']);

        Route::resource('packages', AdminPackageController::class);

        Route::resource('promos', AdminPromoController::class);

        Route::resource('banners', AdminBannerController::class);

        Route::resource('faqs', AdminFaqController::class);

        /*
        |--------------------------------------------------------------------------
        | Products Extra
        |--------------------------------------------------------------------------
        */

        Route::post('/products/import', function () {
            abort(501, 'Import produk belum diaktifkan.');
        })->name('products.import');

        Route::get('/products/import-template', function () {
            abort(501, 'Template import belum diaktifkan.');
        })->name('products.import-template');

        /*
        |--------------------------------------------------------------------------
        | Payments
        |--------------------------------------------------------------------------
        */

        Route::get('/payments', function () use ($emptyPaginated, $formatMoney, $paginateForInertia) {
            $filters = [
                'search' => request('search'),
                'status' => request('status'),
                'method' => request('method'),
            ];

            $paymentsPayload = $emptyPaginated();
            $stats = [
                'pending' => 0,
                'paid' => 0,
                'failed' => 0,
                'refunded' => 0,
            ];

            $paymentModel = \App\Models\Payment::class;

            if (class_exists($paymentModel)) {
                $paymentInstance = new $paymentModel();
                $hasRentalRelation = method_exists($paymentInstance, 'rental');

                $query = $paymentModel::query();

                if ($hasRentalRelation) {
                    $query->with(['rental.user']);
                }

                if ($filters['search']) {
                    $search = $filters['search'];

                    $query->where(function ($q) use ($search, $hasRentalRelation) {
                        $q->where('payment_code', 'like', "%{$search}%");

                        if ($hasRentalRelation) {
                            $q->orWhereHas('rental', function ($rentalQuery) use ($search) {
                                $rentalQuery->where('rental_code', 'like', "%{$search}%")
                                    ->orWhereHas('user', function ($userQuery) use ($search) {
                                        $userQuery->where('name', 'like', "%{$search}%")
                                            ->orWhere('email', 'like', "%{$search}%");
                                    });
                            });
                        }
                    });
                }

                if ($filters['status']) {
                    $query->where('status', $filters['status']);
                }

                if ($filters['method']) {
                    $query->where('payment_method', $filters['method']);
                }

                $paginator = $query->latest('id')->paginate(10)->withQueryString();

                $paymentsPayload = $paginateForInertia($paginator, function ($payment) use ($formatMoney, $hasRentalRelation) {
                    $rental = $hasRentalRelation ? $payment->rental : null;
                    $user = $rental?->user;

                    $method = $payment->payment_method ?? '-';
                    $status = $payment->status ?? 'pending';

                    return [
                        'id' => $payment->id,
                        'payment_code' => $payment->payment_code ?? ('PAY-' . $payment->id),
                        'rental_id' => $rental?->id,
                        'rental_code' => $rental?->rental_code ?? '-',
                        'user_name' => $user?->name ?? '-',
                        'user_email' => $user?->email ?? '-',
                        'method' => $method,
                        'amount_label' => $formatMoney($payment->amount),
                        'status' => $status,
                        'created_at_label' => optional($payment->created_at)->format('d M Y H:i'),
                        'is_manual_confirmable' => in_array($method, ['cash', 'transfer_manual'], true) && $status === 'pending',
                    ];
                });

                $stats = [
                    'pending' => $paymentModel::query()->where('status', 'pending')->count(),
                    'paid' => $paymentModel::query()->where('status', 'paid')->count(),
                    'failed' => $paymentModel::query()->whereIn('status', ['failed', 'expired', 'cancelled'])->count(),
                    'refunded' => $paymentModel::query()->where('status', 'refunded')->count(),
                ];
            }

            return Inertia::render('Admin/Payments/Index', [
                'payments' => $paymentsPayload,
                'filters' => $filters,
                'stats' => $stats,
            ]);
        })->name('payments.index');

        Route::post('/payments/{payment}/confirm', function ($payment) {
            abort(501, 'Konfirmasi pembayaran toko belum diaktifkan.');
        })->name('payments.confirm');

        /*
        |--------------------------------------------------------------------------
        | Users
        |--------------------------------------------------------------------------
        */

        Route::get('/users', function () use ($emptyPaginated, $paginateForInertia) {
            $filters = [
                'search' => request('search'),
                'role' => request('role'),
                'active_only' => request('active_only'),
            ];

            $usersPayload = $emptyPaginated();
            $stats = [
                'total' => 0,
                'active' => 0,
                'inactive' => 0,
                'admins' => 0,
            ];

            $query = User::query();

            if (method_exists(new User(), 'roles')) {
                $query->with('roles:id,name');
            }

            if ($filters['search']) {
                $search = $filters['search'];

                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            }

            if ($filters['role'] && method_exists(new User(), 'roles')) {
                $query->whereHas('roles', function ($roleQuery) use ($filters) {
                    $roleQuery->where('name', $filters['role']);
                });
            }

            if ($filters['active_only'] !== null && $filters['active_only'] !== '') {
                $query->where('is_active', (bool) $filters['active_only']);
            }

            $paginator = $query->latest('id')->paginate(10)->withQueryString();

            $usersPayload = $paginateForInertia($paginator, function ($user) {
                $role = method_exists($user, 'roles')
                    ? ($user->roles->first()?->name ?? 'user')
                    : 'user';

                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'phone' => $user->phone,
                    'role' => $role,
                    'is_active' => (bool) $user->is_active,
                    'email_verified_at' => $user->email_verified_at,
                    'joined_at_label' => optional($user->created_at)->format('d M Y'),
                ];
            });

            $stats = [
                'total' => User::query()->count(),
                'active' => User::query()->where('is_active', true)->count(),
                'inactive' => User::query()->where('is_active', false)->count(),
                'admins' => method_exists(new User(), 'roles')
                    ? User::query()->whereHas('roles', fn($q) => $q->where('name', 'admin'))->count()
                    : 0,
            ];

            return Inertia::render('Admin/Users/Index', [
                'users' => $usersPayload,
                'filters' => $filters,
                'stats' => $stats,
            ]);
        })->name('users.index');

        Route::post('/users/{user}/toggle-active', function (User $user) {
            abort_if((int) $user->id === (int) Auth::id(), 422, 'Admin tidak boleh menonaktifkan akun sendiri.');

            $user->update([
                'is_active' => ! (bool) $user->is_active,
            ]);

            return back();
        })->name('users.toggle-active');

        /*
        |--------------------------------------------------------------------------
        | Reports
        |--------------------------------------------------------------------------
        */

        Route::get('/reports', function () use ($emptyPaginated, $paginateForInertia, $formatMoney) {
            $filters = [
                'date_from' => request('date_from'),
                'date_to' => request('date_to'),
                'report_type' => request('report_type', 'rentals'),
            ];

            $rangeStart = $filters['date_from']
                ? Carbon::parse($filters['date_from'])->startOfDay()
                : now()->copy()->subDays(29)->startOfDay();

            $rangeEnd = $filters['date_to']
                ? Carbon::parse($filters['date_to'])->endOfDay()
                : now()->copy()->endOfDay();

            $summary = [
                'total_revenue' => 0,
                'total_transactions' => 0,
                'average_order_value' => 0,
                'total_deposit' => 0,
                'total_late_fee' => 0,
            ];

            $revenueChart = [
                'labels' => [],
                'values' => [],
            ];

            $statusChart = [
                'labels' => [],
                'values' => [],
            ];

            $topProductsChart = [
                'labels' => [],
                'values' => [],
            ];

            $reportRows = $emptyPaginated();

            $reportType = $filters['report_type'];
            $paymentModel = \App\Models\Payment::class;
            $rentalModel = \App\Models\Rental::class;

            if (class_exists($paymentModel)) {
                $paymentInstance = new $paymentModel();
                $paymentsTable = $paymentInstance->getTable();

                if (Schema::hasTable($paymentsTable)) {
                    $paymentDateColumn = Schema::hasColumn($paymentsTable, 'paid_at')
                        ? 'paid_at'
                        : 'created_at';

                    $paidRevenueBase = $paymentModel::query()
                        ->where('status', 'paid')
                        ->whereBetween($paymentDateColumn, [$rangeStart, $rangeEnd]);

                    $summary['total_revenue'] = (float) (clone $paidRevenueBase)->sum('amount');

                    $chartPayments = (clone $paidRevenueBase)->get();

                    $period = collect(range(0, max(0, $rangeStart->diffInDays($rangeEnd))))
                        ->map(fn($offset) => $rangeStart->copy()->addDays($offset)->format('Y-m-d'));

                    $revenueMap = $chartPayments
                        ->groupBy(function ($payment) use ($paymentDateColumn) {
                            $date = $payment->{$paymentDateColumn} ?? $payment->created_at;

                            return $date
                                ? Carbon::parse($date)->format('Y-m-d')
                                : null;
                        })
                        ->map(fn($group) => (float) $group->sum('amount'));

                    $revenueChart = [
                        'labels' => $period
                            ->map(fn($date) => Carbon::parse($date)->translatedFormat('d M'))
                            ->values()
                            ->all(),
                        'values' => $period
                            ->map(fn($date) => (float) ($revenueMap[$date] ?? 0))
                            ->values()
                            ->all(),
                    ];
                }
            }

            if (class_exists($rentalModel)) {
                $rentalInstance = new $rentalModel();
                $rentalsTable = $rentalInstance->getTable();

                if (Schema::hasTable($rentalsTable)) {
                    $rentalDateColumn = Schema::hasColumn($rentalsTable, 'created_at')
                        ? 'created_at'
                        : 'updated_at';

                    $rentalsBase = $rentalModel::query()
                        ->when(method_exists($rentalInstance, 'user'), fn($query) => $query->with('user'))
                        ->whereBetween($rentalDateColumn, [$rangeStart, $rangeEnd]);

                    if ($reportType === 'returns') {
                        $rentalsBase->where('status', 'returned');
                    }

                    if ($reportType === 'payments' && class_exists($paymentModel)) {
                        $paymentInstance = new $paymentModel();
                        $hasRentalRelation = method_exists($paymentInstance, 'rental');
                        $paymentsTable = $paymentInstance->getTable();

                        if (Schema::hasTable($paymentsTable)) {
                            $paymentDateColumn = Schema::hasColumn($paymentsTable, 'paid_at')
                                ? 'paid_at'
                                : 'created_at';

                            $paymentsBase = $paymentModel::query()
                                ->whereBetween($paymentDateColumn, [$rangeStart, $rangeEnd]);

                            if ($hasRentalRelation) {
                                $paymentsBase->with(['rental.user']);
                            }

                            $summary['total_transactions'] = (clone $paymentsBase)->count();
                            $summary['average_order_value'] = $summary['total_transactions'] > 0
                                ? $summary['total_revenue'] / $summary['total_transactions']
                                : 0;

                            $statusCounts = (clone $paymentsBase)
                                ->select('status', DB::raw('COUNT(*) as total'))
                                ->groupBy('status')
                                ->pluck('total', 'status');

                            $statusChart = [
                                'labels' => $statusCounts->keys()
                                    ->map(fn($status) => ucwords(str_replace('_', ' ', (string) $status)))
                                    ->values()
                                    ->all(),
                                'values' => $statusCounts->values()
                                    ->map(fn($count) => (int) $count)
                                    ->values()
                                    ->all(),
                            ];

                            $paginator = (clone $paymentsBase)
                                ->latest('id')
                                ->paginate(10)
                                ->withQueryString();

                            $reportRows = $paginateForInertia($paginator, function ($payment) use ($formatMoney, $hasRentalRelation) {
                                $rental = $hasRentalRelation ? $payment->rental : null;
                                $user = $rental?->user;

                                return [
                                    'reference' => $payment->payment_code ?? ('PAY-' . $payment->id),
                                    'user_name' => $user?->name ?? '-',
                                    'user_email' => $user?->email ?? '-',
                                    'status' => $payment->status ?? '-',
                                    'amount_label' => $formatMoney($payment->amount ?? 0),
                                    'date_label' => optional($payment->created_at)->format('d M Y H:i'),
                                ];
                            });
                        }
                    } else {
                        $summary['total_transactions'] = (clone $rentalsBase)->count();

                        if (Schema::hasColumn($rentalsTable, 'deposit_total')) {
                            $summary['total_deposit'] = (float) (clone $rentalsBase)->sum('deposit_total');
                        }

                        if (Schema::hasColumn($rentalsTable, 'late_fee')) {
                            $summary['total_late_fee'] = (float) (clone $rentalsBase)->sum('late_fee');
                        }

                        $summary['average_order_value'] = $summary['total_transactions'] > 0
                            ? $summary['total_revenue'] / $summary['total_transactions']
                            : 0;

                        $statusCounts = (clone $rentalsBase)
                            ->select('status', DB::raw('COUNT(*) as total'))
                            ->groupBy('status')
                            ->pluck('total', 'status');

                        $statusChart = [
                            'labels' => $statusCounts->keys()
                                ->map(fn($status) => ucwords(str_replace('_', ' ', (string) $status)))
                                ->values()
                                ->all(),
                            'values' => $statusCounts->values()
                                ->map(fn($count) => (int) $count)
                                ->values()
                                ->all(),
                        ];

                        $paginator = (clone $rentalsBase)
                            ->latest('id')
                            ->paginate(10)
                            ->withQueryString();

                        $reportRows = $paginateForInertia($paginator, function ($rental) use ($formatMoney) {
                            return [
                                'reference' => $rental->rental_code ?? ('RNT-' . $rental->id),
                                'user_name' => $rental->user?->name ?? '-',
                                'user_email' => $rental->user?->email ?? '-',
                                'status' => $rental->status ?? '-',
                                'amount_label' => $formatMoney($rental->grand_total ?? 0),
                                'date_label' => optional($rental->created_at)->format('d M Y H:i'),
                            ];
                        });
                    }
                }
            }

            if (
                Schema::hasTable('rental_items') &&
                Schema::hasTable('products') &&
                Schema::hasColumn('rental_items', 'product_id') &&
                Schema::hasColumn('rental_items', 'quantity') &&
                Schema::hasColumn('products', 'id') &&
                Schema::hasColumn('products', 'name')
            ) {
                $topProductsQuery = DB::table('rental_items')
                    ->join('products', 'rental_items.product_id', '=', 'products.id')
                    ->select('products.name', DB::raw('SUM(rental_items.quantity) as total_qty'));

                if (
                    Schema::hasColumn('rental_items', 'rental_id') &&
                    Schema::hasTable('rentals') &&
                    Schema::hasColumn('rentals', 'id') &&
                    Schema::hasColumn('rentals', 'created_at')
                ) {
                    $topProductsQuery
                        ->join('rentals', 'rental_items.rental_id', '=', 'rentals.id')
                        ->whereBetween('rentals.created_at', [$rangeStart, $rangeEnd]);
                }

                $topProducts = $topProductsQuery
                    ->groupBy('products.name')
                    ->orderByDesc('total_qty')
                    ->limit(5)
                    ->get();

                $topProductsChart = [
                    'labels' => $topProducts->pluck('name')->values()->all(),
                    'values' => $topProducts->pluck('total_qty')->map(fn($qty) => (int) $qty)->values()->all(),
                ];
            }

            return Inertia::render('Admin/Reports/Index', [
                'filters' => $filters,
                'summary' => $summary,
                'revenueChart' => $revenueChart,
                'statusChart' => $statusChart,
                'topProductsChart' => $topProductsChart,
                'reportRows' => $reportRows,
            ]);
        })->name('reports.index');

        Route::get('/reports/export', [AdminReportController::class, 'export'])
    ->name('reports.export');

        /*
        |--------------------------------------------------------------------------
        | Settings
        |--------------------------------------------------------------------------
        */

        Route::get('/settings', function () {
            $settings = [];
            $settingModel = \App\Models\Setting::class;

            if (class_exists($settingModel)) {
                $settingInstance = new $settingModel();
                $settingsTable = $settingInstance->getTable();

                if (Schema::hasTable($settingsTable)) {
                    $settings = DB::table($settingsTable)
                        ->pluck('value', 'key')
                        ->toArray();
                }
            }

            return Inertia::render('Admin/Settings/Index', [
                'settings' => $settings,
            ]);
        })->name('settings.index');

        Route::post('/settings', function () {
            $settingModel = \App\Models\Setting::class;

            abort_unless(class_exists($settingModel), 501, 'Update settings belum diaktifkan.');

            $settingInstance = new $settingModel();
            $settingsTable = $settingInstance->getTable();

            abort_unless(Schema::hasTable($settingsTable), 501, 'Update settings belum diaktifkan.');

            $allowedKeys = [
                'app_name',
                'app_tagline',
                'app_logo',
                'store_address',
                'store_phone',
                'store_email',
                'wa_number',
                'wa_greeting',
                'store_lat',
                'store_lng',
                'opening_hours',
                'bank_name',
                'bank_account',
                'bank_holder',
                'instagram_url',
                'facebook_url',
                'tiktok_url',
                'late_fee_multiplier',
                'low_stock_threshold',
                'cart_expire_hours',
            ];

            $data = request()->only($allowedKeys);

            DB::transaction(function () use ($settingsTable, $data) {
                $hasCreatedAt = Schema::hasColumn($settingsTable, 'created_at');
                $hasUpdatedAt = Schema::hasColumn($settingsTable, 'updated_at');

                foreach ($data as $key => $value) {
                    $exists = DB::table($settingsTable)->where('key', $key)->exists();

                    $payload = [
                        'value' => is_scalar($value) || $value === null
                            ? (string) ($value ?? '')
                            : json_encode($value),
                    ];

                    if ($hasUpdatedAt) {
                        $payload['updated_at'] = now();
                    }

                    if ($exists) {
                        DB::table($settingsTable)
                            ->where('key', $key)
                            ->update($payload);
                    } else {
                        $insertPayload = array_merge(['key' => $key], $payload);

                        if ($hasCreatedAt) {
                            $insertPayload['created_at'] = now();
                        }

                        DB::table($settingsTable)->insert($insertPayload);
                    }
                }
            });

            return back()->with('success', 'Settings berhasil diperbarui.');
        })->name('settings.update');

        /*
        |--------------------------------------------------------------------------
        | Guarantees
        |--------------------------------------------------------------------------
        */

        Route::get('/guarantees', function () use ($emptyPaginated, $paginateForInertia) {
            $filters = [
                'search' => request('search'),
                'type' => request('type'),
                'status' => request('status'),
            ];

            $guaranteesPayload = $emptyPaginated();
            $stats = [
                'total' => 0,
                'pending_return' => 0,
                'returned' => 0,
                'ktp' => 0,
            ];

            $guaranteeModel = \App\Models\Guarantee::class;

            if (class_exists($guaranteeModel)) {
                $guaranteeInstance = new $guaranteeModel();
                $hasRentalRelation = method_exists($guaranteeInstance, 'rental');

                $query = $guaranteeModel::query();

                if ($hasRentalRelation) {
                    $query->with(['rental.user']);
                }

                if ($filters['search']) {
                    $search = $filters['search'];

                    $query->where(function ($q) use ($search, $hasRentalRelation) {
                        $q->where('ktp_name', 'like', "%{$search}%")
                            ->orWhere('ktp_number', 'like', "%{$search}%")
                            ->orWhere('item_name', 'like', "%{$search}%");

                        if ($hasRentalRelation) {
                            $q->orWhereHas('rental', function ($rentalQuery) use ($search) {
                                $rentalQuery->where('rental_code', 'like', "%{$search}%")
                                    ->orWhereHas('user', function ($userQuery) use ($search) {
                                        $userQuery->where('name', 'like', "%{$search}%")
                                            ->orWhere('email', 'like', "%{$search}%");
                                    });
                            });
                        }
                    });
                }

                if ($filters['type']) {
                    $query->where('type', $filters['type']);
                }

                if ($filters['status'] === 'pending') {
                    $query->where('is_returned', false);
                }

                if ($filters['status'] === 'returned') {
                    $query->where('is_returned', true);
                }

                $paginator = $query->latest('id')->paginate(10)->withQueryString();

                $guaranteesPayload = $paginateForInertia($paginator, function ($guarantee) use ($hasRentalRelation) {
                    $rental = $hasRentalRelation ? $guarantee->rental : null;
                    $user = $rental?->user;

                    $summary = $guarantee->type === 'ktp'
                        ? trim(($guarantee->ktp_name ?? '-') . ' / ' . ($guarantee->ktp_number ?? '-'))
                        : ($guarantee->item_name ?? '-');

                    return [
                        'id' => $guarantee->id,
                        'rental_id' => $rental?->id,
                        'rental_code' => $rental?->rental_code ?? '-',
                        'user_name' => $user?->name ?? '-',
                        'user_email' => $user?->email ?? '-',
                        'type' => $guarantee->type ?? '-',
                        'summary' => $summary,
                        'is_returned' => (bool) $guarantee->is_returned,
                        'returned_at_label' => optional($guarantee->returned_at)->format('d M Y H:i'),
                    ];
                });

                $stats = [
                    'total' => $guaranteeModel::query()->count(),
                    'pending_return' => $guaranteeModel::query()->where('is_returned', false)->count(),
                    'returned' => $guaranteeModel::query()->where('is_returned', true)->count(),
                    'ktp' => $guaranteeModel::query()->where('type', 'ktp')->count(),
                ];
            }

            return Inertia::render('Admin/Guarantees/Index', [
                'guarantees' => $guaranteesPayload,
                'filters' => $filters,
                'stats' => $stats,
            ]);
        })->name('guarantees.index');

        Route::post('/guarantees/{guarantee}/return', function ($guarantee) {
            $guaranteeModel = \App\Models\Guarantee::class;

            abort_unless(class_exists($guaranteeModel), 404);

            $record = $guaranteeModel::query()->findOrFail($guarantee);

            $record->update([
                'is_returned' => true,
                'returned_at' => now(),
            ]);

            return back();
        })->name('guarantees.return');

        /*
        |--------------------------------------------------------------------------
        | Stock Logs
        |--------------------------------------------------------------------------
        */

        Route::get('/stock-logs', function () use ($emptyPaginated) {
            return Inertia::render('Admin/StockLogs/Index', [
                'stockLogs' => $emptyPaginated(),
                'filters' => [
                    'search' => request('search'),
                    'action' => request('action'),
                    'date_from' => request('date_from'),
                    'date_to' => request('date_to'),
                ],
                'stats' => [
                    'total' => 0,
                    'rent_out' => 0,
                    'returned' => 0,
                    'manual' => 0,
                ],
            ]);
        })->name('stock-logs.index');

        /*
        |--------------------------------------------------------------------------
        | Activity Logs
        |--------------------------------------------------------------------------
        */

        Route::get('/activity-logs', function () use ($emptyPaginated) {
            return Inertia::render('Admin/ActivityLogs/Index', [
                'activityLogs' => $emptyPaginated(),
                'filters' => [
                    'search' => request('search'),
                    'action' => request('action'),
                    'date_from' => request('date_from'),
                    'date_to' => request('date_to'),
                ],
                'stats' => [
                    'total' => 0,
                    'today' => 0,
                    'admins' => 0,
                    'unique_actions' => 0,
                ],
            ]);
        })->name('activity-logs.index');

        /*
        |--------------------------------------------------------------------------
        | Admin Notifications
        |--------------------------------------------------------------------------
        */

        Route::get('/notifications', function () use ($paginateForInertia) {
            $filters = [
                'search' => request('search'),
                'unread_only' => (bool) request('unread_only'),
            ];

            $query = Notification::query()
                ->where('user_id', Auth::id());

            if ($filters['search']) {
                $search = $filters['search'];

                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhere('message', 'like', "%{$search}%")
                        ->orWhere('type', 'like', "%{$search}%");
                });
            }

            if ($filters['unread_only']) {
                $query->where('is_read', false);
            }

            $paginator = $query->latest('id')->paginate(10)->withQueryString();

            $notificationsPayload = $paginateForInertia($paginator, function (Notification $notification) {
                return [
                    'id' => $notification->id,
                    'title' => $notification->title,
                    'message' => $notification->message,
                    'type' => $notification->type,
                    'is_read' => (bool) $notification->is_read,
                    'created_at' => optional($notification->created_at)->toIso8601String(),
                ];
            });

            $stats = [
                'total' => Notification::query()->where('user_id', Auth::id())->count(),
                'unread' => Notification::query()->where('user_id', Auth::id())->where('is_read', false)->count(),
                'read' => Notification::query()->where('user_id', Auth::id())->where('is_read', true)->count(),
            ];

            return Inertia::render('Admin/Notifications/Index', [
                'notifications' => $notificationsPayload,
                'filters' => $filters,
                'stats' => $stats,
            ]);
        })->name('notifications.index');

        Route::post('/notifications/mark-all-read', function () {
            Notification::query()
                ->where('user_id', Auth::id())
                ->where('is_read', false)
                ->update([
                    'is_read' => true,
                ]);

            return back();
        })->name('notifications.mark-all-read');

        Route::post('/notifications/{notification}/mark-read', function (Notification $notification) {
            abort_if((int) $notification->user_id !== (int) Auth::id(), 403);

            $notification->update([
                'is_read' => true,
            ]);

            return back();
        })->name('notifications.mark-read');

        Route::delete('/notifications/{notification}', function (Notification $notification) {
            abort_if((int) $notification->user_id !== (int) Auth::id(), 403);

            $notification->delete();

            return back();
        })->name('notifications.destroy');
    });

/*
|--------------------------------------------------------------------------
| Breeze Auth Routes
|--------------------------------------------------------------------------
*/

require __DIR__ . '/auth.php';
