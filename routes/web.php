<?php

use App\Http\Controllers\CardController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DisbursementController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\StoreController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/admin/dashboard');
Route::redirect('/home', '/admin/dashboard')->name('home');

Auth::routes(['register' => false]);

Route::prefix('admin')->middleware(['auth', 'staff'])->group(function () {
    Route::get('dashboard', [HomeController::class, 'index'])->name('admin.home');

    Route::get('customers/search', [CustomerController::class, 'search'])->name('customer.search');
    Route::get('getStores/{location}', [StoreController::class, 'byLocation'])->name('location.stores');

    Route::redirect('transaction/cancelled_list', '/admin/transaction?status=cancelled')->name('transaction.cancelledlist');
    Route::get('transaction/{transaction}/invoice', [TransactionController::class, 'invoice'])->name('transaction.invoice');
    Route::patch('transaction/{transaction}/cancel', [TransactionController::class, 'cancel'])->name('transaction.cancel');
    Route::patch('transaction/{transaction}/active', [TransactionController::class, 'active'])->name('transaction.active');
    Route::resource('transaction', TransactionController::class)->only(['index', 'create', 'store', 'show']);

    Route::middleware('can:manageStores')->group(function () {
        Route::patch('store/{store}/deactivate', [StoreController::class, 'deactivate'])->name('store.deactivate');
        Route::patch('store/{store}/active', [StoreController::class, 'active'])->name('store.active');
        Route::resource('store', StoreController::class)->except(['show', 'destroy']);
    });

    Route::middleware('can:isSuperAdmin')->group(function () {
        Route::resource('location', LocationController::class)->except(['show', 'destroy']);

        Route::patch('user/{user}/deactivated', [UserController::class, 'deactivated'])->name('user.deactivated');
        Route::patch('user/{user}/reactivated', [UserController::class, 'reactivated'])->name('user.reactivated');
        Route::resource('user', UserController::class)->except(['show', 'destroy']);

        // A batch is a set of transactions that share a batch_id
        Route::get('disbursement', [DisbursementController::class, 'index'])->name('disbursement.index');
        Route::get('disbursement/create', [DisbursementController::class, 'create'])->name('disbursement.create');
        Route::get('disbursements/batchList', [DisbursementController::class, 'batchList'])->name('disbursement.batchList');
        Route::post('disbursements/batch', [DisbursementController::class, 'batchDisburse'])->name('disbursement.batch');
        Route::get('disbursements/batch/{batch}', [DisbursementController::class, 'batchDetail'])->name('disbursement.batchDetail');
        Route::delete('disbursements/batch/{batch}', [DisbursementController::class, 'batchDelete'])->name('batch.delete');
        Route::get('disbursements/batch/{batch}/payment', [DisbursementController::class, 'batchPayment'])->name('disbursement.payment');
        Route::post('disbursements/batch/{batch}/payment', [DisbursementController::class, 'confirmDisburse'])->name('disbursement.confirmation');

        Route::get('report', [ReportController::class, 'index'])->name('report.index');

        Route::get('card', [CardController::class, 'index'])->name('card.index');
        Route::put('card', [CardController::class, 'update'])->name('card.update');
        Route::get('setting', [SettingController::class, 'index'])->name('setting.index');
        Route::put('setting', [SettingController::class, 'update'])->name('setting.update');
        Route::get('logActivity', [HomeController::class, 'logActivity'])->name('logActivity');
    });
});
