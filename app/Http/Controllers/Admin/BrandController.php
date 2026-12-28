<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BrandController extends Controller
{
    /**
     * Display brands listing.
     */
    public function index(Request $request)
    {
        $query = Brand::query();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('slug', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $brands = $query->latest()->paginate(10)->withQueryString();

        return view('admin.products.brands', compact('brands'));
    }

    /**
     * Return JSON brands list for dropdowns and APIs.
     */
    public function apiIndex()
    {
        $brands = Brand::latest()->get();
        return response()->json([
            'status' => 'success',
            'data' => $brands,
        ]);
    }

    /**
     * Store a new brand.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:brands,slug',
            'status' => 'nullable|in:enabled,disabled',
            'description' => 'nullable|string|max:1000',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
        ]);

        $validated['slug'] = Str::slug($validated['slug']);
        $validated['status'] = $request->has('status') && $request->input('status') === 'enabled' ? 'enabled' : 'disabled';

        if ($request->hasFile('logo')) {
            $validated['logo'] = $request->file('logo')->store('brands', 'public');
        }

        Brand::create($validated);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Brand created successfully!']);
        }

        return redirect()->route('admin.products.brands')->with('success', 'Brand created successfully!');
    }

    /**
     * Display brand details in JSON.
     */
    public function show(Brand $brand)
    {
        return response()->json([
            'status' => 'success',
            'data' => $brand,
        ]);
    }

    /**
     * Update an existing brand.
     */
    public function update(Request $request, $id)
    {
        $brand = Brand::findOrFail($id);
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:brands,slug,' . $brand->id,
            'status' => 'nullable|in:enabled,disabled',
            'description' => 'nullable|string|max:1000',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
        ]);

        $validated['slug'] = Str::slug($validated['slug']);
        $validated['status'] = $request->has('status') && $request->input('status') === 'enabled' ? 'enabled' : 'disabled';

        if ($request->hasFile('logo')) {
            if ($brand->logo && Storage::disk('public')->exists($brand->logo)) {
                Storage::disk('public')->delete($brand->logo);
            }
            $validated['logo'] = $request->file('logo')->store('brands', 'public');
        }

        $brand->update($validated);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Brand updated successfully!']);
        }

        return redirect()->route('admin.products.brands')->with('success', 'Brand updated successfully!');
    }

    /**
     * Delete a brand.
     */
    public function toggleStatus($id)
    {
        $brand = Brand::findOrFail($id);
        $brand->status = $brand->status === 'enabled' ? 'disabled' : 'enabled';
        $brand->save();

        return redirect()->back()->with('success', 'Brand status updated successfully.');
    }

    public function destroy($id)
    {
        $brand = Brand::findOrFail($id);
        if ($brand->logo && Storage::disk('public')->exists($brand->logo)) {
            Storage::disk('public')->delete($brand->logo);
        }

        $brand->delete();

        return redirect()->route('admin.products.brands')->with('success', 'Brand deleted successfully!');
    }
}
