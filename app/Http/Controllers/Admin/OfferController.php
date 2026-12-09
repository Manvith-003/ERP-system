<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Offer;
use App\Models\Product;
use Illuminate\Http\Request;

class OfferController extends Controller
{
    public function index(Request $request)
    {
        $query = Offer::with('product')->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('name', 'like', "%{$search}%");
        }

        $offers = $query->paginate(15);
        $products = Product::where('status', true)->orderBy('name')->get();

        return view('admin.offers.index', compact('offers', 'products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'buy_qty' => 'required|integer|min:1',
            'get_qty' => 'required|integer|min:1',
            'product_id' => 'nullable|exists:products,id',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        Offer::create([
            'name' => $validated['name'],
            'buy_qty' => $validated['buy_qty'],
            'get_qty' => $validated['get_qty'],
            'product_id' => $validated['product_id'] ?? null,
            'start_date' => $validated['start_date'] ?? null,
            'end_date' => $validated['end_date'] ?? null,
            'status' => $request->has('status'),
        ]);

        return redirect()->route('admin.offers.index')->with('success', 'Offer created successfully.');
    }

    public function update(Request $request, $id)
    {
        $offer = Offer::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'buy_qty' => 'required|integer|min:1',
            'get_qty' => 'required|integer|min:1',
            'product_id' => 'nullable|exists:products,id',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        $offer->update([
            'name' => $validated['name'],
            'buy_qty' => $validated['buy_qty'],
            'get_qty' => $validated['get_qty'],
            'product_id' => $validated['product_id'] ?? null,
            'start_date' => $validated['start_date'] ?? null,
            'end_date' => $validated['end_date'] ?? null,
            'status' => $request->has('status'),
        ]);

        return redirect()->route('admin.offers.index')->with('success', 'Offer updated successfully.');
    }

    public function toggleStatus($id)
    {
        $offer = Offer::findOrFail($id);
        $offer->status = !$offer->status;
        $offer->save();

        return redirect()->back()->with('success', 'Offer status updated successfully.');
    }

    public function destroy($id)
    {
        $offer = Offer::findOrFail($id);
        $offer->delete();

        return redirect()->route('admin.offers.index')->with('success', 'Offer deleted successfully.');
    }
}
