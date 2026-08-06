<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Production;
use App\Models\Product;
use App\Models\Inventory;
use App\Models\StockMovement;
use App\Models\Sale;
use App\Models\Expense;
use App\Models\ExpenseCategory;


class DataManagerController extends Controller
{
    public function index()
    {
        return view('data-manager.index');
    }

    public function production()
    {
        $records = Production::with('product')
            ->latest('production_date')
            ->paginate(20);

        return view('data-manager.production', compact('records'));
    }

    public function editProduction(Production $production)
{
    $products = Product::where('is_active', 1)
        ->orderBy('name')
        ->get();

    return view(
        'data-manager.production-edit',
        compact('production', 'products')
    );
}

public function updateProduction(Request $request, Production $production)
{
    $request->validate([
        'production_date' => 'required|date',
        'product_id' => 'required|exists:products,id',
        'quantity' => 'required|integer|min:1',
        'notes' => 'nullable|string',
    ]);

    /*
    |--------------------------------------------------------------------------
    | Adjust Inventory
    |--------------------------------------------------------------------------
    */

    $inventory = Inventory::where(
        'product_id',
        $production->product_id
    )->first();

    if ($inventory) {

        $difference = $request->quantity - $production->quantity;

        $inventory->current_stock += $difference;

        $inventory->save();
    }

    /*
|--------------------------------------------------------------------------
| Update Stock Movement
|--------------------------------------------------------------------------
*/

$movement = StockMovement::where(
    'production_id',
    $production->id
)->first();

if ($movement) {

    $movement->product_id = $request->product_id;

    $movement->in_qty = $request->quantity;

    $movement->reference = 'PROD-' . $production->id;

    $movement->save();

}

    /*
    |--------------------------------------------------------------------------
    | Update Production
    |--------------------------------------------------------------------------
    */

    $production->update([

        'production_date' => $request->production_date,

        'product_id' => $request->product_id,

        'quantity' => $request->quantity,

        'bags_produced' => $request->quantity,

        'notes' => $request->notes,

    ]);

    return redirect()
        ->route('data-manager.production')
        ->with('success', 'Production updated successfully.');
}

public function destroyProduction(Production $production)
{
    /*
    |--------------------------------------------------------------------------
    | Reverse Inventory
    |--------------------------------------------------------------------------
    */

    $inventory = Inventory::where(
        'product_id',
        $production->product_id
    )->first();

    if ($inventory) {

        $inventory->current_stock -= $production->quantity;

        if ($inventory->current_stock < 0) {
            $inventory->current_stock = 0;
        }

        $inventory->save();
    }

    /*
    |--------------------------------------------------------------------------
    | Delete Stock Movement
    |--------------------------------------------------------------------------
    */

    StockMovement::where(
        'production_id',
        $production->id
    )->delete();

    /*
    |--------------------------------------------------------------------------
    | Delete Production
    |--------------------------------------------------------------------------
    */

    $production->delete();

    return redirect()
        ->route('data-manager.production')
        ->with('success', 'Production record deleted successfully.');
}

public function sales()
{
    $records = Sale::with('product')
        ->latest('sales_date')
        ->paginate(20);

    return view('data-manager.sales', compact('records'));
}

/*
|--------------------------------------------------------------------------
| Edit Sale
|--------------------------------------------------------------------------
*/

public function editSale(Sale $sale)
{
    $products = Product::where('is_active',1)
        ->orderBy('name')
        ->get();

    return view(
        'data-manager.sales-edit',
        compact('sale','products')
    );
}

/*
|--------------------------------------------------------------------------
| Update Sale
|--------------------------------------------------------------------------
*/

public function updateSale(Request $request, Sale $sale)
{
    $request->validate([

        'sales_date'=>'required|date',

        'product_id'=>'required|exists:products,id',

        'customer_name'=>'nullable|string',

        'bags_sold'=>'required|integer|min:1',

        'price_per_bag'=>'required|numeric|min:0',

    ]);

    /*
    |--------------------------------------------------------------------------
    | Restore old stock
    |--------------------------------------------------------------------------
    */

    $inventory = Inventory::where(
        'product_id',
        $sale->product_id
    )->first();

    if($inventory){

        $inventory->current_stock += $sale->bags_sold;

        $inventory->current_stock -= $request->bags_sold;

        $inventory->save();

    }

    /*
    |--------------------------------------------------------------------------
    | Update Sale
    |--------------------------------------------------------------------------
    */

    $sale->update([

        'sales_date'=>$request->sales_date,

        'product_id'=>$request->product_id,

        'customer_name'=>$request->customer_name,

        'bags_sold'=>$request->bags_sold,

        'price_per_bag'=>$request->price_per_bag,

        'total_amount'=>$request->bags_sold * $request->price_per_bag,

    ]);

    /*
    |--------------------------------------------------------------------------
    | Update Stock Movement
    |--------------------------------------------------------------------------
    */

    StockMovement::where(
        'sale_id',
        $sale->id
    )->update([

        'product_id'=>$request->product_id,

        'out_qty'=>$request->bags_sold,

    ]);

    return redirect()
        ->route('data-manager.sales')
        ->with('success','Sale updated successfully.');

}

/*
|--------------------------------------------------------------------------
| Delete Sale
|--------------------------------------------------------------------------
*/

public function destroySale(Sale $sale)
{
    /*
    |--------------------------------------------------------------------------
    | Return Stock
    |--------------------------------------------------------------------------
    */

    $inventory = Inventory::where(
        'product_id',
        $sale->product_id
    )->first();

    if($inventory){

        $inventory->current_stock += $sale->bags_sold;

        $inventory->save();

    }

    /*
    |--------------------------------------------------------------------------
    | Delete Movement
    |--------------------------------------------------------------------------
    */

    StockMovement::where(
        'sale_id',
        $sale->id
    )->delete();

    /*
    |--------------------------------------------------------------------------
    | Delete Sale
    |--------------------------------------------------------------------------
    */

    $sale->delete();

    return redirect()
        ->route('data-manager.sales')
        ->with('success','Sale deleted successfully.');
}

/*
|--------------------------------------------------------------------------
| EXPENSES
|--------------------------------------------------------------------------
*/

public function expenses()
{
    $records = Expense::with('category')
        ->latest('expense_date')
        ->paginate(20);

    return view(
        'data-manager.expenses',
        compact('records')
    );
}

public function editExpense(Expense $expense)
{
    $categories = ExpenseCategory::where('active',1)
        ->orderBy('name')
        ->get();

    return view(
        'data-manager.expense-edit',
        compact('expense','categories')
    );
}

public function updateExpense(Request $request, Expense $expense)
{
    $request->validate([

        'expense_date'=>'required|date',

        'expense_category_id'=>'required|exists:expense_categories,id',

        'amount'=>'required|numeric|min:0',

        'description'=>'nullable|string',

    ]);

    $expense->update([

        'expense_date'=>$request->expense_date,

        'expense_category_id'=>$request->expense_category_id,

        'amount'=>$request->amount,

        'description'=>$request->description,

    ]);

    return redirect()
        ->route('data-manager.expenses')
        ->with('success','Expense updated successfully.');
}

public function destroyExpense(Expense $expense)
{
    $expense->delete();

    return redirect()
        ->route('data-manager.expenses')
        ->with('success','Expense deleted successfully.');
}
}
