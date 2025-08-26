<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Middleware\AuthAdmin;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\HomeController;

Auth::routes();

Route::middleware(['auth', AuthAdmin::class])->group(function () {
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');
    Route::get('/admin/brands', [AdminController::class, 'brands'])->name('admin.brands');
    Route::get('/admin/brand/add', [AdminController::class, 'add_brand'])->name('admin.add_brand');
    Route::post('/admin/brand/store', [AdminController::class, 'store_brand'])->name('admin.store_brand');
    Route::get('/admin/brand/edit/{id}', [AdminController::class, 'edit_brand'])->name('admin.edit_brand');
    Route::put('/admin/brand/update', [AdminController::class, 'update_brand'])->name('admin.update_brand');
    Route::delete('/admin/brand/delete/{id}', [AdminController::class, 'delete_brand'])->name('admin.delete_brand');
    Route::get('/admin/search/brands', [AdminController::class, 'search_brands'])->name('admin.search_brands');

    //categories:
    Route::get('/admin/categories', [AdminController::class, 'categories'])->name('admin.categories');
    Route::get('/admin/category/add', [AdminController::class, 'add_category'])->name('admin.add_category');
    Route::post('/admin/category/store', [AdminController::class, 'store_category'])->name('admin.store_category');
    Route::get('/admin/category/edit/{id}', [AdminController::class, 'edit_category'])->name('admin.edit_category');
    Route::put('/admin/category/update', [AdminController::class, 'update_category'])->name('admin.update_category');
    Route::delete('/admin/category/delete/{id}', [AdminController::class, 'delete_category'])->name('admin.delete_category');
    Route::get('/admin/search/categories', [AdminController::class, 'search_categories'])->name('admin.search_categories');

    //products:
    Route::get('/admin/products', [AdminController::class, 'products'])->name('admin.products');
    Route::get('/admin/product/add', [AdminController::class, 'add_product'])->name('admin.add_product');
    Route::post('/admin/product/store', [AdminController::class, 'store_product'])->name('admin.store_product');
    Route::get('/admin/product/edit/{id}', [AdminController::class, 'edit_product'])->name('admin.edit_product');
    Route::put('/admin/product/update', [AdminController::class, 'update_product'])->name('admin.update_product');
    Route::delete('/admin/product/delete/{id}', [AdminController::class, 'delete_product'])->name('admin.delete_product');
    Route::get('/admin/search/products', [AdminController::class, 'search_products'])->name('admin.search_products');

    //sliders:
    Route::get('/admin/slides', [AdminController::class, 'slides'])->name('admin.slides');
    Route::get('/admin/slide/add', [AdminController::class, 'add_slide'])->name('admin.add_slide');
    Route::post('/admin/slide/store', [AdminController::class, 'store_slide'])->name('admin.store_slide');
    Route::get('/admin/slide/edit/{id}', [AdminController::class, 'edit_slide'])->name('admin.edit_slide');
    Route::put('/admin/slide/update', [AdminController::class, 'update_slide'])->name('admin.update_slide');
    Route::delete('/admin/slide/delete/{id}', [AdminController::class, 'delete_slide'])->name('admin.delete_slide');

    //contacts:
    Route::get('/admin/contact', [AdminController::class, 'contacts'])->name('admin.contacts');
    Route::delete('/admin/contact/delete/{id}', [AdminController::class, 'delete_contact'])->name('admin.delete_contact');

    //users:
    Route::get('/admin/users', [AdminController::class, 'users'])->name('admin.users');
    Route::delete('/admin/user/delete/{id}', [AdminController::class, 'delete_user'])->name('admin.delete_user');
    Route::get('/admin/search/users', [AdminController::class, 'search_users'])->name('admin.search_users');

    //search:
    Route::get('/admin/search', [AdminController::class, 'search'])->name('admin.search');

});


Route::get('/', [HomeController::class, 'main'])->name('main');

Route::get('/home', [HomeController::class, 'index'])->name('dashboard.index');
Route::get('/about', [HomeController::class, 'about'])->name('dashboard.about');
Route::get('/contact', [HomeController::class, 'contact'])->name('dashboard.contact');
Route::post('/contact/store', [HomeController::class, 'store_contact'])->name('dashboard.store_contact');
Route::get('/search',[HomeController::class, 'search'])->name('dashboard.search');

Route::get('/topnet', [HomeController::class, 'topNetDashboard'])->name('dashboard.topnet');
Route::get('/toplink', [HomeController::class, 'topLinkDashboard'])->name('dashboard.toplink');
Route::get('/topsat', [HomeController::class, 'topSatDashboard'])->name('dashboard.topsat');
Route::get('/{brand_slug}/product/{product_slug}', [HomeController::class, 'product_details'])->name('dashboard.product_details');
Route::get('/{brand_slug}/category/{category_slug}', [HomeController::class, 'products'])->name('dashboard.products');

Route::get('/products/{product}/download/{type}', [AdminController::class, 'downloadProductResource'])->name('products.download');

// Test route to check authentication
Route::get('/test-auth', function() {
    if (Auth::check()) {
        $user = Auth::user();
        return response()->json([
            'authenticated' => true,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'utype' => $user->utype
            ],
            'utype' => $user->utype
        ]);
    } else {
        return response()->json(['authenticated' => false]);
    }
});

// Product resource download route
