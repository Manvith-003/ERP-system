<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sale;
use Illuminate\Http\Request;

class SaleController extends Controller
{
    public function index(Request $request)
    {
        $user = auth('admin')->user();
        $isAdmin = $user && ($user->id === 1 || ($user->role && strtolower($user->role->name) === 'administrator'));

        $query = Sale::with(['customer', 'salesPerson', 'creator', 'items'])->latest('sale_date');

        if (auth('store')->check()) {
            $query->where('store_id', auth('store')->id());
        } elseif (!$isAdmin && $user) {
            $query->where('created_by', $user->id);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $posNames = \App\Models\PosCustomer::where('mobile', 'like', "%{$search}%")->pluck('name')->toArray();
            $query->where(function ($q) use ($search, $posNames) {
                $q->where('invoice_number', 'like', "%{$search}%")
                  ->orWhere('customer_name', 'like', "%{$search}%")
                  ->orWhereHas('customer', function ($cq) use ($search) {
                      $cq->where('phone_number', 'like', "%{$search}%");
                  });
                if (!empty($posNames)) {
                    $q->orWhereIn('customer_name', $posNames);
                }
            });
        }

        if ($request->filled('start_date')) {
            $query->whereDate('sale_date', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('sale_date', '<=', $request->end_date);
        }

        $sales = $query->paginate(15)->withQueryString();

        // Sales Analytics (respects store/staff scope & date filter)
        $saleIdsQuery = \App\Models\Sale::query();
        if (auth('store')->check()) {
            $saleIdsQuery->where('store_id', auth('store')->id());
        } elseif (!$isAdmin && $user) {
            $saleIdsQuery->where('created_by', $user->id);
        }
        $range = $request->get('range', 'this_year');
        if ($request->filled('start_date')) {
            $saleIdsQuery->whereDate('sale_date', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $saleIdsQuery->whereDate('sale_date', '<=', $request->end_date);
        }
        if (!$request->filled('start_date') && !$request->filled('end_date')) {
            if ($range === 'today') {
                $saleIdsQuery->whereBetween('sale_date', [now()->startOfDay(), now()->endOfDay()]);
            } elseif ($range === 'yesterday') {
                $saleIdsQuery->whereBetween('sale_date', [now()->subDay()->startOfDay(), now()->subDay()->endOfDay()]);
            } elseif ($range === 'last_7_days') {
                $saleIdsQuery->whereBetween('sale_date', [now()->subDays(6)->startOfDay(), now()->endOfDay()]);
            } elseif ($range === 'this_month') {
                $saleIdsQuery->whereBetween('sale_date', [now()->startOfMonth(), now()->endOfMonth()]);
            } elseif ($range === 'this_year') {
                $saleIdsQuery->whereBetween('sale_date', [now()->startOfYear(), now()->endOfYear()]);
            }
        }
        $filteredSaleIds = $saleIdsQuery->pluck('id');

        $productStats = \App\Models\SaleItem::whereIn('sale_id', $filteredSaleIds)
            ->whereNotNull('product_id')
            ->selectRaw('product_id, product_name, SUM(quantity) as total_qty, SUM(subtotal) as total_revenue')
            ->groupBy('product_id', 'product_name')
            ->get();

        $productCosts = \App\Models\Product::pluck('purchase_price', 'id');

        $bestSelling = $productStats->sortByDesc('total_qty')->take(4)->values();
        $slowMoving = $productStats->sortBy('total_qty')->take(4)->values();

        $soldProductIds = $productStats->pluck('product_id')->filter()->unique()->toArray();
        $nonSelling = \App\Models\Product::where('status', true)
            ->where(function ($q) {
                $q->whereNull('item_code')->orWhere('item_code', 'not like', 'INV-%');
            })
            ->whereNotIn('id', $soldProductIds)
            ->orderBy('name')
            ->take(4)
            ->get();

        $mostProfitable = $productStats->map(function ($row) use ($productCosts) {
            $unitCost = (float) ($productCosts[$row->product_id] ?? 0);
            $row->estimated_profit = $unitCost > 0
                ? ((float) $row->total_revenue - ($unitCost * (float) $row->total_qty))
                : (float) $row->total_revenue;
            $row->is_revenue_fallback = $unitCost <= 0;
            return $row;
        })->sortByDesc('estimated_profit')->take(4)->values();

        return view('admin.sales.index', compact('sales', 'isAdmin', 'range', 'bestSelling', 'slowMoving', 'nonSelling', 'mostProfitable'));
    }

    public function updatePayment(Request $request, $id)
    {
        if (!auth('admin')->check() && !auth('store')->check()) {
            abort(403, 'Unauthorized');
        }

        $sale = Sale::findOrFail($id);
        if (auth('store')->check() && !auth('admin')->check() && (int) $sale->store_id !== (int) auth('store')->id()) {
            abort(403, 'Unauthorized');
        }

        $validated = $request->validate([
            'payment_method' => 'required|string|in:cash,upi,card,bank,split',
            'paid_amount' => 'nullable|numeric|min:0',
            'payment_details' => 'nullable|array',
            'payment_details.*.method' => 'required_with:payment_details|string|in:cash,upi,card,bank',
            'payment_details.*.amount' => 'required_with:payment_details|numeric|min:0',
        ]);

        $paymentDetails = null;
        if ($validated['payment_method'] === 'split') {
            $paymentDetails = array_values(array_filter(
                $validated['payment_details'] ?? [],
                fn ($p) => (float) ($p['amount'] ?? 0) > 0
            ));
            $paidAmount = array_reduce($paymentDetails, fn ($carry, $p) => $carry + (float) $p['amount'], 0.0);
        } else {
            $paidAmount = isset($validated['paid_amount']) ? (float) $validated['paid_amount'] : (float) $sale->grand_total;
        }

        $grandTotal = (float) $sale->grand_total;
        $changeAmount = max(0, $paidAmount - $grandTotal);
        $paymentStatus = $paidAmount >= $grandTotal ? 'paid' : ($paidAmount > 0 ? 'partial' : 'unpaid');

        $sale->update([
            'payment_method' => $validated['payment_method'],
            'payment_details' => $paymentDetails,
            'paid_amount' => $paidAmount,
            'change_amount' => $changeAmount,
            'payment_status' => $paymentStatus,
        ]);

        return back()->with('success', 'Payment details updated successfully.')->with('sales_tab', 'records');
    }

    public function destroy($id)
    {
        if (!auth('admin')->check()) {
            abort(403, 'Only admin can delete sales records.');
        }

        $sale = Sale::findOrFail($id);
        $sale->delete();

        return back()->with('success', 'Sale record deleted successfully.')->with('sales_tab', 'records');
    }
}
