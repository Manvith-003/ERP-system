<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Variation;
use Illuminate\Http\Request;

class VariationController extends Controller
{
    public function index(Request $request)
    {
        $query = Variation::query()->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('name', 'like', "%{$search}%");
        }

        $variations = $query->paginate(15)->withQueryString();

        return view('admin.products.variations', compact('variations'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'values' => 'nullable|array',
            'values.*' => 'nullable|string|max:100',
            'status' => 'nullable|boolean',
        ]);

        // Clean out empty values
        if (!empty($validated['values'])) {
            $validated['values'] = array_values(array_filter(array_map('trim', $validated['values'])));
        } else {
            $validated['values'] = [];
        }

        $validated['status'] = $request->has('status') ? $request->boolean('status') : true;

        Variation::create($validated);

        return redirect()->route('admin.products.variations')->with('success', 'Variation created successfully');
    }

    public function show($id)
    {
        $variation = Variation::findOrFail($id);
        return response()->json($variation);
    }

    public function update(Request $request, $id)
    {
        $variation = Variation::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'values' => 'nullable|array',
            'values.*' => 'nullable|string|max:100',
            'status' => 'nullable|boolean',
        ]);

        if (!empty($validated['values'])) {
            $validated['values'] = array_values(array_filter(array_map('trim', $validated['values'])));
        } else {
            $validated['values'] = [];
        }

        $validated['status'] = $request->has('status') ? $request->boolean('status') : true;

        $variation->update($validated);

        return redirect()->route('admin.products.variations')->with('success', 'Variation updated successfully');
    }

    public function destroy($id)
    {
        $variation = Variation::findOrFail($id);
        $variation->delete();

        return redirect()->route('admin.products.variations')->with('success', 'Variation deleted successfully');
    }

    public function apiIndex()
    {
        return response()->json(Variation::where('status', true)->get());
    }
}
