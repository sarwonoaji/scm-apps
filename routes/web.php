<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Master\SupplierController;
use App\Http\Controllers\Master\UnitController;
use App\Http\Controllers\Master\CurrenciesController;
use App\Http\Controllers\Master\ProductController;
use App\Http\Controllers\Master\CategoryController;
use App\Http\Controllers\Master\DivisionController;
use App\Http\Controllers\Purchasing\PrController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');



Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Supplier routes
    Route::resource('supplier', SupplierController::class);
    // Unit routes
    Route::resource('unit',UnitController::class);

    // Product (master) routes
    Route::resource('product', ProductController::class);
    Route::post('product/{id}/toggle-active', [ProductController::class, 'toggleActive'])->name('product.toggleActive');
    Route::get('loader/units', [ProductController::class, 'unitLoader'])->name('loader.units');
    Route::get('loader/currencies', [ProductController::class, 'currencyLoader'])->name('loader.currencies');
    // Category routes
    Route::resource('category', CategoryController::class);
    // Division routes
    Route::resource('division', DivisionController::class);
    // User management
    Route::resource('users', App\Http\Controllers\Admin\UserController::class);
    // Role management
    Route::resource('roles', App\Http\Controllers\Admin\RoleController::class);
    // Purchasing PR routes
    Route::resource('pr', PrController::class);
    Route::post('pr/posting', [PrController::class, 'posting'])->name('pr.posting');
    Route::post('pr/{id}/unpost', [PrController::class, 'unpost'])->name('pr.unpost');
    // Approval routes
    Route::get('pr/approval/supervisor', [PrController::class, 'supervisorIndex'])->name('pr.approval.supervisor');
    Route::post('pr/approval/supervisor/{id}', [PrController::class, 'supervisorApprove'])->name('pr.approval.supervisor.approve');
    Route::post('pr/approval/supervisor/{id}/reject', [PrController::class, 'supervisorReject'])->name('pr.approval.supervisor.reject');
    Route::get('pr/approval/supervisor/{id}/view', [PrController::class, 'supervisorShow'])->name('pr.approval.supervisor.show');

    Route::get('pr/approval/purchasing', [PrController::class, 'purchasingIndex'])->name('pr.approval.purchasing');
    Route::post('pr/approval/purchasing/{id}', [PrController::class, 'purchasingApprove'])->name('pr.approval.purchasing.approve');
    Route::post('pr/approval/purchasing/{id}/reject', [PrController::class, 'purchasingReject'])->name('pr.approval.purchasing.reject');
    Route::get('pr/approval/purchasing/{id}/view', [PrController::class, 'purchasingShow'])->name('pr.approval.purchasing.show');
    Route::get('pr/loader/divisions', [PrController::class, 'loaderDivisions'])->name('pr.loader.divisions');
    Route::get('pr/loader/categories', [PrController::class, 'loaderCategories'])->name('pr.loader.categories');
    Route::get('pr/loader/products', [PrController::class, 'loaderProducts'])->name('pr.loader.products');

    // Purchasing PO routes
    Route::resource('po', App\Http\Controllers\Purchasing\PoController::class);
    Route::get('po/loader/prs', [App\Http\Controllers\Purchasing\PoController::class, 'loaderPrs'])->name('po.loader.prs');
    Route::get('po/loader/suppliers', [App\Http\Controllers\Purchasing\PoController::class, 'loaderSuppliers'])->name('po.loader.suppliers');
    Route::get('po/loader/pr-items', [App\Http\Controllers\Purchasing\PoController::class, 'loaderPrItems'])->name('po.loader.pritems');

    Route::resource('currencies',CurrenciesController::class);

});

require __DIR__.'/auth.php';
