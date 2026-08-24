<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight flex items-center gap-2">
                <span>↩️</span> {{ isset($saleReturn) ? 'Edit Sale Return: ' . $saleReturn->return_no : 'New Sale Return' }}
            </h2>
        </div>
    </x-slot>

    <div class="py-8" x-data="returnForm()">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if (session('error') || $errors->any())
                <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded-2xl text-sm font-semibold mb-4">
                    @if (session('error')) {{ session('error') }} @endif
                    @foreach ($errors->all() as $error) <p>{{ $error }}</p> @endforeach
                </div>
            @endif

            <div class="bg-white p-4 rounded-xl shadow-sm mb-6 flex justify-between items-center">
                <h3 class="font-bold text-gray-800">{{ isset($saleReturn) ? 'Update Return Details' : 'Return Details' }}</h3>
                <div class="flex gap-2">
                    <a href="{{ route('sale-returns.index') }}" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm font-semibold">Cancel</a>
                    <button type="submit" form="return-form" class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-blue-700">{{ isset($saleReturn) ? 'Update Return' : 'Save Return' }}</button>
                </div>
            </div>

            <form id="return-form" method="POST" action="{{ isset($saleReturn) ? route('sale-returns.update', $saleReturn) : route('sale-returns.store') }}">
                @csrf
                @if(isset($saleReturn)) @method('PUT') @endif
                
                <input type="hidden" name="grand_total" :value="grandTotal">
                <input type="hidden" name="total_tax" :value="totalTax">

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                        <h4 class="font-bold text-gray-700 mb-4 text-sm uppercase">Customer Details</h4>
                        <div class="mb-3">
                            <label class="block text-xs font-medium text-gray-500 mb-1">Customer / Party</label>
                            <select name="customer_id" class="w-full border border-gray-300 rounded-lg p-2 text-sm" required>
                                <option value="">-- Select Customer --</option>
                                @foreach($customers as $cust)
                                    <option value="{{ $cust->id }}" {{ (isset($saleReturn) && $saleReturn->customer_id == $cust->id) ? 'selected' : '' }}>{{ $cust->code }} - {{ $cust->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="block text-xs font-medium text-gray-500 mb-1">Description</label>
                            <textarea name="description" rows="2" class="w-full border border-gray-300 rounded-lg p-2 text-sm" placeholder="Return reason...">{{ isset($saleReturn) ? $saleReturn->description : '' }}</textarea>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                        <h4 class="font-bold text-gray-700 mb-4 text-sm uppercase">Return Meta</h4>
                        <div class="grid grid-cols-2 gap-3 mb-3">
                            <div>
                                <label class="block text-xs font-medium text-gray-500 mb-1">Return #</label>
                                <input type="text" value="{{ isset($saleReturn) ? $saleReturn->return_no : $nextReturnNo }}" class="w-full border border-gray-300 rounded-lg p-2 text-sm bg-gray-50" readonly>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-500 mb-1">Date</label>
                                <input type="date" name="date" value="{{ isset($saleReturn) ? \Carbon\Carbon::parse($saleReturn->date)->format('Y-m-d') : date('Y-m-d') }}" class="w-full border border-gray-300 rounded-lg p-2 text-sm" required>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Return Account Searchable Dropdown -->
                    @php
                        $selReturnId = old('return_account_id', $selectedReturnId ?? '');
                        $selReturnName = '';
                        if($selReturnId) { $a = $incomeAccounts->where('id', $selReturnId)->first(); if($a) $selReturnName = $a->code . ' - ' . $a->name; }
                    @endphp
                    <div class="col-span-2 mt-3" x-data="{ open: false, search: '{{ $selReturnName }}', selectedAccount: '{{ $selReturnId }}' }">
                        <label class="block text-xs font-medium text-gray-500 mb-1">Sales Return / Income Account (To Debit)</label>
                        <div class="relative" @click.outside="open = false">
                            <input type="text" @click="open = true" @input="open = true" @keydown.enter.prevent="open = false" x-model="search" placeholder="Search Account..." class="w-full border border-gray-300 rounded-lg p-2 text-sm" required>
                            <input type="hidden" name="return_account_id" x-model="selectedAccount" required>
                            <div x-show="open" class="absolute z-10 mt-1 w-full bg-white border border-gray-300 rounded-lg shadow-lg max-h-48 overflow-y-auto">
                                <template x-for="acc in incomeAccounts.filter(a => a.name.toLowerCase().includes(search.toLowerCase()) || a.code.toLowerCase().includes(search.toLowerCase()))" :key="acc.id">
                                    <div @click="selectedAccount = acc.id; search = acc.code + ' - ' + acc.name; open = false" class="p-2 hover:bg-gray-100 cursor-pointer text-sm border-b border-gray-100">
                                        <span x-text="acc.code + ' - ' + acc.name"></span>
                                    </div>
                                </template>
                                <div x-show="incomeAccounts.filter(a => a.name.toLowerCase().includes(search.toLowerCase())).length === 0" class="p-2 text-gray-400 text-sm text-center">No account found</div>
                            </div>
                        </div>
                    </div>

                    <!-- Tax Account Searchable Dropdown -->
                    @php
                        $selTaxId = old('tax_account_id', $selectedTaxId ?? '');
                        $selTaxName = '';
                        if($selTaxId) { $a = $taxAccounts->where('id', $selTaxId)->first(); if($a) $selTaxName = $a->code . ' - ' . $a->name; }
                    @endphp
                    <div class="col-span-2 mt-3" x-data="{ open: false, search: '{{ $selTaxName }}', selectedAccount: '{{ $selTaxId }}' }">
                        <label class="block text-xs font-medium text-gray-500 mb-1">Tax / VAT Account (To Debit)</label>
                        <div class="relative" @click.outside="open = false">
                            <input type="text" @click="open = true" @input="open = true" @keydown.enter.prevent="open = false" x-model="search" placeholder="Search Tax Account..." class="w-full border border-gray-300 rounded-lg p-2 text-sm">
                            <input type="hidden" name="tax_account_id" x-model="selectedAccount">
                            <div x-show="open" class="absolute z-10 mt-1 w-full bg-white border border-gray-300 rounded-lg shadow-lg max-h-48 overflow-y-auto">
                                <template x-for="acc in taxAccounts.filter(a => a.name.toLowerCase().includes(search.toLowerCase()) || a.code.toLowerCase().includes(search.toLowerCase()))" :key="acc.id">
                                    <div @click="selectedAccount = acc.id; search = acc.code + ' - ' + acc.name; open = false" class="p-2 hover:bg-gray-100 cursor-pointer text-sm border-b border-gray-100">
                                        <span x-text="acc.code + ' - ' + acc.name"></span>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Dynamic Items Table -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 mb-6 overflow-hidden">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-bold text-gray-600 uppercase w-10">#</th>
                                <th class="px-4 py-3 text-left text-xs font-bold text-gray-600 uppercase">Item (Searchable)</th>
                                <th class="px-4 py-3 text-left text-xs font-bold text-gray-600 uppercase w-32">Unit</th>
                                <th class="px-4 py-3 text-left text-xs font-bold text-gray-600 uppercase w-40">Qty</th>
                                <th class="px-4 py-3 text-left text-xs font-bold text-gray-600 uppercase w-28">Price</th>
                                <th class="px-4 py-3 text-left text-xs font-bold text-gray-600 uppercase w-20">Tax%</th>
                                <th class="px-4 py-3 text-right text-xs font-bold text-gray-600 uppercase w-28">Total</th>
                                <th class="px-4 py-3 text-center text-xs font-bold text-gray-600 uppercase w-10">X</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-100">
                            <template x-for="(row, index) in rows" :key="index">
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-2 text-sm text-gray-500" x-text="index + 1"></td>
                                    <td class="px-4 py-2">
                                        <div x-data="{ open: false }" class="relative" @click.outside="open = false">
                                            <input type="text" 
                                                   @click="open = true" 
                                                   @input="open = true" 
                                                   @keydown.enter.prevent="
                                                       let filtered = itemsList.filter(i => (i.name.toLowerCase().includes(row.search.toLowerCase()) || i.code.toLowerCase().includes(row.search.toLowerCase())));
                                                       if(filtered.length > 0) { selectItem(index, filtered[0]); open = false; }
                                                   " 
                                                   x-model="row.search" 
                                                   placeholder="Search Item..." 
                                                   class="w-full border border-gray-300 rounded-lg p-2 text-sm" required>
                                            <input type="hidden" name="item_id[]" x-model="row.item_id" required>
                                            <div x-show="open" class="absolute z-20 mt-1 w-full bg-white border border-slate-300 rounded-lg shadow-lg max-h-48 overflow-y-auto">
                                                <template x-for="item in itemsList.filter(i => (i.name.toLowerCase().includes(row.search.toLowerCase()) || i.code.toLowerCase().includes(row.search.toLowerCase())))" :key="item.id">
                                                    <div @click="selectItem(index, item); open = false" class="p-2 hover:bg-gray-100 cursor-pointer text-sm border-b border-gray-100">
                                                        <span x-text="item.code + ' - ' + item.name"></span>
                                                    </div>
                                                </template>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-2">
                                        <input type="text" name="unit[]" x-model="row.unit" class="w-full border border-gray-300 rounded-lg p-2 text-sm bg-gray-50" readonly>
                                    </td>
                                    <td class="px-4 py-2">
                                        <input type="number" name="qty[]" x-model.number="row.qty" @input="calculate(row)" step="0.01" class="w-full border border-gray-300 rounded-lg p-2 text-sm text-right font-bold" required>
                                    </td>
                                    <td class="px-4 py-2">
                                        <input type="number" name="price[]" x-model.number="row.price" @input="calculate(row)" step="0.01" class="w-full border border-gray-300 rounded-lg p-2 text-sm text-right" required>
                                    </td>
                                    <td class="px-4 py-2">
                                        <input type="number" name="tax[]" x-model.number="row.tax" @input="calculate(row)" step="0.01" class="w-full border border-gray-300 rounded-lg p-2 text-sm text-right">
                                    </td>
                                    <td class="px-4 py-2 text-right text-sm font-bold text-gray-800">
                                        <span x-text="row.total.toFixed(2)"></span>
                                        <input type="hidden" name="line_total[]" :value="row.total.toFixed(2)">
                                    </td>
                                    <td class="px-4 py-2 text-center">
                                        <button type="button" @click="removeRow(index)" x-show="rows.length > 1" class="text-red-500 font-bold hover:text-red-700">✕</button>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                    <div class="p-4 bg-gray-50 border-t">
                        <button type="button" @click="addRow()" class="text-blue-600 font-semibold text-sm hover:underline">+ Add New Line</button>
                    </div>
                </div>

                <!-- Summary -->
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Subtotal:</span>
                            <span class="font-medium">Rs. <span x-text="subtotal.toFixed(2)"></span></span>
                        </div>
                        <div class="flex justify-between text-green-600">
                            <span>Total Tax:</span>
                            <span class="font-medium">+ Rs. <span x-text="totalTax.toFixed(2)"></span></span>
                        </div>
                        <div class="flex justify-between font-bold text-lg text-gray-900 border-t pt-4 mt-3">
                            <span>GRAND TOTAL (To Return):</span>
                            <span>Rs. <span x-text="grandTotal.toFixed(2)"></span></span>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
        function returnForm() {
            return {
                incomeAccounts: @json($incomeAccounts),
                taxAccounts: @json($taxAccounts),
                itemsList: [
                    @foreach($items as $i)
                    { "id": "{{ $i->id }}", "code": "{{ $i->code }}", "name": "{{ $i->name }}", "price": "{{ $i->sale_price }}", "unit": "{{ $i->unit?->short_code ?? 'N/A' }}" },
                    @endforeach
                ],
                rows: [
                    @if(old('item_id'))
                        @php $oldItems = $items->keyBy('id'); @endphp
                        @foreach(old('item_id') as $k => $oldItemId)
                        @php $it = $oldItems->get($oldItemId); @endphp
                        { 
                            item_id: '{{ $oldItemId }}', 
                            search: '{{ $it ? $it->code . ' - ' . $it->name : '' }}',
                            unit: '{{ old('unit')[$k] ?? '' }}', 
                            qty: '{{ old('qty')[$k] ?? 1 }}', 
                            price: '{{ old('price')[$k] ?? 0 }}', 
                            tax: '{{ old('tax')[$k] ?? 0 }}', 
                            total: '{{ old('line_total')[$k] ?? 0 }}' 
                        },
                        @endforeach
                    @elseif(isset($saleReturn))
                        @foreach($saleReturn->items as $item)
                        { 
                            item_id: '{{ $item->item_id }}', 
                            search: '{{ $item->item->code }} - {{ $item->item->name }}',
                            unit: '{{ $item->item->unit?->short_code ?? 'N/A' }}', 
                            qty: {{ $item->qty }}, 
                            price: {{ $item->price }}, 
                            tax: 0, // Tax percent DB mein save nahi tha, isliye 0 rakha
                            total: {{ $item->total }} 
                        },
                        @endforeach
                    @else
                        { item_id: '', search: '', unit: '', qty: 1, price: 0, tax: 0, total: 0 }
                    @endif
                ],
                subtotal: 0,
                totalTax: 0,
                grandTotal: 0,

                init() {
                    this.calculateAll();
                },
                addRow() {
                    this.rows.push({ item_id: '', search: '', unit: '', qty: 1, price: 0, tax: 0, total: 0 });
                },
                removeRow(index) {
                    this.rows.splice(index, 1);
                    this.calculateAll();
                },
                selectItem(index, item) {
                    const row = this.rows[index];
                    row.item_id = item.id;
                    row.search = item.code + ' - ' + item.name;
                    row.price = item.price;
                    row.unit = item.unit;
                    this.calculate(row);
                },
                calculate(row) {
                    let lineBase = row.qty * row.price;
                    let taxAmount = lineBase * (row.tax / 100);
                    row.total = lineBase + taxAmount;
                    this.calculateAll();
                },
                calculateAll() {
                    this.subtotal = this.rows.reduce((sum, row) => sum + (row.qty * row.price), 0);
                    this.totalTax = this.rows.reduce((sum, row) => {
                        let lineBase = row.qty * row.price;
                        return sum + (lineBase * (row.tax / 100));
                    }, 0);
                    this.grandTotal = this.subtotal + this.totalTax;
                }
            }
        }
    </script>
</x-app-layout>