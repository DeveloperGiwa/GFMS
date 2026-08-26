<?php

use App\Models\Production;
use App\Models\Sale;
use App\Models\Expense;
use App\Models\Stock;
use App\Http\Controllers\ProductionController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\DashboardController;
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
use App\Http\Controllers\ExpenseAllocationController;


/*
|--------------------------------------------------------------------------
| EXPENSE ALLOCATIONS
|--------------------------------------------------------------------------
*/

Route::get(
    '/expense-allocations',
    [ExpenseAllocationController::class, 'index']
)->name('expense-allocations.index');

Route::get(
    '/expense-allocations/create',
    [ExpenseAllocationController::class, 'create']
)->name('expense-allocations.create');

Route::post(
    '/expense-allocations/preview',
    [ExpenseAllocationController::class, 'preview']
)->name('expense-allocations.preview');

Route::post(
    '/expense-allocations',
    [ExpenseAllocationController::class, 'store']
)->name('expense-allocations.store');

Route::get(
    '/expense-allocations/{expenseAllocation}',
    [ExpenseAllocationController::class, 'show']
)->name('expense-allocations.show');

Route::delete(
    '/expense-allocations/{expenseAllocation}',
    [ExpenseAllocationController::class, 'destroy']
)->name('expense-allocations.destroy');



Route::get('/reports/expenses/export/csv',
    [ExpenseReportController::class,'exportCsv'])
    ->name('reports.expenses.export.csv');

Route::get('/reports/inventory/export/csv',
    [InventoryReportController::class,'exportCsv'])
    ->name('reports.inventory.export.csv');

Route::get('/reports/profit/export/csv',
    [ProfitReportController::class,'exportCsv'])
    ->name('reports.profit.export.csv');

Route::get('/reports/executive/export/csv',
    [ExecutiveReportController::class,'exportCsv'])
    ->name('reports.executive.export.csv');

Route::get('/reports/sales/export/csv',
    [SalesReportController::class, 'exportCsv'])
    ->name('reports.sales.export.csv');

Route::get('/reports/production/export/csv', [ProductionReportController::class, 'exportCsv'])
    ->name('reports.production.export.csv');

Route::prefix('reports')->name('reports.')->group(function () {

    Route::get('/print', [ReportExportController::class, 'print'])
        ->name('print');

    Route::get('/excel', [ReportExportController::class, 'excel'])
        ->name('excel');

    Route::get('/pdf', [ReportExportController::class, 'pdf'])
        ->name('pdf');

});
Route::prefix('reports')->group(function () {

    Route::get('/production', [ProductionReportController::class,'index'])->name('reports.production');

    Route::get('/sales', [SalesReportController::class,'index'])->name('reports.sales');

    Route::get('/expenses', [ExpenseReportController::class,'index'])->name('reports.expenses');

    Route::get('/profit', [ProfitReportController::class,'index'])->name('reports.profit');

    Route::get('/inventory', [InventoryReportController::class,'index'])->name('reports.inventory');

    Route::get('/executive', [ExecutiveReportController::class,'index'])->name('reports.executive');

});
/*
|--------------------------------------------------------------------------
| DATA MANAGER - EXPENSES
|--------------------------------------------------------------------------
*/

Route::get(
    '/data-manager/expenses',
    [DataManagerController::class,'expenses']
)->name('data-manager.expenses');

Route::get(
    '/data-manager/expenses/{expense}/edit',
    [DataManagerController::class,'editExpense']
)->name('data-manager.expenses.edit');

Route::put(
    '/data-manager/expenses/{expense}',
    [DataManagerController::class,'updateExpense']
)->name('data-manager.expenses.update');

Route::delete(
    '/data-manager/expenses/{expense}',
    [DataManagerController::class,'destroyExpense']
)->name('data-manager.expenses.destroy');
Route::get(
    '/data-manager/sales/{sale}/edit',
    [DataManagerController::class,'editSale']
)->name('data-manager.sales.edit');

Route::put(
    '/data-manager/sales/{sale}',
    [DataManagerController::class,'updateSale']
)->name('data-manager.sales.update');

Route::delete(
    '/data-manager/sales/{sale}',
    [DataManagerController::class,'destroySale']
)->name('data-manager.sales.destroy');
Route::get(
    '/data-manager/sales',
    [DataManagerController::class, 'sales']
)->name('data-manager.sales');
Route::delete(
    '/data-manager/production/{production}',
    [DataManagerController::class, 'destroyProduction']
)->name('data-manager.production.destroy');
Route::get(
    '/data-manager/production/{production}/edit',
    [DataManagerController::class, 'editProduction']
)->name('data-manager.production.edit');

Route::put(
    '/data-manager/production/{production}',
    [DataManagerController::class, 'updateProduction']
)->name('data-manager.production.update');
Route::get(
    '/data-manager/production',
    [DataManagerController::class,'production']
)->name('data-manager.production');
Route::get('/data-manager', [DataManagerController::class, 'index'])
    ->name('data-manager.index');
Route::get(
    '/inventory/history',
    [InventoryHistoryController::class, 'index']
)->name('inventory.history');
Route::get('/inventory', [InventoryController::class, 'index'])
    ->name('inventory.index');
Route::resource('expense-categories', ExpenseCategoryController::class);
Route::patch(
    '/expense-categories/{expenseCategory}/toggle',
    [ExpenseCategoryController::class, 'toggle']
)->name('expense-categories.toggle');
Route::patch('/products/{product}/toggle', [ProductController::class, 'toggle'])
    ->name('products.toggle');
Route::resource('products', ProductController::class);
Route::get('/production', [ProductionController::class, 'index']);
Route::post('/production', [ProductionController::class, 'store']);
Route::get('/sales', [SaleController::class, 'index']);
Route::post('/sales', [SaleController::class, 'store']);
Route::get('/expenses', [ExpenseController::class, 'index']);
Route::post('/expenses', [ExpenseController::class, 'store']);

Route::get('/', [DashboardController::class, 'index']);
