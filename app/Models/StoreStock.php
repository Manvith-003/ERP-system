<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StoreStock extends Model
{
    use HasFactory;

    protected $fillable = [
        'store_id',
        'bulk_product_id',
        'quantity',
    ];

    public function store()
    {
        return $this->belongsTo(Store::class);
    }

    public function bulkProduct()
    {
        return $this->belongsTo(BulkProduct::class, 'bulk_product_id');
    }
}
