<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight flex items-center gap-2">
                <span>📦</span> Stock Report
            </h2>
            <button onclick="window.print()" class="bg-blue-600 text-white px-4 py-2 rounded-md text-sm font-semibold">🖨️ Print</button>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                
                <!-- Header -->
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-bold text-gray-900">Inventory Summary</h3>
                    <p class="text-xs text-gray-500">As of {{ date('d M, Y') }}</p>
                </div>

                <!-- ====================================================== -->
                <!-- DESKTOP VIEW: Normal Table (Hidden on Mobile) -->
                <!-- ====================================================== -->
                <div class="hidden md:block overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-bold text-gray-600 uppercase">Code</th>
                                <th class="px-6 py-3 text-left text-xs font-bold text-gray-600 uppercase">Item Name</th>
                                <th class="px-6 py-3 text-right text-xs font-bold text-gray-600 uppercase">Opening</th>
                                <th class="px-6 py-3 text-right text-xs font-bold text-green-600 uppercase">Purchased</th>
                                <th class="px-6 py-3 text-right text-xs font-bold text-red-600 uppercase">Sold</th>
                                <th class="px-6 py-3 text-right text-xs font-bold text-gray-800 uppercase">In Hand</th>
                                <th class="px-6 py-3 text-center text-xs font-bold text-gray-600 uppercase">Status</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-100">
                            
                            @php $totalOpening = 0; $totalPurchased = 0; $totalSold = 0; $totalCurrent = 0; @endphp

                            @foreach($reportData as $data)
                                @php 
                                    $totalOpening += $data['opening']; 
                                    $totalPurchased += $data['purchased']; 
                                    $totalSold += $data['sold']; 
                                    $totalCurrent += $data['current']; 
                                @endphp
                                <tr class="hover:bg-gray-50 {{ $data['is_low'] ? 'bg-red-50' : '' }}">
                                    <td class="px-6 py-4 text-sm text-gray-600">{{ $data['code'] }}</td>
                                    <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $data['name'] }}</td>
                                    <td class="px-6 py-4 text-right text-sm text-gray-500">{{ number_format($data['opening'], 2) }}</td>
                                    <td class="px-6 py-4 text-right text-sm text-green-600 font-medium">+ {{ number_format($data['purchased'], 2) }}</td>
                                    <td class="px-6 py-4 text-right text-sm text-red-600 font-medium">- {{ number_format($data['sold'], 2) }}</td>
                                    <td class="px-6 py-4 text-right text-sm font-bold text-gray-800">{{ number_format($data['current'], 2) }}</td>
                                    <td class="px-6 py-4 text-center text-xs">
                                        @if($data['is_low'])
                                            <span class="px-2 py-1 bg-red-100 text-red-700 rounded-full font-semibold">Low Stock</span>
                                        @else
                                            <span class="px-2 py-1 bg-green-100 text-green-700 rounded-full font-semibold">Available</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach

                            <!-- Total Row -->
                            <tr class="bg-gray-100 border-t-4 border-gray-300 font-bold">
                                <td class="px-6 py-4 text-sm" colspan="2">TOTAL</td>
                                <td class="px-6 py-4 text-right text-sm text-gray-800">{{ number_format($totalOpening, 2) }}</td>
                                <td class="px-6 py-4 text-right text-sm text-green-700">{{ number_format($totalPurchased, 2) }}</td>
                                <td class="px-6 py-4 text-right text-sm text-red-700">{{ number_format($totalSold, 2) }}</td>
                                <td class="px-6 py-4 text-right text-sm text-gray-900">{{ number_format($totalCurrent, 2) }}</td>
                                <td class="px-6 py-4"></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- ====================================================== -->
                <!-- MOBILE VIEW: Cards Layout (Hidden on Desktop) -->
                <!-- ====================================================== -->
                <div class="md:hidden divide-y divide-gray-100">
                    @foreach($reportData as $data)
                        <div class="p-4 {{ $data['is_low'] ? 'bg-red-50' : 'bg-white' }}">
                            <div class="flex justify-between items-start mb-3">
                                <div>
                                    <p class="text-xs text-gray-500">{{ $data['code'] }}</p>
                                    <p class="font-bold text-gray-900">{{ $data['name'] }}</p>
                                </div>
                                @if($data['is_low'])
                                    <span class="px-2 py-1 bg-red-100 text-red-700 rounded-full text-xs font-semibold">Low</span>
                                @else
                                    <span class="px-2 py-1 bg-green-100 text-green-700 rounded-full text-xs font-semibold">Available</span>
                                @endif
                            </div>
                            
                            <div class="grid grid-cols-3 gap-2 text-center text-xs mt-2">
                                <div class="bg-gray-50 p-2 rounded-lg">
                                    <p class="text-gray-500">Purchased</p>
                                    <p class="font-bold text-green-600 mt-1">+ {{ number_format($data['purchased'], 2) }}</p>
                                </div>
                                <div class="bg-gray-50 p-2 rounded-lg">
                                    <p class="text-gray-500">Sold</p>
                                    <p class="font-bold text-red-600 mt-1">- {{ number_format($data['sold'], 2) }}</p>
                                </div>
                                <div class="bg-gray-100 p-2 rounded-lg border border-gray-200">
                                    <p class="text-gray-500">In Hand</p>
                                    <p class="font-bold text-gray-900 mt-1">{{ number_format($data['current'], 2) }}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                    
                    <!-- Mobile Total Card -->
                    <div class="p-4 bg-gray-800 text-white">
                        <div class="flex justify-between">
                            <span class="font-bold text-sm">Total In Hand Stock:</span>
                            <span class="font-bold text-lg">{{ number_format($totalCurrent, 2) }}</span>
                        </div>
                    </div>
                </div>
                <!-- ====================================================== -->

            </div>
        </div>
    </div>
</x-app-layout>