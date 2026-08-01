<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    use HasFactory;

    protected $fillable = [

        'sales_date',

        'product_id',

        'customer_name',

        'bags_sold',

        'price_per_bag',

        'total_amount',

        'payment_method',

        'invoice_no',

        'notes',

    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
