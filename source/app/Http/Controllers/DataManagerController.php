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
use App\Services\StockService;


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

    /*
    |--------------------------------------------------------------------------
    | Update Stock Movement
    |--------------------------------------------------------------------------
    |
    | The production movement must always represent the
    | current production record.
    |
    */

    StockMovement::updateOrCreate(

        [
            'production_id' => $production->id,
        ],

        [
            'type' => 'production',

            'reference' => 'PROD-' . $production->id,

            'product_id' => $production->product_id,

            'in_qty' => $production->quantity,

            'out_qty' => 0,
        ]

    );

    return redirect()
        ->route('data-manager.production')
        ->with(
            'success',
            'Production updated successfully.'
        );
}

public function destroyProduction(Production $production)
{
    /*
    |--------------------------------------------------------------------------
    | Delete Stock Movement
    |--------------------------------------------------------------------------
    |
    | Removing the movement automatically removes this
    | production quantity from calculated stock.
    |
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
        ->with(
            'success',
            'Production record deleted successfully.'
        );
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

        'sales_date' => 'required|date',

        'product_id' => 'required|exists:products,id',

        'customer_name' => 'nullable|string',

        'bags_sold' => 'required|numeric|min:1',

        'price_per_bag' => 'required|numeric|min:0',

    ]);

    /*
    |--------------------------------------------------------------------------
    | Determine the stock impact of this sale
    |--------------------------------------------------------------------------
    |
    | The old sale movement must be replaced with the new sale movement.
    | Stock is calculated from StockMovement, so we do not modify
    | Inventory.current_stock here.
    |
    */

    $movement = StockMovement::where(
        'sale_id',
        $sale->id
    )->first();

    /*
    |--------------------------------------------------------------------------
    | If product is being changed, verify stock for the new product
    |--------------------------------------------------------------------------
    */

    if ($sale->product_id != $request->product_id) {

        $newProduct = Product::findOrFail(
            $request->product_id
        );

        $availableStock = StockService::stock($newProduct);

        if ($availableStock < $request->bags_sold) {

            return back()->with(
                'error',
                'Insufficient stock for the selected product. Available stock: ' .
                number_format($availableStock, 2)
            );
        }

    } else {

        /*
        |--------------------------------------------------------------------------
        | Same product
        |--------------------------------------------------------------------------
        |
        | The old sale quantity will be returned conceptually because
        | its movement will be replaced.
        |
        */

        $product = Product::findOrFail(
            $sale->product_id
        );

        $availableStock =
            StockService::stock($product)
            + $sale->bags_sold;

        if ($availableStock < $request->bags_sold) {

            return back()->with(
                'error',
                'Insufficient stock. Available stock: ' .
                number_format($availableStock, 2)
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Update Sale
    |--------------------------------------------------------------------------
    */

    $sale->update([

        'sales_date' => $request->sales_date,

        'product_id' => $request->product_id,

        'customer_name' => $request->customer_name,

        'bags_sold' => $request->bags_sold,

        'price_per_bag' => $request->price_per_bag,

        'total_amount' =>
            $request->bags_sold *
            $request->price_per_bag,

    ]);

    /*
    |--------------------------------------------------------------------------
    | Update Stock Movement
    |--------------------------------------------------------------------------
    */

    if ($movement) {

        $movement->update([

            'type' => 'sale',

            'reference' => 'SALE-' . $sale->id,

            'product_id' => $sale->product_id,

            'out_qty' => $sale->bags_sold,

            'in_qty' => 0,

        ]);

    } else {

        /*
        |--------------------------------------------------------------------------
        | Safety: recreate missing movement
        |--------------------------------------------------------------------------
        */

        StockMovement::create([

            'type' => 'sale',

            'reference' => 'SALE-' . $sale->id,

            'sale_id' => $sale->id,

            'product_id' => $sale->product_id,

            'in_qty' => 0,

            'out_qty' => $sale->bags_sold,

        ]);

    }

    return redirect()
        ->route('data-manager.sales')
        ->with(
            'success',
            'Sale updated successfully.'
        );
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
    | Delete Stock Movement
    |--------------------------------------------------------------------------
    |
    | Deleting the movement automatically returns the sold quantity
    | to calculated stock.
    |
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
        ->with(
            'success',
            'Sale record deleted successfully.'
        );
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
