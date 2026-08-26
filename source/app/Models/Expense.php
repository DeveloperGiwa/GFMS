<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\ExpenseCategory;
use App\Models\Product;

class Expense extends Model
{
    use HasFactory;

    protected $fillable = [
        'expense_date',
        'expense_category_id',
        'allocation_id',
        'product_id',
        'description',
        'amount',
        'payment_method',
        'production_equivalent',

    ];

    protected $casts = [
        'expense_date' => 'date',
        'amount' => 'decimal:2',
        'production_equivalent' => 'decimal:2',
    ];

    public function category()
{
    return $this->belongsTo(
        ExpenseCategory::class,
        'expense_category_id'
    );
}

public function allocation()
{
    return $this->belongsTo(
        ExpenseAllocation::class,
        'allocation_id'
    );
}

public function product()
{
    return $this->belongsTo(Product::class);
}
}
