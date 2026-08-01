<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Production;
use App\Models\Sale;

class StockMovement extends Model
{
    use HasFactory;

protected $fillable = [

    'type',

    'reference',

    'production_id',

    'sale_id',

    'product_id',

    'in_qty',

    'out_qty',

];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function production()
    {
        return $this->belongsTo(Production::class);
    }

    public function sale()
    {
        return $this->belongsTo(Sale::class);
    }
}
