<?php

use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\CustomSectionController as AdminCustomSectionController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\FeatureController as AdminFeatureController;
use App\Http\Controllers\Admin\GalleryController as AdminGalleryController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\OrderFormConfigController as AdminOrderFormConfigController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\SettingsController as AdminSettingsController;
use App\Http\Controllers\Admin\TestimonialController as AdminTestimonialController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::get('/pesan', [OrderController::class, 'create'])->name('order.create');
Route::post('/pesan', [OrderController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('order.store');
Route::get('/pesan/sukses', [OrderController::class, 'success'])->name('order.success');

/*
|--------------------------------------------------------------------------
| Back Office / Admin Routes
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])
        ->middleware('throttle:10,1')
        ->name('login.submit');

    Route::middleware('admin.basic')->group(function (): void {
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

        Route::get('/', AdminDashboardController::class)->name('dashboard');

        // Pesanan
        Route::get('/pesanan', [AdminOrderController::class, 'index'])->name('orders.index');
        Route::get('/pesanan/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
        Route::patch('/pesanan/{order}', [AdminOrderController::class, 'update'])->name('orders.update');
        Route::delete('/pesanan/{order}', [AdminOrderController::class, 'destroy'])->name('orders.destroy');

        // Pengaturan Website & Tema
        Route::get('/pengaturan', [AdminSettingsController::class, 'edit'])->name('settings.edit');
        Route::put('/pengaturan/brand', [AdminSettingsController::class, 'updateBrand'])->name('settings.brand');
        Route::put('/pengaturan/konten', [AdminSettingsController::class, 'updateContent'])->name('settings.content');
        Route::put('/pengaturan/tema', [AdminSettingsController::class, 'updateTheme'])->name('settings.theme');
        Route::put('/pengaturan/akun', [AdminSettingsController::class, 'updateAccount'])->name('settings.account');

        // Katalog Produk Buket
        Route::get('/produk', [AdminProductController::class, 'index'])->name('products.index');
        Route::get('/produk/tambah', [AdminProductController::class, 'create'])->name('products.create');
        Route::post('/produk', [AdminProductController::class, 'store'])->name('products.store');
        Route::get('/produk/{product}/edit', [AdminProductController::class, 'edit'])->name('products.edit');
        Route::put('/produk/{product}', [AdminProductController::class, 'update'])->name('products.update');
        Route::delete('/produk/{product}', [AdminProductController::class, 'destroy'])->name('products.destroy');

        // Galeri Foto
        Route::get('/galeri', [AdminGalleryController::class, 'index'])->name('gallery.index');
        Route::post('/galeri', [AdminGalleryController::class, 'store'])->name('gallery.store');
        Route::put('/galeri/{gallery}', [AdminGalleryController::class, 'update'])->name('gallery.update');
        Route::delete('/galeri/{gallery}', [AdminGalleryController::class, 'destroy'])->name('gallery.destroy');

        // Testimoni
        Route::get('/testimoni', [AdminTestimonialController::class, 'index'])->name('testimonials.index');
        Route::post('/testimoni', [AdminTestimonialController::class, 'store'])->name('testimonials.store');
        Route::put('/testimoni/{testimonial}', [AdminTestimonialController::class, 'update'])->name('testimonials.update');
        Route::delete('/testimoni/{testimonial}', [AdminTestimonialController::class, 'destroy'])->name('testimonials.destroy');

        // Fitur, Visibilitas Section, Banner Promo & FAQ
        Route::get('/fitur', [AdminFeatureController::class, 'index'])->name('features.index');
        Route::put('/fitur/toggles', [AdminFeatureController::class, 'updateToggles'])->name('features.toggles');
        Route::put('/fitur/promo', [AdminFeatureController::class, 'updatePromo'])->name('features.promo');
        Route::post('/fitur/faq', [AdminFeatureController::class, 'storeFaq'])->name('features.faq.store');
        Route::put('/fitur/faq/{faq}', [AdminFeatureController::class, 'updateFaq'])->name('features.faq.update');
        Route::delete('/fitur/faq/{faq}', [AdminFeatureController::class, 'destroyFaq'])->name('features.faq.destroy');

        // Custom Section Builder
        Route::get('/section', [AdminCustomSectionController::class, 'index'])->name('sections.index');
        Route::get('/section/tambah', [AdminCustomSectionController::class, 'create'])->name('sections.create');
        Route::post('/section', [AdminCustomSectionController::class, 'store'])->name('sections.store');
        Route::get('/section/{section}/edit', [AdminCustomSectionController::class, 'edit'])->name('sections.edit');
        Route::put('/section/{section}', [AdminCustomSectionController::class, 'update'])->name('sections.update');
        Route::delete('/section/{section}', [AdminCustomSectionController::class, 'destroy'])->name('sections.destroy');

        // Pengaturan Form Pesan
        Route::get('/form-pesan', [AdminOrderFormConfigController::class, 'edit'])->name('order-form.edit');
        Route::put('/form-pesan', [AdminOrderFormConfigController::class, 'update'])->name('order-form.update');
    });
});
