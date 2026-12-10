<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <title>Receipt #{{ $sale->invoice_number }}</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Courier New', Courier, monospace; }
        body { background: #f8fafc; padding: 20px; display: flex; justify-content: center; }
        .receipt-card { width: 320px; background: #fff; padding: 18px; border: 1px dashed #cbd5e1; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); }
        .receipt-header { text-align: center; border-bottom: 1px dashed #000; padding-bottom: 12px; margin-bottom: 12px; }
        .receipt-header h2 { font-size: 18px; font-weight: bold; text-transform: uppercase; margin-bottom: 4px; }
        .receipt-header p { font-size: 11px; color: #475569; }
        .info-row { display: flex; justify-content: space-between; font-size: 11px; margin-bottom: 4px; }
        .info-row span.label { color: #64748b; }
        .info-row span.val { font-weight: bold; }
        table { width: 100%; border-collapse: collapse; margin: 12px 0; font-size: 11px; }
        table th { border-top: 1px dashed #000; border-bottom: 1px dashed #000; padding: 5px 0; text-align: left; }
        table th.text-right { text-align: right; }
        table td { padding: 4px 0; vertical-align: top; }
        table td.text-right { text-align: right; }
        .totals-section { border-top: 1px dashed #000; padding-top: 8px; margin-top: 6px; }
        .total-row { display: flex; justify-content: space-between; font-size: 11px; margin-bottom: 4px; }
        .grand-total { font-size: 14px; font-weight: bold; border-top: 1px dashed #000; border-bottom: 1px dashed #000; padding: 6px 0; margin-top: 4px; }
        .footer-note { text-align: center; font-size: 10px; color: #64748b; margin-top: 16px; border-top: 1px dashed #cbd5e1; padding-top: 10px; }
        .no-print { margin-top: 14px; display: flex; gap: 8px; }
        .btn-print { flex: 1; background: #2563eb; color: #fff; border: none; padding: 8px; font-size: 12px; font-weight: bold; border-radius: 4px; cursor: pointer; }
        .btn-close { flex: 1; background: #e2e8f0; color: #334155; border: none; padding: 8px; font-size: 12px; font-weight: bold; border-radius: 4px; cursor: pointer; }
        @media print {
            body { background: #fff; padding: 0; }
            .receipt-card { width: 100%; border: none; box-shadow: none; padding: 0; }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body>
    <div class="receipt-card">
        <div class="receipt-header">
            <h2>{{ config('app.name', 'POS System') }}</h2>
            <p>Main Retail Store</p>
            <p>Retail Point</p>
        </div>

        <div class="info-row">
            <span class="label">Invoice:</span>
            <span class="val">{{ $sale->invoice_number }}</span>
        </div>
        <div class="info-row">
            <span class="label">Date:</span>
            <span class="val">{{ $sale->sale_date->format('d/m/Y h:i A') }}</span>
        </div>
        <div class="info-row">
            <span class="label">Customer:</span>
            <span class="val">{{ $sale->customer_name }}</span>
        </div>
        <div class="info-row">
            <span class="label">Payment:</span>
            <span class="val">
                @if($sale->payment_method === 'split' && !empty($sale->payment_details))
                    SPLIT (@foreach($sale->payment_details as $idx => $pd){{ $idx > 0 ? ' + ' : '' }}{{ strtoupper($pd['method']) }}: Rs {{ number_format((float)$pd['amount'], 2) }}@endforeach)
                @else
                    {{ strtoupper($sale->payment_method) }}
                @endif
            </span>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Item</th>
                    <th class="text-right">Qty</th>
                    <th class="text-right">Price</th>
                    <th class="text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($sale->items as $item)
                <tr>
                    <td>{{ $item->product_name }}</td>
                    <td class="text-right">{{ $item->quantity }}</td>
                    <td class="text-right">{{ number_format($item->unit_price, 2) }}</td>
                    <td class="text-right">{{ number_format($item->subtotal, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="totals-section">
            <div class="total-row">
                <span>Subtotal:</span>
                <span>Rs {{ number_format($sale->subtotal, 2) }}</span>
            </div>
            @if($sale->tax_amount > 0)
            <div class="total-row">
                <span>Tax ({{ $sale->tax_rate }}%):</span>
                <span>Rs {{ number_format($sale->tax_amount, 2) }}</span>
            </div>
            @endif
            @if($sale->discount_amount > 0)
            <div class="total-row">
                <span>Discount:</span>
                <span>- Rs {{ number_format($sale->discount_amount, 2) }}</span>
            </div>
            @endif
            @if($sale->shipping_cost > 0)
            <div class="total-row">
                <span>Shipping:</span>
                <span>+ Rs {{ number_format($sale->shipping_cost, 2) }}</span>
            </div>
            @endif
            <div class="total-row grand-total">
                <span>TOTAL:</span>
                <span>Rs {{ number_format($sale->grand_total, 2) }}</span>
            </div>
            <div class="total-row" style="margin-top: 6px;">
                <span>Paid Amount:</span>
                <span>Rs {{ number_format($sale->paid_amount, 2) }}</span>
            </div>
            @if($sale->change_amount > 0)
            <div class="total-row">
                <span>Change Returned:</span>
                <span>Rs {{ number_format($sale->change_amount, 2) }}</span>
            </div>
            @endif
        </div>

        <div class="footer-note">
            <p>Thank you for your business!</p>
            <p>Goods once sold are non-refundable.</p>
        </div>

        <div class="no-print">
            <button class="btn-print" onclick="window.print()">Print</button>
            <button class="btn-close" onclick="window.close()">Close</button>
        </div>
    </div>

    <script>
        // Auto trigger print if query parameter ?autoprint=1
        if (window.location.search.includes('autoprint=1')) {
            window.onload = function() {
                setTimeout(() => window.print(), 300);
            };
        }
    </script>
</body>
</html>
