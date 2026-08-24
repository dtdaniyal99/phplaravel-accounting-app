<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight flex items-center gap-2">
            <span>📦</span> {{ __('Items / Products') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4 rounded-md mb-6">
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                
                <!-- Left Side: Add/Edit Item Form -->
                <div class="lg:col-span-1">
                    <div class="bg-white p-6 rounded-lg shadow-md sticky top-6">
                        
                        @php
                            $formAction = $editItem ? route('items.update', $editItem) : route('items.store');
                            $btnText = $editItem ? 'Update Item' : 'Save Item';
                            $btnColor = $editItem ? 'bg-green-600 hover:bg-green-700' : 'bg-blue-600 hover:bg-blue-700';
                        @endphp

                        <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">
                            {{ $editItem ? 'Edit Item: ' . $editItem->code : 'Add New Item' }}
                        </h3>
                        
                        <form method="POST" action="{{ $formAction }}">
                            @csrf
                            @if($editItem) @method('PUT') @endif
                            
                            <!-- Validation Errors -->
                            @if ($errors->any())
                                <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-3 rounded mb-4 text-sm">
                                    <ul>
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <div class="mb-3">
                                <label class="block text-sm font-medium text-gray-700">Item Code</label>
                                <!-- Yahan name="code" add kiya gaya hai -->
                                <input type="text" name="code" value="{{ $editItem ? $editItem->code : $nextCode }}" class="w-full border rounded p-2 bg-gray-100 font-semibold" readonly>
                            </div>

                            <div class="mb-3">
                                <label class="block text-sm font-medium text-gray-700">Item Name</label>
                                <input type="text" name="name" value="{{ $editItem ? $editItem->name : '' }}" class="w-full border rounded p-2" required>
                            </div>

                            <div class="grid grid-cols-2 gap-2">
                                <div class="mb-3">
                                    <label class="block text-sm font-medium text-gray-700">Category</label>
                                    <select name="category_id" class="w-full border rounded p-2">
                                        <option value="">-- None --</option>
                                        @foreach($categories as $cat)
                                            <option value="{{ $cat->id }}" {{ ($editItem && $editItem->category_id == $cat->id) ? 'selected' : '' }}>{{ $cat->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="block text-sm font-medium text-gray-700">Unit</label>
                                    <select name="unit_id" class="w-full border rounded p-2">
                                        <option value="">-- None --</option>
                                        @foreach($units as $unit)
                                            <option value="{{ $unit->id }}" {{ ($editItem && $editItem->unit_id == $unit->id) ? 'selected' : '' }}>{{ $unit->name }} ({{ $unit->short_code }})</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-2">
                                <div class="mb-3">
                                    <label class="block text-sm font-medium text-gray-700">Purchase Price</label>
                                    <input type="number" step="0.01" name="purchase_price" value="{{ $editItem ? $editItem->purchase_price : '0' }}" class="w-full border rounded p-2" required>
                                </div>
                                <div class="mb-3">
                                    <label class="block text-sm font-medium text-gray-700">Sale Price</label>
                                    <input type="number" step="0.01" name="sale_price" value="{{ $editItem ? $editItem->sale_price : '0' }}" class="w-full border rounded p-2" required>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-2">
                                <div class="mb-3">
                                    <label class="block text-sm font-medium text-gray-700">Opening Stock</label>
                                    <input type="number" step="0.01" name="opening_stock" value="{{ $editItem ? $editItem->opening_stock : '0' }}" class="w-full border rounded p-2">
                                </div>
                                <div class="mb-3">
                                    <label class="block text-sm font-medium text-gray-700">Reorder Level</label>
                                    <input type="number" step="0.01" name="reorder_level" value="{{ $editItem ? $editItem->reorder_level : '0' }}" class="w-full border rounded p-2">
                                </div>
                            </div>

                            <div class="mb-4 flex items-center">
                                <input type="checkbox" name="is_active" value="1" class="rounded mr-2" {{ ($editItem && $editItem->is_active) || !$editItem ? 'checked' : '' }}>
                                <span class="text-sm font-medium text-gray-700">Item Active hai?</span>
                            </div>

                            <button type="submit" class="w-full {{ $btnColor }} text-white px-4 py-2 rounded font-semibold">
                                {{ $btnText }}
                            </button>

                            @if($editItem)
                                <a href="{{ route('items.index') }}" class="block text-center mt-2 text-gray-500 hover:text-gray-700 text-sm">Cancel Edit</a>
                            @endif
                        </form>
                    </div>
                </div>

                <!-- Right Side: Search & Items Table -->
                <div class="lg:col-span-2">
                    
                    <!-- Search Form -->
                    <div class="bg-white p-4 rounded-lg shadow-md mb-4">
                        <form method="GET" action="{{ route('items.index') }}" class="flex flex-wrap gap-2 items-center">
                            <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Search by Name or Code..." class="flex-1 border rounded p-2 min-w-[150px]">
                            
                            <select name="category_id" class="border rounded p-2 min-w-[120px]">
                                <option value="all">All Categories</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ ($categoryId ?? '') == $cat->id ? 'selected' : '' }}>
                                        {{ $cat->name }}
                                    </option>
                                @endforeach
                            </select>

                            <button type="submit" class="bg-gray-800 text-white px-4 py-2 rounded font-semibold">Search</button>
                            <a href="{{ route('items.index') }}" class="bg-gray-300 text-black px-4 py-2 rounded font-semibold">Reset</a>
                        </form>
                    </div>

                    <!-- Items Table -->
                    <div class="bg-white rounded-lg shadow-md overflow-hidden">
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Code</th>
                                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Item Name</th>
                                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Category</th>
                                        <th class="px-4 py-3 text-right text-xs font-semibold text-gray-600 uppercase">P. Price</th>
                                        <th class="px-4 py-3 text-right text-xs font-semibold text-gray-600 uppercase">S. Price</th>
                                        <th class="px-4 py-3 text-right text-xs font-semibold text-gray-600 uppercase">Stock</th>
                                        <th class="px-4 py-3 text-center text-xs font-semibold text-gray-600 uppercase">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-100">
                                    @forelse($items as $item)
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-4 py-3 text-sm font-medium text-blue-600">{{ $item->code }}</td>
                                            <td class="px-4 py-3 text-sm text-gray-800 font-medium">{{ $item->name }}</td>
                                            <td class="px-4 py-3 text-sm text-gray-500">{{ $item->category?->name ?? 'N/A' }}</td>
                                            <td class="px-4 py-3 text-right text-sm text-gray-600">{{ number_format($item->purchase_price, 2) }}</td>
                                            <td class="px-4 py-3 text-right text-sm text-gray-600">{{ number_format($item->sale_price, 2) }}</td>
                                            <td class="px-4 py-3 text-right text-sm font-bold text-gray-800">{{ number_format($item->opening_stock, 2) }}</td>
                                            
                                            <!-- Actions Column -->
                                            <td class="px-4 py-3 text-center text-sm font-medium whitespace-nowrap">
                                                <a href="{{ route('items.index', ['edit' => $item->id]) }}" class="text-green-600 hover:underline mr-2">Edit</a>
                                                
                                                <div x-data="{ show: false }" style="display:inline;">
                                                    <button @click="show = true" class="text-red-600 hover:underline">Delete</button>
                                                    
                                                    <div x-show="show" x-transition class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50" style="display: none;">
                                                        <div class="bg-white rounded-lg shadow-xl p-6 w-full max-w-sm text-center">
                                                            <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100 mb-4">
                                                                <svg class="h-6 w-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                                                            </div>
                                                            <h3 class="text-lg font-bold text-gray-900 mb-2">Delete Item?</h3>
                                                            <p class="text-sm text-gray-500 mb-6">Are you sure you want to delete this item? <br> This action cannot be undone.</p>
                                                            <div class="flex gap-3">
                                                                <button @click="show = false" class="flex-1 bg-gray-200 text-gray-800 px-4 py-2 rounded font-semibold hover:bg-gray-300">Cancel</button>
                                                                <form action="{{ route('items.destroy', $item) }}" method="POST" class="flex-1">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button type="submit" class="w-full bg-red-600 text-white px-4 py-2 rounded font-semibold hover:bg-red-700">Yes, Delete</button>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr> <!-- Yahan tr close karna bhool gaye the -->
                                    @empty
                                        <tr>
                                            <td colspan="7" class="px-6 py-10 text-center text-gray-400">Koi item nahi mila. Naya item add karein.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Floating Button (Upar Right Side) -->
    <div x-data="{ open: false }" class="fixed top-20 right-8 z-50">
        <button @click="open = true" class="bg-blue-600 hover:bg-blue-700 text-white p-3 rounded-lg shadow-lg flex items-center gap-2 text-sm font-semibold">
            ➕ Add Category / Unit
        </button>

        <div x-show="open" x-transition class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50" style="display: none;">
            <div class="bg-white rounded-lg shadow-xl p-6 w-full max-w-2xl relative">
                <button @click="open = false" class="absolute top-3 right-3 text-gray-400 hover:text-gray-600 text-2xl">&times;</button>
                <h3 class="text-lg font-bold text-gray-800 mb-6 border-b pb-2">Add New Category & Unit</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div>
                        <h4 class="font-semibold text-sm mb-3 text-gray-700 flex items-center gap-1"><span>📂</span> Add Category</h4>
                        <form method="POST" action="{{ route('item-categories.store') }}">
                            @csrf
                            <div class="mb-2">
                                <label class="block text-xs font-medium text-gray-500 mb-1">Auto Code</label>
                                <input type="text" value="{{ $nextCatCode }}" class="w-full border rounded p-2 bg-gray-100 text-gray-500 text-sm" readonly>
                                <input type="hidden" name="code" value="{{ $nextCatCode }}">
                            </div>
                            <div class="mb-3">
                                <label class="block text-xs font-medium text-gray-500 mb-1">Category Name</label>
                                <input type="text" name="name" placeholder="e.g., Electronics" class="w-full border rounded p-2 text-sm" required>
                            </div>
                            <button type="submit" class="w-full bg-blue-600 text-white p-2 rounded text-sm font-semibold hover:bg-blue-700">+ Add Category</button>
                        </form>
                    </div>
                    <div>
                        <h4 class="font-semibold text-sm mb-3 text-gray-700 flex items-center gap-1"><span>📏</span> Add Unit</h4>
                        <form method="POST" action="{{ route('units.store') }}">
                            @csrf
                            <div class="mb-2">
                                <label class="block text-xs font-medium text-gray-500 mb-1">Auto Code</label>
                                <input type="text" value="{{ $nextUnitCode }}" class="w-full border rounded p-2 bg-gray-100 text-gray-500 text-sm" readonly>
                            </div>
                            <div class="grid grid-cols-2 gap-2 mb-3">
                                <div>
                                    <label class="block text-xs font-medium text-gray-500 mb-1">Unit Name</label>
                                    <input type="text" name="name" placeholder="e.g., Pieces" class="w-full border rounded p-2 text-sm" required>
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-gray-500 mb-1">Short Code</label>
                                    <input type="text" name="short_code" placeholder="e.g., Pcs" class="w-full border rounded p-2 text-sm" required>
                                </div>
                            </div>
                            <button type="submit" class="w-full bg-green-600 text-white p-2 rounded text-sm font-semibold hover:bg-green-700">+ Add Unit</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>