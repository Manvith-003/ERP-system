<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockTransferItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'stock_transfer_id',
        'product_id',
        'bulk_product_id',
        'quantity',
        'received_quantity',
        'missing_quantity',
        'damaged_quantity',
        'received_image',
        'remark',
        'unit_price',
        'discount',
        'tax',
        'subtotal',
    ];

    public function stockTransfer()
    {
        return $this->belongsTo(StockTransfer::class);
    }

    public function bulkProduct()
    {
        return $this->belongsTo(BulkProduct::class, 'bulk_product_id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
