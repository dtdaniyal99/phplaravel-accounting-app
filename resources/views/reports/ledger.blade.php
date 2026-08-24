<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight flex items-center gap-2">
            <span>📖</span> General Ledger
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Account Search Form -->
            <div class="bg-white p-4 rounded-lg shadow-md border border-gray-100 mb-6">
                <form method="GET" action="{{ route('reports.ledger') }}">
                    <div class="flex flex-wrap items-end gap-3">
                        <div class="flex-1">
                            <label class="block text-xs font-medium text-gray-500 mb-1">Select Account</label>
                            <select name="account_id" class="w-full border border-gray-300 rounded-lg p-2 text-sm" required onchange="this.form.submit()">
                                <option value="">-- Select Account --</option>
                                @foreach($accounts as $acc)
                                    <option value="{{ $acc->id }}" {{ ($account && $account->id == $acc->id) ? 'selected' : '' }}>{{ $acc->code }} - {{ $acc->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="bg-gray-800 text-white px-4 py-2 rounded-lg text-sm font-semibold">View Ledger</button>
                    </div>
                </form>
            </div>

            @if($account)
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <!-- Account Header -->
                    <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Account: {{ $account->name }}</h3>
                            <p class="text-xs text-gray-500">Code: {{ $account->code }}</p>
                        </div>
                        <!-- Ye Print Button New Tab mein kholega -->
                        <a href="{{ route('reports.ledger.print', $account) }}" target="_blank" class="bg-blue-600 text-white px-4 py-2 rounded-md text-sm font-semibold">🖨️ Print Ledger</a>
                    </div>

                    <!-- Ledger Table -->
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-600 uppercase">Date</th>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-600 uppercase">Reference</th>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-600 uppercase">Description</th>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-600 uppercase">Source</th>
                                    <th class="px-6 py-3 text-right text-xs font-bold text-gray-600 uppercase">Debit</th>
                                    <th class="px-6 py-3 text-right text-xs font-bold text-gray-600 uppercase">Credit</th>
                                    <th class="px-6 py-3 text-right text-xs font-bold text-gray-600 uppercase">Balance</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-100">
                                
                                @php $runningBalance = $openingBalance; @endphp
                                
                                <!-- Opening Balance Row -->
                                <tr class="bg-yellow-50">
                                    <td class="px-6 py-4 text-sm text-gray-600" colspan="3"><strong>Opening Balance</strong></td>
                                    <td class="px-6 py-4 text-sm text-gray-400 text-center">--</td>
                                    <td class="px-6 py-4 text-right text-sm text-gray-400">--</td>
                                    <td class="px-6 py-4 text-right text-sm text-gray-400">--</td>
                                    <td class="px-6 py-4 text-right text-sm font-bold text-gray-800">Rs. {{ number_format(abs($openingBalance), 2) }} ({{ $openingBalance >= 0 ? 'Dr' : 'Cr' }})</td>
                                </tr>

                                @forelse($transactions as $trans)
                                    @php 
                                        $runningBalance += ($trans['debit'] - $trans['credit']); 
                                    @endphp
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4 text-sm text-gray-600 whitespace-nowrap">{{ \Carbon\Carbon::parse($trans['date'])->format('d M, Y') }}</td>
                                        <td class="px-6 py-4 text-sm text-blue-600 font-medium">{{ $trans['reference'] }}</td>
                                        <td class="px-6 py-4 text-sm text-gray-800">{{ $trans['description'] ?? '-' }}</td>
                                        <td class="px-6 py-4 text-xs text-gray-400">{{ $trans['source'] }}</td>
                                        <td class="px-6 py-4 text-right text-sm text-green-600">
                                            {{ $trans['debit'] > 0 ? 'Rs. ' . number_format($trans['debit'], 2) : '-' }}
                                        </td>
                                        <td class="px-6 py-4 text-right text-sm text-red-600">
                                            {{ $trans['credit'] > 0 ? 'Rs. ' . number_format($trans['credit'], 2) : '-' }}
                                        </td>
                                        <td class="px-6 py-4 text-right text-sm font-bold text-gray-800 whitespace-nowrap">Rs. {{ number_format(abs($runningBalance), 2) }} ({{ $runningBalance >= 0 ? 'Dr' : 'Cr' }})</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="px-6 py-10 text-center text-gray-400">Is account ki koi transaction nahi mili.</td>
                                    </tr>
                                @endforelse

                            </tbody>
                        </table>
                    </div>
                </div>
            @endif

        </div>
    </div>

    <style>
        @media print { button { display: none; } select { display: none; } body { background: white; } }
    </style>
</x-app-layout>