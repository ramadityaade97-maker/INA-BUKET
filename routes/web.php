<?php

use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::get('/pesan', [OrderController::class, 'create'])->name('order.create');
Route::post('/pesan', [OrderController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('order.store');
Route::get('/pesan/sukses', [OrderController::class, 'success'])->name('order.success');

Route::middleware('admin.basic')
    ->prefix('admin')
    ->name('admin.')
    ->group(function (): void {
        Route::get('/pesanan', [AdminOrderController::class, 'index'])->name('orders.index');
        Route::get('/pesanan/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
        Route::patch('/pesanan/{order}', [AdminOrderController::class, 'update'])->name('orders.update');
        Route::delete('/pesanan/{order}', [AdminOrderController::class, 'destroy'])->name('orders.destroy');
    });
