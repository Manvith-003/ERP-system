<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\BulkProduct;
use App\Models\Category;
use App\Models\Unit;
use Illuminate\Http\Request;

class BulkProductController extends Controller
{
    public function index(Request $request)
    {
        $query = BulkProduct::with(['category', 'brand'])->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%");
            });
        }

        $bulkProducts = $query->paginate(15);

        $usedInMap = [];
        $allProducts = \App\Models\Product::all();
        foreach ($allProducts as $product) {
            $ids = [];
            if ($product->product_type !== 'variant') {
                $ids = array_filter([
                    (int) $product->bulk_product_id,
                    (int) $product->oil_bulk_id,
                    (int) $product->essence_bulk_id,
                ]);
                if (is_array($product->bulk_items)) {
                    foreach ($product->bulk_items as $bKey => $bItem) {
                        if (empty($bItem['selected'])) continue;
                        $bpId = !empty($bItem['bulk_product_id']) ? (int) $bItem['bulk_product_id'] : (int) $bKey;
                        if ($bpId > 0 && (float) ($bItem['qty'] ?? 0) > 0) {
                            $ids[] = $bpId;
                        }
                    }
                }
            }
            if (is_array($product->variants)) {
                foreach ($product->variants as $v) {
                    if (!empty($v['oil_bulk_id'])) $ids[] = (int) $v['oil_bulk_id'];
                    if (!empty($v['essence_bulk_id'])) $ids[] = (int) $v['essence_bulk_id'];
                    if (!empty($v['bulk_items']) && is_array($v['bulk_items'])) {
                        foreach ($v['bulk_items'] as $bKey => $bItem) {
                            if (empty($bItem['selected'])) continue;
                            $bpId = !empty($bItem['bulk_product_id']) ? (int) $bItem['bulk_product_id'] : (int) $bKey;
                            if ($bpId > 0 && (float) ($bItem['qty'] ?? 0) > 0) {
                                $ids[] = $bpId;
                            }
                        }
                    }
                }
            }
            foreach (array_unique($ids) as $bpId) {
                $usedInMap[$bpId][] = $product->name;
            }
        }
        foreach ($usedInMap as $bpId => $names) {
            $usedInMap[$bpId] = array_values(array_unique($names));
        }

        return view('admin.bulk-products.index', compact('bulkProducts', 'usedInMap'));
    }

    public function create()
    {
        $categories = Category::where('status', true)->orderBy('name')->get();
        $brands = Brand::where('status', true)->orderBy('name')->get();
        $units = Unit::orderBy('name')->get();

        return view('admin.bulk-products.create', compact('categories', 'brands', 'units'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'sku' => 'required|string|max:100|unique:bulk_products,sku',
            'type' => 'required|in:essence,solvent,items,atomizer,carry_bag',
            'category_id' => 'nullable|exists:categories,id',
            'brand_id' => 'nullable|exists:brands,id',
            'unit_id' => 'nullable|exists:units,id',
            'total_ml' => 'required|numeric|min:1',
            'purchase_price' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string|max:1000',
        ]);

        BulkProduct::create([
            'name' => $validated['name'],
            'sku' => $validated['sku'],
            'type' => $validated['type'],
            'category_id' => $validated['category_id'] ?? null,
            'brand_id' => $validated['brand_id'] ?? null,
            'unit_id' => $validated['unit_id'] ?? null,
            'total_ml' => $validated['total_ml'],
            'remaining_ml' => $validated['total_ml'],
            'purchase_price' => $validated['purchase_price'] ?? 0,
            'status' => $request->has('status'),
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()->route('admin.bulk-products.index')->with('success', 'Bulk product added successfully.');
    }

    public function edit($id)
    {
        $bulkProduct = BulkProduct::findOrFail($id);
        $categories = Category::where('status', true)->orderBy('name')->get();
        $brands = Brand::where('status', true)->orderBy('name')->get();
        $units = Unit::orderBy('name')->get();

        return view('admin.bulk-products.edit', compact('bulkProduct', 'categories', 'brands', 'units'));
    }

    public function update(Request $request, $id)
    {
        $bulkProduct = BulkProduct::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'sku' => 'required|string|max:100|unique:bulk_products,sku,' . $bulkProduct->id,
            'type' => 'required|in:essence,solvent,items,atomizer,carry_bag',
            'category_id' => 'nullable|exists:categories,id',
            'brand_id' => 'nullable|exists:brands,id',
            'unit_id' => 'nullable|exists:units,id',
            'total_ml' => 'required|numeric|min:0',
            'remaining_ml' => 'nullable|numeric|min:0',
            'purchase_price' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string|max:1000',
        ]);

        $bulkProduct->update([
            'name' => $validated['name'],
            'sku' => $validated['sku'],
            'type' => $validated['type'],
            'category_id' => $validated['category_id'] ?? null,
            'brand_id' => $validated['brand_id'] ?? null,
            'unit_id' => $validated['unit_id'] ?? null,
            'total_ml' => $validated['total_ml'],
            'remaining_ml' => $validated['remaining_ml'] ?? $validated['total_ml'],
            'purchase_price' => $validated['purchase_price'] ?? 0,
            'status' => $request->has('status'),
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()->route('admin.bulk-products.index')->with('success', 'Bulk product updated successfully.');
    }

    public function toggleStatus($id)
    {
        $bulkProduct = BulkProduct::findOrFail($id);
        $bulkProduct->status = !$bulkProduct->status;
        $bulkProduct->save();

        return redirect()->back()->with('success', 'Bulk product status updated successfully.');
    }

    public function destroy($id)
    {
        $bulkProduct = BulkProduct::findOrFail($id);

        $usedIn = [];
        $products = \App\Models\Product::all();
        foreach ($products as $product) {
            $isUsed = false;
            if ($product->product_type !== 'variant') {
                $isUsed = (int) $product->bulk_product_id === (int) $bulkProduct->id
                    || (int) $product->oil_bulk_id === (int) $bulkProduct->id
                    || (int) $product->essence_bulk_id === (int) $bulkProduct->id;

                if (!$isUsed && is_array($product->bulk_items)) {
                    foreach ($product->bulk_items as $bKey => $bItem) {
                        if (empty($bItem['selected'])) continue;
                        $bpId = !empty($bItem['bulk_product_id']) ? (int) $bItem['bulk_product_id'] : (int) $bKey;
                        if ($bpId === (int) $bulkProduct->id && (float) ($bItem['qty'] ?? 0) > 0) {
                            $isUsed = true;
                            break;
                        }
                    }
                }
            }

            if (!$isUsed && is_array($product->variants)) {
                foreach ($product->variants as $v) {
                    if ((int) ($v['oil_bulk_id'] ?? 0) === (int) $bulkProduct->id
                        || (int) ($v['essence_bulk_id'] ?? 0) === (int) $bulkProduct->id) {
                        $isUsed = true;
                        break;
                    }
                    if (!empty($v['bulk_items']) && is_array($v['bulk_items'])) {
                        foreach ($v['bulk_items'] as $bKey => $bItem) {
                            if (empty($bItem['selected'])) continue;
                            $bpId = !empty($bItem['bulk_product_id']) ? (int) $bItem['bulk_product_id'] : (int) $bKey;
                            if ($bpId === (int) $bulkProduct->id && (float) ($bItem['qty'] ?? 0) > 0) {
                                $isUsed = true;
                                break 2;
                            }
                        }
                    }
                }
            }

            if ($isUsed) {
                $usedIn[] = $product->name;
            }
        }

        if (!empty($usedIn)) {
            return redirect()->route('admin.bulk-products.index')
                ->with('error', 'Cannot delete "' . $bulkProduct->name . '" because it is used in: ' . implode(', ', array_unique($usedIn)) . '.');
        }

        $bulkProduct->delete();

        return redirect()->route('admin.bulk-products.index')->with('success', 'Bulk product deleted successfully.');
    }
}
