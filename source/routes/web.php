<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;

use App\Http\Controllers\ProductionController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ExpenseCategoryController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\InventoryHistoryController;
use App\Http\Controllers\DataManagerController;

use App\Http\Controllers\Reports\ProductionReportController;
use App\Http\Controllers\Reports\SalesReportController;
use App\Http\Controllers\Reports\ExpenseReportController;
use App\Http\Controllers\Reports\ProfitReportController;
use App\Http\Controllers\Reports\InventoryReportController;
use App\Http\Controllers\Reports\ExecutiveReportController;
use App\Http\Controllers\Reports\ReportExportController;

/*
|--------------------------------------------------------------------------
| HOME
|--------------------------------------------------------------------------
*/

Route::redirect('/', '/dashboard');

/*
|--------------------------------------------------------------------------
| AUTHENTICATED AREA
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Dashboard
    |--------------------------------------------------------------------------
    */

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | Production
    |--------------------------------------------------------------------------
    */

    Route::get('/production', [ProductionController::class, 'index']);
    Route::post('/production', [ProductionController::class, 'store']);

    /*
    |--------------------------------------------------------------------------
    | Sales
    |--------------------------------------------------------------------------
    */

    Route::get('/sales', [SaleController::class, 'index']);
    Route::post('/sales', [SaleController::class, 'store']);

    /*
    |--------------------------------------------------------------------------
    | Expenses
    |--------------------------------------------------------------------------
    */

    Route::get('/expenses', [ExpenseController::class, 'index']);
    Route::post('/expenses', [ExpenseController::class, 'store']);

    /*
    |--------------------------------------------------------------------------
    | Products
    |--------------------------------------------------------------------------
    */

    Route::resource('products', ProductController::class);

    Route::patch('/products/{product}/toggle',
        [ProductController::class, 'toggle'])
        ->name('products.toggle');

    /*
    |--------------------------------------------------------------------------
    | Expense Categories
    |--------------------------------------------------------------------------
    */

    Route::resource('expense-categories', ExpenseCategoryController::class);

    Route::patch(
        '/expense-categories/{expenseCategory}/toggle',
        [ExpenseCategoryController::class, 'toggle']
    )->name('expense-categories.toggle');

    /*
    |--------------------------------------------------------------------------
    | Inventory
    |--------------------------------------------------------------------------
    */

    Route::get('/inventory',
        [InventoryController::class, 'index'])
        ->name('inventory.index');

    Route::get('/inventory/history',
        [InventoryHistoryController::class, 'index'])
        ->name('inventory.history');

    /*
    |--------------------------------------------------------------------------
    | Data Manager
    |--------------------------------------------------------------------------
    */

    Route::get('/data-manager',
        [DataManagerController::class, 'index'])
        ->name('data-manager.index');

    Route::get('/data-manager/production',
        [DataManagerController::class, 'production'])
        ->name('data-manager.production');

    Route::get('/data-manager/production/{production}/edit',
        [DataManagerController::class, 'editProduction'])
        ->name('data-manager.production.edit');

    Route::put('/data-manager/production/{production}',
        [DataManagerController::class, 'updateProduction'])
        ->name('data-manager.production.update');

    Route::delete('/data-manager/production/{production}',
        [DataManagerController::class, 'destroyProduction'])
        ->name('data-manager.production.destroy');

    Route::get('/data-manager/sales',
        [DataManagerController::class, 'sales'])
        ->name('data-manager.sales');

    Route::get('/data-manager/sales/{sale}/edit',
        [DataManagerController::class, 'editSale'])
        ->name('data-manager.sales.edit');

    Route::put('/data-manager/sales/{sale}',
        [DataManagerController::class, 'updateSale'])
        ->name('data-manager.sales.update');

    Route::delete('/data-manager/sales/{sale}',
        [DataManagerController::class, 'destroySale'])
        ->name('data-manager.sales.destroy');

    Route::get('/data-manager/expenses',
        [DataManagerController::class, 'expenses'])
        ->name('data-manager.expenses');

    Route::get('/data-manager/expenses/{expense}/edit',
        [DataManagerController::class, 'editExpense'])
        ->name('data-manager.expenses.edit');

    Route::put('/data-manager/expenses/{expense}',
        [DataManagerController::class, 'updateExpense'])
        ->name('data-manager.expenses.update');

    Route::delete('/data-manager/expenses/{expense}',
        [DataManagerController::class, 'destroyExpense'])
        ->name('data-manager.expenses.destroy');

    /*
    |--------------------------------------------------------------------------
    | Reports
    |--------------------------------------------------------------------------
    */

    Route::prefix('reports')->group(function () {

        Route::get('/production', [ProductionReportController::class,'index'])->name('reports.production');
        Route::get('/sales', [SalesReportController::class,'index'])->name('reports.sales');
        Route::get('/expenses', [ExpenseReportController::class,'index'])->name('reports.expenses');
        Route::get('/profit', [ProfitReportController::class,'index'])->name('reports.profit');
        Route::get('/inventory', [InventoryReportController::class,'index'])->name('reports.inventory');
        Route::get('/executive', [ExecutiveReportController::class,'index'])->name('reports.executive');

        Route::get('/production/export/csv',[ProductionReportController::class,'exportCsv'])->name('reports.production.export.csv');
        Route::get('/sales/export/csv',[SalesReportController::class,'exportCsv'])->name('reports.sales.export.csv');
        Route::get('/expenses/export/csv',[ExpenseReportController::class,'exportCsv'])->name('reports.expenses.export.csv');
        Route::get('/profit/export/csv',[ProfitReportController::class,'exportCsv'])->name('reports.profit.export.csv');
        Route::get('/inventory/export/csv',[InventoryReportController::class,'exportCsv'])->name('reports.inventory.export.csv');
        Route::get('/executive/export/csv',[ExecutiveReportController::class,'exportCsv'])->name('reports.executive.export.csv');

        Route::get('/print',[ReportExportController::class,'print'])->name('reports.print');
        Route::get('/excel',[ReportExportController::class,'excel'])->name('reports.excel');
        Route::get('/pdf',[ReportExportController::class,'pdf'])->name('reports.pdf');

    });

    /*
    |--------------------------------------------------------------------------
    | Profile
    |--------------------------------------------------------------------------
    */

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

});

/*
|--------------------------------------------------------------------------
| Authentication
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';
