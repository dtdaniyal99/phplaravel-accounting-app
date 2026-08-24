<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Voucher Print - {{ $cashVoucher->voucher_no }}</title>
    <style>
        body { font-family: 'Arial', sans-serif; margin: 0; padding: 20px; color: #333; }
        .container { max-width: 800px; margin: 0 auto; border: 2px solid #333; padding: 30px; }
        .header { text-align: center; border-bottom: 2px dashed #666; padding-bottom: 15px; margin-bottom: 20px; }
        .header h2 { margin: 0; font-size: 24px; text-transform: uppercase; }
        .header p { margin: 5px 0 0; font-size: 14px; }
        .meta-info { display: flex; justify-content: space-between; margin-bottom: 20px; font-size: 14px; }
        .meta-info div span { font-weight: bold; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; font-size: 13px; }
        th { background-color: #f4f4f4; text-align: center; }
        td.amount { text-align: right; }
        .totals { display: flex; justify-content: flex-end; margin-bottom: 30px; }
        .totals div { width: 300px; }
        .totals p { display: flex; justify-content: space-between; margin: 0; padding: 5px 0; font-size: 14px; border-bottom: 1px solid #ddd; }
        .totals .grand-total { font-weight: bold; font-size: 16px; border-top: 2px solid #333; border-bottom: none; margin-top: 10px; padding-top: 5px; }
        .signatures { display: flex; justify-content: space-between; margin-top: 60px; font-size: 14px; }
        .signatures div { text-align: center; width: 30%; border-top: 1px solid #333; padding-top: 5px; }
        
        /* Print Button styling */
        .print-btn { 
            display: block; 
            width: 150px; 
            margin: 0 auto 20px; 
            padding: 10px; 
            background: #007bff; 
            color: white; 
            border: none; 
            cursor: pointer; 
            font-size: 16px; 
            border-radius: 5px; 
            text-align: center;
            text-decoration: none;
        }
        @media print {
            .print-btn { display: none; } /* Print hotay waqt button chhup jayega */
            body { padding: 0; }
            .container { border: none; }
        }
    </style>
</head>
<body>

    <button class="print-btn" onclick="window.print()">🖨️ Print Voucher</button>

    <div class="container">
        <div class="header">
            <h2>Cash Voucher</h2>
            <p>{{ $cashVoucher->type == 'receipt' ? 'Cash Received' : 'Cash Paid' }}</p>
        </div>

        <div class="meta-info">
            <div><span>Voucher No:</span> {{ $cashVoucher->voucher_no }}</div>
            <div><span>Date:</span> {{ \Carbon\Carbon::parse($cashVoucher->date)->format('d M, Y') }}</div>
        </div>

        <div class="meta-info" style="margin-bottom: 10px;">
            <div><span>Description:</span> {{ $cashVoucher->description ?? 'N/A' }}</div>
        </div>

        <table>
            <thead>
                <tr>
                    <th style="width: 40%;">Account Name</th>
                    <th style="width: 30%;">Description</th>
                    <th style="width: 15%;">Debit (Dr)</th>
                    <th style="width: 15%;">Credit (Cr)</th>
                </tr>
            </thead>
                    <tbody>
                @php 
                    // Hum visible rows ka total nikal rahe hain (Cash entry ko chhod kar)
                    $visibleTotalDr = 0; 
                    $visibleTotalCr = 0; 
                @endphp

                @foreach($cashVoucher->entries as $entry)
                    @if(!str_contains(strtolower($entry->account->name), 'cash'))
                        <tr>
                            <td>{{ $entry->account->name }}</td>
                            <td>{{ $entry->description ?? '-' }}</td>
                            <td class="amount">{{ $entry->debit_amount > 0 ? number_format($entry->debit_amount, 2) : '-' }}</td>
                            <td class="amount">{{ $entry->credit_amount > 0 ? number_format($entry->credit_amount, 2) : '-' }}</td>
                        </tr>
                        @php 
                            $visibleTotalDr += $entry->debit_amount; 
                            $visibleTotalCr += $entry->credit_amount; 
                        @endphp
                    @endif
                @endforeach
            </tbody>
        </table>

        <div class="totals">
            <div>
                @if($visibleTotalDr > 0 && $visibleTotalCr > 0)
                    <!-- Agar dono (Dr aur Cr) entries hain -->
                    <p><span>Total Debit:</span> <span>Rs. {{ number_format($visibleTotalDr, 2) }}</span></p>
                    <p><span>Total Credit:</span> <span>Rs. {{ number_format($visibleTotalCr, 2) }}</span></p>
                    <p class="grand-total"><span>Net Amount:</span> <span>Rs. {{ number_format($cashVoucher->total_amount, 2) }}</span></p>
                @elseif($visibleTotalDr > 0)
                    <!-- Agar sirf Debit entries hain -->
                    <p class="grand-total"><span>Total Debit:</span> <span>Rs. {{ number_format($visibleTotalDr, 2) }}</span></p>
                @elseif($visibleTotalCr > 0)
                    <!-- Agar sirf Credit entries hain -->
                    <p class="grand-total"><span>Total Credit:</span> <span>Rs. {{ number_format($visibleTotalCr, 2) }}</span></p>
                @endif
            </div>
        </div>

        <div class="signatures">
            <div>Prepared By</div>
            <div>Approved By</div>
            <div>Receiver Signature</div>
        </div>
    </div>

</body>
</html>