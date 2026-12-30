<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receipt #{{ $sale->invoice_number }}</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Courier New', Courier, monospace;
            background: #f8fafc;
            min-height: 100vh;
            display: flex;
            align-items: flex-start;
            justify-content: center;
            padding: 28px 16px;
            color: #0f172a;
            font-size: 11px;
            line-height: 1.45;
        }

        .receipt-card {
            width: 310px;
            background: #ffffff;
            padding: 20px 16px 16px;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.08);
            border: 1px solid #e2e8f0;
        }

        .store-header {
            text-align: center;
            margin-bottom: 10px;
        }

        .store-name {
            font-size: 15px;
            font-weight: 700;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            color: #0f172a;
        }

        .store-sub {
            font-size: 10px;
            color: #64748b;
            margin-top: 2px;
        }

        .divider {
            border-top: 1px dotted #94a3b8;
            margin: 10px 0;
        }

        .meta-row {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
            margin-bottom: 3px;
            font-size: 10.5px;
        }

        .meta-label {
            color: #64748b;
        }

        .meta-value {
            font-weight: 700;
            color: #0f172a;
            text-align: right;
        }

        table.items-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 10.5px;
        }

        table.items-table thead th {
            text-align: left;
            font-weight: 700;
            padding-bottom: 5px;
            border-bottom: 1px dotted #94a3b8;
            color: #0f172a;
        }

        table.items-table thead th.num,
        table.items-table tbody td.num {
            text-align: right;
            padding-left: 8px;
            white-space: nowrap;
        }

        table.items-table thead th.qty,
        table.items-table tbody td.qty {
            text-align: center;
            padding-left: 8px;
            white-space: nowrap;
        }

        table.items-table tbody td {
            padding: 4px 0;
            vertical-align: top;
            color: #1e293b;
        }

        .totals-row {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
            margin-bottom: 4px;
            font-size: 10.5px;
        }

        .totals-row.grand {
            font-size: 13px;
            font-weight: 700;
            margin: 6px 0;
            color: #0f172a;
        }

        .totals-label {
            color: #334155;
        }

        .totals-value {
            text-align: right;
            color: #0f172a;
        }

        .footer-note {
            text-align: center;
            font-size: 9.5px;
            color: #64748b;
            margin-top: 10px;
            line-height: 1.5;
        }

        .actions {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 8px;
            margin-top: 14px;
        }

        .btn {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            font-size: 12px;
            font-weight: 600;
            padding: 8px 12px;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            text-align: center;
        }

        .btn-print {
            background: #2563eb;
            color: #ffffff;
        }

        .btn-print:hover {
            background: #1d4ed8;
        }

        .btn-close {
            background: #e2e8f0;
            color: #334155;
        }

        .btn-close:hover {
            background: #cbd5e1;
        }

        @media print {
            body {
                background: #ffffff;
                padding: 0;
            }

            .receipt-card {
                box-shadow: none;
                border: none;
                width: 100%;
                max-width: 310px;
                padding: 8px;
            }

            .no-print {
                display: none !important;
            }
        }
    </style>
</head>

<body>
    <div class="receipt-card">
        <div class="store-header">
            <img src="{{ asset('images/freshque-logo.png') }}" alt="FreshQue Perfumes"
                style="height: 44px; width: auto; margin: 0 auto 6px; display: block;">
            <div class="store-name">FRESHQUE PERFUMES</div>
            <div class="store-sub">No. K/UG/10 Upper Ground Mantri Square Mall Bengaluru</div>
            <div class="store-sub">GSTIN: 29AAKFF9851C1Z4</div>
        </div>

        <div class="divider"></div>

        <div class="meta-row">
            <span class="meta-label">Invoice:</span>
            <span class="meta-value">{{ $sale->invoice_number }}</span>
        </div>
        <div class="meta-row">
            <span class="meta-label">Date:</span>
            <span class="meta-value">{{ $sale->created_at->format('d/m/Y h:i A') }}</span>
        </div>
        @php
            $receiptCustomerName = $sale->customer ? $sale->customer->name : $sale->customer_name;
        @endphp
        @if(!empty($receiptCustomerName) && !in_array($receiptCustomerName, ['Walk In Customer', 'Online Customer']))
        <div class="meta-row">
            <span class="meta-label">Customer:</span>
            <span class="meta-value">{{ $receiptCustomerName }}</span>
        </div>
        @endif
        <div class="meta-row">
            <span class="meta-label">Payment:</span>
            <span class="meta-value">{{ strtoupper($sale->payment_method ?? 'CASH') }}</span>
        </div>

        <div class="divider"></div>

        <table class="items-table">
            <thead>
                <tr>
                    <th>Item</th>
                    <th class="qty">Qty</th>
                    <th class="num">Price</th>
                    <th class="num">Total</th>
                </tr>
            </thead>
            <tbody>
                @if (str_contains($sale->notes ?? '', '[GIFT_HAMPER]'))
                    <tr>
                        <td>
                            <strong>Gift Hamper</strong>
                            @foreach ($sale->items as $item)
                                <div style="font-size: 11px; color: #555; padding-left: 8px;">- {{ $item->product_name }} ({{ (int) $item->quantity }})</div>
                            @endforeach
                        </td>
                        <td class="qty">1</td>
                        <td class="num"></td>
                        <td class="num">{{ number_format((float) $sale->subtotal, 2) }}</td>
                    </tr>
                @else
                    @foreach ($sale->items as $item)
                        <tr>
                            <td>
                                {{ $item->product_name }}
                                @php
                                    $essenceNames = collect($item->bulk_deductions ?? [])
                                        ->where('type', 'essence')
                                        ->pluck('bulk_name')
                                        ->filter()
                                        ->values();
                                @endphp
                                @if ($essenceNames->isNotEmpty())
                                    <div style="font-size: 10px; color: #555; margin-top: 2px;">({{ $essenceNames->implode(', ') }})</div>
                                @elseif (!empty($item->note))
                                    <div style="font-size: 10px; color: #555; margin-top: 2px;">({{ $item->note }})</div>
                                @endif
                            </td>
                            <td class="qty">{{ (int) $item->quantity }}</td>
                            <td class="num">{{ number_format((float) $item->unit_price, 2) }}</td>
                            <td class="num">{{ number_format((float) $item->subtotal, 2) }}</td>
                        </tr>
                    @endforeach
                @endif
            </tbody>
        </table>

        <div class="divider"></div>

        <div class="totals-row">
            <span class="totals-label">Subtotal:</span>
            <span class="totals-value">Rs
                {{ number_format((float) ($sale->subtotal ?? $sale->grand_total), 2) }}</span>
        </div>
        @if (($sale->discount_amount ?? 0) > 0)
            <div class="totals-row">
                <span class="totals-label">Discount:</span>
                <span class="totals-value">- Rs {{ number_format((float) $sale->discount_amount, 2) }}</span>
            </div>
        @endif
        <div class="totals-row">
            <span class="totals-label">Tax:</span>
            <span class="totals-value">{{ ($sale->tax_amount ?? 0) > 0 ? 'Rs ' . number_format((float) $sale->tax_amount, 2) : 'No Tax' }}</span>
        </div>
        @if (($sale->shipping ?? 0) > 0)
            <div class="totals-row">
                <span class="totals-label">Shipping:</span>
                <span class="totals-value">Rs {{ number_format((float) $sale->shipping, 2) }}</span>
            </div>
        @endif

        <div class="totals-row grand">
            <span>TOTAL:</span>
            <span>Rs {{ number_format((float) $sale->grand_total, 2) }}</span>
        </div>  

        <div class="totals-row">
            <span class="totals-label">Paid Amount:</span>
            <span class="totals-value">Rs
                {{ number_format((float) ($sale->paid_amount ?? $sale->grand_total), 2) }}</span>
        </div>

        <div class="divider"></div>

        <div class="footer-note">
            We are Under Composition Scheme. Not Eligible to collect Tax on supplies.
        </div>

        <div class="actions no-print">
            <button type="button" onclick="window.print()" class="btn btn-print">Print</button>
            <button type="button" onclick="window.close()" class="btn btn-close">Close</button>
        </div>
    </div>
</body>

</html>
