<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\ManagerAuthController;
use App\Http\Controllers\ManagerCategoriesController;
use App\Http\Controllers\PharmacistController;
use App\Http\Controllers\CashierAuthController;
/* -------------------- PUBLIC PAGES -------------------- */
Route::get('/', fn () => view('index'));
Route::get('/started', fn () => view('started'))->name('started');
Route::get('/panel', fn () => view('panel'))->name('panel');

/* -------------------- ADMIN AUTH -------------------- */
Route::get('/adminlogin', fn () => view('adminlogin'))->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.submit');
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

/* -------------------- ADMIN DASHBOARD -------------------- */
Route::get('/admin/dashboard', function () {
    if (!session('admin_logged_in')) {
        return redirect()->route('admin.login');
    }
    return app(AdminAuthController::class)->dashboard();
})->name('admindashboard');

/* -------------------- ADMIN VIEW STAFF -------------------- */
Route::get('/admin/staff/{type}', [AdminAuthController::class, 'viewStaff'])
    ->name('admin.staff');

/* -------------------- MANAGER AUTH -------------------- */
Route::get('/managerlogin', fn () => view('managerlogin'))->name('manager.login');
Route::post('/manager/login', [ManagerAuthController::class, 'login'])->name('manager.login.submit');
Route::post('/manager/logout', [ManagerAuthController::class, 'logout'])->name('manager.logout');

/* -------------------- MANAGER DASHBOARD -------------------- */
Route::get('/manager/dashboard', function () {
    if (!session('manager_logged_in')) {
        return redirect()->route('manager.login');
    }
    return redirect()->route('manager.manage', 'dashboard');
})->name('manager.dashboard');

/* -------------------- MANAGER CRUD -------------------- */
Route::get('/manager/manage/{type}', [ManagerCategoriesController::class, 'index'])
    ->name('manager.manage');

Route::post('/manager/category/store', [ManagerCategoriesController::class, 'storeCategory'])
    ->name('manager.category.store');

Route::post('/manager/category/delete/{name}', [ManagerCategoriesController::class, 'deleteCategory'])
    ->name('manager.category.delete');

Route::post('/manager/supplier/store', [ManagerCategoriesController::class, 'storeSupplier'])
    ->name('manager.supplier.store');

Route::post('/manager/supplier/delete/{name}', [ManagerCategoriesController::class, 'deleteSupplier'])
    ->name('manager.supplier.delete');

/* -------------------- PHARMACIST -------------------- */
Route::get('/pharmacistlogin', [PharmacistController::class, 'showLogin'])->name('pharmacist.login');
Route::post('/pharmacist/login', [PharmacistController::class, 'login'])->name('pharmacist.login.submit');
Route::get('/pharmacist/dashboard', [PharmacistController::class, 'dashboard'])->name('pharmacist.dashboard');
Route::post('/pharmacist/logout', [PharmacistController::class, 'logout'])->name('pharmacist.logout');



/* -------------------- CASHIER -------------------- */
Route::get('/cashierlogin', fn () => view('cashierlogin'))
    ->name('cashier.login');

Route::post('/cashier/login', [CashierAuthController::class, 'login'])
    ->name('cashier.login.submit');

Route::get('/cashier/dashboard', [CashierAuthController::class, 'dashboard'])
    ->name('cashier.dashboard');

Route::post('/cashier/store', [CashierAuthController::class, 'storeCustomer'])
    ->name('cashier.store');

Route::post('/cashier/logout', [CashierAuthController::class, 'logout'])
    ->name('cashier.logout');

// Delete medicine batch
Route::delete('/cashier/medicinebatch/delete/{id}', [CashierAuthController::class, 'deleteMedicineBatch'])
    ->name('cashier.delete.medicinebatch');








// ================= CASHIER LOGIN / LOGOUT =================
Route::get('/cashierlogin', fn () => view('cashierlogin'))->name('cashier.login');
Route::post('/cashier/login', [CashierAuthController::class, 'login'])->name('cashier.login.submit');
Route::post('/cashier/logout', [CashierAuthController::class, 'logout'])->name('cashier.logout');

// ================= CASHIER DASHBOARD =================
Route::middleware('web')->group(function () {

    Route::get('/cashier/dashboard', [CashierAuthController::class, 'dashboard'])->name('cashier.dashboard');

    // ----------------- Customer -----------------
    Route::post('/cashier/store', [CashierAuthController::class, 'storeCustomer'])->name('cashier.store');

    // ----------------- Category -----------------
    Route::post('/cashier/category/store', [CashierAuthController::class, 'storeCategory'])->name('manager.category.store');

    // ----------------- Medicine Batch -----------------
    Route::post('/cashier/medicinebatch/store', [CashierAuthController::class, 'storeMedicineBatch'])->name('cashier.store.medicinebatch');

    // ----------------- Delete Medicine Batch -----------------
    Route::delete('/cashier/medicinebatch/delete/{id}', [CashierAuthController::class, 'deleteMedicineBatch'])->name('cashier.delete.medicinebatch');

});