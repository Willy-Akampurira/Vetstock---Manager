<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Models\Drug;
use App\Models\Category;
use App\Models\Sale;
use App\Models\Receipt;
use App\Models\ReceiptItem;
use App\Models\StockLot;
use App\Models\Supplier;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;   
use App\Models\SupplierPayment;
use App\Models\User;
use App\Models\Credit;
use App\Models\CreditPayment;
use App\Models\Expenditure;
use App\Models\ExpenseCategory;
use App\Models\Employee;
use App\Models\Payroll;
use App\Models\SalaryStructure;
use App\Models\setting;


use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;

// Inventory
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\StockLotController;

// Expiry Management
use App\Http\Controllers\ExpiryController;

// Sales
use App\Http\Controllers\SalesController;
use App\Http\Controllers\CreditController;

// Expenditure
use App\Http\Controllers\ExpenditureController;
use App\Http\Controllers\ExpenseCategoryController;

// Human Resource
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\PayrollController;
use App\Http\Controllers\SalaryStructureController;


// Receipts
use App\Http\Controllers\ReceiptController;

// Suppliers
use App\Http\Controllers\SupplierController;

// Reports
use App\Http\Controllers\ReportController;

// Users
use App\Http\Controllers\UserController;

// Settings
use App\Http\Controllers\SettingController;

// Backup & Restore
use App\Http\Controllers\BackupController;


// Public welcome
Route::get('/', function () {
    return view('welcome');
});

// Shared dashboard (requires auth + verified email)
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Role dashboards
Route::get('/super-admin/dashboard', [DashboardController::class, 'superAdmin'])
    ->middleware(['auth', 'role:Super Admin'])
    ->name('superadmin.dashboard');

Route::get('/admin/dashboard', [DashboardController::class, 'admin'])
    ->middleware(['auth', 'role:Admin'])
    ->name('admin.dashboard');

Route::get('/vet/dashboard', [DashboardController::class, 'vetDispenser'])
    ->middleware(['auth', 'role:vet_dispenser'])
    ->name('vet.dashboard');


// Authenticated user profile routes
Route::get('/profile', [ProfileController::class, 'edit'])
    ->middleware(['auth'])
    ->name('profile.edit');
Route::patch('/profile', [ProfileController::class, 'update'])
    ->middleware(['auth'])
    ->name('profile.update');
Route::delete('/profile', [ProfileController::class, 'destroy'])
    ->middleware(['auth'])
    ->name('profile.destroy');

// âœ… Supplier Management
Route::middleware(['auth'])->group(function () {

    // ðŸ”¹ Supplier Core CRUD
    Route::get('/suppliers', function (Request $request) {
        if (!Auth::user()->hasRole(['Super Admin', 'Admin'])) {
            abort(403);
        }
        return app(SupplierController::class)->index($request);
    })->name('suppliers.index');

    Route::get('/suppliers/create', function () {
        if (!Auth::user()->hasRole(['Super Admin', 'Admin'])) {
            abort(403);
        }
        return app(SupplierController::class)->create();
    })->name('suppliers.create');

    Route::post('/suppliers', function (Request $request) {
        if (!Auth::user()->hasRole(['Super Admin', 'Admin'])) {
            abort(403);
        }
        return app(SupplierController::class)->store($request);
    })->name('suppliers.store');

    // ðŸ”¹ Supplier Extras (Global Payments Dashboard)
    Route::get('/suppliers/payments', function (Request $request) {
        if (!Auth::user()->hasRole(['Super Admin', 'Admin'])) {
            abort(403);
        }
        return app(SupplierController::class)->payments($request); // global index
    })->name('suppliers.payments');

    Route::get('/suppliers/payments/create', function () {
        if (!Auth::user()->hasRole(['Super Admin', 'Admin'])) {
            abort(403);
        }
        return app(SupplierController::class)->paymentsCreate(); // global create
    })->name('suppliers.payments.create');

    Route::get('/suppliers/payments/trash', function () {
        if (!Auth::user()->hasRole(['Super Admin', 'Admin'])) {
            abort(403);
        }
        return app(SupplierController::class)->paymentsTrash(); // global trash
    })->name('suppliers.payments.trash');

    // ðŸ”¹ Single Payment Actions (specific routes FIRST)
    Route::get('/suppliers/payments/{payment}/edit', function ($paymentId) {
        if (!Auth::user()->hasRole(['Super Admin', 'Admin'])) {
            abort(403);
        }
        return app(SupplierController::class)->paymentsEdit($paymentId);
    })->name('suppliers.payments.edit');

    Route::put('/suppliers/payments/{payment}', function (Request $request, $paymentId) {
        if (!Auth::user()->hasRole(['Super Admin', 'Admin'])) {
            abort(403);
        }
        return app(SupplierController::class)->paymentsUpdate($request, $paymentId);
    })->name('suppliers.payments.update');

    Route::delete('/suppliers/payments/{payment}', function ($paymentId) {
        if (!Auth::user()->hasRole(['Super Admin', 'Admin'])) {
            abort(403);
        }
        return app(SupplierController::class)->paymentsDestroy($paymentId);
    })->name('suppliers.payments.destroy');

    Route::get('/suppliers/payments/{payment}', function ($paymentId) {
        if (!Auth::user()->hasRole(['Super Admin', 'Admin'])) {
            abort(403);
        }
        return app(SupplierController::class)->paymentsShow($paymentId);
    })->name('suppliers.payments.show');

    Route::post('/suppliers/payments/{id}/restore', function ($id) {
        if (!Auth::user()->hasRole(['Super Admin', 'Admin'])) {
            abort(403);
        }
        return app(SupplierController::class)->paymentsRestore($id);
    })->name('suppliers.payments.restore');

    Route::delete('/suppliers/payments/{id}/force', function ($id) {
        if (!Auth::user()->hasRole(['Super Admin', 'Admin'])) {
            abort(403);
        }
        return app(SupplierController::class)->paymentsForceDelete($id);
    })->name('suppliers.payments.forceDelete');

    // ðŸ”¹ Supplier Payments (Scoped CRUD â€” always AFTER global single-payment routes)
    Route::get('/suppliers/{supplier}/payments', function (Request $request, $supplierId) {
        if (!Auth::user()->hasRole(['Super Admin', 'Admin'])) {
            abort(403);
        }
        return app(SupplierController::class)->paymentsIndex($request, $supplierId);
    })->name('suppliers.payments.index');

    Route::get('/suppliers/{supplier}/payments/create', function ($supplierId) {
        if (!Auth::user()->hasRole(['Super Admin', 'Admin'])) {
            abort(403);
        }
        return app(SupplierController::class)->paymentsCreate($supplierId);
    })->name('suppliers.payments.createScoped');

    Route::post('/suppliers/{supplier}/payments', function (Request $request, $supplierId) {
        if (!Auth::user()->hasRole(['Super Admin', 'Admin'])) {
            abort(403);
        }
        return app(SupplierController::class)->paymentsStore($request, $supplierId);
    })->name('suppliers.payments.store');

    // ðŸ”¹ Purchase Orders
    Route::get('/suppliers/purchase-orders', function () {
        if (!Auth::user()->hasRole(['Super Admin', 'Admin'])) abort(403);
        return app(SupplierController::class)->purchaseOrdersIndex();
    })->name('suppliers.purchase-orders.index');

    Route::get('/suppliers/purchase-orders/create', function () {
        if (!Auth::user()->hasRole(['Super Admin', 'Admin'])) abort(403);
        return app(SupplierController::class)->purchaseOrdersCreate();
    })->name('suppliers.purchase-orders.create');

    Route::post('/suppliers/purchase-orders', function (Request $request) {
        if (!Auth::user()->hasRole(['Super Admin', 'Admin'])) abort(403);
        return app(SupplierController::class)->purchaseOrdersStore($request);
    })->name('suppliers.purchase-orders.store');

    // âš¡ Trash route must come BEFORE the {po} wildcard
    Route::get('/suppliers/purchase-orders/trash', function () {
        if (!Auth::user()->hasRole(['Super Admin', 'Admin'])) abort(403);
        return app(SupplierController::class)->purchaseOrdersTrash();
    })->name('suppliers.purchase-orders.trash');

    Route::post('/suppliers/purchase-orders/{po}/restore', function ($po) {
        if (!Auth::user()->hasRole(['Super Admin', 'Admin'])) abort(403);
        return app(SupplierController::class)->purchaseOrdersRestore($po);
    })->name('suppliers.purchase-orders.restore');

    Route::delete('/suppliers/purchase-orders/{po}/force-delete', function ($po) {
        if (!Auth::user()->hasRole(['Super Admin', 'Admin'])) abort(403);
        return app(SupplierController::class)->purchaseOrdersForceDelete($po);
    })->name('suppliers.purchase-orders.forceDelete');

    // Wildcard routes come AFTER specific ones
    Route::get('/suppliers/purchase-orders/{po}', function ($po) {
        if (!Auth::user()->hasRole(['Super Admin', 'Admin'])) abort(403);
        return app(SupplierController::class)->purchaseOrdersShow($po);
    })->name('suppliers.purchase-orders.show');

    Route::get('/suppliers/purchase-orders/{po}/edit', function ($po) {
        if (!Auth::user()->hasRole(['Super Admin', 'Admin'])) abort(403);
        return app(SupplierController::class)->purchaseOrdersEdit($po);
    })->name('suppliers.purchase-orders.edit');

    Route::put('/suppliers/purchase-orders/{po}', function (Request $request, $po) {
        if (!Auth::user()->hasRole(['Super Admin', 'Admin'])) abort(403);
        return app(SupplierController::class)->purchaseOrdersUpdate($request, $po);
    })->name('suppliers.purchase-orders.update');

    Route::delete('/suppliers/purchase-orders/{po}', function ($po) {
        if (!Auth::user()->hasRole(['Super Admin', 'Admin'])) abort(403);
        return app(SupplierController::class)->purchaseOrdersDestroy($po);
    })->name('suppliers.purchase-orders.destroy');

    Route::post('/suppliers/purchase-orders/{po}/approve', function ($po) {
        if (!Auth::user()->hasRole(['Super Admin', 'Admin'])) abort(403);
        return app(SupplierController::class)->purchaseOrdersApprove($po);
    })->name('suppliers.purchase-orders.approve');

    Route::post('/suppliers/purchase-orders/{po}/reject', function ($po) {
        if (!Auth::user()->hasRole(['Super Admin', 'Admin'])) abort(403);
        return app(SupplierController::class)->purchaseOrdersReject($po);
    })->name('suppliers.purchase-orders.reject');

    Route::post('/suppliers/purchase-orders/{po}/receive', function ($po) {
        if (!Auth::user()->hasRole(['Super Admin', 'Admin'])) abort(403);
        return app(SupplierController::class)->purchaseOrdersReceive($po);
    })->name('suppliers.purchase-orders.receive');

    // ðŸ”¹ Supplier Trash & Recovery
    Route::get('/suppliers/trash', function () {
        if (!Auth::user()->hasRole(['Super Admin', 'Admin'])) {
            abort(403);
        }
        return app(SupplierController::class)->trash();
    })->name('suppliers.trash');

    Route::post('/suppliers/{supplier}/restore', function (Supplier $supplier) {
        if (!Auth::user()->hasRole(['Super Admin', 'Admin'])) {
            abort(403);
        }
        return app(SupplierController::class)->restore($supplier);
    })->name('suppliers.restore');

    Route::delete('/suppliers/{supplier}/force', function (Supplier $supplier) {
        if (!Auth::user()->hasRole(['Super Admin', 'Admin'])) {
            abort(403);
        }
        return app(SupplierController::class)->forceDelete($supplier);
    })->name('suppliers.forceDelete');

    // ðŸ”¹ Supplier Edit / Update / Delete
    Route::get('/suppliers/{supplier}/edit', function (Supplier $supplier) {
        if (!Auth::user()->hasRole(['Super Admin', 'Admin'])) {
            abort(403);
        }
        return app(SupplierController::class)->edit($supplier);
    })->name('suppliers.edit');

    Route::patch('/suppliers/{supplier}', function (Request $request, Supplier $supplier) {
        if (!Auth::user()->hasRole(['Super Admin', 'Admin'])) {
            abort(403);
        }
        return app(SupplierController::class)->update($request, $supplier);
    })->name('suppliers.update');

    Route::delete('/suppliers/{supplier}', function (Supplier $supplier) {
        if (!Auth::user()->hasRole(['Super Admin', 'Admin'])) {
            abort(403);
        }
        return app(SupplierController::class)->destroy($supplier);
    })->name('suppliers.destroy');

    // ðŸ”¹ Show Supplier (must be last to avoid conflicts)
    Route::get('/suppliers/{supplier}', function (Supplier $supplier) {
        if (!Auth::user()->hasRole(['Super Admin', 'Admin'])) {
            abort(403);
        }
        return app(SupplierController::class)->show($supplier);
    })->name('suppliers.show');
});

// Inventory Management
// âœ… Inventory Index
Route::get('/inventory', function (Request $request) {
    if (!Auth::user()->hasRole(['Super Admin', 'Admin', 'vet_dispenser'])) {
        abort(403);
    }
    return app(InventoryController::class)->index($request);
})->middleware('auth')->name('inventory.index');

// âœ… Add New Drug Form
Route::get('/inventory/create', function () {
    if (!Auth::user()->hasRole(['Super Admin', 'Admin', 'vet_dispenser'])) {
        abort(403);
    }
    return app(InventoryController::class)->create();
})->middleware('auth')->name('inventory.create');

// âœ… Store New Drug
Route::post('/inventory', function () {
    if (!Auth::user()->hasRole(['Super Admin', 'Admin', 'vet_dispenser'])) {
        abort(403);
    }
    return app(InventoryController::class)->store(request());
})->middleware('auth')->name('inventory.store');

// âœ… Adjust Page (static route FIRST)
Route::get('/inventory/adjust', function (Request $request) {
    if (!Auth::user()->hasRole(['Super Admin', 'Admin', 'vet_dispenser'])) {
        abort(403);
    }
    return app(InventoryController::class)->adjustPage($request);
})->middleware('auth')->name('inventory.adjustPage');

// âœ… Adjust Stock
Route::patch('/inventory/stock-lots/{lot}/adjust', function (Request $request, StockLot $lot) {
    if (!Auth::user()->hasRole(['Super Admin', 'Admin', 'vet_dispenser'])) {
        abort(403);
    }
    return app(InventoryController::class)->adjustStock($request, $lot);
})->middleware('auth')->whereNumber('lot')->name('inventory.stock-lots.adjust');


// âœ… Low Stock
Route::get('/inventory/low-stock', function () {
    if (!Auth::user()->hasRole(['Super Admin', 'Admin', 'vet_dispenser'])) {
        abort(403);
    }
    return app(InventoryController::class)->lowStock();
})->middleware('auth')->name('inventory.lowStock');

// âœ… Stock Lots (global view)
Route::get('/inventory/stock-lots', function (Request $request) {
    if (!Auth::user()->hasRole(['Super Admin', 'Admin', 'vet_dispenser'])) {
        abort(403);
    }
    return app(StockLotController::class)->index($request);
})->middleware('auth')->name('inventory.stock-lots.index');

// âœ… Edit Stock Lot
Route::get('/inventory/stock-lots/{lot}/edit', function (StockLot $lot) {
    if (!Auth::user()->hasRole(['Super Admin', 'Admin', 'vet_dispenser'])) {
        abort(403);
    }
    return app(StockLotController::class)->edit($lot);
})->middleware('auth')->whereNumber('lot')->name('inventory.stock-lots.edit');

// âœ… Update Stock Lot
Route::match(['put', 'patch'], '/inventory/stock-lots/{lot}', function (Request $request, StockLot $lot) {
    if (!Auth::user()->hasRole(['Super Admin', 'Admin', 'vet_dispenser'])) {
        abort(403);
    }
    return app(StockLotController::class)->update($request, $lot);
})->middleware('auth')->whereNumber('lot')->name('inventory.stock-lots.update');

// âœ… Delete Stock Lot
Route::delete('/inventory/stock-lots/{lot}', function (StockLot $lot) {
    if (!Auth::user()->hasRole(['Super Admin', 'Admin', 'vet_dispenser'])) {
        abort(403);
    }
    return app(StockLotController::class)->destroy($lot);
})->middleware('auth')->whereNumber('lot')->name('inventory.stock-lots.destroy');

// âœ… View Trashed Stock Lots
Route::get('/inventory/stock-lots/trash', function () {
    if (!Auth::user()->hasRole(['Super Admin', 'Admin', 'vet_dispenser'])) {
        abort(403);
    }
    return app(StockLotController::class)->trash();
})->middleware('auth')->name('inventory.stock-lots.trash');

// âœ… Restore Trashed Stock Lot
Route::post('/inventory/stock-lots/{id}/restore', function ($id) {
    if (!Auth::user()->hasRole(['Super Admin', 'Admin', 'vet_dispenser'])) {
        abort(403);
    }
    return app(\App\Http\Controllers\StockLotController::class)->restore($id);
})->middleware('auth')->whereNumber('id')->name('inventory.stock-lots.restore');

// âœ… Force Delete Trashed Stock Lot
Route::delete('/inventory/stock-lots/{id}/force-delete', function ($id) {
    if (!Auth::user()->hasRole(['Super Admin', 'Admin', 'vet_dispenser'])) {
        abort(403);
    }
    return app(\App\Http\Controllers\StockLotController::class)->forceDelete($id);
})->middleware('auth')->whereNumber('id')->name('inventory.stock-lots.force-delete');

// âœ… Restock Form (GET)
Route::get('/inventory/{drug}/restock', function (Drug $drug) {
    if (!Auth::user()->hasRole(['Super Admin', 'Admin', 'vet_dispenser'])) {
        abort(403);
    }
    return app(InventoryController::class)->restockForm($drug);
})->middleware('auth')->whereNumber('drug')->name('inventory.restock.form');

// âœ… Restock Store (POST)
Route::post('/inventory/{drug}/restock', function (Request $request, Drug $drug) {
    if (!Auth::user()->hasRole(['Super Admin', 'Admin', 'vet_dispenser'])) {
        abort(403);
    }
    return app(InventoryController::class)->restockStore($request, $drug);
})->middleware('auth')->whereNumber('drug')->name('inventory.restock.store');

// âœ… Expired Drugs
Route::get('/inventory/expired', function () {
    if (!Auth::user()->hasRole(['Super Admin', 'Admin', 'vet_dispenser'])) {
        abort(403);
    }
    return app(InventoryController::class)->expired();
})->middleware('auth')->name('inventory.expired');

// âœ… Categories (grouped)
Route::middleware('auth')->group(function () {
    Route::get('/inventory/categories', fn(Request $request) =>
        Auth::user()->hasRole(['Super Admin','Admin','vet_dispenser'])
            ? app(CategoryController::class)->index($request)
            : abort(403)
    )->name('inventory.categories');

    Route::get('/inventory/categories/create', fn() =>
        Auth::user()->hasRole(['Super Admin','Admin','vet_dispenser'])
            ? app(CategoryController::class)->create()
            : abort(403)
    )->name('inventory.categories.create');

    Route::post('/inventory/categories', fn(Request $request) =>
        Auth::user()->hasRole(['Super Admin','Admin','vet_dispenser'])
            ? app(CategoryController::class)->store($request)
            : abort(403)
    )->name('inventory.categories.store');

    Route::get('/inventory/categories/{category}/edit', fn(Category $category) =>
        Auth::user()->hasRole(['Super Admin','Admin','vet_dispenser'])
            ? app(CategoryController::class)->edit($category)
            : abort(403)
    )->name('inventory.categories.edit');

    Route::patch('/inventory/categories/{category}', fn(Request $request, Category $category) =>
        Auth::user()->hasRole(['Super Admin','Admin','vet_dispenser'])
            ? app(CategoryController::class)->update($request, $category)
            : abort(403)
    )->name('inventory.categories.update');

    Route::delete('/inventory/categories/{category}', fn(Category $category) =>
        Auth::user()->hasRole(['Super Admin','Admin','vet_dispenser'])
            ? app(CategoryController::class)->destroy($category)
            : abort(403)
    )->name('inventory.categories.destroy');
});

// âœ… Show Drug
Route::get('/inventory/{drug}', fn($drug) =>
    Auth::user()->hasRole(['Super Admin','Admin','vet_dispenser'])
        ? app(InventoryController::class)->show($drug)
        : abort(403)
)->middleware('auth')->whereNumber('drug')->name('inventory.show');

// âœ… Edit Drug
Route::get('/inventory/{drug}/edit', fn($drug) =>
    Auth::user()->hasRole(['Super Admin','Admin','vet_dispenser'])
        ? app(InventoryController::class)->edit(Drug::findOrFail($drug))
        : abort(403)
)->middleware('auth')->whereNumber('drug')->name('inventory.edit');

// âœ… Update Drug
Route::match(['put','patch'], '/inventory/{drug}', fn($drug) =>
    Auth::user()->hasRole(['Super Admin','Admin','vet_dispenser'])
        ? app(InventoryController::class)->update(request(), Drug::findOrFail($drug))
        : abort(403)
)->middleware('auth')->whereNumber('drug')->name('inventory.update');

// âœ… Delete Drug
Route::delete('/inventory/{drug}', fn($drug) =>
    Auth::user()->hasRole(['Super Admin','Admin','vet_dispenser'])
        ? app(InventoryController::class)->destroy(Drug::findOrFail($drug))
        : abort(403)
)->middleware('auth')->whereNumber('drug')->name('inventory.destroy');

// âœ… Restore Drug
Route::post('/inventory/{drug}/restore', fn($drug) =>
    Auth::user()->hasRole(['Super Admin','Admin','vet_dispenser'])
        ? app(InventoryController::class)->restore(Drug::withTrashed()->findOrFail($drug)->id)
        : abort(403)
)->middleware('auth')->whereNumber('drug')->name('inventory.restore');

// âœ… Trash
Route::get('/inventory/trash', fn() =>
    Auth::user()->hasRole(['Super Admin','Admin','vet_dispenser'])
        ? app(InventoryController::class)->trash()
        : abort(403)
)->middleware('auth')->name('inventory.trash');

// âœ… Force Delete Drug
Route::delete('/inventory/{drug}/purge', fn($drug) =>
    Auth::user()->hasRole(['Super Admin','Admin','vet_dispenser'])
        ? app(InventoryController::class)->forceDelete(Drug::withTrashed()->findOrFail($drug)->id)
        : abort(403)
)->middleware('auth')->whereNumber('drug')->name('inventory.forceDelete');

// âœ… Expiry Index
Route::get('/expiry', function (Request $request) {
    if (!Auth::user()->hasRole(['Super Admin', 'Admin', 'vet_dispenser'])) {
        abort(403);
    }
    return app(ExpiryController::class)->index($request);
})->middleware('auth')->name('expiry.index');

// âœ… Nearing Expiry Drugs
Route::get('/expiry/nearing', function () {
    if (!Auth::user()->hasRole(['Super Admin', 'Admin', 'vet_dispenser'])) {
        abort(403);
    }
    return app(ExpiryController::class)->nearing();
})->middleware('auth')->name('expiry.nearing');

// âœ… Expired Drugs
Route::get('/expiry/expired', function () {
    if (!Auth::user()->hasRole(['Super Admin', 'Admin', 'vet_dispenser'])) {
        abort(403);
    }
    return app(ExpiryController::class)->expired();
})->middleware('auth')->name('expiry.expired');

// âœ… Expiry Notifications (computed, optional)
Route::get('/expiry/notifications', function (Request $request) {
    if (!Auth::user()->hasRole(['Super Admin', 'Admin', 'vet_dispenser'])) {
        abort(403);
    }
    return app(ExpiryController::class)->notifications($request);
})->middleware('auth')->name('expiry.notifications');

// âœ… Optional: update notification threshold (Admin only)
Route::patch('/expiry/notifications/threshold', function (Request $request) {
    if (!Auth::user()->hasRole(['Super Admin', 'Admin'])) {
        abort(403);
    }
    return app(ExpiryController::class)->updateNotificationThreshold($request);
})->middleware('auth')->name('expiry.notifications.threshold.update');

// âœ… View Expiry Threshold (Admin only)
Route::get('/expiry/threshold', function () {
    if (!Auth::user()->hasRole(['Super Admin', 'Admin'])) {
        abort(403);
    }
    return app(ExpiryController::class)->threshold();
})->middleware('auth')->name('expiry.threshold');

// âœ… Update Expiry Threshold (Admin only)
Route::patch('/expiry/threshold', function (Request $request) {
    if (!Auth::user()->hasRole(['Super Admin', 'Admin'])) {
        abort(403);
    }
    return app(ExpiryController::class)->updateThreshold($request);
})->middleware('auth')->name('expiry.threshold.update');

// ✅ Sales Index
Route::get('/sales', function (Request $request) {
    if (!Auth::user()->hasRole(['Super Admin', 'Admin', 'vet_dispenser'])) abort(403);
    return app(SalesController::class)->index($request);
})->middleware('auth')->name('sales.index');

// ✅ New Sale (form)
Route::get('/sales/create', function (Request $request) {
    if (!Auth::user()->hasRole(['Super Admin', 'Admin', 'vet_dispenser'])) abort(403);
    return app(SalesController::class)->create($request);
})->middleware('auth')->name('sales.create');

// ✅ Store Sale
Route::post('/sales', function (Request $request) {
    if (!Auth::user()->hasRole(['Super Admin', 'Admin', 'vet_dispenser'])) abort(403);
    return app(SalesController::class)->store($request);
})->middleware('auth')->name('sales.store');

// ✅ Sales History (must come BEFORE /sales/{sale})
Route::get('/sales/history', function (Request $request) {
    if (!Auth::user()->hasRole(['Super Admin', 'Admin', 'vet_dispenser'])) abort(403);
    return app(SalesController::class)->history($request);
})->middleware('auth')->name('sales.history');

// ✅ Credits Index
Route::get('/sales/credits', function (Request $request) {
    if (!Auth::user()->hasRole(['Super Admin', 'Admin', 'vet_dispenser'])) abort(403);
    return app(CreditController::class)->index($request);
})->middleware('auth')->name('credits.index');

// Repay Credit (show repayment form or process directly)
Route::get('/sales/credits/{credit}/repay', function (int $creditId) {
    if (!Auth::user()->hasRole(['Super Admin','Admin'])) abort(403);
    return app(CreditController::class)->repay(request(), $creditId);
})->whereNumber('credit')->middleware('auth')->name('credits.repay');

// Delete Credit
Route::get('/sales/credits/{credit}/delete', function (int $creditId) {
    if (!Auth::user()->hasRole(['Super Admin'])) abort(403);
    return app(CreditController::class)->destroy($creditId);
})->whereNumber('credit')->middleware('auth')->name('credits.destroy');

// ✅ Receipts Index
Route::get('/sales/receipts', function () {
    if (!Auth::user()->hasRole(['Super Admin', 'Admin', 'vet_dispenser'])) abort(403);
    return app(SalesController::class)->receipts();
})->middleware('auth')->name('sales.receipts');

// ✅ Today’s Sales
Route::get('/sales/today', function () {
    if (!Auth::user()->hasRole(['Super Admin', 'Admin', 'vet_dispenser'])) abort(403);
    return app(SalesController::class)->today();
})->middleware('auth')->name('sales.today');

// ✅ Receipts block
Route::get('/receipts/create', function () {
    if (!Auth::check() || !Auth::user()->hasRole(['Super Admin', 'Admin', 'vet_dispenser'])) abort(403);
    return app(ReceiptController::class)->create();
})->middleware('auth')->name('receipts.create');

Route::post('/receipts', function (Request $request) {
    if (!Auth::check() || !Auth::user()->hasRole(['Super Admin', 'Admin', 'vet_dispenser'])) abort(403);
    return app(ReceiptController::class)->store($request);
})->middleware('auth')->name('receipts.store');

Route::get('/receipts/{receipt}', function ($receiptId) {
    if (!Auth::check() || !Auth::user()->hasRole(['Super Admin', 'Admin', 'vet_dispenser'])) abort(403);
    $receipt = Receipt::findOrFail($receiptId);
    return app(ReceiptController::class)->show($receipt);
})->middleware('auth')->name('receipts.show');

Route::get('/receipts', function () {
    if (!Auth::check() || !Auth::user()->hasRole(['Super Admin', 'Admin', 'vet_dispenser'])) abort(403);
    return app(ReceiptController::class)->index();
})->middleware('auth')->name('receipts.index');

Route::get('/receipts/{receipt}/print', function ($receiptId) {
    if (!Auth::check() || !Auth::user()->hasRole(['Super Admin', 'Admin', 'vet_dispenser'])) abort(403);
    $receipt = Receipt::with('sales.drug')->findOrFail($receiptId);
    return view('receipts.print', compact('receipt'));
})->middleware('auth')->name('receipts.print');

// ✅ Sales edit/update/delete
Route::get('/sales/{sale}/edit', function ($sale) {
    if (!Auth::user()->hasRole(['Super Admin', 'Admin', 'vet_dispenser'])) abort(403);
    return app(SalesController::class)->edit($sale);
})->middleware('auth')->name('sales.edit');

Route::patch('/sales/{sale}', function (Request $request, $sale) {
    if (!Auth::user()->hasRole(['Super Admin', 'Admin', 'vet_dispenser'])) abort(403);
    return app(SalesController::class)->update($request, $sale);
})->middleware('auth')->name('sales.update');

Route::delete('/sales/{sale}', function ($sale) {
    if (!Auth::user()->hasRole(['Super Admin', 'Admin', 'vet_dispenser'])) abort(403);
    return app(SalesController::class)->destroy($sale);
})->middleware('auth')->name('sales.destroy');

// ✅ Check Batch No.
Route::get('/sales/check-batch/{batchNo}', function ($batchNo) {
    if (!Auth::user()->hasRole(['Super Admin', 'Admin', 'vet_dispenser'])) abort(403);
    return app(SalesController::class)->checkBatch($batchNo);
})->middleware('auth')->name('sales.checkBatch');

// ✅ Show Sale (dynamic route LAST)
Route::get('/sales/{sale}', function (Sale $sale) {
    if (!Auth::user()->hasRole(['Super Admin', 'Admin', 'vet_dispenser'])) abort(403);
    return app(SalesController::class)->show($sale);
})->middleware('auth')->name('sales.show');

// ✅ Fallback
Route::fallback(function () {
    abort(404, 'Not Found');
});

// ✅ Add Expense
Route::get('/expenditures/create', function (Request $request) {
    if (!Auth::user()->hasRole(['Super Admin', 'Admin', 'vet_dispenser'])) abort(403);
    return app(ExpenditureController::class)->create();
})->middleware('auth')->name('expenditures.create');

Route::post('/expenditures/store', function (Request $request) {
    if (!Auth::user()->hasRole(['Super Admin', 'Admin', 'vet_dispenser'])) abort(403);
    return app(ExpenditureController::class)->store($request);
})->middleware('auth')->name('expenditures.store');

// ✅ Expense History
Route::get('/expenditures/history', function (Request $request) {
    if (!Auth::user()->hasRole(['Super Admin', 'Admin', 'vet_dispenser'])) {
        abort(403);
    }
    return app(ExpenditureController::class)->history($request);
})->middleware('auth')->name('expenditures.history');

// ✅ Categories Index (with Add Category button in view)
Route::get('/expense-categories', function (Request $request) {
    if (!Auth::user()->hasRole(['Super Admin', 'Admin', 'vet_dispenser'])) abort(403);
    return app(ExpenseCategoryController::class)->index($request);
})->middleware('auth')->name('expense-categories.index');

// ✅ Show Create Category Form
Route::get('/expense-categories/create', function (Request $request) {
    if (!Auth::user()->hasRole(['Super Admin', 'Admin', 'vet_dispenser'])) abort(403);
    return app(ExpenseCategoryController::class)->create($request);
})->middleware('auth')->name('expense-categories.create');

// ✅ Store New Category
Route::post('/expense-categories', function (Request $request) {
    if (!Auth::user()->hasRole(['Super Admin', 'Admin', 'vet_dispenser'])) abort(403);
    return app(ExpenseCategoryController::class)->store($request);
})->middleware('auth')->name('expense-categories.store');

// =========================
// Human Resource Module
// =========================

// ✅ Add Employee
Route::get('/employees/create', function (Request $request) {
    if (!Auth::user()->hasRole(['Super Admin', 'Admin'])) abort(403);
    return app(EmployeeController::class)->create();
})->middleware('auth')->name('employees.create');

Route::post('/employees/store', function (Request $request) {
    if (!Auth::user()->hasRole(['Super Admin', 'Admin'])) abort(403);
    return app(EmployeeController::class)->store($request);
})->middleware('auth')->name('employees.store');

// ✅ Employees List
Route::get('/employees', function (Request $request) {
    if (!Auth::user()->hasRole(['Super Admin', 'Admin'])) abort(403);
    return app(EmployeeController::class)->index($request);
})->middleware('auth')->name('employees.index');

Route::patch('/employees/{id}/status', function (Request $request, $id) {
    if (!Auth::user()->hasRole(['Super Admin', 'Admin'])) abort(403);
    return app(EmployeeController::class)->updateStatus($request, $id);
})->middleware('auth')->name('employees.updateStatus');

// ✅ Set Salary Structure
Route::get('/salary-structures/create', function (Request $request) {
    if (!Auth::user()->hasRole(['Super Admin', 'Admin'])) abort(403);
    return app(SalaryStructureController::class)->create();
})->middleware('auth')->name('salary-structures.create');

Route::post('/salary-structures/store', function (Request $request) {
    if (!Auth::user()->hasRole(['Super Admin', 'Admin'])) abort(403);
    return app(SalaryStructureController::class)->store($request);
})->middleware('auth')->name('salary-structures.store');

// ✅ View Salary Structures
Route::get('/salary-structures', function (Request $request) {
    if (!Auth::user()->hasRole(['Super Admin', 'Admin'])) abort(403);
    return app(SalaryStructureController::class)->index($request);
})->middleware('auth')->name('salary-structures.index');

// ✅ Add Payroll
Route::get('/payrolls/create', function (Request $request) {
    if (!Auth::user()->hasRole(['Super Admin', 'Admin'])) abort(403);
    return app(PayrollController::class)->create();
})->middleware('auth')->name('payrolls.create');

Route::post('/payrolls/store', function (Request $request) {
    if (!Auth::user()->hasRole(['Super Admin', 'Admin'])) abort(403);
    return app(PayrollController::class)->store($request);
})->middleware('auth')->name('payrolls.store');

// ✅ Payroll History
Route::get('/payrolls/history', function (Request $request) {
    if (!Auth::user()->hasRole(['Super Admin', 'Admin'])) abort(403);
    return app(PayrollController::class)->history($request);
})->middleware('auth')->name('payrolls.history');

// âœ… Reports (dynamic closures with role check)
Route::get('/reports/sales', function () {
    if (!Auth::user()->hasRole(['Super Admin', 'Admin'])) {
        abort(403);
    }
    return app(ReportController::class)->sales();
})->middleware('auth')->name('reports.sales');

Route::get('/reports/sales/pdf', function () {
    if (!Auth::user()->hasRole(['Super Admin', 'Admin'])) {
        abort(403);
    }
    return app(ReportController::class)->salesPdf();
})->middleware('auth')->name('reports.sales.pdf');

// Credits Reports
Route::get('/reports/credits', function () {
    if (!Auth::user()->hasRole(['Super Admin', 'Admin'])) {
        abort(403);
    }
    return app(ReportController::class)->credits();
})->middleware('auth')->name('reports.credits');

Route::get('/reports/credits/pdf', function () {
    if (!Auth::user()->hasRole(['Super Admin', 'Admin'])) {
        abort(403);
    }
    return app(ReportController::class)->creditsPdf();
})->middleware('auth')->name('reports.credits.pdf');
 
// Expenditure Reports
Route::get('/reports/expenditures', function () {
    if (!Auth::user()->hasRole(['Super Admin', 'Admin'])) {
        abort(403);
    }
    return app(ReportController::class)->expenditures();
})->middleware('auth')->name('reports.expenditures');

Route::get('/reports/expenditures/pdf', function () {
    if (!Auth::user()->hasRole(['Super Admin', 'Admin'])) {
        abort(403);
    }
    return app(ReportController::class)->expendituresPdf();
})->middleware('auth')->name('reports.expenditures.pdf');

// Payroll Reports
Route::get('/reports/payroll', function () {
    if (!Auth::user()->hasRole(['Super Admin', 'Admin'])) {
        abort(403);
    }
    return app(ReportController::class)->payroll();
})->middleware('auth')->name('reports.payroll');

Route::get('/reports/payroll/pdf', function () {
    if (!Auth::user()->hasRole(['Super Admin', 'Admin'])) {
        abort(403);
    }
    return app(ReportController::class)->payrollPdf();
})->middleware('auth')->name('reports.payroll.pdf');

// Profits Reports
Route::get('/reports/profit', function () {
    if (!Auth::user()->hasRole(['Super Admin', 'Admin'])) {
        abort(403);
    }
    return app(ReportController::class)->profit();
})->middleware('auth')->name('reports.profit');

Route::get('/reports/profit/pdf', function () {
    if (!Auth::user()->hasRole(['Super Admin', 'Admin'])) {
        abort(403);
    }
    return app(ReportController::class)->profitPdf();
})->middleware('auth')->name('reports.profit.pdf');

// Stock Lots Reports (HTML view)
Route::get('/reports/stock-lots', function () {
    if (!Auth::user()->hasRole(['Super Admin', 'Admin'])) {
        abort(403);
    }
    return app(ReportController::class)->stockLots();
})->middleware('auth')->name('reports.stock.lots');

// Stock Lots Reports (PDF download)
Route::get('/reports/stock-lots/pdf', function () {
    if (!Auth::user()->hasRole(['Super Admin', 'Admin'])) {
        abort(403);
    }
    return app(ReportController::class)->stockLotsPdf();
})->middleware('auth')->name('reports.stock.lots.pdf');

// Expiry Reports (HTML view)
Route::get('/reports/expiry', function () {
    if (!Auth::user()->hasRole(['Super Admin', 'Admin'])) {
        abort(403);
    }
    return app(ReportController::class)->expiryReports();
})->middleware('auth')->name('reports.expiry');

// Expiry Reports (PDF download)
Route::get('/reports/expiry/pdf', function () {
    if (!Auth::user()->hasRole(['Super Admin', 'Admin'])) {
        abort(403);
    }
    return app(ReportController::class)->expiryReportsPdf();
})->middleware('auth')->name('reports.expiry.pdf');

// Loss/Damage Reports (HTML view)
Route::get('/reports/loss', function () {
    if (!Auth::user()->hasRole(['Super Admin', 'Admin'])) {
        abort(403);
    }
    return app(ReportController::class)->loss();
})->middleware('auth')->name('reports.loss');

// Loss/Damage Reports (PDF download)
Route::get('/reports/loss/pdf', function () {
    if (!Auth::user()->hasRole(['Super Admin', 'Admin'])) {
        abort(403);
    }
    return app(ReportController::class)->lossPdf();
})->middleware('auth')->name('reports.loss.pdf');

// âœ… Users Management (Super Admin + Admin)
Route::middleware('auth')->group(function () {

    // List users
    Route::get('/users', function (Request $request) {
        if (!Auth::user()->hasRole(['Super Admin', 'Admin'])) {
            abort(403);
        }
        return app(UserController::class)->index($request);
    })->name('users.index');

    // Create user
    Route::get('/users/create', function (Request $request) {
        if (!Auth::user()->hasRole(['Super Admin', 'Admin'])) {
            abort(403);
        }
        return app(UserController::class)->create($request);
    })->name('users.create');

    // Store user
    Route::post('/users', function (Request $request) {
        if (!Auth::user()->hasRole(['Super Admin', 'Admin'])) {
            abort(403);
        }
        return app(UserController::class)->store($request);
    })->name('users.store');

    // Show user
    Route::get('/users/{user}', function (Request $request, User $user) {
        if (!Auth::user()->hasRole(['Super Admin', 'Admin'])) {
            abort(403);
        }
        return app(UserController::class)->show($user);
    })->whereNumber('user')->name('users.show');

    // Edit user
    Route::get('/users/{user}/edit', function (Request $request, User $user) {
        if (!Auth::user()->hasRole(['Super Admin', 'Admin'])) {
            abort(403);
        }
        return app(UserController::class)->edit($user);
    })->whereNumber('user')->name('users.edit');

    // Update user
    Route::patch('/users/{user}', function (Request $request, User $user) {
        if (!Auth::user()->hasRole(['Super Admin', 'Admin'])) {
            abort(403);
        }
        return app(UserController::class)->update($request, $user);
    })->whereNumber('user')->name('users.update');

    // Soft delete user
    Route::delete('/users/{user}', function (Request $request, User $user) {
        if (!Auth::user()->hasRole(['Super Admin', 'Admin'])) {
            abort(403);
        }
        return app(UserController::class)->destroy($user);
    })->whereNumber('user')->name('users.destroy');

    // View trash (soft-deleted users)
    Route::get('/users/trash', function (Request $request) {
        if (!Auth::user()->hasRole(['Super Admin', 'Admin'])) {
            abort(403);
        }
        return app(UserController::class)->trash($request);
    })->name('users.trash');

    // Restore soft-deleted user
    Route::post('/users/{id}/restore', function (Request $request, $id) {
        if (!Auth::user()->hasRole(['Super Admin', 'Admin'])) {
            abort(403);
        }
        return app(UserController::class)->restore($id);
    })->whereNumber('id')->name('users.restore');

    // Force delete user permanently
    Route::delete('/users/{id}/force-delete', function (Request $request, $id) {
        if (!Auth::user()->hasRole(['Super Admin', 'Admin'])) {
            abort(403);
        }
        return app(UserController::class)->forceDelete($id);
    })->whereNumber('id')->name('users.force-delete');

    // âœ… Reset password: show form
    Route::get('/users/{user}/reset-password', function (Request $request, User $user) {
        if (!Auth::user()->hasRole(['Super Admin', 'Admin'])) {
            abort(403);
        }
        return app(UserController::class)->showResetForm($user);
    })->whereNumber('user')->name('users.reset-password');

    // âœ… Reset password: update password
    Route::patch('/users/{user}/reset-password', function (Request $request, User $user) {
        if (!Auth::user()->hasRole(['Super Admin', 'Admin'])) {
            abort(403);
        }
        return app(UserController::class)->updatePassword($request, $user);
    })->whereNumber('user')->name('users.update-password');

    // Optional: User activity logs
    Route::get('/users/activity', function (Request $request) {
        if (!Auth::user()->hasRole(['Super Admin', 'Admin'])) {
            abort(403);
        }
        return app(UserController::class)->activity($request);
    })->name('users.activity');
});

// Settings (Super Admin + Admin)
// Shop Settings
Route::get('/settings/shop', function () {
    if (!Auth::user()->hasRole(['Super Admin', 'Admin'])) {
        abort(403);
    }
    return app(SettingController::class)->shop();
})->middleware('auth')->name('settings.shop');

Route::patch('/settings/shop', function (Request $request) {
    if (!Auth::user()->hasRole(['Super Admin', 'Admin'])) {
        abort(403);
    }
    return app(SettingController::class)->updateShop($request);
})->middleware('auth')->name('settings.shop.update');

// Tax Settings
Route::get('/settings/tax', function () {
    if (!Auth::user()->hasRole(['Super Admin', 'Admin'])) {
        abort(403);
    }
    return app(SettingController::class)->tax();
})->middleware('auth')->name('settings.tax');

Route::patch('/settings/tax', function (Request $request) {
    if (!Auth::user()->hasRole(['Super Admin', 'Admin'])) {
        abort(403);
    }
    return app(SettingController::class)->updateTax($request);
})->middleware('auth')->name('settings.tax.update');

// Currency Settings
Route::get('/settings/currency', function () {
    if (!Auth::user()->hasRole(['Super Admin', 'Admin'])) {
        abort(403);
    }
    return app(SettingController::class)->currency();
})->middleware('auth')->name('settings.currency');

Route::patch('/settings/currency', function (Request $request) {
    if (!Auth::user()->hasRole(['Super Admin', 'Admin'])) {
        abort(403);
    }
    return app(SettingController::class)->updateCurrency($request);
})->middleware('auth')->name('settings.currency.update');

// Receipt Settings
Route::get('/settings/receipt', function () {
    if (!Auth::user()->hasRole(['Super Admin', 'Admin'])) {
        abort(403);
    }
    return app(SettingController::class)->receipt();
})->middleware('auth')->name('settings.receipt');

Route::patch('/settings/receipt', function (Request $request) {
    if (!Auth::user()->hasRole(['Super Admin', 'Admin'])) {
        abort(403);
    }
    return app(SettingController::class)->updateReceipt($request);
})->middleware('auth')->name('settings.receipt.update');

// Backup & Restore
Route::middleware(['auth'])->group(function () {

    /**
     * ============================
     * DOWNLOAD BACKUP ROUTES
     * ============================
     */

    // Download Backup Page (GET → shows Blade view)
    Route::get('/backup/download', function () {
        if (!auth()->user()->hasAnyRole(['Super Admin','Admin'])) {
            abort(403, 'Unauthorized action.');
        }
        return app(BackupController::class)->downloadPage();
    })->name('backup.download.page');

    // Download Backup Action (GET → streams SQL file)
    Route::get('/backup/download/file', function () {
        if (!auth()->user()->hasAnyRole(['Super Admin','Admin'])) {
            abort(403, 'Unauthorized action.');
        }
        return app(BackupController::class)->download();
    })->name('backup.download');



    /**
     * ============================
     * RESTORE BACKUP ROUTES
     * ============================
     */

    // Restore Backup Page (GET → shows restore.blade.php)
    Route::get('/backup/restore', function () {
        if (!auth()->user()->hasAnyRole(['Super Admin','Admin'])) {
            abort(403, 'Unauthorized action.');
        }
        return view('backup.restore');
    })->name('backup.restore.page');

    // Restore Backup Action (POST → runs restore logic)
    Route::post('/backup/restore', function (Request $request) {
        if (!auth()->user()->hasAnyRole(['Super Admin','Admin'])) {
            abort(403, 'Unauthorized action.');
        }
        return app(BackupController::class)->restore($request);
    })->name('backup.restore');
});

Route::get('/weather', [DashboardController::class, 'getWeather'])
    ->middleware('auth')
    ->name('dashboard.weather');

Route::get('/internet', [DashboardController::class, 'getInternetStatus'])
    ->middleware('auth')
    ->name('dashboard.internet');
    
require __DIR__.'/auth.php';