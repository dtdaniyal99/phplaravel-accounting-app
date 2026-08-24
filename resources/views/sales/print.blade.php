<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice - {{ $sale->invoice_no }}</title>
    <style>
        body { font-family: 'Arial', sans-serif; margin: 0; padding: 20px; color: #333; }
        .container { max-width: 800px; margin: 0 auto; border: 2px solid #333; padding: 30px; }
        .header { display: flex; justify-content: space-between; border-bottom: 2px solid #666; padding-bottom: 20px; margin-bottom: 20px; }
        .company h2 { margin: 0; font-size: 24px; color: #1f2937; }
        .company p { margin: 5px 0 0; font-size: 13px; color: #666; }
        .invoice-meta { text-align: right; }
        .invoice-meta h1 { margin: 0; font-size: 28px; color: #2563eb; text-transform: uppercase; }
        .invoice-meta p { margin: 5px 0 0; font-size: 13px; }
        
        .parties { display: flex; justify-content: space-between; margin-bottom: 30px; }
        .party-box { width: 48%; }
        .party-box h4 { margin: 0 0 5px; font-size: 12px; text-transform: uppercase; color: #666; }
        .party-box p { margin: 0; font-size: 14px; font-weight: bold; }
        .party-box .address { font-weight: normal; font-size: 13px; color: #555; margin-top: 5px; white-space: pre-line; }

        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th { background-color: #f4f4f4; text-align: left; padding: 10px; font-size: 12px; border-bottom: 2px solid #333; }
        td { padding: 10px; border-bottom: 1px solid #ddd; font-size: 13px; }
        .right { text-align: right; }
        .center { text-align: center; }
        
        .totals { display: flex; justify-content: flex-end; margin-top: 20px; }
        .totals-box { width: 300px; }
        .totals-row { display: flex; justify-content: space-between; padding: 5px 0; font-size: 14px; border-bottom: 1px solid #eee; }
        .grand-total { font-weight: bold; font-size: 18px; border-top: 2px solid #333; border-bottom: none; margin-top: 10px; padding-top: 10px; }
        
        .footer { margin-top: 50px; text-align: center; font-size: 12px; color: #888; border-top: 1px solid #ddd; padding-top: 20px; }
        
        .print-btn { display: block; width: 150px; margin: 0 auto 20px; padding: 10px; background: #2563eb; color: white; border: none; cursor: pointer; font-size: 16px; border-radius: 5px; text-decoration: none; text-align: center; }
        @media print { .print-btn { display: none; } body { padding: 0; } .container { border: none; } }
    </style>
</head>
<body>

    <button class="print-btn" onclick="window.print()">🖨️ Print Invoice</button>

    <div class="container">
        <!-- Header -->
        <div class="header">
            <div class="company">
                <h2>Your Company Name</h2>
                <p>123 Business Street, City, Country</p>
                <p>Phone: +123 456 7890 | Email: info@company.com</p>
            </div>
            <div class="invoice-meta">
                <h1>Invoice</h1>
                <p><strong>Invoice #:</strong> {{ $sale->invoice_no }}</p>
                <p><strong>Date:</strong> {{ \Carbon\Carbon::parse($sale->date)->format('d M, Y') }}</p>
                @if($sale->due_date)
                <p><strong>Due Date:</strong> {{ \Carbon\Carbon::parse($sale->due_date)->format('d M, Y') }}</p>
                @endif
            </div>
        </div>

        <!-- Parties (Customer & Billing) -->
        <div class="parties">
            <div class="party-box">
                <h4>Bill To:</h4>
                <p>{{ $sale->customer?->name ?? 'Walk-in Customer' }}</p>
                <div class="address">{{ $sale->billing_address }}</div>
            </div>
        </div>

        <!-- Items Table -->
        <table>
            <thead>
                <tr>
                    <th class="center" style="width: 5%;">#</th>
                    <th style="width: 35%;">Item / Description</th>
                    <th class="center" style="width: 10%;">Unit</th>
                    <th class="center" style="width: 10%;">Qty</th>
                    <th class="right" style="width: 15%;">Price</th>
                    <th class="center" style="width: 10%;">Disc%</th>
                    <th class="right" style="width: 15%;">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($sale->items as $key => $item)
                    <tr>
                        <td class="center">{{ $key + 1 }}</td>
                        <td>
                            {{ $item->item?->name ?? 'N/A' }}
                            <br><small style="color: #666;">{{ $item->description }}</small>
                        </td>
                        <td class="center">{{ $item->unit }}</td>
                        <td class="center">{{ number_format($item->qty, 2) }}</td>
                        <td class="right">Rs. {{ number_format($item->price, 2) }}</td>
                        <td class="center">{{ number_format($item->discount_percent, 2) }}%</td>
                        <td class="right">Rs. {{ number_format($item->total, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Totals -->
        <div class="totals">
            <div class="totals-box">
                <div class="totals-row">
                    <span>Subtotal:</span>
                    <span>Rs. {{ number_format($sale->subtotal, 2) }}</span>
                </div>
                <div class="totals-row">
                    <span>Total Discount:</span>
                    <span>- Rs. {{ number_format($sale->total_discount, 2) }}</span>
                </div>
                <div class="totals-row">
                    <span>Total Tax:</span>
                    <span>+ Rs. {{ number_format($sale->total_tax, 2) }}</span>
                </div>
                <div class="totals-row">
                    <span>Shipping:</span>
                    <span>+ Rs. {{ number_format($sale->shipping_cost, 2) }}</span>
                </div>
                <div class="totals-row grand-total">
                    <span>GRAND TOTAL:</span>
                    <span>Rs. {{ number_format($sale->grand_total, 2) }}</span>
                </div>
                <div class="totals-row">
                    <span>Paid Amount:</span>
                    <span>- Rs. {{ number_format($sale->paid_amount, 2) }}</span>
                </div>
                <div class="totals-row grand-total" style="color: #dc2626; border-top: none; border-bottom: 2px solid #dc2626;">
                    <span>BALANCE DUE:</span>
                    <span>Rs. {{ number_format($sale->balance_due, 2) }}</span>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p>Thank you for your business!</p>
        </div>
    </div>

</body>
</html>