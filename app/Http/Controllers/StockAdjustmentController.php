<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockAdjustment;
use Illuminate\Http\Request;

class StockAdjustmentController extends Controller
{
    public function index(Request $request)
    {
        $query = StockAdjustment::with(['product'])->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('product', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('item_code', 'like', "%{$search}%");
            })->orWhere('notes', 'like', "%{$search}%");
        }

        $adjustments = $query->paginate(15)->withQueryString();
        $products = Product::where('status', true)->get();
        return view('admin.stock.adjustments', compact('adjustments', 'products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'type' => 'required|in:Add,Subtract',
            'quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string|max:1000',
        ]);

        $product = Product::findOrFail($validated['product_id']);
        $previousStock = $product->opening_stock ?? 0;

        $adjustment = StockAdjustment::create([
            'product_id' => $product->id,
            'previous_stock' => $previousStock,
            'type' => $validated['type'],
            'quantity' => $validated['quantity'],
            'notes' => $validated['notes'] ?? null,
        ]);

        // Adjust product stock
        if ($validated['type'] === 'Add') {
            $product->increment('opening_stock', $validated['quantity']);
        } else {
            $product->decrement('opening_stock', $validated['quantity']);
        }

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Stock adjustment created successfully.', 'data' => $adjustment]);
        }

        return redirect()->route('admin.stock-adjustment')->with('success', 'Stock adjustment created successfully.');
    }

    public function destroy($id)
    {
        $adjustment = StockAdjustment::findOrFail($id);
        
        // Revert product stock
        $product = $adjustment->product;
        if ($product) {
            if ($adjustment->type === 'Add') {
                $product->decrement('opening_stock', $adjustment->quantity);
            } else {
                $product->increment('opening_stock', $adjustment->quantity);
            }
        }

        $adjustment->delete();

        return redirect()->route('admin.stock-adjustment')->with('success', 'Stock adjustment deleted successfully.');
    }
}
