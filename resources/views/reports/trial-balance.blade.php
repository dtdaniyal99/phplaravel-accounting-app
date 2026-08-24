<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight flex items-center gap-2">
            <span>⚖️</span> {{ __('Trial Balance') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                
                <!-- Header -->
                <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                    <div>
                        <h3 class="text-lg font-bold text-gray-900">Trial Balance Report</h3>
                        <p class="text-xs text-gray-500">As of {{ date('d M, Y') }}</p>
                    </div>
                    <button onclick="window.print()" class="bg-blue-600 text-white px-4 py-2 rounded-md text-sm font-semibold">🖨️ Print</button>
                </div>

                <!-- Table -->
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-bold text-gray-600 uppercase">Code</th>
                                <th class="px-6 py-3 text-left text-xs font-bold text-gray-600 uppercase">Account Name</th>
                                <th class="px-6 py-3 text-right text-xs font-bold text-gray-600 uppercase">Debit (Rs.)</th>
                                <th class="px-6 py-3 text-right text-xs font-bold text-gray-600 uppercase">Credit (Rs.)</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-100">
                            @php $totalDr = 0; $totalCr = 0; @endphp
                            
                            @foreach($types as $typeKey => $typeName)
                                @if(isset($groupedData[$typeKey]))
                                    <!-- Type Header Row (e.g., Assets, Liabilities) -->
                                    <tr class="bg-gray-200 border-y-2 border-gray-300">
                                        <td colspan="4" class="px-6 py-3 text-sm font-bold text-gray-800 uppercase tracking-wider">{{ $typeName }}</td>
                                    </tr>
                                    
                                    @php $subDr = 0; $subCr = 0; @endphp
                                    
                                    <!-- Accounts under this Type -->
                                    @foreach($groupedData[$typeKey] as $data)
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-6 py-3 text-sm text-gray-600">{{ $data['code'] }}</td>
                                            <td class="px-6 py-3 text-sm font-medium text-gray-900">{{ $data['name'] }}</td>
                                            <td class="px-6 py-3 text-right text-sm text-gray-700">
                                                {{ $data['debit'] > 0 ? number_format($data['debit'], 2) : '-' }}
                                            </td>
                                            <td class="px-6 py-3 text-right text-sm text-gray-700">
                                                {{ $data['credit'] > 0 ? number_format($data['credit'], 2) : '-' }}
                                            </td>
                                        </tr>
                                        @php $subDr += $data['debit']; $subCr += $data['credit']; @endphp
                                    @endforeach
                                    
                                    <!-- Subtotal Row for this Type -->
                                    <tr class="bg-gray-50 font-semibold border-t border-gray-200">
                                        <td class="px-6 py-3 text-sm text-gray-600" colspan="2">Total {{ $typeName }}</td>
                                        <td class="px-6 py-3 text-right text-sm text-gray-800">{{ number_format($subDr, 2) }}</td>
                                        <td class="px-6 py-3 text-right text-sm text-gray-800">{{ number_format($subCr, 2) }}</td>
                                    </tr>
                                    @php $totalDr += $subDr; $totalCr += $subCr; @endphp
                                @endif
                            @endforeach

                            <!-- Grand Total Row -->
                            <tr class="bg-gray-800 text-white font-bold border-t-4 border-gray-900">
                                <td class="px-6 py-4 text-sm uppercase" colspan="2">Grand Total</td>
                                <td class="px-6 py-4 text-right text-sm">{{ number_format($totalDr, 2) }}</td>
                                <td class="px-6 py-4 text-right text-sm">{{ number_format($totalCr, 2) }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Balance Check Message -->
                <div class="p-4 border-t">
                    @if(abs($totalDr - $totalCr) < 0.01)
                        <p class="text-green-600 font-bold text-sm flex items-center gap-2">
                            ✅ Trial Balance is Balanced! (Debit = Credit)
                        </p>
                    @else
                        <p class="text-red-600 font-bold text-sm flex items-center gap-2">
                            ❌ Trial Balance is NOT Balanced! Difference: Rs. {{ number_format(abs($totalDr - $totalCr), 2) }}
                        </p>
                    @endif
                </div>

            </div>
        </div>
    </div>

    <!-- Print CSS -->
    <style>
        @media print {
            button { display: none; }
            body { background: white; }
        }
    </style>
</x-app-layout>