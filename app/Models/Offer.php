<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Offer extends Model
{
    protected $fillable = [
        'name',
        'buy_qty',
        'get_qty',
        'product_id',
        'start_date',
        'end_date',
        'status',
    ];

    protected $casts = [
        'buy_qty' => 'integer',
        'get_qty' => 'integer',
        'status' => 'boolean',
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
