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
            font-family: Arial, Helvetica, sans-serif;
            background: #f3f4f6;
            padding: 20px;
            color: #111827;
            font-size: 12px;
        }

        .no-print {
            text-align: center;
            margin-bottom: 14px;
        }

        .btn-print {
            background: #1d4ed8;
            color: #fff;
            border: none;
            padding: 8px 18px;
            border-radius: 6px;
            font-weight: 700;
            cursor: pointer;
            font-size: 12px;
        }

        .btn-close {
            background: #e5e7eb;
            color: #111827;
            border: none;
            padding: 8px 14px;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            font-size: 12px;
            margin-left: 6px;
        }

        .invoice-box {
            max-width: 680px;
            margin: 0 auto;
            background: #fff;
            border: 1.5px solid #111827;
        }

        .header-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 14px;
            border-bottom: 1.5px solid #111827;
        }

        .header-logo img {
            height: 52px;
            width: auto;
            display: block;
        }

        .header-center {
            text-align: center;
            flex: 1;
            padding: 0 10px;
        }

        .header-center .modes {
            font-size: 10px;
            font-weight: 700;
            color: #374151;
            margin-bottom: 2px;
        }

        .header-center h1 {
            font-size: 20px;
            font-weight: 900;
            color: #b91c1c;
            letter-spacing: 0.5px;
        }

        .header-center .sub {
            font-size: 10px;
            color: #374151;
            margin-top: 2px;
        }

        .header-right {
            text-align: right;
            font-size: 10px;
            font-weight: 700;
            color: #111827;
            min-width: 110px;
        }

        .meta-section {
            padding: 8px 14px;
            border-bottom: 1.5px solid #111827;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4px 16px;
            font-size: 11px;
        }

        .meta-row {
            display: flex;
            gap: 6px;
        }

        .meta-label {
            font-weight: 700;
            min-width: 75px;
        }

        .meta-val {
            border-bottom: 1px dotted #9ca3af;
            flex: 1;
        }

        .items-wrap {
            position: relative;
            height: 240px;
            border-bottom: 1.5px solid #111827;
        }

        .watermark {
            position: absolute;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            pointer-events: none;
            opacity: 0.06;
        }

        .watermark img {
            height: 110px;
            width: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            position: relative;
            z-index: 1;
        }

        th,
        td {
            border-right: 1px solid #111827;
            padding: 6px 8px;
            font-size: 11px;
        }

        th:last-child,
        td:last-child {
            border-right: none;
        }

        thead th {
            border-bottom: 1.5px solid #111827;
            background: #f9fafb;
            font-weight: 700;
            text-align: left;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .totals-section {
            display: grid;
            grid-template-columns: 1.4fr 1fr;
            border-bottom: 1.5px solid #111827;
        }

        .words-box {
            padding: 8px 14px;
            border-right: 1.5px solid #111827;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            font-size: 11px;
        }

        .totals-box {
            font-size: 11px;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            padding: 5px 10px;
            border-bottom: 1px solid #d1d5db;
        }

        .total-row:last-child {
            border-bottom: none;
        }

        .total-row.grand {
            font-weight: 900;
            font-size: 13px;
            background: #f9fafb;
            border-top: 1px solid #111827;
        }

        .footer-section {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            padding: 10px 14px;
            font-size: 10px;
        }

        .footer-terms p {
            margin-bottom: 2px;
            color: #374151;
        }

        .footer-sign {
            text-align: right;
        }

        .footer-sign .for-brand {
            font-weight: 800;
            color: #b91c1c;
            font-size: 11px;
            margin-bottom: 22px;
        }

        .footer-sign .sign-label {
            font-weight: 700;
            border-top: 1px solid #9ca3af;
            padding-top: 2px;
            display: inline-block;
            min-width: 110px;
            text-align: center;
        }

        @media print {
            @page {
                margin: 0;
            }

            body {
                background: #fff;
                padding: 12px;
            }

            .no-print {
                display: none !important;
            }
        }
    </style>
</head>

<body>
    <div class="no-print">
        <button class="btn-print" onclick="window.print()">Print Receipt</button>
        <button class="btn-close" onclick="window.close()">Close</button>
    </div>

    <div class="invoice-box">
        <!-- Header -->
        <div class="header-top">
            <div class="header-logo">
                <img src="{{ asset('images/freshque-logo.png') }}" alt="FreshQue Perfumes">
            </div>
            <div class="header-center">
                <div class="modes">Cash / UPI / Card</div>
                <h1>FRESHQUE PERFUMES</h1>
                <div class="sub">Fine Fragrances &amp; Retail Store</div>
                <div class="sub">GSTIN: 29AAKFF9851C1Z4</div>
            </div>
            <div class="header-right">
                <div>POS Receipt</div>
            </div>
        </div>

        <!-- Customer & Invoice Info -->
        <div class="meta-section">
            <div class="meta-row">
                <span class="meta-label">Invoice No:</span>
                <span class="meta-val"><strong>{{ $sale->invoice_number }}</strong></span>
            </div>
            <div class="meta-row">
                <span class="meta-label">Date:</span>
                <span class="meta-val">{{ $sale->sale_date->format('d/m/Y h:i A') }}</span>
            </div>
            <div class="meta-row">
                <span class="meta-label">Customer:</span>
                <span class="meta-val">{{ $sale->customer_name }}</span>
            </div>
            <div class="meta-row">
                <span class="meta-label">Payment:</span>
                <span class="meta-val">
                    @if ($sale->payment_method === 'split' && !empty($sale->payment_details))
                        SPLIT (@foreach ($sale->payment_details as $idx => $pd)
                            {{ $idx > 0 ? ' + ' : '' }}{{ strtoupper($pd['method']) }}: Rs
                            {{ number_format((float) $pd['amount'], 2) }}
                        @endforeach)
                    @else
                        {{ strtoupper($sale->payment_method) }}
                    @endif
                </span>
            </div>
        </div>

        <!-- Items Table -->
        <div class="items-wrap">
            <div class="watermark">
                <img src="{{ asset('images/freshque-logo.png') }}" alt="">
            </div>
            <table>
                <thead>
                    <tr>
                        <th class="text-center" style="width: 48px;">Sr. No.</th>
                        <th>Description of Goods</th>
                        <th class="text-center" style="width: 65px;">Qnty.</th>
                        <th class="text-right" style="width: 85px;">Rate</th>
                        <th class="text-right" style="width: 95px;">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($sale->items as $idx => $item)
                        <tr>
                            <td class="text-center">{{ $idx + 1 }}</td>
                            <td>
                                {{ $item->product_name }}
                                @if ($item->variant_name)
                                    ({{ $item->variant_name }})
                                @endif
                            </td>
                            <td class="text-center">{{ $item->quantity }}</td>
                            <td class="text-right">{{ number_format((float) $item->unit_price, 2) }}</td>
                            <td class="text-right">{{ number_format((float) $item->subtotal, 2) }}</td>
                        </tr>
                    @endforeach
                    <tr style="height: 180px;">
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Totals -->
        <div class="totals-section">
            <div class="words-box">
                <div>We are Under Composition Scheme. Not Eligible to collect Tax on supplies.</div>
            </div>
            <div class="totals-box">
                <div class="total-row">
                    <span>Subtotal:</span>
                    <span>Rs {{ number_format((float) $sale->subtotal, 2) }}</span>
                </div>
                @if ((float) $sale->discount_amount > 0)
                    <div class="total-row">
                        <span>Discount:</span>
                        <span>- Rs {{ number_format((float) $sale->discount_amount, 2) }}</span>
                    </div>
                @endif
                <div class="total-row">
                    <span>Tax:</span>
                    <span>{{ (float) $sale->tax_amount > 0 ? 'Rs ' . number_format((float) $sale->tax_amount, 2) : 'No Tax' }}</span>
                </div>
                <div class="total-row grand">
                    <span>GRAND TOTAL:</span>
                    <span>Rs {{ number_format((float) $sale->grand_total, 2) }}</span>
                </div>
                <div class="total-row">
                    <span>Paid Amount:</span>
                    <span>Rs {{ number_format((float) $sale->paid_amount, 2) }}</span>
                </div>
                @if ((float) $sale->change_amount > 0)
                    <div class="total-row">
                        <span>Change Returned:</span>
                        <span>Rs {{ number_format((float) $sale->change_amount, 2) }}</span>
                    </div>
                @endif
            </div>
        </div>
    </div>

    @if (request()->get('autoprint'))
        <script>
            window.addEventListener('load', function() {
                setTimeout(function() {
                    window.print();
                }, 300);
            });
        </script>
    @endif
</body>

</html>
