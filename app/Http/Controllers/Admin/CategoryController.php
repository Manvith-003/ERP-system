<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    /**
     * Display category listing page.
     */
    public function index(Request $request)
    {
        $query = Category::with('parent');

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('slug', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $categories = $query->latest()->paginate(10)->withQueryString();
        $parentCategories = Category::whereNull('parent_id')->orderBy('name')->get();

        return view('admin.products.categories', compact('categories', 'parentCategories'));
    }

    /**
     * Return JSON categories list (e.g. for dropdowns / APIs).
     */
    public function apiIndex()
    {
        $categories = Category::with('parent')->latest()->get();
        return response()->json([
            'status' => 'success',
            'data' => $categories,
        ]);
    }

    /**
     * Store a newly created category.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:categories,slug',
            'parent_id' => 'nullable|exists:categories,id',
            'status' => 'nullable|in:enabled,disabled',
            'description' => 'nullable|string|max:1000',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
        ]);

        $validated['slug'] = Str::slug($validated['slug']);
        $validated['status'] = $request->has('status') && $request->input('status') === 'enabled' ? 'enabled' : 'disabled';

        if ($request->hasFile('logo')) {
            $validated['logo'] = $request->file('logo')->store('categories', 'public');
        }

        Category::create($validated);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Category created successfully!']);
        }

        return redirect()->route('admin.products.categories')->with('success', 'Category created successfully!');
    }

    /**
     * Display specific category details as JSON.
     */
    public function show(Category $category)
    {
        $category->load('parent', 'children');
        return response()->json([
            'status' => 'success',
            'data' => $category,
        ]);
    }

    /**
     * Update an existing category.
     */
    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:categories,slug,' . $category->id,
            'parent_id' => 'nullable|exists:categories,id',
            'status' => 'nullable|in:enabled,disabled',
            'description' => 'nullable|string|max:1000',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
        ]);

        // Prevent setting itself as parent
        if (!empty($validated['parent_id']) && (int)$validated['parent_id'] === (int)$category->id) {
            $validated['parent_id'] = null;
        }

        $validated['slug'] = Str::slug($validated['slug']);
        $validated['status'] = $request->has('status') && $request->input('status') === 'enabled' ? 'enabled' : 'disabled';

        if ($request->hasFile('logo')) {
            if ($category->logo && Storage::disk('public')->exists($category->logo)) {
                Storage::disk('public')->delete($category->logo);
            }
            $validated['logo'] = $request->file('logo')->store('categories', 'public');
        }

        $category->update($validated);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Category updated successfully!']);
        }

        return redirect()->route('admin.products.categories')->with('success', 'Category updated successfully!');
    }

    /**
     * Remove the specified category.
     */
    public function toggleStatus($id)
    {
        $category = Category::findOrFail($id);
        $category->status = $category->status === 'enabled' ? 'disabled' : 'enabled';
        $category->save();

        return redirect()->back()->with('success', 'Category status updated successfully.');
    }

    public function destroy($id)
    {
        $category = Category::findOrFail($id);
        if ($category->logo && Storage::disk('public')->exists($category->logo)) {
            Storage::disk('public')->delete($category->logo);
        }

        $category->delete();

        return redirect()->route('admin.products.categories')->with('success', 'Category deleted successfully!');
    }
}
