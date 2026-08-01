<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [

        'name',

        'unit',

        'selling_price',

        'default_price',

        'active',

    ];

    public function inventory()
    {
       return $this->hasOne(Inventory::class);
    }
}
