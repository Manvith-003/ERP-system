<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CouponController extends Controller
{
    public function index(Request $request)
    {
        $query = Coupon::latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%");
            });
        }

        $coupons = $query->paginate(15);

        return view('admin.coupons.index', compact('coupons'));
    }

    public function store(Request $request)
    {
        Coupon::create($this->validateAndBuildPayload($request));

        return redirect()->route('admin.coupons.index')->with('success', 'Coupon created successfully.');
    }

    public function update(Request $request, $id)
    {
        $coupon = Coupon::findOrFail($id);
        $coupon->update($this->validateAndBuildPayload($request, $coupon->id));

        return redirect()->route('admin.coupons.index')->with('success', 'Coupon updated successfully.');
    }

    /**
     * Validate coupon request input and build the normalized model payload.
     */
    private function validateAndBuildPayload(Request $request, ?int $ignoreId = null): array
    {
        $codeInput = trim((string) $request->input('code', ''));
        $request->merge(['code' => $codeInput !== '' ? strtoupper($codeInput) : null]);

        $discountType = $request->input('discount_type', 'percentage');

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => ['nullable', 'string', 'max:50', Rule::unique('coupons', 'code')->ignore($ignoreId)],
            'discount_type' => 'required|in:percentage,flat',
            'discount_value' => [
                'required',
                'numeric',
                'min:0.01',
                $discountType === 'percentage' ? 'max:100' : 'max:99999999.99',
            ],
            'expiry_date' => 'required|date',
            'total_coupons' => 'required|integer|min:1',
            'min_purchase' => 'required|numeric|min:0',
            'max_purchase' => 'nullable|numeric|min:0|gte:min_purchase',
        ]);

        return [
            'name' => $validated['name'],
            'code' => $validated['code'] ?? null,
            'discount_type' => $validated['discount_type'],
            'discount_percentage' => $validated['discount_type'] === 'percentage' ? $validated['discount_value'] : 0,
            'discount_amount' => $validated['discount_type'] === 'flat' ? $validated['discount_value'] : null,
            'expiry_date' => $validated['expiry_date'],
            'total_coupons' => $validated['total_coupons'],
            'min_purchase' => $validated['min_purchase'],
            'max_purchase' => $validated['max_purchase'] ?? null,
            'status' => $request->has('status'),
            'show_in_pos' => $request->boolean('show_in_pos'),
        ];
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
