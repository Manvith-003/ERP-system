<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BulkProduct extends Model
{
    protected $fillable = [
        'name',
        'sku',
        'type',
        'unit_id',
        'category_id',
        'brand_id',
        'total_ml',
        'remaining_ml',
        'reserved_ml',
        'purchase_price',
        'status',
        'notes',
    ];

    protected $casts = [
        'total_ml' => 'decimal:2',
        'remaining_ml' => 'decimal:2',
        'reserved_ml' => 'decimal:2',
        'purchase_price' => 'decimal:2',
        'status' => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    public function products()
    {
        return $this->hasMany(Product::class, 'bulk_product_id');
    }

    public function getAvailableMlAttribute(): float
    {
        return max(0, (float) $this->remaining_ml - (float) $this->reserved_ml);
    }
}
