<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SalesPerson;
use Illuminate\Http\Request;

class SalesPersonController extends Controller
{
    public function index(Request $request)
    {
        $query = SalesPerson::latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('mobile', 'like', "%{$search}%")
                  ->orWhere('sales_person_code', 'like', "%{$search}%");
            });
        }

        $salesPersons = $query->paginate(15);
        $stores = \App\Models\Store::where('is_active', true)->orderBy('name')->get();

        return view('admin.sales-persons.index', compact('salesPersons', 'stores'));
    }

    public function create()
    {
        $stores = \App\Models\Store::where('is_active', true)->orderBy('name')->get();

        return view('admin.sales-persons.create', compact('stores'));
    }

    public function show(\Illuminate\Http\Request $request, $id)
    {
        $salesPerson = SalesPerson::findOrFail($id);
        $range = $request->get('range', 'this_year');

        $salesQuery = \App\Models\Sale::where('sales_person_id', $salesPerson->id);

        if ($range === 'today') {
            $salesQuery->whereBetween('sale_date', [now()->startOfDay(), now()->endOfDay()]);
        } elseif ($range === 'yesterday') {
            $salesQuery->whereBetween('sale_date', [now()->subDay()->startOfDay(), now()->subDay()->endOfDay()]);
        } elseif ($range === 'last_7_days') {
            $salesQuery->whereBetween('sale_date', [now()->subDays(6)->startOfDay(), now()->endOfDay()]);
        } elseif ($range === 'this_month') {
            $salesQuery->whereBetween('sale_date', [now()->startOfMonth(), now()->endOfMonth()]);
        } elseif ($range === 'this_year') {
            $salesQuery->whereBetween('sale_date', [now()->startOfYear(), now()->endOfYear()]);
        }

        $totalSales = (float) (clone $salesQuery)->sum('grand_total');
        $totalOrders = (int) (clone $salesQuery)->count();
        $recentSales = (clone $salesQuery)->latest('sale_date')->take(15)->get();

        $monthSales = (float) \App\Models\Sale::where('sales_person_id', $salesPerson->id)
            ->whereBetween('sale_date', [now()->startOfMonth(), now()->endOfMonth()])
            ->sum('grand_total');

        $incentivePercent = 0;
        if (is_array($salesPerson->incentives)) {
            foreach ($salesPerson->incentives as $slab) {
                $from = (float) ($slab['target_from'] ?? 0);
                $to = (float) ($slab['target_to'] ?? 0);
                $pct = (float) ($slab['incentive_percent'] ?? 0);
                if ($monthSales >= $from && ($to <= 0 || $monthSales <= $to)) {
                    $incentivePercent = max($incentivePercent, $pct);
                }
            }
        }
        $incentiveAmount = ($monthSales * $incentivePercent) / 100;

        $spSaleIds = (clone $salesQuery)->pluck('id');
        $spProductStats = \App\Models\SaleItem::whereIn('sale_id', $spSaleIds)
            ->whereNotNull('product_id')
            ->selectRaw('product_id, product_name, SUM(quantity) as total_qty, SUM(subtotal) as total_revenue')
            ->groupBy('product_id', 'product_name')
            ->get();

        $productCosts = \App\Models\Product::pluck('purchase_price', 'id');
        $highestSoldProduct = $spProductStats->sortByDesc('total_qty')->first();
        $highestProfitedProduct = $spProductStats->map(function ($row) use ($productCosts) {
            $unitCost = (float) ($productCosts[$row->product_id] ?? 0);
            $row->estimated_profit = $unitCost > 0
                ? ((float) $row->total_revenue - ($unitCost * (float) $row->total_qty))
                : (float) $row->total_revenue;
            return $row;
        })->sortByDesc('estimated_profit')->first();

        return view('admin.sales-persons.show', compact('salesPerson', 'range', 'totalSales', 'totalOrders', 'recentSales', 'incentivePercent', 'incentiveAmount', 'highestSoldProduct', 'highestProfitedProduct'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'sales_person_code' => 'nullable|string|max:50|unique:sales_persons,sales_person_code',
            'name' => 'required|string|max:255',
            'mobile' => 'required|string|max:50',
            'store_id' => 'nullable|exists:stores,id',
            'incentives' => 'nullable|array',
            'incentives.*.target_from' => 'nullable|numeric|min:0',
            'incentives.*.target_to' => 'nullable|numeric|min:0',
            'incentives.*.incentive_percent' => 'nullable|numeric|min:0|max:100',
        ]);

        $incentives = collect($request->input('incentives', []))
            ->filter(fn ($r) => isset($r['target_from']) || isset($r['target_to']) || isset($r['incentive_percent']))
            ->values()
            ->all();

        if (!empty($validated['sales_person_code'])) {
            $code = $validated['sales_person_code'];
        } else {
            $last = SalesPerson::orderBy('id', 'desc')->first();
            $nextNum = 1001;
            if ($last && preg_match('/SP-(\d+)/', $last->sales_person_code, $m)) {
                $nextNum = ((int) $m[1]) + 1;
            }
            $code = 'SP-' . $nextNum;
        }

        SalesPerson::create([
            'created_by' => auth('admin')->id(),
            'store_id' => $validated['store_id'] ?? null,
            'sales_person_code' => $code,
            'name' => $validated['name'],
            'mobile' => $validated['mobile'],
            'status' => $request->has('status'),
            'incentives' => $incentives,
        ]);

        return redirect()->route('admin.sales-persons.index')->with('success', 'Sales person added successfully.');
    }

    public function edit($id)
    {
        $salesPerson = SalesPerson::findOrFail($id);
        $stores = \App\Models\Store::where('is_active', true)->orderBy('name')->get();

        return view('admin.sales-persons.edit', compact('salesPerson', 'stores'));
    }

    public function update(Request $request, $id)
    {
        $sp = SalesPerson::findOrFail($id);

        $validated = $request->validate([
            'sales_person_code' => 'required|string|max:50|unique:sales_persons,sales_person_code,' . $sp->id,
            'name' => 'required|string|max:255',
            'mobile' => 'required|string|max:50',
            'store_id' => 'nullable|exists:stores,id',
            'incentives' => 'nullable|array',
            'incentives.*.target_from' => 'nullable|numeric|min:0',
            'incentives.*.target_to' => 'nullable|numeric|min:0',
            'incentives.*.incentive_percent' => 'nullable|numeric|min:0|max:100',
        ]);

        $incentives = collect($request->input('incentives', []))
            ->filter(fn ($r) => isset($r['target_from']) || isset($r['target_to']) || isset($r['incentive_percent']))
            ->values()
            ->all();

        $sp->update([
            'store_id' => $validated['store_id'] ?? null,
            'sales_person_code' => $validated['sales_person_code'],
            'name' => $validated['name'],
            'mobile' => $validated['mobile'],
            'status' => $request->has('status'),
            'incentives' => $incentives,
        ]);

        return redirect()->route('admin.sales-persons.index')->with('success', 'Sales person updated successfully.');
    }

    public function toggleStatus($id)
    {
        $sp = SalesPerson::findOrFail($id);
        $sp->status = !$sp->status;
        $sp->save();

        return redirect()->back()->with('success', 'Sales person status updated.');
    }

    public function assignStore(Request $request, $id)
    {
        $sp = SalesPerson::findOrFail($id);
        $validated = $request->validate([
            'store_id' => 'nullable|exists:stores,id',
        ]);

        $sp->update(['store_id' => $validated['store_id'] ?? null]);

        return redirect()->route('admin.sales-persons.index')->with('success', 'Store assigned to ' . $sp->name . '.');
    }

    public function destroy($id)
    {
        $sp = SalesPerson::findOrFail($id);
        $sp->delete();

        return redirect()->route('admin.sales-persons.index')->with('success', 'Sales person deleted successfully.');
    }
}
