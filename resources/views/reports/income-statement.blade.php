<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight flex items-center gap-2">
                <span>📈</span> Income Statement (Profit & Loss)
            </h2>
            <button onclick="window.print()" class="bg-blue-600 text-white px-4 py-2 rounded-md text-sm font-semibold">🖨️ Print</button>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <!-- Incomes Section -->
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <div class="px-6 py-4 bg-green-50 border-b border-green-200">
                    <h3 class="text-lg font-bold text-green-800 uppercase">Revenues / Incomes</h3>
                </div>
                <table class="min-w-full divide-y divide-gray-200">
                    <tbody class="bg-white divide-y divide-gray-100">
                        @foreach($incomes as $income)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-3 text-sm text-gray-800">{{ $income['name'] }}</td>
                                <td class="px-6 py-3 text-right text-sm font-medium text-green-600">Rs. {{ number_format($income['amount'], 2) }}</td>
                            </tr>
                        @endforeach
                        @if(empty($incomes))
                            <tr><td colspan="2" class="px-6 py-4 text-center text-gray-400 text-sm">No Income recorded</td></tr>
                        @endif
                        <tr class="bg-green-50 font-bold border-t-2 border-green-300">
                            <td class="px-6 py-4 text-sm text-green-900">Total Revenues</td>
                            <td class="px-6 py-4 text-right text-sm text-green-900">Rs. {{ number_format($totalIncome, 2) }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Expenses Section -->
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <div class="px-6 py-4 bg-red-50 border-b border-red-200">
                    <h3 class="text-lg font-bold text-red-800 uppercase">Expenses / Costs</h3>
                </div>
                <table class="min-w-full divide-y divide-gray-200">
                    <tbody class="bg-white divide-y divide-gray-100">
                        @foreach($expenses as $expense)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-3 text-sm text-gray-800">{{ $expense['name'] }}</td>
                                <td class="px-6 py-3 text-right text-sm font-medium text-red-600">Rs. {{ number_format($expense['amount'], 2) }}</td>
                            </tr>
                        @endforeach
                        @if(empty($expenses))
                            <tr><td colspan="2" class="px-6 py-4 text-center text-gray-400 text-sm">No Expenses recorded</td></tr>
                        @endif
                        <tr class="bg-red-50 font-bold border-t-2 border-red-300">
                            <td class="px-6 py-4 text-sm text-red-900">Total Expenses</td>
                            <td class="px-6 py-4 text-right text-sm text-red-900">Rs. {{ number_format($totalExpense, 2) }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Net Profit / Loss Summary -->
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <div class="px-6 py-5 flex justify-between items-center {{ $netProfit >= 0 ? 'bg-blue-600' : 'bg-red-600' }} text-white">
                    <h3 class="text-xl font-bold uppercase">
                        {{ $netProfit >= 0 ? 'Net Profit' : 'Net Loss' }}
                    </h3>
                    <p class="text-2xl font-extrabold">Rs. {{ number_format(abs($netProfit), 2) }}</p>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>