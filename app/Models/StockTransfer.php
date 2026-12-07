<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockTransfer extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_number',
        'from_warehouse_id',
        'to_warehouse_id',
        'transfer_date',
        'status',
        'total_amount',
        'paid_amount',
        'due_amount',
        'payment_status',
        'order_tax_rate',
        'order_tax',
        'discount',
        'shipping',
        'grand_total',
        'terms_and_conditions',
        'notes',
    ];

    protected $casts = [
        'transfer_date' => 'datetime',
        'total_amount' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'due_amount' => 'decimal:2',
        'order_tax' => 'decimal:2',
        'discount' => 'decimal:2',
        'shipping' => 'decimal:2',
        'grand_total' => 'decimal:2',
    ];

    public function fromWarehouse()
    {
        return $this->belongsTo(Warehouse::class, 'from_warehouse_id');
    }

    public function toWarehouse()
    {
        return $this->belongsTo(Warehouse::class, 'to_warehouse_id');
    }

    public function items()
    {
        return $this->hasMany(StockTransferItem::class);
    }
}
