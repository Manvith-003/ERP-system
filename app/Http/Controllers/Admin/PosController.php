<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BulkProduct;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Offer;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\StockHistory;
use App\Models\Tax;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PosController extends Controller
{
    public function index()
    {
        $categories = Category::where('status', true)->get();
        $customers = Customer::where('status', true)->get();
        $taxes = Tax::all();

        $bulkRemainingMap = auth('store')->check()
            ? \App\Models\StoreStock::where('store_id', auth('store')->id())->pluck('quantity', 'bulk_product_id')
            : BulkProduct::pluck('remaining_ml', 'id');

        $products = Product::where('status', true)
            ->where('product_type', '!=', 'custom')
            ->where(function ($q) {
                $q->whereNull('item_code')->orWhere('item_code', 'not like', 'INV-%');
            })
            ->with(['category', 'brand', 'oilBulk', 'essenceBulk'])
            ->get()
            ->map(function ($p) use ($bulkRemainingMap) {
                $variants = is_array($p->variants) ? $p->variants : [];

                if (($p->product_type ?? 'single') === 'variant' && !empty($variants)) {
                    $totalVariantStock = 0;
                    foreach ($variants as &$v) {
                        $vIsBulk = !empty($v['oil_bulk_id']) || !empty($v['essence_bulk_id']);
                        if ($vIsBulk) {
                            $vPossible = [];
                            if (!empty($v['oil_bulk_id']) && (float) ($v['oil_ml_per_unit'] ?? 0) > 0) {
                                $oilAvail = (float) ($bulkRemainingMap[$v['oil_bulk_id']] ?? 0);
                                $vPossible[] = (int) floor($oilAvail / (float) $v['oil_ml_per_unit']);
                            }
                            if (!empty($v['essence_bulk_id']) && (float) ($v['essence_ml_per_unit'] ?? 0) > 0) {
                                $essenceAvail = (float) ($bulkRemainingMap[$v['essence_bulk_id']] ?? 0);
                                $vPossible[] = (int) floor($essenceAvail / (float) $v['essence_ml_per_unit']);
                            }
                            $vUnits = !empty($vPossible) ? min($vPossible) : 0;
                            $v['total_units'] = $vUnits;
                            $v['opening_stock'] = $vUnits;
                        } else {
                            $vUnits = (int) ($v['total_units'] ?? $v['opening_stock'] ?? 0);
                        }
                        $totalVariantStock += $vUnits;
                    }
                    unset($v);
                    $stock = $totalVariantStock;
                } else {
                    $isBulkRecipe = (bool) ($p->oil_bulk_id || $p->essence_bulk_id);
                    if ($isBulkRecipe) {
                        $possible = [];
                        if ($p->oil_bulk_id && (float) $p->oil_ml_per_unit > 0) {
                            $oilAvail = (float) ($bulkRemainingMap[$p->oil_bulk_id] ?? 0);
                            $possible[] = (int) floor($oilAvail / (float) $p->oil_ml_per_unit);
                        }
                        if ($p->essence_bulk_id && (float) $p->essence_ml_per_unit > 0) {
                            $essenceAvail = (float) ($bulkRemainingMap[$p->essence_bulk_id] ?? 0);
                            $possible[] = (int) floor($essenceAvail / (float) $p->essence_ml_per_unit);
                        }
                        $stock = !empty($possible) ? min($possible) : 0;
                    } elseif ($p->product_type === 'atomizer' && ($p->bulk_product_id || (!empty($p->bulk_items) && is_array($p->bulk_items)))) {
                        $possible = [];
                        if ($p->bulk_product_id) {
                            $perUnit = (float) $p->ml_per_unit > 0 ? (float) $p->ml_per_unit : 1;
                            $avail = (float) ($bulkRemainingMap[$p->bulk_product_id] ?? 0);
                            $possible[] = (int) floor($avail / $perUnit);
                        }
                        if (!empty($p->bulk_items) && is_array($p->bulk_items)) {
                            foreach ($p->bulk_items as $bKey => $bItem) {
                                $bpId = !empty($bItem['bulk_product_id']) ? (int) $bItem['bulk_product_id'] : (!empty($bItem['selected']) ? (int) $bKey : 0);
                                $bQty = isset($bItem['qty']) ? (float) $bItem['qty'] : 0;
                                if ($bpId > 0 && $bQty > 0) {
                                    $itemAvail = (float) ($bulkRemainingMap[$bpId] ?? 0);
                                    $possible[] = (int) floor($itemAvail / $bQty);
                                }
                            }
                        }
                        $stock = !empty($possible) ? min($possible) : (int) ($p->opening_stock ?? 0);
                    } else {
                        $stock = (int) ($p->opening_stock ?? 0);
                    }
                }

                return [
                    'id' => $p->id,
                    'name' => $p->name,
                    'item_code' => $p->item_code,
                    'category_id' => $p->category_id,
                    'category_name' => $p->category ? $p->category->name : 'General',
                    'sales_price' => (float) ($p->sales_price ?? 0),
                    'discount' => (float) ($p->discount ?? 0),
                    'ml_per_unit' => (float) ($p->ml_per_unit ?? 0),
                    'stock' => $stock,
                    'product_type' => $p->product_type ?? 'single',
                    'variants' => $variants,
                    'image' => $p->image ? asset('storage/' . $p->image) : null,
                ];
            });

        $recentSales = Sale::with('items')->latest()->take(10)->get();
        $offers = Offer::where('status', true)->orderBy('buy_qty')->get();
        $coupons = \App\Models\Coupon::where('status', true)
            ->where('show_in_pos', true)
            ->whereDate('expiry_date', '>=', now()->toDateString())
            ->whereColumn('used_coupons', '<', 'total_coupons')
            ->orderBy('discount_percentage', 'desc')
            ->get();
        $salesPersonsQuery = \App\Models\SalesPerson::where('status', true)->orderBy('name');
        if (auth('store')->check()) {
            $salesPersonsQuery->where('store_id', auth('store')->id());
        }
        $salesPersons = $salesPersonsQuery->get();
        $carryBags = BulkProduct::with('unit')->where('status', true)->where('type', 'carry_bag')->orderBy('name')->get();
        $bulkSolvents = BulkProduct::with('unit')->where('status', true)->where('type', 'solvent')->orderBy('name')->get();
        $bulkEssences = BulkProduct::with('unit')->where('status', true)->whereIn('type', ['essence', 'oil'])->orderBy('name')->get();
        $bulkItemsList = BulkProduct::with('unit')->where('status', true)->where('type', 'items')->orderBy('name')->get();
        $customProducts = Product::where('status', true)
            ->where('product_type', 'custom')
            ->orderBy('ml_per_unit')
            ->get(['id', 'name', 'ml_per_unit', 'bulk_items']);

        return view('admin.pos.index', compact('categories', 'customers', 'taxes', 'products', 'recentSales', 'offers', 'coupons', 'salesPersons', 'carryBags', 'bulkSolvents', 'bulkEssences', 'bulkItemsList', 'bulkRemainingMap', 'customProducts'));
    }

    /**
     * Validate and return an active coupon by its code for POS checkout.
     */
    public function applyCoupon(Request $request)
    {
        $code = strtoupper(trim((string) $request->input('code', '')));
        $subtotal = (float) $request->input('subtotal', 0);

        if ($code === '') {
            return response()->json(['valid' => false, 'message' => 'Please enter a coupon code.'], 422);
        }

        $coupon = \App\Models\Coupon::where('status', true)
            ->whereRaw('UPPER(code) = ?', [$code])
            ->whereDate('expiry_date', '>=', now()->toDateString())
            ->whereColumn('used_coupons', '<', 'total_coupons')
            ->first();

        if (!$coupon) {
            return response()->json(['valid' => false, 'message' => 'Invalid, expired, or exhausted coupon code.'], 404);
        }

        $minPurchase = (float) $coupon->min_purchase;
        $maxPurchase = $coupon->max_purchase !== null ? (float) $coupon->max_purchase : null;

        if ($subtotal < $minPurchase) {
            return response()->json([
                'valid' => false,
                'message' => 'Minimum purchase of Rs ' . number_format($minPurchase, 2) . ' required for ' . ($coupon->code ?: $coupon->name),
            ], 422);
        }

        if ($maxPurchase !== null && $subtotal > $maxPurchase) {
            return response()->json([
                'valid' => false,
                'message' => 'Maximum purchase of Rs ' . number_format($maxPurchase, 2) . ' exceeded for ' . ($coupon->code ?: $coupon->name),
            ], 422);
        }

        $discountType = $coupon->discount_type ?? 'percentage';
        $discountValue = $discountType === 'flat'
            ? (float) ($coupon->discount_amount ?? 0)
            : (float) $coupon->discount_percentage;

        return response()->json([
            'valid' => true,
            'coupon' => [
                'id' => $coupon->id,
                'name' => $coupon->code ?: $coupon->name,
                'type' => $discountType,
                'discount' => $discountValue,
                'min' => $minPurchase,
                'max' => $maxPurchase,
            ],
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'nullable|exists:customers,id',
            'customer_name' => 'nullable|string|max:255',
            'customer_type' => 'nullable|in:walk_in,online',
            'customer_mobile' => 'nullable|string|max:30',
            'sales_person_id' => 'nullable|integer',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'nullable|exists:products,id',
            'items.*.is_custom' => 'nullable|boolean',
            'items.*.custom_name' => 'nullable|string|max:255',
            'items.*.custom_price' => 'nullable|numeric|min:0',
            'items.*.solvent_id' => 'nullable|exists:bulk_products,id',
            'items.*.solvent_ml' => 'nullable|numeric|min:0',
            'items.*.essences' => 'nullable|array',
            'items.*.bulk_items' => 'nullable|array',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.variant_index' => 'nullable|integer|min:0',
            'tax_rate' => 'nullable|numeric|min:0',
            'discount_rate' => 'nullable|numeric|min:0',
            'shipping_cost' => 'nullable|numeric|min:0',
            'paid_amount' => 'nullable|numeric|min:0',
            'offer_id' => 'nullable|exists:offers,id',
            'coupon_id' => 'nullable|exists:coupons,id',
            'payment_method' => 'nullable|string|in:cash,card,upi,bank,split',
            'payment_details' => 'nullable|array',
            'payment_details.*.method' => 'required_with:payment_details|string|in:cash,card,upi,bank',
            'payment_details.*.amount' => 'required_with:payment_details|numeric|min:0',
            'notes' => 'nullable|string|max:1000',
            'is_gift_hamper' => 'nullable|boolean',
            'carry_bag_id' => 'nullable|exists:bulk_products,id',
            'carry_bag_qty' => 'nullable|numeric|min:0',
        ]);

        DB::beginTransaction();
        try {
            $customerName = trim((string) ($validated['customer_name'] ?? '')) ?: 'Walk In Customer';
            $customerMobile = trim((string) ($validated['customer_mobile'] ?? '')) ?: null;
            if (!empty($validated['customer_id'])) {
                $cust = Customer::find($validated['customer_id']);
                if ($cust) {
                    $customerName = $cust->name;
                }
            }

            if ($customerMobile) {
                \App\Models\PosCustomer::firstOrCreate(
                    ['mobile' => $customerMobile, 'store_id' => auth('store')->id()],
                    ['name' => $customerName]
                );
            } elseif ($customerName !== 'Walk In Customer') {
                \App\Models\PosCustomer::firstOrCreate([
                    'name' => $customerName,
                    'mobile' => null,
                    'store_id' => auth('store')->id(),
                ]);
            }

            $subtotalSum = 0;
            $itemsData = [];
            $customSummaryLines = [];

            foreach ($validated['items'] as $item) {
                $qty = (int) $item['quantity'];

                if (!empty($item['is_custom'])) {
                    $cName = trim($item['custom_name'] ?? 'Custom Perfume');
                    $cPrice = (float) ($item['custom_price'] ?? 0);
                    $rowSubtotal = $cPrice * $qty;
                    $subtotalSum += $rowSubtotal;

                    $itemsData[] = [
                        'product_id' => null,
                        'product_name' => $cName,
                        'item_code' => 'CUSTOM',
                        'quantity' => $qty,
                        'unit_price' => $cPrice,
                        'subtotal' => $rowSubtotal,
                    ];

                    $parts = [];
                    if (!empty($item['solvent_id']) && (float) ($item['solvent_ml'] ?? 0) > 0) {
                        $sol = BulkProduct::with('unit')->find((int) $item['solvent_id']);
                        $solUnit = $sol?->unit?->short_name ?? 'ml';
                        $parts[] = ($sol?->name ?? 'Solvent') . ': ' . ((float) $item['solvent_ml'] * $qty) . ' ' . $solUnit;
                        $this->deductBulkStock((int) $item['solvent_id'], (float) $item['solvent_ml'] * $qty, $cName, 'Custom Solvent');
                    }

                    if (!empty($item['essences']) && is_array($item['essences'])) {
                        foreach ($item['essences'] as $ess) {
                            $essId = (int) ($ess['bulk_id'] ?? 0);
                            $essMl = (float) ($ess['ml'] ?? 0);
                            if ($essId > 0 && $essMl > 0) {
                                $eb = BulkProduct::with('unit')->find($essId);
                                $ebUnit = $eb?->unit?->short_name ?? 'ml';
                                $parts[] = ($eb?->name ?? 'Essence') . ': ' . ($essMl * $qty) . ' ' . $ebUnit;
                                $this->deductBulkStock($essId, $essMl * $qty, $cName, 'Custom Essence');
                            }
                        }
                    }

                    if (!empty($item['bulk_items']) && is_array($item['bulk_items'])) {
                        foreach ($item['bulk_items'] as $bi) {
                            $biId = (int) ($bi['bulk_id'] ?? 0);
                            $biQty = (float) ($bi['qty'] ?? 0);
                            if ($biId > 0 && $biQty > 0) {
                                $bb = BulkProduct::with('unit')->find($biId);
                                $bbUnit = $bb?->unit?->short_name ?? 'pc';
                                $parts[] = ($bb?->name ?? 'Item') . ': ' . ($biQty * $qty) . ' ' . $bbUnit;
                                $this->deductBulkStock($biId, $biQty * $qty, $cName, 'Custom Item');
                            }
                        }
                    }

                    if (!empty($parts)) {
                        $customSummaryLines[] = $cName . ' => ' . implode(', ', $parts);
                    }

                    continue;
                }

                $product = Product::findOrFail($item['product_id']);
                $vIdx = isset($item['variant_index']) ? (int) $item['variant_index'] : null;

                if ($request->boolean('is_gift_hamper') && !$this->isGiftHamperEligible($product, $vIdx)) {
                    throw new \Exception("Only 100ml products and Atomizers can be selected for a Gift Hamper.");
                }

                if ($vIdx !== null && $product->product_type === 'variant' && is_array($product->variants) && isset($product->variants[$vIdx])) {
                    $variants = $product->variants;
                    $v = $variants[$vIdx];
                    $vUnits = (int) ($v['total_units'] ?? $v['opening_stock'] ?? 0);

                    $vIsBulk = !empty($v['oil_bulk_id']) || !empty($v['essence_bulk_id']);

                    if ($vIsBulk) {
                        if (!empty($v['oil_bulk_id']) && (float) ($v['oil_ml_per_unit'] ?? 0) > 0) {
                            $oilBulk = BulkProduct::lockForUpdate()->find($v['oil_bulk_id']);
                            $oilReq = (float) $v['oil_ml_per_unit'] * $qty;
                            if (!$oilBulk || (float) $oilBulk->remaining_ml < $oilReq) {
                                $avail = $oilBulk ? (float) $oilBulk->remaining_ml : 0;
                                throw new \Exception("Insufficient Solvent bulk stock for {$product->name} ({$v['size_name']}). Available: {$avail} ml, Required: {$oilReq} ml.");
                            }
                        }
                        if (!empty($v['essence_bulk_id']) && (float) ($v['essence_ml_per_unit'] ?? 0) > 0) {
                            $essenceBulk = BulkProduct::lockForUpdate()->find($v['essence_bulk_id']);
                            $essenceReq = (float) $v['essence_ml_per_unit'] * $qty;
                            if (!$essenceBulk || (float) $essenceBulk->remaining_ml < $essenceReq) {
                                $avail = $essenceBulk ? (float) $essenceBulk->remaining_ml : 0;
                                throw new \Exception("Insufficient Essence bulk stock for {$product->name} ({$v['size_name']}). Available: {$avail} ml, Required: {$essenceReq} ml.");
                            }
                        }
                    } elseif ($vUnits < $qty) {
                        throw new \Exception("Insufficient stock for {$product->name} ({$v['size_name']}). Available: {$vUnits}");
                    }

                    $price = (float) ($v['sales_price'] ?? $product->sales_price);
                    $rowSubtotal = $price * $qty;
                    $subtotalSum += $rowSubtotal;

                    $itemsData[] = [
                        'product_id' => $product->id,
                        'product_name' => $product->name . ' (' . ($v['size_name'] ?? 'Variant') . ')',
                        'item_code' => $v['item_code'] ?? $product->item_code,
                        'quantity' => $qty,
                        'unit_price' => $price,
                        'subtotal' => $rowSubtotal,
                    ];

                    $vParts = [];
                    if ($vIsBulk) {
                        if (!empty($v['oil_bulk_id']) && (float) ($v['oil_ml_per_unit'] ?? 0) > 0) {
                            $ob = BulkProduct::with('unit')->find($v['oil_bulk_id']);
                            $vParts[] = ($ob?->name ?? 'Solvent') . ': ' . ((float) $v['oil_ml_per_unit'] * $qty) . ' ' . ($ob?->unit?->short_name ?? 'ml');
                            $this->deductBulkStock($v['oil_bulk_id'], (float) $v['oil_ml_per_unit'] * $qty, $product->name . ' (' . ($v['size_name'] ?? 'Variant') . ')', 'Solvent');
                        }
                        if (!empty($v['essence_bulk_id']) && (float) ($v['essence_ml_per_unit'] ?? 0) > 0) {
                            $eb = BulkProduct::with('unit')->find($v['essence_bulk_id']);
                            $vParts[] = ($eb?->name ?? 'Essence') . ': ' . ((float) $v['essence_ml_per_unit'] * $qty) . ' ' . ($eb?->unit?->short_name ?? 'ml');
                            $this->deductBulkStock($v['essence_bulk_id'], (float) $v['essence_ml_per_unit'] * $qty, $product->name . ' (' . ($v['size_name'] ?? 'Variant') . ')', 'Essence');
                        }
                    } else {
                        $newVUnits = $vUnits - $qty;
                        $vMlPerUnit = (float) ($v['ml_per_unit'] ?? 0);
                        $variants[$vIdx]['total_units'] = $newVUnits;
                        if ($vMlPerUnit > 0) {
                            $variants[$vIdx]['total_ml'] = $newVUnits * $vMlPerUnit;
                        }
                        $product->variants = $variants;
                        $product->opening_stock = max(0, (int) $product->opening_stock - $qty);
                        $product->save();
                    }

                    $vBulkItems = !empty($v['bulk_items']) && is_array($v['bulk_items']) ? $v['bulk_items'] : ($product->bulk_items ?? []);
                    if (!empty($vBulkItems) && is_array($vBulkItems)) {
                        foreach ($vBulkItems as $bKey => $bItem) {
                            $bpId = !empty($bItem['bulk_product_id']) ? (int) $bItem['bulk_product_id'] : (!empty($bItem['selected']) ? (int) $bKey : 0);
                            $bQty = isset($bItem['qty']) ? (float) $bItem['qty'] : 0;
                            if ($bpId > 0 && $bQty > 0) {
                                $bb = BulkProduct::with('unit')->find($bpId);
                                $vParts[] = ($bb?->name ?? 'Item') . ': ' . ($bQty * $qty) . ' ' . ($bb?->unit?->short_name ?? 'pc');
                                $this->deductBulkStock($bpId, $bQty * $qty, $product->name . ' (' . ($v['size_name'] ?? 'Variant') . ')', 'Item');
                            }
                        }
                    }

                    if (!empty($vParts)) {
                        $customSummaryLines[] = $product->name . ' (' . ($v['size_name'] ?? 'Variant') . ') => ' . implode(', ', $vParts);
                    }
                } else {
                    $isBulkRecipe = (bool) ($product->oil_bulk_id || $product->essence_bulk_id);

                    if ($isBulkRecipe) {
                        if ($product->oil_bulk_id && (float) $product->oil_ml_per_unit > 0) {
                            $oilBulk = BulkProduct::lockForUpdate()->find($product->oil_bulk_id);
                            $oilReq = (float) $product->oil_ml_per_unit * $qty;
                            if (!$oilBulk || (float) $oilBulk->remaining_ml < $oilReq) {
                                $avail = $oilBulk ? (float) $oilBulk->remaining_ml : 0;
                                throw new \Exception("Insufficient Oil bulk stock for {$product->name}. Available: {$avail} ml, Required: {$oilReq} ml.");
                            }
                        }
                        if ($product->essence_bulk_id && (float) $product->essence_ml_per_unit > 0) {
                            $essenceBulk = BulkProduct::lockForUpdate()->find($product->essence_bulk_id);
                            $essenceReq = (float) $product->essence_ml_per_unit * $qty;
                            if (!$essenceBulk || (float) $essenceBulk->remaining_ml < $essenceReq) {
                                $avail = $essenceBulk ? (float) $essenceBulk->remaining_ml : 0;
                                throw new \Exception("Insufficient Essence bulk stock for {$product->name}. Available: {$avail} ml, Required: {$essenceReq} ml.");
                            }
                        }
                    } elseif ($product->product_type === 'atomizer' && ($product->bulk_product_id || (!empty($product->bulk_items) && is_array($product->bulk_items)))) {
                        if ($product->bulk_product_id) {
                            $perUnit = (float) $product->ml_per_unit > 0 ? (float) $product->ml_per_unit : 1;
                            $reqMl = $perUnit * $qty;
                            if (auth('store')->check()) {
                                $stStock = \App\Models\StoreStock::lockForUpdate()
                                    ->where('store_id', auth('store')->id())
                                    ->where('bulk_product_id', $product->bulk_product_id)
                                    ->first();
                                $avail = $stStock ? (float) $stStock->quantity : 0;
                            } else {
                                $atomBulk = BulkProduct::lockForUpdate()->find($product->bulk_product_id);
                                $avail = $atomBulk ? (float) $atomBulk->remaining_ml : 0;
                            }
                            if ($avail < $reqMl) {
                                throw new \Exception("Insufficient Atomizer bulk stock for {$product->name}. Available: {$avail} ml, Required: {$reqMl} ml.");
                            }
                        }
                        if (!empty($product->bulk_items) && is_array($product->bulk_items)) {
                            foreach ($product->bulk_items as $bKey => $bItem) {
                                $bpId = !empty($bItem['bulk_product_id']) ? (int) $bItem['bulk_product_id'] : (!empty($bItem['selected']) ? (int) $bKey : 0);
                                $bQty = isset($bItem['qty']) ? (float) $bItem['qty'] : 0;
                                if ($bpId > 0 && $bQty > 0) {
                                    $reqItemQty = $bQty * $qty;
                                    if (auth('store')->check()) {
                                        $stStock = \App\Models\StoreStock::lockForUpdate()
                                            ->where('store_id', auth('store')->id())
                                            ->where('bulk_product_id', $bpId)
                                            ->first();
                                        $avail = $stStock ? (float) $stStock->quantity : 0;
                                    } else {
                                        $itemBulk = BulkProduct::lockForUpdate()->find($bpId);
                                        $avail = $itemBulk ? (float) $itemBulk->remaining_ml : 0;
                                    }
                                    if ($avail < $reqItemQty) {
                                        $itemName = BulkProduct::find($bpId)?->name ?? "Bulk #{$bpId}";
                                        throw new \Exception("Insufficient bulk item stock ({$itemName}) for {$product->name}. Available: {$avail}, Required: {$reqItemQty}.");
                                    }
                                }
                            }
                        }
                    } elseif (($product->opening_stock ?? 0) < $qty) {
                        throw new \Exception("Insufficient stock for {$product->name}. Available: {$product->opening_stock}");
                    }

                    $price = ($request->boolean('is_gift_hamper') && $product->product_type === 'atomizer')
                        ? 0.0
                        : (float) $product->sales_price;
                    $rowSubtotal = $price * $qty;
                    $subtotalSum += $rowSubtotal;

                    $itemsData[] = [
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'item_code' => $product->item_code,
                        'quantity' => $qty,
                        'unit_price' => $price,
                        'subtotal' => $rowSubtotal,
                    ];

                    // Decrement product stock only for non-bulk-recipe products
                    if (!$isBulkRecipe && $product->product_type !== 'atomizer') {
                        $product->decrement('opening_stock', $qty);
                    }

                    // Deduct from linked Bulk stock on POS sale
                    $stdParts = [];
                    if ($product->oil_bulk_id && (float) $product->oil_ml_per_unit > 0) {
                        $ob = BulkProduct::with('unit')->find($product->oil_bulk_id);
                        $stdParts[] = ($ob?->name ?? 'Solvent') . ': ' . ((float) $product->oil_ml_per_unit * $qty) . ' ' . ($ob?->unit?->short_name ?? 'ml');
                        $this->deductBulkStock($product->oil_bulk_id, (float) $product->oil_ml_per_unit * $qty, $product->name, 'Oil');
                    }
                    if ($product->essence_bulk_id && (float) $product->essence_ml_per_unit > 0) {
                        $eb = BulkProduct::with('unit')->find($product->essence_bulk_id);
                        $stdParts[] = ($eb?->name ?? 'Essence') . ': ' . ((float) $product->essence_ml_per_unit * $qty) . ' ' . ($eb?->unit?->short_name ?? 'ml');
                        $this->deductBulkStock($product->essence_bulk_id, (float) $product->essence_ml_per_unit * $qty, $product->name, 'Essence');
                    } elseif (!$product->oil_bulk_id && $product->bulk_product_id && ($product->product_type === 'atomizer' || (float) $product->ml_per_unit > 0)) {
                        $perUnit = (float) $product->ml_per_unit > 0 ? (float) $product->ml_per_unit : 1;
                        if ($product->product_type === 'atomizer') {
                            $ab = BulkProduct::with('unit')->find($product->bulk_product_id);
                            $stdParts[] = ($ab?->name ?? 'Atomizer') . ': ' . ($perUnit * $qty) . ' ' . ($ab?->unit?->short_name ?? 'pc');
                            $this->deductBulkStock($product->bulk_product_id, $perUnit * $qty, $product->name, 'Atomizer');
                        } else {
                            $bulk = BulkProduct::lockForUpdate()->find($product->bulk_product_id);
                            if ($bulk && (float) $bulk->reserved_ml > 0) {
                                $this->deductBulkStock($product->bulk_product_id, (float) $product->ml_per_unit * $qty, $product->name, 'Bulk');
                            }
                        }
                    }

                    if (!empty($product->bulk_items) && is_array($product->bulk_items)) {
                        foreach ($product->bulk_items as $bKey => $bItem) {
                            $bpId = !empty($bItem['bulk_product_id']) ? (int) $bItem['bulk_product_id'] : (!empty($bItem['selected']) ? (int) $bKey : 0);
                            $bQty = isset($bItem['qty']) ? (float) $bItem['qty'] : 0;
                            if ($bpId > 0 && $bQty > 0) {
                                $bb = BulkProduct::with('unit')->find($bpId);
                                $stdParts[] = ($bb?->name ?? 'Item') . ': ' . ($bQty * $qty) . ' ' . ($bb?->unit?->short_name ?? 'pc');
                                $this->deductBulkStock($bpId, $bQty * $qty, $product->name, 'Item');
                            }
                        }
                    }

                    if (!empty($stdParts)) {
                        $customSummaryLines[] = $product->name . ' => ' . implode(', ', $stdParts);
                    }
                }
            }

            $taxRate = (float) ($validated['tax_rate'] ?? 0);
            $taxAmount = ($subtotalSum * $taxRate) / 100;
            $discountRate = (float) ($validated['discount_rate'] ?? 0);
            $discountAmount = ($subtotalSum * $discountRate) / 100;

            // Atomizer combo discount (percentage) when paired with any non-atomizer product
            $itemProductIds = array_unique(array_column($itemsData, 'product_id'));
            $itemProducts = Product::whereIn('id', $itemProductIds)->get()->keyBy('id');
            $hasNonAtomizer = $itemProducts->contains(fn ($p) => $p->product_type !== 'atomizer');
            if ($hasNonAtomizer) {
                foreach ($itemsData as $row) {
                    $p = $itemProducts->get($row['product_id']);
                    if ($p && $p->product_type === 'atomizer' && (float) $p->discount > 0) {
                        $discountAmount += ((float) $row['unit_price'] * (float) $p->discount / 100) * (int) $row['quantity'];
                    }
                }
            }

            if (!empty($validated['coupon_id'])) {
                $coupon = \App\Models\Coupon::where('status', true)
                    ->whereDate('expiry_date', '>=', now()->toDateString())
                    ->whereColumn('used_coupons', '<', 'total_coupons')
                    ->find($validated['coupon_id']);

                if ($coupon) {
                    $meetsMin = $subtotalSum >= (float) $coupon->min_purchase;
                    $meetsMax = $coupon->max_purchase === null || $subtotalSum <= (float) $coupon->max_purchase;
                    if ($meetsMin && $meetsMax) {
                        if (($coupon->discount_type ?? 'percentage') === 'flat') {
                            $discountRate = 0;
                            $discountAmount = min($subtotalSum, (float) $coupon->discount_amount);
                        } else {
                            $discountRate = (float) $coupon->discount_percentage;
                            $discountAmount = ($subtotalSum * $discountRate) / 100;
                        }
                        $coupon->increment('used_coupons');
                    }
                }
            }

            if (!empty($validated['offer_id'])) {
                $offer = Offer::where('status', true)->find($validated['offer_id']);
                if ($offer) {
                    $unitPrices = [];
                    foreach ($itemsData as $row) {
                        if ($offer->product_id && (int)$row['product_id'] !== (int)$offer->product_id) {
                            continue;
                        }
                        for ($k = 0; $k < (int)$row['quantity']; $k++) {
                            $unitPrices[] = (float)$row['unit_price'];
                        }
                    }
                    sort($unitPrices);
                    $groupSize = $offer->buy_qty + $offer->get_qty;
                    $freeCount = $groupSize > 0 ? (int)(floor(count($unitPrices) / $groupSize) * $offer->get_qty) : 0;
                    $offerDiscount = 0;
                    for ($i = 0; $i < $freeCount && $i < count($unitPrices); $i++) {
                        $offerDiscount += $unitPrices[$i];
                    }
                    $discountAmount += $offerDiscount;
                }
            }

            $shippingCost = (float) ($validated['shipping_cost'] ?? 0);

            $grandTotal = max(0, $subtotalSum + $taxAmount + $shippingCost - $discountAmount);

            $paymentDetails = null;
            if (($validated['payment_method'] ?? 'cash') === 'split' && !empty($validated['payment_details'])) {
                $paymentDetails = array_values(array_filter($validated['payment_details'], fn ($p) => (float) ($p['amount'] ?? 0) > 0));
                $paidAmount = array_reduce($paymentDetails, fn ($carry, $p) => $carry + (float) $p['amount'], 0.0);
            } else {
                $paidAmount = isset($validated['paid_amount']) ? (float) $validated['paid_amount'] : $grandTotal;
            }
            $changeAmount = max(0, $paidAmount - $grandTotal);

            $datePrefix = date('Ymd') . '-FQ';
            $lastInvoice = Sale::where('invoice_number', 'like', $datePrefix . '%')
                ->orderByDesc('id')
                ->value('invoice_number');
            $nextSeq = $lastInvoice ? ((int) substr($lastInvoice, strlen($datePrefix)) + 1) : 1001;
            $invoiceNumber = $datePrefix . $nextSeq;

            $sale = Sale::create([
                'store_id' => auth('store')->id(),
                'invoice_number' => $invoiceNumber,
                'customer_id' => $validated['customer_id'] ?? null,
                'customer_name' => $customerName,
                'customer_type' => $validated['customer_type'] ?? 'walk_in',
                'sales_person_id' => $validated['sales_person_id'] ?? null,
                'created_by' => auth('admin')->id(),
                'sale_date' => now(),
                'subtotal' => $subtotalSum,
                'tax_rate' => $taxRate,
                'tax_amount' => $taxAmount,
                'discount_rate' => $discountRate,
                'discount_amount' => $discountAmount,
                'shipping_cost' => $shippingCost,
                'grand_total' => $grandTotal,
                'paid_amount' => $paidAmount,
                'change_amount' => $changeAmount,
                'payment_method' => $validated['payment_method'] ?? 'cash',
                'payment_details' => $paymentDetails,
                'payment_status' => $paidAmount >= $grandTotal ? 'paid' : 'partial',
                'status' => 'completed',
                'notes' => trim(
                    ($request->boolean('is_gift_hamper') ? '[GIFT_HAMPER] ' : '') .
                    ($validated['notes'] ?? '') .
                    (!empty($customSummaryLines) ? ' [CUSTOM_DETAILS]' . implode(' | ', $customSummaryLines) . '[/CUSTOM_DETAILS]' : '')
                ) ?: null,
            ]);

            foreach ($itemsData as $itemRow) {
                $itemRow['sale_id'] = $sale->id;
                SaleItem::create($itemRow);
            }

            if (!empty($validated['carry_bag_id']) && (float) ($validated['carry_bag_qty'] ?? 0) > 0) {
                $this->deductBulkStock((int) $validated['carry_bag_id'], (float) $validated['carry_bag_qty'], 'POS Bill #' . $invoiceNumber, 'Carry Bag');
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Sale processed successfully',
                'data' => [
                    'sale_id' => $sale->id,
                    'invoice_number' => $sale->invoice_number,
                    'customer_name' => $sale->customer_name,
                    'date' => $sale->sale_date->format('d M Y, h:i A'),
                    'items' => $itemsData,
                    'subtotal' => $sale->subtotal,
                    'tax_amount' => $sale->tax_amount,
                    'discount_amount' => $sale->discount_amount,
                    'shipping_cost' => $sale->shipping_cost,
                    'grand_total' => $sale->grand_total,
                    'paid_amount' => $sale->paid_amount,
                    'change_amount' => $sale->change_amount,
                    'payment_method' => strtoupper($sale->payment_method),
                    'payment_details' => $sale->payment_details,
                ]
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);
        }
    }

    public function receipt($id)
    {
        $sale = Sale::with(['items.product', 'customer'])->findOrFail($id);
        return view('admin.pos.receipt', compact('sale'));
    }

    public function customers(Request $request)
    {
        $search = trim($request->input('search', ''));
        $scope = $request->input('scope', 'mine') === 'all' ? 'all' : 'mine';
        $isStore = auth('store')->check();

        $query = \App\Models\PosCustomer::with('store')->latest();
        if ($scope !== 'all') {
            if ($isStore) {
                $query->where('store_id', auth('store')->id());
            } else {
                $query->whereNull('store_id');
            }
        }
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('mobile', 'like', "%{$search}%");
            });
        }
        $customers = $query->paginate(15)->withQueryString();

        $customerNames = $customers->pluck('name')->filter()->unique()->values()->all();
        $salesByKey = collect();
        $salesByName = collect();
        if (!empty($customerNames)) {
            $salesQuery = \App\Models\Sale::with(['items', 'salesPerson', 'creator'])
                ->whereIn('customer_name', $customerNames)
                ->latest('sale_date');
            if ($scope !== 'all') {
                if ($isStore) {
                    $salesQuery->where('store_id', auth('store')->id());
                } else {
                    $salesQuery->whereNull('store_id');
                }
            }
            $allSales = $salesQuery->get();
            $salesByKey = $allSales->groupBy(function ($sale) {
                return strtolower(trim((string) $sale->customer_name)) . '|' . ($sale->store_id ?? '');
            });
            $salesByName = $allSales->groupBy(function ($sale) {
                return strtolower(trim((string) $sale->customer_name));
            });
        }

        $customers->getCollection()->transform(function ($customer) use ($salesByKey, $salesByName, $scope, $isStore) {
            $key = strtolower(trim((string) $customer->name)) . '|' . ($customer->store_id ?? '');
            $purchases = $salesByKey->get($key);
            if (!$purchases && ($scope === 'all' || !$isStore)) {
                $purchases = $salesByName->get(strtolower(trim((string) $customer->name)));
            }
            $customer->purchases_list = ($purchases ?? collect())->values();
            $customer->purchases_count = $customer->purchases_list->count();
            $customer->total_spent = (float) $customer->purchases_list->sum('grand_total');
            return $customer;
        });

        return view('admin.pos.customers', compact('customers', 'search', 'scope'));
    }

    public function searchCustomers(Request $request)
    {
        $q = trim((string) $request->input('q', ''));
        if ($q === '') {
            return response()->json([]);
        }

        $query = \App\Models\PosCustomer::query()
            ->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%{$q}%")
                    ->orWhere('mobile', 'like', "%{$q}%");
            });

        if (auth('store')->check()) {
            $query->where('store_id', auth('store')->id());
        }

        $customers = $query->orderBy('name')
            ->limit(15)
            ->get(['id', 'name', 'mobile']);

        return response()->json($customers);
    }

    private function isGiftHamperEligible(Product $product, ?int $variantIndex = null): bool
    {
        if ($product->product_type === 'atomizer') {
            return true;
        }

        if ($product->product_type === 'variant' && is_array($product->variants)) {
            if ($variantIndex !== null && isset($product->variants[$variantIndex])) {
                $v = $product->variants[$variantIndex];
                return (float) ($v['ml_per_unit'] ?? 0) === 100.0
                    || (bool) preg_match('/\b100\s*ml\b/i', (string) ($v['size_name'] ?? ''));
            }
            return false;
        }

        return (float) ($product->ml_per_unit ?? 0) === 100.0
            || (bool) preg_match('/\b100\s*ml\b/i', (string) $product->name);
    }

    private function deductBulkStock(int $bulkId, float $mlToDeduct, string $productName, string $label): void
    {
        if ($mlToDeduct <= 0) {
            return;
        }

        if (auth('store')->check()) {
            $storeId = auth('store')->id();
            $storeStock = \App\Models\StoreStock::lockForUpdate()
                ->where('store_id', $storeId)
                ->where('bulk_product_id', $bulkId)
                ->first();

            if (!$storeStock) {
                return;
            }

            $before = (float) $storeStock->quantity;
            $after = max(0, $before - $mlToDeduct);
            $storeStock->update(['quantity' => $after]);

            $bulk = BulkProduct::with('unit')->find($bulkId);
            StockHistory::create([
                'type' => 'bulk',
                'reference_id' => $bulkId,
                'item_name' => $bulk?->name ?? "Bulk #{$bulkId}",
                'action' => 'subtract',
                'quantity' => $mlToDeduct,
                'unit' => $bulk?->unit?->short_name ?? 'ml',
                'before_stock' => $before,
                'after_stock' => $after,
                'notes' => "Store POS Sale ({$label}): {$productName}",
            ]);

            return;
        }

        $bulk = BulkProduct::lockForUpdate()->find($bulkId);
        if (!$bulk) {
            return;
        }

        $before = (float) $bulk->remaining_ml;
        $after = max(0, $before - $mlToDeduct);
        $newReserved = max(0, (float) $bulk->reserved_ml - $mlToDeduct);

        $bulk->update([
            'remaining_ml' => $after,
            'reserved_ml' => $newReserved,
        ]);

        StockHistory::create([
            'type' => 'bulk',
            'reference_id' => $bulk->id,
            'item_name' => $bulk->name,
            'action' => 'subtract',
            'quantity' => $mlToDeduct,
            'unit' => 'ml',
            'before_stock' => $before,
            'after_stock' => $after,
            'notes' => "POS Sale ({$label}): {$productName}",
        ]);
    }
}
