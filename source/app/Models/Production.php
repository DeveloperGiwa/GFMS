<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Production extends Model
{
    use HasFactory;

    protected $fillable = [

        'production_date',

        'product_id',

        'quantity',

        'bags_produced', // temporary

        'notes',

    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
