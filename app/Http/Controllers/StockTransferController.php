<?php

namespace App\Http\Controllers;

use App\Models\BulkProduct;
use App\Models\Product;
use App\Models\StockHistory;
use App\Models\StockTransfer;
use App\Models\StockTransferItem;
use App\Models\Store;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockTransferController extends Controller
{
    public function index(Request $request)
    {
        $query = StockTransfer::with(['store', 'items.product'])->latest('transfer_date');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('invoice_number', 'like', "%{$search}%");
        }

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('transfer_date', [$request->start_date . ' 00:00:00', $request->end_date . ' 23:59:59']);
        }

        $transfers = $query->paginate(15)->withQueryString();

        $totalAmountSum = $transfers->sum('grand_total');
        $paidAmountSum = $transfers->sum('paid_amount');
        $dueAmountSum = $transfers->sum('due_amount');

        return view('admin.stock.transfers', compact('transfers', 'totalAmountSum', 'paidAmountSum', 'dueAmountSum'));
    }

    public function show($id)
    {
        $transfer = StockTransfer::with(['store', 'items.bulkProduct.unit', 'items.product'])->findOrFail($id);

        return view('admin.stock.transfer-show', compact('transfer'));
    }

    public function create(Request $request)
    {
        $bulkProducts = BulkProduct::with('unit')->where('status', true)->orderBy('name')->get();
        $stores = Store::where('is_active', true)->orderBy('name')->get();
        $nextInvoice = 'ST-' . strtoupper(uniqid());
        $stockRequest = $request->filled('request_id')
            ? \App\Models\StockRequest::with('items')->find($request->request_id)
            : null;

        return view('admin.stock.create-transfer', compact('bulkProducts', 'stores', 'nextInvoice', 'stockRequest'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'store_id' => 'required|exists:stores,id',
            'invoice_number' => 'nullable|string|max:100|unique:stock_transfers,invoice_number',
            'transfer_date' => 'required',
            'status' => 'required|in:pending,completed,in_transit',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:bulk_products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'nullable|numeric|min:0',
            'items.*.discount' => 'nullable|numeric|min:0',
            'items.*.tax' => 'nullable|numeric|min:0',
            'order_tax_rate' => 'nullable|numeric|min:0',
            'discount' => 'nullable|numeric|min:0',
            'shipping' => 'nullable|numeric|min:0',
            'terms_and_conditions' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        DB::beginTransaction();
        try {
            $invoiceNumber = $validated['invoice_number'] ?: ('ST-' . date('YmdHis') . '-' . rand(10, 99));
            $transferDate = date('Y-m-d H:i:s', strtotime($validated['transfer_date']));
            $targetStoreName = Store::where('id', $validated['store_id'])->value('name');

            $subtotalSum = 0;
            $itemsData = [];

            foreach ($validated['items'] as $item) {
                $qty = (float) $item['quantity'];
                $bulk = BulkProduct::lockForUpdate()->findOrFail($item['product_id']);
                $before = (float) $bulk->remaining_ml;

                if ($before < $qty) {
                    throw new \RuntimeException("Insufficient stock for {$bulk->name} ({$before} ml available).");
                }

                $after = $before - $qty;
                $bulk->update(['remaining_ml' => $after]);

                StockHistory::create([
                    'type' => 'bulk',
                    'reference_id' => $bulk->id,
                    'item_name' => $bulk->name,
                    'action' => 'subtract',
                    'quantity' => $qty,
                    'unit' => $bulk->unit?->short_name ?? 'ml',
                    'before_stock' => $before,
                    'after_stock' => $after,
                    'notes' => $targetStoreName
                        ? "Stock Transfer to {$targetStoreName} ({$invoiceNumber})"
                        : "Stock Transfer ({$invoiceNumber})",
                ]);

                $price = (float) ($item['unit_price'] ?? 0);
                $discount = (float) ($item['discount'] ?? 0);
                $tax = (float) ($item['tax'] ?? 0);
                $subtotal = ($qty * $price) - $discount + $tax;
                $subtotalSum += $subtotal;

                $itemsData[] = [
                    'product_id' => null,
                    'bulk_product_id' => $item['product_id'],
                    'quantity' => $qty,
                    'unit_price' => $price,
                    'discount' => $discount,
                    'tax' => $tax,
                    'subtotal' => $subtotal,
                ];

                // Deduct stock from product if completed or in_transit
                if (in_array($validated['status'], ['completed', 'in_transit'])) {
                    $prod = Product::find($item['product_id']);
                    if ($prod) {
                        $prod->decrement('opening_stock', $qty);
                    }
                }
            }

            $orderTaxRate = (float) ($validated['order_tax_rate'] ?? 0);
            $orderTax = ($subtotalSum * $orderTaxRate) / 100;
            $orderDiscount = (float) ($validated['discount'] ?? 0);
            $orderShipping = (float) ($validated['shipping'] ?? 0);
            $grandTotal = $subtotalSum + $orderTax - $orderDiscount + $orderShipping;

            $transfer = StockTransfer::create([
                'store_id' => $validated['store_id'],
                'invoice_number' => $invoiceNumber,
                'transfer_date' => $transferDate,
                'status' => $validated['status'],
                'total_amount' => $subtotalSum,
                'paid_amount' => 0,
                'due_amount' => $grandTotal,
                'payment_status' => 'unpaid',
                'order_tax_rate' => $orderTaxRate,
                'order_tax' => $orderTax,
                'discount' => $orderDiscount,
                'shipping' => $orderShipping,
                'grand_total' => $grandTotal,
                'terms_and_conditions' => $validated['terms_and_conditions'] ?? null,
                'notes' => $validated['notes'] ?? null,
            ]);

            foreach ($itemsData as $itemRow) {
                $itemRow['stock_transfer_id'] = $transfer->id;
                StockTransferItem::create($itemRow);
            }

            if ($request->filled('stock_request_id')) {
                \App\Models\StockRequest::where('id', $request->stock_request_id)->update(['status' => 'transferred']);
            }

            DB::commit();

            if ($request->wantsJson()) {
                return response()->json(['success' => true, 'redirect' => route('admin.stock-transfer')]);
            }

            return redirect()->route('admin.stock-transfer')->with('success', 'Stock transfer created successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
            }
            return back()->withInput()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function destroy($id)
    {
        $transfer = StockTransfer::with('items')->findOrFail($id);

        DB::beginTransaction();
        try {
            // Restore product stocks
            if (in_array($transfer->status, ['completed', 'in_transit'])) {
                foreach ($transfer->items as $item) {
                    $prod = Product::find($item->product_id);
                    if ($prod) {
                        $prod->increment('opening_stock', $item->quantity);
                    }
                }
            }

            $transfer->delete();
            if ($request->filled('stock_request_id')) {
                \App\Models\StockRequest::where('id', $request->stock_request_id)->update(['status' => 'transferred']);
            }

            DB::commit();

            return redirect()->route('admin.stock-transfer')->with('success', 'Stock transfer deleted successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
