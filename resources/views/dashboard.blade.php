<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Accounting Dashboard</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Summary Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                
                <!-- Cash in Hand -->
                <div class="bg-white overflow-hidden shadow-sm rounded-lg p-5 border-t-4 border-green-500">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs font-medium text-gray-500 uppercase">Cash in Hand</p>
                            <p class="text-2xl font-bold text-gray-900 mt-1">Rs. {{ number_format($currentCashBalance, 2) }}</p>
                        </div>
                        <div class="p-2 bg-green-50 rounded-full text-green-600 text-2xl">💵</div>
                    </div>
                </div>

                <!-- Bank Balance -->
                <div class="bg-white overflow-hidden shadow-sm rounded-lg p-5 border-t-4 border-blue-500">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs font-medium text-gray-500 uppercase">Bank Balance</p>
                            <p class="text-2xl font-bold text-gray-900 mt-1">Rs. {{ number_format($currentBankBalance, 2) }}</p>
                        </div>
                        <div class="p-2 bg-blue-50 rounded-full text-blue-600 text-2xl">🏦</div>
                    </div>
                </div>

                <!-- Total Receivables (Customers) -->
                <div class="bg-white overflow-hidden shadow-sm rounded-lg p-5 border-t-4 border-yellow-500">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs font-medium text-gray-500 uppercase">Receivables (Dr)</p>
                            <p class="text-2xl font-bold text-gray-900 mt-1">Rs. {{ number_format($totalReceivables, 2) }}</p>
                        </div>
                        <div class="p-2 bg-yellow-50 rounded-full text-yellow-600 text-2xl">⬇️</div>
                    </div>
                </div>

                <!-- Total Payables (Suppliers) -->
                <div class="bg-white overflow-hidden shadow-sm rounded-lg p-5 border-t-4 border-red-500">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs font-medium text-gray-500 uppercase">Payables (Cr)</p>
                            <p class="text-2xl font-bold text-gray-900 mt-1">Rs. {{ number_format($totalPayables, 2) }}</p>
                        </div>
                        <div class="p-2 bg-red-50 rounded-full text-red-600 text-2xl">⬆️</div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="bg-white p-6 rounded-lg shadow-sm">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Quick Actions</h3>
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('sales.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-semibold flex items-center gap-2">🧾 New Sale Invoice</a>
                    <a href="{{ route('purchases.create') }}" class="bg-gray-800 hover:bg-gray-900 text-white px-4 py-2 rounded-md text-sm font-semibold flex items-center gap-2">🛒 New Purchase Bill</a>
                    <a href="{{ route('cash-book.index') }}" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-md text-sm font-semibold flex items-center gap-2">📒 Open Cash Book</a>
                    <a href="{{ route('jv.index') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-md text-sm font-semibold flex items-center gap-2">⚖️ New Journal Voucher</a>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>