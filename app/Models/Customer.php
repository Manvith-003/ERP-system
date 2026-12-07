<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Customer extends Model
{
    use HasFactory;

    protected $fillable = [
        'profile_image',
        'warehouse_id',
        'name',
        'phone_number',
        'email',
        'password',
        'status',
        'tax_number',
        'opening_balance',
        'opening_balance_type',
        'credit_period',
        'credit_limit',
        'billing_address',
        'shipping_address',
    ];

    protected $casts = [
        'opening_balance' => 'decimal:2',
        'credit_limit' => 'decimal:2',
        'credit_period' => 'integer',
        'warehouse_id' => 'integer',
    ];

    protected $hidden = [
        'password',
    ];

    /**
     * Associated warehouse
     */
    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class, 'warehouse_id');
    }

    /**
     * Get image url or placeholder avatar
     */
    public function getProfileImageUrlAttribute(): ?string
    {
        if ($this->profile_image) {
            return asset('storage/' . $this->profile_image);
        }
        return null;
    }

    /**
     * Helper to get initials
     */
    public function getInitialsAttribute(): string
    {
        $words = preg_split('/\s+/', trim($this->name));
        $initials = '';
        foreach ($words as $w) {
            $initials .= mb_substr($w, 0, 1);
            if (mb_strlen($initials) >= 2) break;
        }
        return strtoupper($initials) ?: 'CU';
    }
}
