<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\BulkProduct;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['category', 'brand', 'unit'])
            ->where(function ($q) {
                $q->whereNull('item_code')->orWhere('item_code', 'not like', 'INV-%');
            })
            ->latest();

        if ($request->filled('type') && in_array($request->type, ['single', 'variant', 'service', 'atomizer', 'custom'])) {
            $query->where('product_type', $request->type);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('item_code', 'like', "%{$search}%");
            });
        }

        $products = $query->paginate(15)->withQueryString();
        $categories = Category::where('status', 'enabled')->orWhere('status', 1)->orderBy('name')->get();
        $brands = Brand::where('status', 'enabled')->orWhere('status', 1)->orderBy('name')->get();
        $units = Unit::orderBy('name')->get();

        return view('admin.products.index', compact('products', 'categories', 'brands', 'units'));
    }

    public function create()
    {
        $categories = Category::where('status', 'enabled')->orWhere('status', 1)->orderBy('name')->get();
        $brands = Brand::where('status', 'enabled')->orWhere('status', 1)->orderBy('name')->get();
        $units = Unit::orderBy('name')->get();
        $bulkProducts = BulkProduct::where('status', true)->where('remaining_ml', '>', 0)->orderBy('name')->get();
        $inventoryProducts = Product::where('item_code', 'like', 'INV-%')
            ->where('status', true)
            ->where('opening_stock', '>', 0)
            ->orderBy('name')
            ->get();

        return view('admin.products.create', compact('categories', 'brands', 'units', 'bulkProducts', 'inventoryProducts'));
    }

    public function printBarcode()
    {
        return view('admin.products.print-barcode');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_type' => 'nullable|string|in:single,variant,service,atomizer,custom',
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:products,slug',
            'item_code' => 'nullable|string|max:100|unique:products,item_code',
            'barcode_symbology' => 'nullable|string|max:50',
            'category_id' => 'nullable|exists:categories,id',
            'brand_id' => 'nullable|exists:brands,id',
            'unit_id' => 'nullable|exists:units,id',
            'bulk_product_id' => 'nullable|exists:bulk_products,id',
            'oil_bulk_id' => 'nullable|exists:bulk_products,id',
            'essence_bulk_id' => 'nullable|exists:bulk_products,id',
            'oil_ml_per_unit' => 'nullable|numeric|min:0',
            'essence_ml_per_unit' => 'nullable|numeric|min:0',
            'bulk_items' => 'nullable|array',
            'inventory_product_id' => 'nullable|exists:products,id',
            'purchase_price' => 'nullable|numeric|min:0',
            'purchase_tax_type' => 'nullable|string',
            'sales_price' => 'nullable|numeric|min:0',
            'sales_tax_type' => 'nullable|string',
            'mrp' => 'nullable|numeric|min:0',
            'discount' => 'nullable|numeric|min:0',
            'tax' => 'nullable|string',
            'opening_stock' => 'nullable|integer|min:0',
            'total_liters' => 'nullable|numeric|min:0',
            'ml_per_unit' => 'nullable|numeric|min:0',
            'opening_stock_date' => 'nullable|date',
            'quantity_alert' => 'nullable|integer|min:0',
            'description' => 'nullable|string',
            'product_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'video_url' => 'nullable|string|max:255',
            'catalog_pdf' => 'nullable|file|mimes:pdf|max:10240',
            'tags' => 'nullable|string|max:255',
            'return_window_days' => 'nullable|integer|min:0|max:365',
        ]);

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['name']) . '-' . Str::random(5);
        }

        if ($request->hasFile('product_image')) {
            $validated['image'] = $request->file('product_image')->store('products', 'public');
        }

        if ($request->hasFile('catalog_pdf')) {
            $validated['catalog_pdf'] = $request->file('catalog_pdf')->store('products/catalogs', 'public');
        }

        // Process gallery images (multiple file upload)
        if ($request->hasFile('gallery_images')) {
            $galleryPaths = [];
            foreach ($request->file('gallery_images') as $file) {
                if ($file->isValid()) {
                    $galleryPaths[] = $file->store('products/gallery', 'public');
                }
            }
            $validated['gallery_images'] = $galleryPaths;
        }

        // Process specifications (either array from request or json string)
        if ($request->has('specifications')) {
            $specs = $request->input('specifications');
            if (is_string($specs)) {
                $specs = json_decode($specs, true);
            }
            if (is_array($specs)) {
                // Filter out empty rows
                $validated['specifications'] = array_values(array_filter($specs, function ($row) {
                    return !empty($row['key']) || !empty($row['value']);
                }));
            }
        }

        $validated['product_type'] = $validated['product_type'] ?? 'single';
        if (empty($validated['item_code'])) {
            do {
                $generatedCode = 'VAR-' . strtoupper(Str::random(8));
            } while (Product::where('item_code', $generatedCode)->exists());
            $validated['item_code'] = $generatedCode;
        }
        $validated['status'] = $request->has('status') ? $request->boolean('status') : true;
        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['is_bestseller'] = $request->boolean('is_bestseller');
        $validated['is_new_arrival'] = $request->boolean('is_new_arrival');
        $validated['is_trending'] = $request->boolean('is_trending');
        $validated['cash_on_delivery'] = $request->has('cash_on_delivery') ? $request->boolean('cash_on_delivery') : true;
        $validated['return_allowed'] = $request->has('return_allowed') ? $request->boolean('return_allowed') : true;
        $validated['return_window_days'] = $request->filled('return_window_days') ? (int)$request->input('return_window_days') : 7;

        $product = DB::transaction(function () use ($validated, $request) {
            $variants = $request->input('variants', []);
            $isVariant = ($validated['product_type'] ?? 'single') === 'variant' && is_array($variants) && count($variants) > 0;

            if ($isVariant) {
                $totalUnitsSum = 0;
                $totalMlSum = 0;
                foreach ($variants as $v) {
                    $vUnits = (int) ($v['total_units'] ?? $v['opening_stock'] ?? 0);
                    $vMlPerUnit = (float) ($v['ml_per_unit'] ?? 0);
                    $vMl = ($vUnits > 0 && $vMlPerUnit > 0) ? ($vUnits * $vMlPerUnit) : (float) ($v['total_ml'] ?? 0);
                    $totalUnitsSum += $vUnits;
                    $totalMlSum += $vMl;
                }
                $validated['opening_stock'] = $totalUnitsSum;
                $validated['total_liters'] = $totalMlSum > 0 ? round($totalMlSum / 1000, 2) : ($validated['total_liters'] ?? 0);
                $validated['variants'] = array_values($variants);
                if (empty($validated['sales_price']) && isset($variants[0]['sales_price'])) {
                    $validated['sales_price'] = (float) $variants[0]['sales_price'];
                }
                if (empty($validated['mrp']) && isset($variants[0]['mrp'])) {
                    $validated['mrp'] = (float) $variants[0]['mrp'];
                }
                $requiredMl = $totalMlSum;
            } else {
                $mlPerUnit = (float) ($request->input('ml_per_unit', 0));
                $unitsCount = (int) ($request->input('opening_stock', 0));
                $manualOpeningStock = max(0, (int) ($request->input('opening_stock_manual', 0)));
                $bulkUnitsCount = max(0, $unitsCount - $manualOpeningStock);
                $requiredMl = $mlPerUnit * $bulkUnitsCount;
            }

            if (($validated['product_type'] ?? 'single') === 'variant' && !empty($validated['variants']) && is_array($validated['variants'])) {
                $usedInventoryIds = [];
                foreach ($validated['variants'] as $v) {
                    if (!empty($v['inventory_product_id'])) {
                        if (in_array($v['inventory_product_id'], $usedInventoryIds)) {
                            throw new \InvalidArgumentException('Each variation must use a different Inventory Product.');
                        }
                        $usedInventoryIds[] = $v['inventory_product_id'];
                        $invProduct = Product::lockForUpdate()->findOrFail($v['inventory_product_id']);
                        $vUnits = (int) ($v['total_units'] ?? 0);
                        if ($vUnits <= 0) {
                            throw new \InvalidArgumentException('Please enter valid Total Units for each variation.');
                        }
                        if ($vUnits > (int) $invProduct->opening_stock) {
                            throw new \InvalidArgumentException("Insufficient inventory units for {$invProduct->name}. Available: {$invProduct->opening_stock} units, Requested: {$vUnits} units.");
                        }
                        $invMlPerUnit = (float) ($invProduct->ml_per_unit ?? 0);
                        $invProduct->decrement('opening_stock', $vUnits);
                        if ($invMlPerUnit > 0) {
                            $invProduct->decrement('total_liters', $vUnits * $invMlPerUnit);
                        }
                    }
                }
            } elseif (!empty($validated['inventory_product_id'])) {
                $invProduct = Product::lockForUpdate()->findOrFail($validated['inventory_product_id']);
                $units = (int) ($validated['opening_stock'] ?? 0);
                if ($units <= 0) {
                    throw new \InvalidArgumentException('Please enter a valid Total Units quantity.');
                }
                if ($units > (int) $invProduct->opening_stock) {
                    throw new \InvalidArgumentException("Insufficient inventory units. Available: {$invProduct->opening_stock} units, Requested: {$units} units.");
                }
                $invMlPerUnit = (float) ($invProduct->ml_per_unit ?? 0);
                $invProduct->decrement('opening_stock', $units);
                if ($invMlPerUnit > 0) {
                    $invProduct->decrement('total_liters', $units * $invMlPerUnit);
                }
                $validated['ml_per_unit'] = $invMlPerUnit;
                $validated['total_liters'] = $units * $invMlPerUnit;
                $validated['bulk_product_id'] = $invProduct->bulk_product_id;
                $validated['oil_bulk_id'] = $invProduct->oil_bulk_id;
                $validated['essence_bulk_id'] = $invProduct->essence_bulk_id;
                $validated['oil_ml_per_unit'] = $invProduct->oil_ml_per_unit;
                $validated['essence_ml_per_unit'] = $invProduct->essence_ml_per_unit;
            } elseif (!empty($validated['oil_bulk_id']) || !empty($validated['essence_bulk_id'])) {
                $validated['opening_stock'] = (int) ($validated['opening_stock'] ?? 0);
                $validated['bulk_product_id'] = $validated['oil_bulk_id'] ?? $validated['essence_bulk_id'];
            } elseif (!empty($validated['bulk_product_id']) && ($validated['product_type'] ?? 'single') !== 'atomizer') {
                $bulk = BulkProduct::lockForUpdate()->findOrFail($validated['bulk_product_id']);

                if ($requiredMl <= 0) {
                    throw new \InvalidArgumentException('Please enter valid ML per Unit and Quantity for the selected bulk product.');
                }
                $availableMl = max(0, (float) $bulk->remaining_ml - (float) $bulk->reserved_ml);
                if ($availableMl < $requiredMl) {
                    throw new \InvalidArgumentException("Insufficient bulk stock. Available: {$availableMl} ml, Required: {$requiredMl} ml.");
                }

                $bulk->increment('reserved_ml', $requiredMl);
            }

            $validated['bulk_items'] = $this->extractBulkItems($request);

            return Product::create($validated);
        });

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Product created successfully', 'product' => $product]);
        }

        return redirect()->route('admin.products.index')->with('success', 'Product created successfully');
    }

    public function show($id)
    {
        $product = Product::with(['category', 'brand', 'unit'])->findOrFail($id);

        if (request()->wantsJson()) {
            return response()->json($product);
        }

        return view('admin.products.show', compact('product'));
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::where('status', true)->orderBy('name')->get();
        $brands = Brand::where('status', true)->orderBy('name')->get();
        $units = Unit::orderBy('name')->get();
        $bulkProducts = BulkProduct::where('status', true)->orderBy('name')->get();

        return view('admin.products.edit', compact('product', 'categories', 'brands', 'units', 'bulkProducts'));
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $validated = $request->validate([
            'product_type' => 'nullable|string|in:single,variant,service,atomizer,custom',
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:products,slug,' . $product->id,
            'item_code' => ($request->input('product_type', $product->product_type) === 'variant' ? 'nullable' : 'required') . '|string|max:100|unique:products,item_code,' . $product->id,
            'barcode_symbology' => 'nullable|string|max:50',
            'category_id' => 'nullable|exists:categories,id',
            'brand_id' => 'nullable|exists:brands,id',
            'unit_id' => 'nullable|exists:units,id',
            'bulk_product_id' => 'nullable|exists:bulk_products,id',
            'oil_bulk_id' => 'nullable|exists:bulk_products,id',
            'essence_bulk_id' => 'nullable|exists:bulk_products,id',
            'oil_ml_per_unit' => 'nullable|numeric|min:0',
            'essence_ml_per_unit' => 'nullable|numeric|min:0',
            'bulk_items' => 'nullable|array',
            'inventory_product_id' => 'nullable|exists:products,id',
            'purchase_price' => 'nullable|numeric|min:0',
            'purchase_tax_type' => 'nullable|string',
            'sales_price' => 'nullable|numeric|min:0',
            'sales_tax_type' => 'nullable|string',
            'mrp' => 'nullable|numeric|min:0',
            'discount' => 'nullable|numeric|min:0',
            'tax' => 'nullable|string',
            'opening_stock' => 'nullable|integer|min:0',
            'total_liters' => 'nullable|numeric|min:0',
            'ml_per_unit' => 'nullable|numeric|min:0',
            'opening_stock_date' => 'nullable|date',
            'quantity_alert' => 'nullable|integer|min:0',
            'description' => 'nullable|string',
            'status' => 'nullable|boolean',
            'product_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'video_url' => 'nullable|string|max:255',
            'catalog_pdf' => 'nullable|file|mimes:pdf|max:10240',
            'tags' => 'nullable|string|max:255',
            'return_window_days' => 'nullable|integer|min:0|max:365',
        ]);

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['name']) . '-' . Str::random(5);
        }

        if ($request->hasFile('product_image')) {
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }
            $validated['image'] = $request->file('product_image')->store('products', 'public');
        }

        if ($request->hasFile('catalog_pdf')) {
            if ($product->catalog_pdf && Storage::disk('public')->exists($product->catalog_pdf)) {
                Storage::disk('public')->delete($product->catalog_pdf);
            }
            $validated['catalog_pdf'] = $request->file('catalog_pdf')->store('products/catalogs', 'public');
        }

        // Process gallery images if uploaded
        if ($request->hasFile('gallery_images')) {
            $galleryPaths = is_array($product->gallery_images) ? $product->gallery_images : [];
            foreach ($request->file('gallery_images') as $file) {
                if ($file->isValid()) {
                    $galleryPaths[] = $file->store('products/gallery', 'public');
                }
            }
            $validated['gallery_images'] = $galleryPaths;
        }

        // Process specifications
        if ($request->has('specifications')) {
            $specs = $request->input('specifications');
            if (is_string($specs)) {
                $specs = json_decode($specs, true);
            }
            if (is_array($specs)) {
                $validated['specifications'] = array_values(array_filter($specs, function ($row) {
                    return !empty($row['key']) || !empty($row['value']);
                }));
            }
        }

        if (empty($validated['item_code'])) {
            if (!empty($product->item_code)) {
                $validated['item_code'] = $product->item_code;
            } else {
                do {
                    $generatedCode = 'VAR-' . strtoupper(Str::random(8));
                } while (Product::where('item_code', $generatedCode)->exists());
                $validated['item_code'] = $generatedCode;
            }
        }

        $validated['status'] = $request->has('status') ? $request->boolean('status') : ($product->status ?: true);
        if ($request->has('is_featured')) $validated['is_featured'] = $request->boolean('is_featured');
        if ($request->has('is_bestseller')) $validated['is_bestseller'] = $request->boolean('is_bestseller');
        if ($request->has('is_new_arrival')) $validated['is_new_arrival'] = $request->boolean('is_new_arrival');
        if ($request->has('is_trending')) $validated['is_trending'] = $request->boolean('is_trending');
        if ($request->has('cash_on_delivery')) $validated['cash_on_delivery'] = $request->boolean('cash_on_delivery');
        if ($request->has('return_allowed')) $validated['return_allowed'] = $request->boolean('return_allowed');
        if ($request->filled('return_window_days')) {
            $validated['return_window_days'] = (int)$request->input('return_window_days');
        }

        DB::transaction(function () use ($product, $validated, $request) {
            $variants = $request->input('variants', []);
            if (($validated['product_type'] ?? $product->product_type) === 'variant' && is_array($variants) && count($variants) > 0) {
                $totalUnitsSum = 0;
                $totalMlSum = 0;
                foreach ($variants as $v) {
                    $vUnits = (int) ($v['total_units'] ?? $v['opening_stock'] ?? 0);
                    $vMlPerUnit = (float) ($v['ml_per_unit'] ?? 0);
                    $vMl = ($vUnits > 0 && $vMlPerUnit > 0) ? ($vUnits * $vMlPerUnit) : (float) ($v['total_ml'] ?? 0);
                    $totalUnitsSum += $vUnits;
                    $totalMlSum += $vMl;
                }
                $validated['opening_stock'] = $totalUnitsSum;
                $validated['total_liters'] = $totalMlSum > 0 ? round($totalMlSum / 1000, 2) : ($validated['total_liters'] ?? 0);
                $validated['variants'] = array_values($variants);
            }

            if (($validated['product_type'] ?? 'single') === 'variant' && !empty($validated['variants']) && is_array($validated['variants'])) {
                $usedInventoryIds = [];
                foreach ($validated['variants'] as $v) {
                    if (!empty($v['inventory_product_id'])) {
                        if (in_array($v['inventory_product_id'], $usedInventoryIds)) {
                            throw new \InvalidArgumentException('Each variation must use a different Inventory Product.');
                        }
                        $usedInventoryIds[] = $v['inventory_product_id'];
                        $invProduct = Product::lockForUpdate()->findOrFail($v['inventory_product_id']);
                        $vUnits = (int) ($v['total_units'] ?? 0);
                        if ($vUnits <= 0) {
                            throw new \InvalidArgumentException('Please enter valid Total Units for each variation.');
                        }
                        if ($vUnits > (int) $invProduct->opening_stock) {
                            throw new \InvalidArgumentException("Insufficient inventory units for {$invProduct->name}. Available: {$invProduct->opening_stock} units, Requested: {$vUnits} units.");
                        }
                        $invMlPerUnit = (float) ($invProduct->ml_per_unit ?? 0);
                        $invProduct->decrement('opening_stock', $vUnits);
                        if ($invMlPerUnit > 0) {
                            $invProduct->decrement('total_liters', $vUnits * $invMlPerUnit);
                        }
                    }
                }
            } elseif (!empty($validated['inventory_product_id'])) {
                $invProduct = Product::lockForUpdate()->findOrFail($validated['inventory_product_id']);
                $units = (int) ($validated['opening_stock'] ?? 0);
                if ($units <= 0) {
                    throw new \InvalidArgumentException('Please enter a valid Total Units quantity.');
                }
                if ($units > (int) $invProduct->opening_stock) {
                    throw new \InvalidArgumentException("Insufficient inventory units. Available: {$invProduct->opening_stock} units, Requested: {$units} units.");
                }
                $invMlPerUnit = (float) ($invProduct->ml_per_unit ?? 0);
                $invProduct->decrement('opening_stock', $units);
                if ($invMlPerUnit > 0) {
                    $invProduct->decrement('total_liters', $units * $invMlPerUnit);
                }
                $validated['ml_per_unit'] = $invMlPerUnit;
                $validated['total_liters'] = $units * $invMlPerUnit;
                $validated['bulk_product_id'] = $invProduct->bulk_product_id;
            } elseif (!empty($validated['oil_bulk_id']) || !empty($validated['essence_bulk_id'])) {
                $validated['opening_stock'] = (int) ($validated['opening_stock'] ?? 0);
                $validated['bulk_product_id'] = $validated['oil_bulk_id'] ?? $validated['essence_bulk_id'];
            } elseif (!empty($validated['bulk_product_id']) && ($validated['product_type'] ?? 'single') !== 'atomizer') {
                if ($product->product_type === 'variant' && !empty($product->variants) && is_array($product->variants)) {
                    $oldProductMl = 0;
                    foreach ($product->variants as $ov) {
                        $ovUnits = (int) ($ov['total_units'] ?? $ov['opening_stock'] ?? 0);
                        $ovMlPerUnit = (float) ($ov['ml_per_unit'] ?? 0);
                        $oldProductMl += ($ovUnits > 0 && $ovMlPerUnit > 0) ? ($ovUnits * $ovMlPerUnit) : (float) ($ov['total_ml'] ?? 0);
                    }
                } else {
                    $oldUnits = (int) ($product->opening_stock ?? 0);
                    $oldMlPerUnit = (float) ($product->ml_per_unit ?? 0);
                    $oldProductMl = $oldUnits * $oldMlPerUnit;
                }

                if (($validated['product_type'] ?? $product->product_type) === 'variant' && is_array($variants) && count($variants) > 0) {
                    $newProductMl = $totalMlSum ?? 0;
                } else {
                    $newUnits = (int) ($request->input('opening_stock', $product->opening_stock ?? 0));
                    $newMlPerUnit = (float) ($request->input('ml_per_unit', $product->ml_per_unit ?? 0));
                    $newProductMl = $newUnits * $newMlPerUnit;
                }

                $deltaMl = $newProductMl - $oldProductMl;

                if ($deltaMl != 0) {
                    $bulk = BulkProduct::lockForUpdate()->findOrFail($validated['bulk_product_id']);
                    if ($deltaMl > 0) {
                        if ($bulk->remaining_ml < $deltaMl) {
                            throw new \InvalidArgumentException("Insufficient bulk stock. Available: {$bulk->remaining_ml} ml, Additional Required: {$deltaMl} ml.");
                        }
                        $bulk->decrement('remaining_ml', $deltaMl);
                    } else {
                        $bulk->increment('remaining_ml', abs($deltaMl));
                    }
                }
            }

            $validated['bulk_items'] = $this->extractBulkItems($request);

            $product->update($validated);
        });

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Product updated successfully', 'product' => $product]);
        }

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Product updated successfully',
                'redirect' => route('admin.products.index'),
            ]);
        }

        return redirect()->route('admin.products.index')->with('success', 'Product updated successfully');
    }

    public function toggleStatus($id)
    {
        $product = Product::findOrFail($id);
        $product->status = !$product->status;
        $product->save();

        return redirect()->back()->with('success', 'Product status updated successfully.');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        if ($product->image && Storage::disk('public')->exists($product->image)) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        if (request()->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Product deleted successfully']);
        }

        return redirect()->route('admin.products.index')->with('success', 'Product deleted successfully');
    }

    public function apiIndex(Request $request)
    {
        $query = Product::with(['category', 'brand', 'unit'])
            ->where(function ($q) {
                $q->whereNull('item_code')->orWhere('item_code', 'not like', 'INV-%');
            })
            ->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('item_code', 'like', "%{$search}%");
            });
        }

        return response()->json($query->paginate(20));
    }

    /**
     * Extract selected bulk items and their quantities from the request.
     */
    private function extractBulkItems(Request $request): array
    {
        return $this->extractBulkItemsFromArray($request->input('bulk_items', []));
    }

    /**
     * Normalize a raw bulk_items array into [['bulk_product_id' => int, 'qty' => float], ...].
     */
    private function extractBulkItemsFromArray($raw): array
    {
        if (!is_array($raw)) {
            return [];
        }

        $items = [];
        foreach ($raw as $bulkProductId => $data) {
            if (!is_array($data)) {
                continue;
            }
            // Already normalized
            if (isset($data['bulk_product_id'], $data['qty']) && (float) $data['qty'] > 0) {
                $items[] = [
                    'bulk_product_id' => (int) $data['bulk_product_id'],
                    'qty' => (float) $data['qty'],
                ];
                continue;
            }
            if (empty($data['selected'])) {
                continue;
            }
            $qty = isset($data['qty']) ? (float) $data['qty'] : 0;
            if ($qty > 0) {
                $items[] = [
                    'bulk_product_id' => (int) $bulkProductId,
                    'qty' => $qty,
                ];
            }
        }

        return $items;
    }
}
