<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExpenseAllocation extends Model
{
    use HasFactory;

    protected $fillable = [

        'expense_category_id',

        'product_id',

        'amount',

        'start_date',

        'end_date',

        'description',

        'status',

    ];

    protected $casts = [

        'amount' => 'decimal:2',

        'start_date' => 'date',

        'end_date' => 'date',

    ];

    /*
    |--------------------------------------------------------------------------
    | EXPENSE CATEGORY
    |--------------------------------------------------------------------------
    */

    public function category()
    {
        return $this->belongsTo(
            ExpenseCategory::class,
            'expense_category_id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | PRODUCT
    |--------------------------------------------------------------------------
    */

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function expenses()
{
    return $this->hasMany(
        Expense::class,
        'allocation_id'
    );
}
}
