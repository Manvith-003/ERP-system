<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    protected $fillable = [
        'name',
        'code',
        'discount_type',
        'discount_percentage',
        'discount_amount',
        'expiry_date',
        'total_coupons',
        'used_coupons',
        'min_purchase',
        'max_purchase',
        'status',
        'show_in_pos',
    ];

    protected $casts = [
        'discount_percentage' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'expiry_date' => 'date',
        'total_coupons' => 'integer',
        'used_coupons' => 'integer',
        'min_purchase' => 'decimal:2',
        'max_purchase' => 'decimal:2',
        'status' => 'boolean',
        'show_in_pos' => 'boolean',
    ];
}
