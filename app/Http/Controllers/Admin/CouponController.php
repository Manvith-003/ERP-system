<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use Illuminate\Http\Request;

class CouponController extends Controller
{
    public function index(Request $request)
    {
        $query = Coupon::latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('name', 'like', "%{$search}%");
        }

        $coupons = $query->paginate(15);

        return view('admin.coupons.index', compact('coupons'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'discount_percentage' => 'required|numeric|min:0.01|max:100',
            'expiry_date' => 'required|date',
            'total_coupons' => 'required|integer|min:1',
            'min_purchase' => 'required|numeric|min:0',
            'max_purchase' => 'nullable|numeric|min:0|gte:min_purchase',
        ]);

        Coupon::create([
            'name' => $validated['name'],
            'discount_percentage' => $validated['discount_percentage'],
            'expiry_date' => $validated['expiry_date'],
            'total_coupons' => $validated['total_coupons'],
            'min_purchase' => $validated['min_purchase'],
            'max_purchase' => $validated['max_purchase'] ?? null,
            'status' => $request->has('status'),
        ]);

        return redirect()->route('admin.coupons.index')->with('success', 'Coupon created successfully.');
    }

    public function update(Request $request, $id)
    {
        $coupon = Coupon::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'discount_percentage' => 'required|numeric|min:0.01|max:100',
            'expiry_date' => 'required|date',
            'total_coupons' => 'required|integer|min:1',
            'min_purchase' => 'required|numeric|min:0',
            'max_purchase' => 'nullable|numeric|min:0|gte:min_purchase',
        ]);

        $coupon->update([
            'name' => $validated['name'],
            'discount_percentage' => $validated['discount_percentage'],
            'expiry_date' => $validated['expiry_date'],
            'total_coupons' => $validated['total_coupons'],
            'min_purchase' => $validated['min_purchase'],
            'max_purchase' => $validated['max_purchase'] ?? null,
            'status' => $request->has('status'),
        ]);

        return redirect()->route('admin.coupons.index')->with('success', 'Coupon updated successfully.');
    }

    public function toggleStatus($id)
    {
        $coupon = Coupon::findOrFail($id);
        $coupon->status = !$coupon->status;
        $coupon->save();

        return redirect()->back()->with('success', 'Coupon status updated successfully.');
    }

    public function destroy($id)
    {
        $coupon = Coupon::findOrFail($id);
        $coupon->delete();

        return redirect()->route('admin.coupons.index')->with('success', 'Coupon deleted successfully.');
    }
}
