<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockHistory extends Model
{
    protected $fillable = [
        'type',
        'reference_id',
        'item_name',
        'variant_name',
        'action',
        'quantity',
        'unit',
        'before_stock',
        'after_stock',
        'notes',
    ];

    /**
     * Classify movement into: added, subtracted, transfer, or pos_sale.
     */
    public function getMovementTypeAttribute(): string
    {
        $notes = strtolower((string) ($this->notes ?? ''));

        if (str_contains($notes, 'stock transfer') || str_contains($notes, 'transfer (')) {
            return 'transfer';
        }

        if (str_contains($notes, 'pos sale')) {
            return 'pos_sale';
        }

        return $this->action === 'add' ? 'added' : 'subtracted';
    }

    /**
     * Human-readable label for the classified movement type.
     */
    public function getMovementLabelAttribute(): string
    {
        return match ($this->movement_type) {
            'added' => 'Stock Added',
            'transfer' => 'Transfer',
            'pos_sale' => 'POS Sale',
            default => 'Stock Subtracted',
        };
    }

    /**
     * Exclude POS sale deductions from stock history listings.
     */
    public function scopeExcludePosSales($query)
    {
        return $query->where(function ($q) {
            $q->whereNull('notes')
              ->orWhere('notes', 'not like', '%POS Sale%');
        });
    }

    /**
     * Filter query by classified movement type.
     */
    public function scopeMovementType($query, ?string $movement)
    {
        return match ($movement) {
            'transfer' => $query->where(function ($q) {
                $q->where('notes', 'like', '%Stock Transfer%')
                  ->orWhere('notes', 'like', '%transfer (%');
            }),
            'pos_sale' => $query->where('notes', 'like', '%POS Sale%'),
            'added' => $query->where('action', 'add')
                ->where(function ($q) {
                    $q->whereNull('notes')
                      ->orWhere(function ($n) {
                          $n->where('notes', 'not like', '%Stock Transfer%')
                            ->where('notes', 'not like', '%POS Sale%');
                      });
                }),
            'subtracted' => $query->where('action', 'subtract')
                ->where(function ($q) {
                    $q->whereNull('notes')
                      ->orWhere(function ($n) {
                          $n->where('notes', 'not like', '%Stock Transfer%')
                            ->where('notes', 'not like', '%POS Sale%');
                      });
                }),
            default => $query,
        };
    }
}
