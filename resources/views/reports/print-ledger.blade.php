<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ledger - {{ $account->name }}</title>
    <style>
        body { font-family: 'Arial', sans-serif; margin: 0; padding: 20px; color: #333; }
        .container { max-width: 900px; margin: 0 auto; border: 2px solid #333; padding: 30px; }
        .header { text-align: center; border-bottom: 2px solid #666; padding-bottom: 20px; margin-bottom: 20px; }
        .header h2 { margin: 0; font-size: 24px; text-transform: uppercase; }
        .header p { margin: 5px 0 0; font-size: 14px; }
        
        .account-info { display: flex; justify-content: space-between; margin-bottom: 20px; font-size: 14px; background: #f9f9f9; padding: 10px; border: 1px solid #ddd; }
        .account-info div span { font-weight: bold; }
        
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th { background-color: #f4f4f4; text-align: left; padding: 10px; font-size: 12px; border-bottom: 2px solid #333; }
        td { padding: 10px; border-bottom: 1px solid #ddd; font-size: 13px; }
        .right { text-align: right; }
        .center { text-align: center; }
        
        .totals { display: flex; justify-content: flex-end; margin-top: 20px; }
        .totals-box { width: 300px; }
        .totals-row { display: flex; justify-content: space-between; padding: 8px 0; font-size: 14px; border-bottom: 1px solid #eee; }
        .grand-total { font-weight: bold; font-size: 16px; border-top: 2px solid #333; border-bottom: 2px solid #333; margin-top: 10px; padding: 8px 0; }
        
        .print-btn { display: block; width: 150px; margin: 0 auto 20px; padding: 10px; background: #2563eb; color: white; border: none; cursor: pointer; font-size: 16px; border-radius: 5px; text-align: center; text-decoration: none; }
        @media print { .print-btn { display: none; } body { padding: 0; } .container { border: none; } }
    </style>
</head>
<body>



    <div class="container">
        <!-- Header -->
        <div class="header">
            <h2>General Ledger</h2>
            <p>Your Company Name</p>
        </div>

        <!-- Account Info -->
        <div class="account-info">
            <div><span>Account Name:</span> {{ $account->name }}</div>
            <div><span>Account Code:</span> {{ $account->code }}</div>
            <div><span>As of Date:</span> {{ date('d M, Y') }}</div>
        </div>

        <!-- Ledger Table -->
        <table>
            <thead>
                <tr>
                    <th class="center" style="width: 10%;">Date</th>
                    <th style="width: 15%;">Reference</th>
                    <th style="width: 30%;">Description</th>
                    <th class="right" style="width: 15%;">Debit (Rs.)</th>
                    <th class="right" style="width: 15%;">Credit (Rs.)</th>
                    <th class="right" style="width: 15%;">Balance (Rs.)</th>
                </tr>
            </thead>
            <tbody>
                @php $runningBalance = $openingBalance; @endphp
                
                <!-- Opening Balance Row -->
                <tr style="background-color: #fffbea;">
                    <td colspan="3"><strong>Opening Balance</strong></td>
                    <td class="right">--</td>
                    <td class="right">--</td>
                    <td class="right"><strong>{{ number_format(abs($openingBalance), 2) }} ({{ $openingBalance >= 0 ? 'Dr' : 'Cr' }})</strong></td>
                </tr>

                @forelse($transactions as $trans)
                    @php 
                        $runningBalance += ($trans['debit'] - $trans['credit']); 
                    @endphp
                    <tr>
                        <td class="center">{{ \Carbon\Carbon::parse($trans['date'])->format('d M, Y') }}</td>
                        <td>{{ $trans['reference'] }}</td>
                        <td>{{ $trans['description'] ?? '-' }} <small style="color: #999;">({{ $trans['source'] }})</small></td>
                        <td class="right">{{ $trans['debit'] > 0 ? number_format($trans['debit'], 2) : '-' }}</td>
                        <td class="right">{{ $trans['credit'] > 0 ? number_format($trans['credit'], 2) : '-' }}</td>
                        <td class="right"><strong>{{ number_format(abs($runningBalance), 2) }} ({{ $runningBalance >= 0 ? 'Dr' : 'Cr' }})</strong></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 20px;">No transactions found for this account.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <!-- Closing Balance Totals -->
        <div class="totals">
            <div class="totals-box">
                <div class="totals-row grand-total">
                    <span>Closing Balance:</span>
                    <span>Rs. {{ number_format(abs($runningBalance), 2) }} ({{ $runningBalance >= 0 ? 'Dr' : 'Cr' }})</span>
                </div>
            </div>
        </div>
    </div>

</body>
</html>