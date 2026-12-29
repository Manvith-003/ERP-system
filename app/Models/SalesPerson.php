<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalesPerson extends Model
{
    protected $table = 'sales_persons';

    protected $fillable = [
        'created_by',
        'store_id',
        'sales_person_code',
        'name',
        'mobile',
        'status',
        'incentives',
    ];

    protected $casts = [
        'status' => 'boolean',
        'incentives' => 'array',
    ];

    public function store()
    {
        return $this->belongsTo(Store::class);
    }
}
