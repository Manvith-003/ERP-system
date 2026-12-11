<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\BulkProduct;
use App\Models\Category;
use App\Models\Product;
use App\Models\StockHistory;
use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class InventoryController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');

        $oilBulks = BulkProduct::where('status', true)
            ->where('type', 'oil')
            ->orderBy('name')
            ->get();

        $essenceBulks = BulkProduct::where('status', true)
            ->where('type', 'essence')
            ->orderBy('name')
            ->get();

        $categories = Category::where('status', true)->orderBy('name')->get();
        $brands = Brand::where('status', true)->orderBy('name')->get();
        $units = Unit::orderBy('name')->get();

        $productsQuery = Product::with(['category', 'brand', 'unit', 'bulkProduct'])
            ->where('item_code', 'like', 'INV-%')
            ->latest();

        if ($search) {
            $productsQuery->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('item_code', 'like', "%{$search}%");
            });
        }

        $products = $productsQuery->paginate(20);

        $histories = StockHistory::where('notes', 'like', 'Combined%')
            ->latest()
            ->take(50)
            ->get();

        return view('admin.inventory.index', compact(
            'oilBulks',
            'essenceBulks',
            'categories',
            'brands',
            'units',
            'products',
            'histories',
            'search'
        ));
    }

    public function create()
    {
        $oilBulks = BulkProduct::where('status', true)
            ->where('type', 'oil')
            ->orderBy('name')
            ->get();

        $essenceBulks = BulkProduct::where('status', true)
            ->where('type', 'essence')
            ->orderBy('name')
            ->get();

        return view('admin.inventory.create', compact('oilBulks', 'essenceBulks'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'oil_bulk_id' => 'required|exists:bulk_products,id',
            'essence_bulk_id' => 'required|exists:bulk_products,id|different:oil_bulk_id',
            'oil_ml' => 'required|numeric|min:0.01',
            'essence_ml' => 'required|numeric|min:0.01',
            'ml_per_unit' => 'required|numeric|min:0.01',
            'category_id' => 'nullable|exists:categories,id',
            'brand_id' => 'nullable|exists:brands,id',
            'unit_id' => 'nullable|exists:units,id',
            'purchase_price' => 'nullable|numeric|min:0',
            'sales_price' => 'nullable|numeric|min:0',
            'mrp' => 'nullable|numeric|min:0',
        ]);

        try {
            $product = DB::transaction(function () use ($validated) {
                $oilBulk = BulkProduct::lockForUpdate()->findOrFail($validated['oil_bulk_id']);
                $essenceBulk = BulkProduct::lockForUpdate()->findOrFail($validated['essence_bulk_id']);

                $oilMl = (float) $validated['oil_ml'];
                $essenceMl = (float) $validated['essence_ml'];
                $mlPerUnit = (float) $validated['ml_per_unit'];

                if ($oilMl > (float) $oilBulk->remaining_ml) {
                    throw new \InvalidArgumentException("Insufficient Oil stock for {$oilBulk->name}. Available: {$oilBulk->remaining_ml} ml.");
                }

                if ($essenceMl > (float) $essenceBulk->remaining_ml) {
                    throw new \InvalidArgumentException("Insufficient Essence stock for {$essenceBulk->name}. Available: {$essenceBulk->remaining_ml} ml.");
                }

                $totalMl = $oilMl + $essenceMl;
                $totalUnits = (int) floor($totalMl / $mlPerUnit);

                if ($totalUnits < 1) {
                    throw new \InvalidArgumentException("Combined {$totalMl} ml is not enough to make at least 1 unit of {$mlPerUnit} ml.");
                }

                // Deduct only the exact ml used for $totalUnits (remainder stays in bulk)
                $usedTotalMl = $totalUnits * $mlPerUnit;
                $usedOilMl = round($usedTotalMl * ($oilMl / $totalMl), 2);
                $usedEssenceMl = round($usedTotalMl - $usedOilMl, 2);

                // Deduct Oil from Bulk
                $oilBefore = (float) $oilBulk->remaining_ml;
                $oilAfter = $oilBefore - $usedOilMl;
                $oilBulk->update(['remaining_ml' => $oilAfter]);

                StockHistory::create([
                    'type' => 'bulk',
                    'reference_id' => $oilBulk->id,
                    'item_name' => $oilBulk->name,
                    'action' => 'subtract',
                    'quantity' => $usedOilMl,
                    'unit' => 'ml',
                    'before_stock' => $oilBefore,
                    'after_stock' => $oilAfter,
                    'notes' => "Combined (Oil) into product: {$validated['name']}",
                ]);

                // Deduct Essence from Bulk
                $essenceBefore = (float) $essenceBulk->remaining_ml;
                $essenceAfter = $essenceBefore - $usedEssenceMl;
                $essenceBulk->update(['remaining_ml' => $essenceAfter]);

                StockHistory::create([
                    'type' => 'bulk',
                    'reference_id' => $essenceBulk->id,
                    'item_name' => $essenceBulk->name,
                    'action' => 'subtract',
                    'quantity' => $usedEssenceMl,
                    'unit' => 'ml',
                    'before_stock' => $essenceBefore,
                    'after_stock' => $essenceAfter,
                    'notes' => "Combined (Essence) into product: {$validated['name']}",
                ]);

                // Generate unique slug & item code
                $baseSlug = Str::slug($validated['name']);
                $slug = $baseSlug;
                $counter = 1;
                while (Product::where('slug', $slug)->exists()) {
                    $slug = $baseSlug . '-' . $counter++;
                }

                $itemCode = 'INV-' . strtoupper(Str::random(6));
                while (Product::where('item_code', $itemCode)->exists()) {
                    $itemCode = 'INV-' . strtoupper(Str::random(6));
                }

                $product = Product::create([
                    'product_type' => 'single',
                    'name' => $validated['name'],
                    'slug' => $slug,
                    'item_code' => $itemCode,
                    'category_id' => $validated['category_id'] ?? null,
                    'brand_id' => $validated['brand_id'] ?? null,
                    'unit_id' => $validated['unit_id'] ?? null,
                    'bulk_product_id' => $oilBulk->id,
                    'purchase_price' => $validated['purchase_price'] ?? 0,
                    'sales_price' => $validated['sales_price'] ?? 0,
                    'mrp' => $validated['mrp'] ?? ($validated['sales_price'] ?? 0),
                    'opening_stock' => $totalUnits,
                    'total_liters' => $usedTotalMl,
                    'ml_per_unit' => $mlPerUnit,
                    'opening_stock_date' => now()->toDateString(),
                    'status' => true,
                ]);

                StockHistory::create([
                    'type' => 'product',
                    'reference_id' => $product->id,
                    'item_name' => $product->name,
                    'action' => 'add',
                    'quantity' => $totalUnits,
                    'unit' => 'units',
                    'before_stock' => 0,
                    'after_stock' => $totalUnits,
                    'notes' => "Combined from {$oilBulk->name} ({$oilMl} ml) + {$essenceBulk->name} ({$essenceMl} ml)",
                ]);

                return $product;
            });

            return redirect()->route('admin.inventory.index')
                ->with('success', "Created product \"{$product->name}\" with {$product->opening_stock} units ({$product->total_liters} ml total, {$product->ml_per_unit} ml/unit).");
        } catch (\InvalidArgumentException $e) {
            return redirect()->route('admin.inventory.index')
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);

        $oilBulks = BulkProduct::where('status', true)
            ->where('type', 'oil')
            ->orderBy('name')
            ->get();

        $essenceBulks = BulkProduct::where('status', true)
            ->where('type', 'essence')
            ->orderBy('name')
            ->get();

        return view('admin.inventory.edit', compact('product', 'oilBulks', 'essenceBulks'));
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'oil_bulk_id' => 'nullable|exists:bulk_products,id',
            'essence_bulk_id' => 'nullable|exists:bulk_products,id',
            'oil_ml' => 'nullable|numeric|min:0',
            'essence_ml' => 'nullable|numeric|min:0',
            'total_liters' => 'required|numeric|min:0',
            'ml_per_unit' => 'required|numeric|min:0.01',
            'opening_stock' => 'required|integer|min:0',
            'sales_price' => 'nullable|numeric|min:0',
        ]);

        try {
            DB::transaction(function () use ($product, $validated) {
                $oldTotalMl = (float) $product->total_liters;
                $oldHalfMl = $oldTotalMl / 2;

                $newOilMl = isset($validated['oil_ml']) ? (float) $validated['oil_ml'] : ((float) $validated['total_liters'] / 2);
                $newEssenceMl = isset($validated['essence_ml']) ? (float) $validated['essence_ml'] : ((float) $validated['total_liters'] / 2);

                $oilDiff = $newOilMl - $oldHalfMl;
                if (!empty($validated['oil_bulk_id']) && abs($oilDiff) > 0.001) {
                    $oilBulk = BulkProduct::lockForUpdate()->findOrFail($validated['oil_bulk_id']);
                    $oilBefore = (float) $oilBulk->remaining_ml;
                    $oilAfter = $oilBefore - $oilDiff; // if reduced, oilDiff < 0 so remaining_ml increases
                    if ($oilAfter < 0) {
                        throw new \InvalidArgumentException("Insufficient Oil stock for {$oilBulk->name}. Available: {$oilBefore} ml.");
                    }
                    $oilBulk->update(['remaining_ml' => $oilAfter]);
                    StockHistory::create([
                        'type' => 'bulk',
                        'reference_id' => $oilBulk->id,
                        'item_name' => $oilBulk->name,
                        'action' => $oilDiff > 0 ? 'subtract' : 'add',
                        'quantity' => abs($oilDiff),
                        'unit' => 'ml',
                        'before_stock' => $oilBefore,
                        'after_stock' => $oilAfter,
                        'notes' => ($oilDiff > 0 ? 'Added to' : 'Returned from') . " combined product: {$validated['name']}",
                    ]);
                }

                $essenceDiff = $newEssenceMl - $oldHalfMl;
                if (!empty($validated['essence_bulk_id']) && abs($essenceDiff) > 0.001) {
                    $essenceBulk = BulkProduct::lockForUpdate()->findOrFail($validated['essence_bulk_id']);
                    $essenceBefore = (float) $essenceBulk->remaining_ml;
                    $essenceAfter = $essenceBefore - $essenceDiff;
                    if ($essenceAfter < 0) {
                        throw new \InvalidArgumentException("Insufficient Essence stock for {$essenceBulk->name}. Available: {$essenceBefore} ml.");
                    }
                    $essenceBulk->update(['remaining_ml' => $essenceAfter]);
                    StockHistory::create([
                        'type' => 'bulk',
                        'reference_id' => $essenceBulk->id,
                        'item_name' => $essenceBulk->name,
                        'action' => $essenceDiff > 0 ? 'subtract' : 'add',
                        'quantity' => abs($essenceDiff),
                        'unit' => 'ml',
                        'before_stock' => $essenceBefore,
                        'after_stock' => $essenceAfter,
                        'notes' => ($essenceDiff > 0 ? 'Added to' : 'Returned from') . " combined product: {$validated['name']}",
                    ]);
                }

                $oldStock = (int) $product->opening_stock;
                $newStock = (int) $validated['opening_stock'];

                $product->update([
                    'name' => $validated['name'],
                    'bulk_product_id' => $validated['oil_bulk_id'] ?? $product->bulk_product_id,
                    'total_liters' => $validated['total_liters'],
                    'ml_per_unit' => $validated['ml_per_unit'],
                    'opening_stock' => $newStock,
                    'sales_price' => $validated['sales_price'] ?? $product->sales_price,
                    'mrp' => $validated['sales_price'] ?? $product->mrp,
                ]);

                if ($oldStock !== $newStock) {
                    StockHistory::create([
                        'type' => 'product',
                        'reference_id' => $product->id,
                        'item_name' => $product->name,
                        'action' => $newStock >= $oldStock ? 'add' : 'subtract',
                        'quantity' => abs($newStock - $oldStock),
                        'unit' => 'units',
                        'before_stock' => $oldStock,
                        'after_stock' => $newStock,
                        'notes' => "Combined product updated ({$oldStock} → {$newStock} units)",
                    ]);
                }
            });

            return redirect()->route('admin.inventory.index')
                ->with('success', "Updated product \"{$product->name}\".");
        } catch (\InvalidArgumentException $e) {
            return redirect()->route('admin.inventory.edit', $product->id)
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function toggleStatus($id)
    {
        $product = Product::findOrFail($id);
        $product->update(['status' => !$product->status]);

        $state = $product->status ? 'Active' : 'Inactive';
        return redirect()->route('admin.inventory.index')
            ->with('success', "Product \"{$product->name}\" marked as {$state}.");
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $name = $product->name;
        $stock = (int) $product->opening_stock;

        $product->delete();

        StockHistory::create([
            'type' => 'product',
            'reference_id' => $id,
            'item_name' => $name,
            'action' => 'subtract',
            'quantity' => $stock,
            'unit' => 'units',
            'before_stock' => $stock,
            'after_stock' => 0,
            'notes' => "Combined product deleted: {$name}",
        ]);

        return redirect()->route('admin.inventory.index')
            ->with('success', "Deleted product \"{$name}\".");
    }
}
