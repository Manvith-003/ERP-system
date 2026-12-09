<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockHistory extends Model
{
    protected $fillable = [
        'type',
        'reference_id',
        'item_name',
        'variant_name',
        'action',
        'quantity',
        'unit',
        'before_stock',
        'after_stock',
        'notes',
    ];
}
