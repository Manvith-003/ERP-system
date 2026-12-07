<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Variation extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'values',
        'status',
    ];

    protected $casts = [
        'values' => 'array',
        'status' => 'boolean',
    ];
}
