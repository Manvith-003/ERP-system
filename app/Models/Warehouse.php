<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Warehouse extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'email',
        'show_email_on_invoice',
        'phone',
        'show_phone_on_invoice',
        'city',
        'warehouse_logo',
        'warehouse_dark_logo',
        'billing_address',
        'bank_details',
        'terms_and_conditions',
        'signature',
        'customers_visibility',
        'suppliers_visibility',
        'products_visibility',
        'pos_default_status',
        'show_mrp_on_invoice',
        'status',
    ];

    protected $casts = [
        'show_email_on_invoice' => 'boolean',
        'show_phone_on_invoice' => 'boolean',
        'show_mrp_on_invoice' => 'boolean',
        'status' => 'boolean',
    ];
}
