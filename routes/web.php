<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\QuotationController;
use App\Http\Controllers\StorefrontController; // <-- Make sure controller is imported if using one
use Illuminate\Support\Facades\Route;

    Route::get('/', function () {
        $categories = \App\Models\Category::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $products = \App\Models\Product::with('productCategory')
            ->where('is_active', true)
            ->where('is_featured', true)
            ->latest()
            ->take(12)
            ->get();

        return view('welcome', compact('categories', 'products'));
    });
    Route::get('/products', [StorefrontController::class, 'allProducts'])
        ->name('products.all');
    Route::get('/home-category/{slug}/products', [StorefrontController::class, 'loadCategoryProducts'])
        ->name('home.category.products');
    // Dedicated Category & Subcategory Page Route
    Route::get('/product-category/{slug}', [StorefrontController::class, 'showCategory'])
        ->name('category.show');
        // Individual Database Product Detail Route
    Route::get('/product/{slug}', [StorefrontController::class, 'showProduct'])
    ->name('product.show');
    // Dedicated Product Showcase Route
    Route::get('/product-showcase/{slug}', [StorefrontController::class, 'showcaseProduct'])
    ->name('sink.showcase');
    Route::get('/dashboard', function () {
    $totalProducts = \App\Models\Product::count();
    $activeProducts = \App\Models\Product::where('is_active', true)->count();
    $inactiveProducts = \App\Models\Product::where('is_active', false)->count();
    $totalCategories = \App\Models\Category::count();

    $recentProducts = \App\Models\Product::with('productCategory')
        ->latest()
        ->take(5)
        ->get();

    // New Quotation Metrics & List
    $totalQuotations = \App\Models\Quotation::count();
    $recentQuotations = \App\Models\Quotation::latest()
        ->take(5)
        ->get();

    return view('dashboard', compact(
        'totalProducts',
        'activeProducts',
        'inactiveProducts',
        'totalCategories',
        'recentProducts',
        'totalQuotations',
        'recentQuotations'
    ));
})->middleware('auth')->name('dashboard');

    Route::middleware('auth')->group(function () {
        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    });

    Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
        // Quick toggle status route for products
        Route::patch('products/{product}/toggle-status', [ProductController::class, 'toggleStatus'])->name('products.toggle-status');

        // Products Resource Management
        Route::resource('products', ProductController::class);

        // Categories Resource Management (Full CRUD)
        Route::resource('categories', CategoryController::class)->except(['show']);
        // Quotation Generator Routes
        Route::get('/quotations/create', [QuotationController::class, 'create'])->name('quotations.create');
        Route::post('/quotations', [QuotationController::class, 'store'])->name('quotations.store');
        Route::get('/quotations/{id}', [QuotationController::class, 'show'])->name('quotations.show');
        Route::get('/quotations', [QuotationController::class, 'index'])->name('quotations.index');
    });

    require __DIR__.'/auth.php';
