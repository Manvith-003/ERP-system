<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sale;
use App\Models\SalesPerson;
use App\Models\Store;
use Illuminate\Http\Request;

class PerformanceController extends Controller
{
    public function index(Request $request)
    {
        $range = $request->get('range', 'this_year');
        $storeId = $request->get('store_id');
        $salesPersonId = $request->get('sales_person_id');

        $stores = Store::orderBy('name')->get();
        $salesPersonsList = SalesPerson::orderBy('name')->get();

        $dateSalesQuery = Sale::query();
        if ($range === 'today') {
            $dateSalesQuery->whereBetween('sale_date', [now()->startOfDay(), now()->endOfDay()]);
        } elseif ($range === 'yesterday') {
            $dateSalesQuery->whereBetween('sale_date', [now()->subDay()->startOfDay(), now()->subDay()->endOfDay()]);
        } elseif ($range === 'last_7_days') {
            $dateSalesQuery->whereBetween('sale_date', [now()->subDays(6)->startOfDay(), now()->endOfDay()]);
        } elseif ($range === 'this_month') {
            $dateSalesQuery->whereBetween('sale_date', [now()->startOfMonth(), now()->endOfMonth()]);
        } elseif ($range === 'this_year') {
            $dateSalesQuery->whereBetween('sale_date', [now()->startOfYear(), now()->endOfYear()]);
        }

        // Store Performance query (independent of sales_person_id)
        $salesQuery = (clone $dateSalesQuery)->when($storeId, fn ($q) => $q->where('store_id', $storeId));

        // Staff Performance query (independent of store_id)
        $staffSalesQuery = (clone $dateSalesQuery)
            ->whereNotNull('sales_person_id')
            ->when($salesPersonId, fn ($q) => $q->where('sales_person_id', $salesPersonId));

        $totalRevenue = (float) (clone $salesQuery)->sum('grand_total');
        $totalOrders = (int) (clone $salesQuery)->count();
        $avgOrderValue = $totalOrders > 0 ? ($totalRevenue / $totalOrders) : 0;
        $totalDiscount = (float) (clone $salesQuery)->sum('discount_amount');

        // Payment breakdown (Cash, Card, UPI; split payments distributed into their respective modes)
        $paymentTotals = [
            'cash' => ['label' => 'Cash', 'orders' => 0, 'amount' => 0.0],
            'card' => ['label' => 'Card', 'orders' => 0, 'amount' => 0.0],
            'upi'  => ['label' => 'UPI',  'orders' => 0, 'amount' => 0.0],
        ];

        $salesForPayments = (clone $salesQuery)->select('payment_method', 'payment_details', 'grand_total')->get();
        foreach ($salesForPayments as $saleRow) {
            $method = strtolower((string) ($saleRow->payment_method ?? 'cash'));
            if ($method === 'split' && is_array($saleRow->payment_details) && count($saleRow->payment_details) > 0) {
                foreach ($saleRow->payment_details as $part) {
                    $partMethod = strtolower((string) ($part['method'] ?? 'cash'));
                    $partAmount = (float) ($part['amount'] ?? 0);
                    if ($partAmount > 0 && isset($paymentTotals[$partMethod])) {
                        $paymentTotals[$partMethod]['amount'] += $partAmount;
                        $paymentTotals[$partMethod]['orders']++;
                    }
                }
            } else {
                $target = isset($paymentTotals[$method]) ? $method : 'cash';
                $paymentTotals[$target]['amount'] += (float) $saleRow->grand_total;
                $paymentTotals[$target]['orders']++;
            }
        }

        $paymentBreakdown = collect($paymentTotals)->map(fn ($item) => (object) [
            'payment_method' => $item['label'],
            'orders_count'   => $item['orders'],
            'total_amount'   => $item['amount'],
        ])->values();

        // Store-wise performance
        $storeStats = ($storeId ? $stores->where('id', $storeId) : $stores)->map(function ($st) use ($salesQuery, $totalRevenue) {
            $q = (clone $salesQuery)->where('store_id', $st->id);
            $rev = (float) $q->sum('grand_total');
            $orders = (int) $q->count();
            return (object) [
                'id' => $st->id,
                'name' => $st->name,
                'code' => $st->code,
                'orders' => $orders,
                'revenue' => $rev,
                'share' => $totalRevenue > 0 ? round(($rev / $totalRevenue) * 100, 1) : 0,
            ];
        })->sortByDesc('revenue')->values();

        // Sales Person performance (independent of store_id)
        $spQuery = SalesPerson::with('store')->orderBy('name');
        if ($salesPersonId) {
            $spQuery->where('id', $salesPersonId);
        }

        $staffStats = $spQuery->get()->map(function ($sp) use ($staffSalesQuery) {
            $q = (clone $staffSalesQuery)->where('sales_person_id', $sp->id);
            $rev = (float) $q->sum('grand_total');
            $orders = (int) $q->count();

            $monthSales = (float) Sale::where('sales_person_id', $sp->id)
                ->whereBetween('sale_date', [now()->startOfMonth(), now()->endOfMonth()])
                ->sum('grand_total');

            $pct = 0;
            $fallbackPct = 0;
            if (is_array($sp->incentives)) {
                foreach ($sp->incentives as $slab) {
                    $from = (float) ($slab['target_from'] ?? 0);
                    $to = (float) ($slab['target_to'] ?? 0);
                    $slabPct = (float) ($slab['incentive_percent'] ?? 0);
                    if ($monthSales >= $from && ($to <= 0 || $monthSales <= $to)) {
                        $pct = max($pct, $slabPct);
                    }
                    if ($monthSales >= $from) {
                        $fallbackPct = max($fallbackPct, $slabPct);
                    }
                }
            }
            if ($pct <= 0) {
                $pct = $fallbackPct;
            }

            return (object) [
                'id' => $sp->id,
                'name' => $sp->name,
                'code' => $sp->sales_person_code,
                'store_name' => $sp->store?->name ?? 'Unassigned',
                'orders' => $orders,
                'revenue' => $rev,
                'incentive_percent' => $pct,
                'incentive_amount' => ($monthSales * $pct) / 100,
            ];
        })->sortByDesc('revenue')->values();

        $topPerformer = $staffStats->first();
        $totalStaffSales = (float) $staffStats->sum('revenue');
        $totalIncentives = (float) $staffStats->sum('incentive_amount');
        $totalStaffOrders = (int) $staffStats->sum('orders');

        $staffSaleIds = (clone $staffSalesQuery)->pluck('id');
        $totalStaffProductsSold = (int) \App\Models\SaleItem::whereIn('sale_id', $staffSaleIds)->sum('quantity');
        $staffHighestSoldItem = \App\Models\SaleItem::whereIn('sale_id', $staffSaleIds)
            ->whereNotNull('product_id')
            ->selectRaw('product_id, product_name, SUM(quantity) as total_qty')
            ->groupBy('product_id', 'product_name')
            ->orderByDesc('total_qty')
            ->first();

        // Product performance metrics (filtered by range, store, sales person)
        $filteredSaleIds = (clone $salesQuery)->pluck('id');
        $totalProductsSold = (int) \App\Models\SaleItem::whereIn('sale_id', $filteredSaleIds)->sum('quantity');

        $perfProductStats = \App\Models\SaleItem::whereIn('sale_id', $filteredSaleIds)
            ->whereNotNull('product_id')
            ->selectRaw('product_id, product_name, SUM(quantity) as total_qty, SUM(subtotal) as total_revenue')
            ->groupBy('product_id', 'product_name')
            ->get();

        $productCosts = \App\Models\Product::pluck('purchase_price', 'id');
        $highestSoldProduct = $perfProductStats->sortByDesc('total_qty')->first();
        $lowestSoldProduct = $perfProductStats->sortBy('total_qty')->first();

        $byProductId = $perfProductStats->keyBy('product_id');
        $byProductName = $perfProductStats->keyBy('product_name');

        $productSalesList = collect();
        foreach (\App\Models\Product::orderBy('name')->get() as $product) {
            $variants = is_array($product->variants) ? $product->variants : [];
            if (count($variants) > 0) {
                foreach ($variants as $variant) {
                    $vName = is_array($variant) ? ($variant['size_name'] ?? $variant['name'] ?? $variant['variant_name'] ?? '') : ($variant->size_name ?? $variant->name ?? $variant->variant_name ?? '');
                    $displayName = $vName !== '' ? ($product->name . ' (' . $vName . ')') : $product->name;
                    $stat = $byProductName->get($displayName);
                    $productSalesList->push((object) [
                        'product_name' => $displayName,
                        'total_qty' => (int) ($stat->total_qty ?? 0),
                        'total_revenue' => (float) ($stat->total_revenue ?? 0),
                    ]);
                }
            } else {
                $stat = $byProductId->get($product->id) ?? $byProductName->get($product->name);
                $productSalesList->push((object) [
                    'product_name' => $product->name,
                    'total_qty' => (int) ($stat->total_qty ?? 0),
                    'total_revenue' => (float) ($stat->total_revenue ?? 0),
                ]);
            }
        }
        $productSalesList = $productSalesList->sortByDesc('total_qty')->values();
        $highestProfitProduct = $perfProductStats->map(function ($row) use ($productCosts) {
            $unitCost = (float) ($productCosts[$row->product_id] ?? 0);
            $row->estimated_profit = $unitCost > 0
                ? ((float) $row->total_revenue - ($unitCost * (float) $row->total_qty))
                : (float) $row->total_revenue;
            return $row;
        })->sortByDesc('estimated_profit')->first();

        return view('admin.performance.index', compact(
            'range',
            'storeId',
            'salesPersonId',
            'stores',
            'salesPersonsList',
            'totalRevenue',
            'totalOrders',
            'avgOrderValue',
            'totalDiscount',
            'paymentBreakdown',
            'storeStats',
            'staffStats',
            'topPerformer',
            'totalStaffSales',
            'totalIncentives',
            'totalStaffOrders',
            'totalStaffProductsSold',
            'staffHighestSoldItem',
            'totalProductsSold',
            'highestSoldProduct',
            'lowestSoldProduct',
            'highestProfitProduct',
            'productSalesList'
        ));
    }
}
