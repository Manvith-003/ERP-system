<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockTransfer;
use App\Models\StockTransferItem;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockTransferController extends Controller
{
    public function index(Request $request)
    {
        $query = StockTransfer::with(['fromWarehouse', 'toWarehouse', 'items.product'])->latest('transfer_date');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('invoice_number', 'like', "%{$search}%");
        }

        if ($request->filled('warehouse_id')) {
            $query->where('from_warehouse_id', $request->warehouse_id);
        }

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('transfer_date', [$request->start_date . ' 00:00:00', $request->end_date . ' 23:59:59']);
        }

        $transfers = $query->paginate(15)->withQueryString();
        $warehouses = Warehouse::where('status', true)->get();

        $totalAmountSum = $transfers->sum('grand_total');
        $paidAmountSum = $transfers->sum('paid_amount');
        $dueAmountSum = $transfers->sum('due_amount');

        return view('admin.stock.transfers', compact('transfers', 'warehouses', 'totalAmountSum', 'paidAmountSum', 'dueAmountSum'));
    }

    public function create()
    {
        $warehouses = Warehouse::where('status', true)->get();
        $products = Product::where('status', true)->get();
        $nextInvoice = 'ST-' . strtoupper(uniqid());

        return view('admin.stock.create-transfer', compact('warehouses', 'products', 'nextInvoice'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'invoice_number' => 'nullable|string|max:100|unique:stock_transfers,invoice_number',
            'warehouse_id' => 'required|exists:warehouses,id',
            'to_warehouse_id' => 'nullable|exists:warehouses,id',
            'transfer_date' => 'required',
            'status' => 'required|in:pending,completed,in_transit',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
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

            $subtotalSum = 0;
            $itemsData = [];

            foreach ($validated['items'] as $item) {
                $qty = (int) $item['quantity'];
                $price = (float) $item['unit_price'];
                $discount = (float) ($item['discount'] ?? 0);
                $tax = (float) ($item['tax'] ?? 0);
                $subtotal = ($qty * $price) - $discount + $tax;
                $subtotalSum += $subtotal;

                $itemsData[] = [
                    'product_id' => $item['product_id'],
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
                'invoice_number' => $invoiceNumber,
                'from_warehouse_id' => $validated['warehouse_id'],
                'to_warehouse_id' => $validated['to_warehouse_id'] ?? null,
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
            DB::commit();

            return redirect()->route('admin.stock-transfer')->with('success', 'Stock transfer deleted successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
