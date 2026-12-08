<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['category', 'brand', 'unit'])->latest();

        if ($request->filled('type') && in_array($request->type, ['single', 'variant', 'service'])) {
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

        return view('admin.products.create', compact('categories', 'brands', 'units'));
    }

    public function printBarcode()
    {
        return view('admin.products.print-barcode');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_type' => 'nullable|string|in:single,variant,service',
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:products,slug',
            'item_code' => 'required|string|max:100|unique:products,item_code',
            'barcode_symbology' => 'nullable|string|max:50',
            'category_id' => 'nullable|exists:categories,id',
            'brand_id' => 'nullable|exists:brands,id',
            'unit_id' => 'nullable|exists:units,id',
            'purchase_price' => 'nullable|numeric|min:0',
            'purchase_tax_type' => 'nullable|string',
            'sales_price' => 'nullable|numeric|min:0',
            'sales_tax_type' => 'nullable|string',
            'mrp' => 'nullable|numeric|min:0',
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
        $validated['status'] = $request->has('status') ? $request->boolean('status') : true;
        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['is_bestseller'] = $request->boolean('is_bestseller');
        $validated['is_new_arrival'] = $request->boolean('is_new_arrival');
        $validated['is_trending'] = $request->boolean('is_trending');
        $validated['cash_on_delivery'] = $request->has('cash_on_delivery') ? $request->boolean('cash_on_delivery') : true;
        $validated['return_allowed'] = $request->has('return_allowed') ? $request->boolean('return_allowed') : true;
        $validated['return_window_days'] = $request->filled('return_window_days') ? (int)$request->input('return_window_days') : 7;

        $product = Product::create($validated);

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

        return view('admin.products.edit', compact('product', 'categories', 'brands', 'units'));
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $validated = $request->validate([
            'product_type' => 'nullable|string|in:single,variant,service',
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:products,slug,' . $product->id,
            'item_code' => 'required|string|max:100|unique:products,item_code,' . $product->id,
            'barcode_symbology' => 'nullable|string|max:50',
            'category_id' => 'nullable|exists:categories,id',
            'brand_id' => 'nullable|exists:brands,id',
            'unit_id' => 'nullable|exists:units,id',
            'purchase_price' => 'nullable|numeric|min:0',
            'purchase_tax_type' => 'nullable|string',
            'sales_price' => 'nullable|numeric|min:0',
            'sales_tax_type' => 'nullable|string',
            'mrp' => 'nullable|numeric|min:0',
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

        $validated['status'] = $request->boolean('status');
        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['is_bestseller'] = $request->boolean('is_bestseller');
        $validated['is_new_arrival'] = $request->boolean('is_new_arrival');
        $validated['is_trending'] = $request->boolean('is_trending');
        $validated['cash_on_delivery'] = $request->boolean('cash_on_delivery');
        $validated['return_allowed'] = $request->boolean('return_allowed');
        if ($request->filled('return_window_days')) {
            $validated['return_window_days'] = (int)$request->input('return_window_days');
        }

        $product->update($validated);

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
        $query = Product::with(['category', 'brand', 'unit'])->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('item_code', 'like', "%{$search}%");
            });
        }

        return response()->json($query->paginate(20));
    }
}
