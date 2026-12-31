<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BulkProduct;
use App\Models\Product;
use App\Models\StockHistory;
use App\Models\StockTransfer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');

        $productsQuery = Product::with(['category', 'brand', 'unit', 'bulkProduct'])
            ->where(function ($q) {
                $q->whereNull('item_code')->orWhere('item_code', 'not like', 'INV-%');
            })
            ->latest();
        if ($search) {
            $productsQuery->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('item_code', 'like', "%{$search}%");
            });
        }
        $products = $productsQuery->paginate(20, ['*'], 'products_page');

        $inventoryProductsQuery = Product::with(['category', 'brand', 'unit', 'bulkProduct'])
            ->where('item_code', 'like', 'INV-%')
            ->latest();
        if ($search) {
            $inventoryProductsQuery->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('item_code', 'like', "%{$search}%");
            });
        }
        $inventoryProducts = $inventoryProductsQuery->get();

        $bulkQuery = BulkProduct::latest();
        if ($search) {
            $bulkQuery->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%");
            });
        }
        $bulkProducts = $bulkQuery->get();

        $movement = $request->get('movement', 'all');
        $histories = StockHistory::query()
            ->excludePosSales()
            ->when($search, function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('item_name', 'like', "%{$search}%")
                        ->orWhere('notes', 'like', "%{$search}%");
                });
            })
            ->movementType($movement)
            ->latest()
            ->paginate(20, ['*'], 'histories_page')
            ->withQueryString();

        $transferStores = $this->resolveTransferStores($histories->getCollection());

        return view('admin.stock.index', compact('products', 'inventoryProducts', 'bulkProducts', 'histories', 'search', 'movement', 'transferStores'));
    }

    /**
     * Map transfer invoice numbers in history notes to destination store names.
     */
    private function resolveTransferStores($collection): array
    {
        $invoices = [];
        foreach ($collection as $h) {
            if ($h->movement_type === 'transfer' && preg_match('/\(([^)]+)\)/', (string) $h->notes, $m)) {
                $invoices[] = $m[1];
            }
        }
        $invoices = array_values(array_unique($invoices));
        if (empty($invoices)) {
            return [];
        }

        return StockTransfer::with('store:id,name')
            ->whereIn('invoice_number', $invoices)
            ->get()
            ->mapWithKeys(fn ($t) => [$t->invoice_number => $t->store?->name])
            ->filter()
            ->all();
    }

    /**
     * Return per-item stock history and movement summary as JSON.
     */
    public function itemHistory(Request $request, string $type, int $id)
    {
        if ($type === 'bulk') {
            $model = BulkProduct::with('unit')->findOrFail($id);
            $unitLabel = $model->unit?->short_name ?? 'ml';
            $item = [
                'id' => $model->id,
                'type' => 'bulk',
                'name' => $model->name,
                'sku' => $model->sku,
                'current_stock' => (float) $model->remaining_ml,
                'unit' => $unitLabel,
            ];
        } else {
            $model = Product::with('unit')->findOrFail($id);
            $unitLabel = $model->unit?->short_name ?? 'units';
            $item = [
                'id' => $model->id,
                'type' => 'product',
                'name' => $model->name,
                'sku' => $model->item_code,
                'current_stock' => (int) ($model->opening_stock ?? 0),
                'unit' => $unitLabel,
            ];
        }

        $baseQuery = StockHistory::where('type', $type)
            ->where('reference_id', $id)
            ->excludePosSales();

        $summary = [
            'added' => (float) (clone $baseQuery)->movementType('added')->sum('quantity'),
            'subtracted' => (float) (clone $baseQuery)->movementType('subtracted')->sum('quantity'),
            'transfer' => (float) (clone $baseQuery)->movementType('transfer')->sum('quantity'),
            'total_events' => (int) (clone $baseQuery)->count(),
        ];

        $movement = $request->get('movement', 'all');
        $histories = (clone $baseQuery)
            ->movementType($movement)
            ->latest()
            ->paginate(15);

        $transferStores = $this->resolveTransferStores($histories->getCollection());

        $rows = $histories->getCollection()->map(function (StockHistory $h) use ($transferStores) {
            $storeName = null;
            if ($h->movement_type === 'transfer' && preg_match('/\(([^)]+)\)/', (string) $h->notes, $m)) {
                $storeName = $transferStores[$m[1]] ?? null;
            }

            return [
                'id' => $h->id,
                'date' => $h->created_at?->format('d M Y, h:i A'),
                'action' => $h->action,
                'movement_type' => $h->movement_type,
                'movement_label' => $h->movement_label,
                'variant_name' => $h->variant_name,
                'quantity' => (float) $h->quantity,
                'unit' => $h->unit,
                'before_stock' => (float) $h->before_stock,
                'after_stock' => (float) $h->after_stock,
                'notes' => $h->notes,
                'transfer_store' => $storeName,
            ];
        })->values();

        return response()->json([
            'item' => $item,
            'summary' => $summary,
            'histories' => $rows,
            'pagination' => [
                'current_page' => $histories->currentPage(),
                'last_page' => $histories->lastPage(),
                'total' => $histories->total(),
            ],
        ]);
    }

    public function updateBulk(Request $request, $id)
    {
        $validated = $request->validate([
            'action' => 'required|in:add,subtract',
            'quantity' => 'required|numeric|min:0.01',
        ]);

        $bulk = BulkProduct::findOrFail($id);
        $current = (float) $bulk->remaining_ml;
        $qty = (float) $validated['quantity'];
        $newRemaining = $validated['action'] === 'add' ? ($current + $qty) : ($current - $qty);

        if ($newRemaining < 0) {
            return redirect()->route('admin.stock')->with('error', "Cannot subtract {$qty} ml from {$current} ml available.");
        }

        $bulk->update([
            'remaining_ml' => $newRemaining,
            'total_ml' => $validated['action'] === 'add' ? ((float) $bulk->total_ml + $qty) : $bulk->total_ml,
        ]);

        StockHistory::create([
            'type' => 'bulk',
            'reference_id' => $bulk->id,
            'item_name' => $bulk->name,
            'action' => $validated['action'],
            'quantity' => $qty,
            'unit' => 'ml',
            'before_stock' => $current,
            'after_stock' => $newRemaining,
            'notes' => 'Manual bulk stock update',
        ]);

        return redirect()->route('admin.stock')->with('success', "Updated bulk stock for {$bulk->name} ({$newRemaining} ml available).");
    }

    public function updateProduct(Request $request, $id)
    {
        $validated = $request->validate([
            'action' => 'required|in:add,subtract',
            'quantity' => 'required|integer|min:1',
            'variant_index' => 'nullable|integer|min:0',
        ]);

        $product = Product::findOrFail($id);

        try {
            DB::transaction(function () use ($product, $validated) {
                $qty = (int) $validated['quantity'];
                $isVariant = $product->product_type === 'variant' && !empty($product->variants) && is_array($product->variants);

                if ($isVariant && isset($validated['variant_index']) && isset($product->variants[$validated['variant_index']])) {
                    $variants = $product->variants;
                    $idx = (int) $validated['variant_index'];
                    $v = $variants[$idx];
                    $oldUnits = (int) ($v['total_units'] ?? $v['opening_stock'] ?? 0);
                    $newUnits = $validated['action'] === 'add' ? ($oldUnits + $qty) : ($oldUnits - $qty);

                    if ($newUnits < 0) {
                        throw new \InvalidArgumentException("Cannot subtract {$qty} units from {$oldUnits} units in variant {$v['size_name']}.");
                    }

                    $mlPerUnit = (float) ($v['ml_per_unit'] ?? 0);
                    $deltaMl = ($newUnits - $oldUnits) * $mlPerUnit;

                    if ($product->bulk_product_id && $deltaMl != 0) {
                        $bulk = BulkProduct::lockForUpdate()->findOrFail($product->bulk_product_id);
                        if ($deltaMl > 0) {
                            if ($bulk->remaining_ml < $deltaMl) {
                                throw new \InvalidArgumentException("Insufficient bulk stock ({$bulk->remaining_ml} ml available, {$deltaMl} ml needed).");
                            }
                            $bulk->decrement('remaining_ml', $deltaMl);
                        } else {
                            $bulk->increment('remaining_ml', abs($deltaMl));
                        }
                    }

                    $variants[$idx]['total_units'] = $newUnits;
                    $variants[$idx]['total_ml'] = $mlPerUnit > 0 ? ($newUnits * $mlPerUnit) : ($v['total_ml'] ?? 0);

                    $totalUnitsSum = 0;
                    $totalMlSum = 0;
                    foreach ($variants as $row) {
                        $rUnits = (int) ($row['total_units'] ?? $row['opening_stock'] ?? 0);
                        $rMl = (float) ($row['total_ml'] ?? 0);
                        $totalUnitsSum += $rUnits;
                        $totalMlSum += $rMl;
                    }

                    $product->update([
                        'variants' => $variants,
                        'opening_stock' => $totalUnitsSum,
                        'total_liters' => $totalMlSum > 0 ? round($totalMlSum / 1000, 2) : $product->total_liters,
                    ]);

                    StockHistory::create([
                        'type' => 'product',
                        'reference_id' => $product->id,
                        'item_name' => $product->name,
                        'variant_name' => $v['size_name'] ?? 'Size',
                        'action' => $validated['action'],
                        'quantity' => $qty,
                        'unit' => 'units',
                        'before_stock' => $oldUnits,
                        'after_stock' => $newUnits,
                        'notes' => $product->bulk_product_id ? 'Adjusted with linked bulk product' : 'Manual variant stock update',
                    ]);
                    return;
                }

                $oldUnits = (int) ($product->opening_stock ?? 0);
                $newUnits = $validated['action'] === 'add' ? ($oldUnits + $qty) : ($oldUnits - $qty);

                if ($newUnits < 0) {
                    throw new \InvalidArgumentException("Cannot subtract {$qty} units from {$oldUnits} units in stock.");
                }

                $mlPerUnit = (float) ($product->ml_per_unit ?? 0);
                $deltaMl = ($newUnits - $oldUnits) * $mlPerUnit;

                if ($product->bulk_product_id && $deltaMl != 0) {
                    $bulk = BulkProduct::lockForUpdate()->findOrFail($product->bulk_product_id);
                    if ($deltaMl > 0) {
                        if ($bulk->remaining_ml < $deltaMl) {
                            throw new \InvalidArgumentException("Insufficient bulk stock ({$bulk->remaining_ml} ml available, {$deltaMl} ml needed).");
                        }
                        $bulk->decrement('remaining_ml', $deltaMl);
                    } else {
                        $bulk->increment('remaining_ml', abs($deltaMl));
                    }
                }

                $product->update(['opening_stock' => $newUnits]);

                StockHistory::create([
                    'type' => 'product',
                    'reference_id' => $product->id,
                    'item_name' => $product->name,
                    'action' => $validated['action'],
                    'quantity' => $qty,
                    'unit' => 'units',
                    'before_stock' => $oldUnits,
                    'after_stock' => $newUnits,
                    'notes' => $product->bulk_product_id ? 'Adjusted with linked bulk product' : 'Manual product stock update',
                ]);
            });
        } catch (\InvalidArgumentException $e) {
            return redirect()->route('admin.stock')->with('error', $e->getMessage());
        }

        return redirect()->route('admin.stock')->with('success', "Updated stock for {$product->name}.");
    }
}
