<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight flex items-center gap-2">
                <span>🛒</span> Purchase Bills
            </h2>
            <a href="{{ route('purchases.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-blue-700">+ New Bill</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if (session('success'))
                <div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4 rounded-md mb-6 shadow-sm">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Date Filter -->
            <div class="bg-white p-4 rounded-lg shadow-sm border border-gray-100 mb-6">
                <form method="GET" action="{{ route('purchases.index') }}" class="flex flex-wrap gap-2 items-end">
                    <div>
                        <label class="block text-xs font-medium text-gray-500 mb-1">From Date</label>
                        <input type="date" name="from_date" value="{{ $fromDate ?? '' }}" class="border border-gray-300 rounded-lg p-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-500 mb-1">To Date</label>
                        <input type="date" name="to_date" value="{{ $toDate ?? '' }}" class="border border-gray-300 rounded-lg p-2 text-sm">
                    </div>
                    <button type="submit" class="bg-gray-800 text-white px-4 py-2 rounded-lg text-sm font-semibold">Filter</button>
                    <a href="{{ route('purchases.index') }}" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm font-semibold">Reset</a>
                </form>
            </div>

            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-600 uppercase">Bill #</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-600 uppercase">Date</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-600 uppercase">Supplier</th>
                            <th class="px-6 py-3 text-right text-xs font-bold text-gray-600 uppercase">Grand Total</th>
                            <th class="px-6 py-3 text-right text-xs font-bold text-gray-600 uppercase">Paid</th>
                            <th class="px-6 py-3 text-right text-xs font-bold text-gray-600 uppercase">Balance Due</th>
                            <th class="px-6 py-3 text-center text-xs font-bold text-gray-600 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-100">
                        @forelse($purchases as $purchase)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 text-sm font-bold text-blue-600">{{ $purchase->bill_no }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600 whitespace-nowrap">{{ \Carbon\Carbon::parse($purchase->date)->format('d M, Y') }}</td>
                                <td class="px-6 py-4 text-sm text-gray-800 font-medium">{{ $purchase->supplier?->name ?? 'N/A' }}</td>
                                <td class="px-6 py-4 text-right text-sm font-bold text-gray-800 whitespace-nowrap">Rs. {{ number_format($purchase->grand_total, 2) }}</td>
                                <td class="px-6 py-4 text-right text-sm text-green-600 whitespace-nowrap">Rs. {{ number_format($purchase->paid_amount, 2) }}</td>
                                <td class="px-6 py-4 text-right text-sm font-bold text-red-600 whitespace-nowrap">Rs. {{ number_format($purchase->balance_due, 2) }}</td>
                                <td class="px-6 py-4 text-center text-sm font-medium whitespace-nowrap">
                                <div class="flex items-center justify-center gap-3">
                                        <!-- Edit Button -->
                                        <a href="{{ route('purchases.edit', $purchase) }}" class="text-blue-600 hover:text-blue-800 font-semibold">Edit</a>  
                                <div x-data="{ show: false }" class="inline-block">
                                        <button @click="show = true" class="text-red-600 hover:text-red-800 font-semibold">Delete</button>
                                        <div x-show="show" x-transition class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4" style="display: none;">
                                            <div class="bg-white rounded-lg shadow-xl p-6 w-full max-w-sm text-center" @click.away="show = false">
                                                <h3 class="text-lg font-bold text-gray-900 mb-2">Delete Bill?</h3>
                                                <p class="text-sm text-gray-500 mb-6">This action cannot be undone.</p>
                                                <div class="flex gap-3">
                                                    <button @click="show = false" class="flex-1 bg-gray-200 text-gray-800 px-4 py-2 rounded font-semibold hover:bg-gray-300">Cancel</button>
                                                    <form action="{{ route('purchases.destroy', $purchase) }}" method="POST" class="flex-1">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="w-full bg-red-600 text-white px-4 py-2 rounded font-semibold hover:bg-red-700">Yes, Delete</button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-10 text-center text-gray-400">
                                    Koi bill nahi mila. Naya purchase bill banayein.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</x-app-layout>