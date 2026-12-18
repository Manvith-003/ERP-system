<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PosCustomer extends Model
{
    protected $fillable = [
        'name',
        'mobile',
        'store_id',
    ];
}
