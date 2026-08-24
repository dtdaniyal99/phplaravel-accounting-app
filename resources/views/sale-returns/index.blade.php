<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight flex items-center gap-2">
                <span>↩️</span> Sale Returns
            </h2>
            <a href="{{ route('sale-returns.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-blue-700">+ New Return</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if (session('success'))
                <div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4 rounded-md mb-6 shadow-sm">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-600 uppercase">Return #</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-600 uppercase">Date</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-600 uppercase">Customer</th>
                            <th class="px-6 py-3 text-right text-xs font-bold text-gray-600 uppercase">Total Amount</th>
                            <th class="px-6 py-3 text-center text-xs font-bold text-gray-600 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-100">
                        @forelse($returns as $return)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 text-sm font-bold text-blue-600">{{ $return->return_no }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600 whitespace-nowrap">{{ \Carbon\Carbon::parse($return->date)->format('d M, Y') }}</td>
                                <td class="px-6 py-4 text-sm text-gray-800 font-medium">{{ $return->customer?->name ?? 'N/A' }}</td>
                                <td class="px-6 py-4 text-right text-sm font-bold text-red-600 whitespace-nowrap">Rs. {{ number_format($return->total_amount, 2) }}</td>
                                <td class="px-6 py-4 text-center text-sm font-medium whitespace-nowrap">
                                    <div x-data="{ show: false }" class="inline-block">
                                        
                                        <button @click="show = true" class="text-red-600 hover:text-red-800 font-semibold">Delete</button>
                                             <!-- Edit Button -->
                                             <a href="{{ route('sale-returns.edit', $return) }}" class="text-blue-600 hover:text-blue-800 font-semibold">Edit</a>
                                        <div x-show="show" x-transition class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4" style="display: none;">
                                        
                                            <div class="bg-white rounded-lg shadow-xl p-6 w-full max-w-sm text-center" @click.away="show = false">
                                                <h3 class="text-lg font-bold text-gray-900 mb-2">Delete Return?</h3>
                                                <p class="text-sm text-gray-500 mb-6">This action cannot be undone.</p>
                                                <div class="flex gap-3">
                                                    <button @click="show = false" class="flex-1 bg-gray-200 text-gray-800 px-4 py-2 rounded font-semibold hover:bg-gray-300">Cancel</button>
                                                    <form action="{{ route('sale-returns.destroy', $return) }}" method="POST" class="flex-1">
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
                                <td colspan="5" class="px-6 py-10 text-center text-gray-400">
                                    Koi Sale Return nahi mili.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</x-app-layout>