<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalesPerson extends Model
{
    protected $table = 'sales_persons';

    protected $fillable = [
        'created_by',
        'sales_person_code',
        'name',
        'mobile',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];
}
