<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Production extends Model
{
    use HasFactory;

    protected $fillable = [
        'production_date',
        'bags_produced',
        'product_id',
        'quantity',
        'damaged_bags',
        'machine',
        'notes'
    ];
}
