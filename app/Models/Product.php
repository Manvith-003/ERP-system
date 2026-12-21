<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_type',
        'name',
        'slug',
        'item_code',
        'barcode_symbology',
        'category_id',
        'brand_id',
        'unit_id',
        'bulk_product_id',
        'oil_bulk_id',
        'essence_bulk_id',
        'oil_ml_per_unit',
        'essence_ml_per_unit',
        'bulk_items',
        'purchase_price',
        'purchase_tax_type',
        'sales_price',
        'sales_tax_type',
        'mrp',
        'discount',
        'tax',
        'opening_stock',
        'total_liters',
        'ml_per_unit',
        'opening_stock_date',
        'quantity_alert',
        'image',
        'gallery_images',
        'video_url',
        'catalog_pdf',
        'tags',
        'description',
        'specifications',
        'variants',
        'status',
        'is_featured',
        'is_bestseller',
        'is_new_arrival',
        'is_trending',
        'cash_on_delivery',
        'return_allowed',
        'return_window_days',
    ];

    protected $casts = [
        'purchase_price' => 'decimal:2',
        'sales_price' => 'decimal:2',
        'mrp' => 'decimal:2',
        'opening_stock' => 'integer',
        'total_liters' => 'decimal:2',
        'ml_per_unit' => 'decimal:2',
        'oil_ml_per_unit' => 'decimal:2',
        'essence_ml_per_unit' => 'decimal:2',
        'bulk_items' => 'array',
        'quantity_alert' => 'integer',
        'status' => 'boolean',
        'is_featured' => 'boolean',
        'is_bestseller' => 'boolean',
        'is_new_arrival' => 'boolean',
        'is_trending' => 'boolean',
        'cash_on_delivery' => 'boolean',
        'return_allowed' => 'boolean',
        'return_window_days' => 'integer',
        'specifications' => 'array',
        'variants' => 'array',
        'gallery_images' => 'array',
        'opening_stock_date' => 'date',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }

    public function bulkProduct()
    {
        return $this->belongsTo(BulkProduct::class, 'bulk_product_id');
    }

    public function oilBulk()
    {
        return $this->belongsTo(BulkProduct::class, 'oil_bulk_id');
    }

    public function essenceBulk()
    {
        return $this->belongsTo(BulkProduct::class, 'essence_bulk_id');
    }

    public function getImageUrlAttribute(): ?string
    {
        if ($this->image) {
            return asset('storage/' . $this->image);
        }
        return null;
    }
}
