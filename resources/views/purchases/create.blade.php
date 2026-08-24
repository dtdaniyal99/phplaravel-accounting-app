<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight flex items-center gap-2">
                <span>🛒</span> {{ isset($purchase) ? 'Edit Purchase Bill' : 'New Purchase Bill' }}
            </h2>
        </div>
    </x-slot>

    <div class="py-8" x-data="invoiceForm()">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="bg-white p-4 rounded-xl shadow-sm mb-6 flex justify-between items-center">
                <h3 class="font-bold text-gray-800">{{ isset($purchase) ? 'Update Bill' : 'Bill Header' }}</h3>
                <div class="flex gap-2">
                    <a href="{{ route('purchases.index') }}" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm font-semibold">Cancel</a>
                    <button type="submit" form="purchase-form" class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-blue-700">{{ isset($purchase) ? 'Update Bill' : 'Save Bill' }}</button>
                </div>
            </div>

            <form id="purchase-form" method="POST" action="{{ isset($purchase) ? route('purchases.update', $purchase) : route('purchases.store') }}">
                @csrf
                @if(isset($purchase)) @method('PUT') @endif
                
                <input type="hidden" name="subtotal" :value="subtotal">
                <input type="hidden" name="total_discount" :value="totalDiscount">
                <input type="hidden" name="total_tax" :value="totalTax">
                <input type="hidden" name="grand_total" :value="grandTotal">
                <input type="hidden" name="balance_due" :value="balanceDue">

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                        <h4 class="font-bold text-gray-700 mb-4 text-sm uppercase">Supplier Details</h4>
                        <div class="mb-3">
                            <label class="block text-xs font-medium text-gray-500 mb-1">Supplier / Party</label>
                            <select name="supplier_id" class="w-full border border-gray-300 rounded-lg p-2 text-sm" required>
                                <option value="">-- Select Supplier --</option>
                                @foreach($suppliers as $supp)
                                    <option value="{{ $supp->id }}" {{ (isset($purchase) && $purchase->supplier_id == $supp->id) ? 'selected' : '' }}>{{ $supp->code }} - {{ $supp->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="block text-xs font-medium text-gray-500 mb-1">Billing Address</label>
                            <textarea name="billing_address" rows="2" class="w-full border border-gray-300 rounded-lg p-2 text-sm" placeholder="Street, City, State...">{{ isset($purchase) ? $purchase->billing_address : '' }}</textarea>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                        <h4 class="font-bold text-gray-700 mb-4 text-sm uppercase">Bill Meta</h4>
                        <div class="grid grid-cols-2 gap-3 mb-3">
                            <div>
                                <label class="block text-xs font-medium text-gray-500 mb-1">Bill #</label>
                                <input type="text" value="{{ isset($purchase) ? $purchase->bill_no : $nextBillNo }}" class="w-full border border-gray-300 rounded-lg p-2 text-sm bg-gray-50" readonly>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-500 mb-1">Date</label>
                                <input type="date" name="date" value="{{ isset($purchase) ? \Carbon\Carbon::parse($purchase->date)->format('Y-m-d') : date('Y-m-d') }}" class="w-full border border-gray-300 rounded-lg p-2 text-sm" required>
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-medium text-gray-500 mb-1">Due Date</label>
                                <input type="date" name="due_date" value="{{ isset($purchase) && $purchase->due_date ? \Carbon\Carbon::parse($purchase->due_date)->format('Y-m-d') : '' }}" class="w-full border border-gray-300 rounded-lg p-2 text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-500 mb-1">Warehouse</label>
                                <input type="text" name="warehouse" value="Main" class="w-full border border-gray-300 rounded-lg p-2 text-sm">
                            </div>
                        </div>
                    </div>
                    
                    <!-- Expense Account Searchable Dropdown -->
                    <div class="col-span-2 mt-3" x-data="{ open: false, search: '', selectedAccount: '{{ $selectedExpenseId ?? '' }}' }">
                        <label class="block text-xs font-medium text-gray-500 mb-1">Expense / Purchase Account</label>
                        <div class="relative" @click.outside="open = false">
                            <input type="text" @click="open = true" @input="open = true" @keydown.enter.prevent="open = false" x-model="search" placeholder="Search Expense Account..." class="w-full border border-gray-300 rounded-lg p-2 text-sm" required>
                            <input type="hidden" name="expense_account_id" x-model="selectedAccount" required>
                            <div x-show="open" class="absolute z-10 mt-1 w-full bg-white border border-gray-300 rounded-lg shadow-lg max-h-48 overflow-y-auto">
                                <template x-for="acc in expenseAccounts.filter(a => a.name.toLowerCase().includes(search.toLowerCase()) || a.code.toLowerCase().includes(search.toLowerCase()))" :key="acc.id">
                                    <div @click="selectedAccount = acc.id; search = acc.code + ' - ' + acc.name; open = false" class="p-2 hover:bg-gray-100 cursor-pointer text-sm border-b border-gray-100">
                                        <span x-text="acc.code + ' - ' + acc.name"></span>
                                    </div>
                                </template>
                                <div x-show="expenseAccounts.filter(a => a.name.toLowerCase().includes(search.toLowerCase())).length === 0" class="p-2 text-gray-400 text-sm text-center">No account found</div>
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
                                <th class="px-4 py-3 text-left text-xs font-bold text-gray-600 uppercase">Item</th>
                                <th class="px-4 py-3 text-left text-xs font-bold text-gray-600 uppercase">Description</th>
                                <th class="px-4 py-3 text-left text-xs font-bold text-gray-600 uppercase w-16">Unit</th>
                                <th class="px-4 py-3 text-left text-xs font-bold text-gray-600 uppercase w-20">Qty</th>
                                <th class="px-4 py-3 text-left text-xs font-bold text-gray-600 uppercase w-24">Price</th>
                                <th class="px-4 py-3 text-left text-xs font-bold text-gray-600 uppercase w-20">Disc%</th>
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
                                        <select name="item_id[]" x-model="row.item_id" @change="selectItem(index)" class="w-full border border-gray-300 rounded-lg p-2 text-sm" required>
                                            <option value="">-- Select Item --</option>
                                            @foreach($items as $item)
                                                <option value="{{ $item->id }}" data-price="{{ $item->purchase_price }}" data-unit="{{ $item->unit?->short_code ?? 'N/A' }}" data-desc="{{ $item->name }}">{{ $item->code }} - {{ $item->name }}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td class="px-4 py-2">
                                        <input type="text" name="description[]" x-model="row.description" class="w-full border border-gray-300 rounded-lg p-2 text-sm">
                                    </td>
                                    <td class="px-4 py-2">
                                        <input type="text" name="unit[]" x-model="row.unit" class="w-full border border-gray-300 rounded-lg p-2 text-sm bg-gray-50" readonly>
                                    </td>
                                    <td class="px-4 py-2">
                                        <input type="number" name="qty[]" x-model.number="row.qty" @input="calculate(row)" step="0.01" class="w-full border border-gray-300 rounded-lg p-2 text-sm text-right" required>
                                    </td>
                                    <td class="px-4 py-2">
                                        <input type="number" name="price[]" x-model.number="row.price" @input="calculate(row)" step="0.01" class="w-full border border-gray-300 rounded-lg p-2 text-sm text-right" required>
                                    </td>
                                    <td class="px-4 py-2">
                                        <input type="number" name="discount[]" x-model.number="row.discount" @input="calculate(row)" step="0.01" class="w-full border border-gray-300 rounded-lg p-2 text-sm text-right">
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

                <!-- Notes & Summary -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                        <h4 class="font-bold text-gray-700 mb-4 text-sm uppercase">Notes & Terms</h4>
                        <div class="mb-3">
                            <label class="block text-xs font-medium text-gray-500 mb-1">Supplier Notes</label>
                            <textarea name="notes" rows="3" class="w-full border border-gray-300 rounded-lg p-2 text-sm" placeholder="e.g., Pay within 30 days...">{{ isset($purchase) ? $purchase->notes : '' }}</textarea>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-500 mb-1">Internal Staff Notes</label>
                            <textarea name="staff_notes" rows="2" class="w-full border border-gray-300 rounded-lg p-2 text-sm" placeholder="Internal remarks...">{{ isset($purchase) ? $purchase->staff_notes : '' }}</textarea>
                        </div>
                    </div>
                    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                        <h4 class="font-bold text-gray-700 mb-4 text-sm uppercase">Summary</h4>
                        <div class="space-y-3 text-sm">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Subtotal:</span>
                                <span class="font-medium">Rs. <span x-text="subtotal.toFixed(2)"></span></span>
                            </div>
                            <div class="flex justify-between text-red-600">
                                <span>Total Discount:</span>
                                <span class="font-medium">- Rs. <span x-text="totalDiscount.toFixed(2)"></span></span>
                            </div>
                            <div class="flex justify-between text-green-600">
                                <span>Tax / VAT:</span>
                                <span class="font-medium">+ Rs. <span x-text="totalTax.toFixed(2)"></span></span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Shipping / Freight:</span>
                                <input type="number" name="shipping_cost" x-model.number="shippingCost" @input="updateGrandTotal()" step="0.01" class="w-32 border border-gray-300 rounded-lg p-1 text-right text-sm" placeholder="0.00" value="{{ isset($purchase) ? $purchase->shipping_cost : 0 }}">
                            </div>
                            <div class="border-t border-gray-200 pt-3 mt-3 flex justify-between font-bold text-lg">
                                <span>GRAND TOTAL:</span>
                                <span>Rs. <span x-text="grandTotal.toFixed(2)"></span></span>
                            </div>
                            <div class="flex justify-between text-gray-600">
                                <span>Paid Amount:</span>
                                <input type="number" name="paid_amount" x-model.number="paidAmount" @input="updateBalance()" step="0.01" class="w-32 border border-gray-300 rounded-lg p-1 text-right text-sm" placeholder="0.00" value="{{ isset($purchase) ? $purchase->paid_amount : 0 }}">
                            </div>
                            <div class="border-t border-gray-200 pt-3 mt-3 flex justify-between font-bold text-red-600">
                                <span>BALANCE DUE:</span>
                                <span>Rs. <span x-text="balanceDue.toFixed(2)"></span></span>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
        function invoiceForm() {
            return {
                expenseAccounts: @json($expenseAccounts),
                rows: [
                    @if(isset($purchase))
                        @foreach($purchase->items as $item)
                        { 
                            item_id: '{{ $item->item_id }}', 
                            description: '{{ $item->description }}', 
                            unit: '{{ $item->unit }}', 
                            qty: {{ $item->qty }}, 
                            price: {{ $item->price }}, 
                            discount: {{ $item->discount_percent }}, 
                            tax: {{ $item->tax_percent }}, 
                            total: {{ $item->total }} 
                        },
                        @endforeach
                    @else
                        { item_id: '', description: '', unit: '', qty: 1, price: 0, discount: 0, tax: 0, total: 0 }
                    @endif
                ],
                shippingCost: {{ isset($purchase) ? $purchase->shipping_cost : 0 }},
                paidAmount: {{ isset($purchase) ? $purchase->paid_amount : 0 }},
                subtotal: 0,
                totalDiscount: 0,
                totalTax: 0,
                grandTotal: 0,
                balanceDue: 0,

                init() {
                    this.calculateAll(); // Page load par totals calculate karna
                },
                addRow() {
                    this.rows.push({ item_id: '', description: '', unit: '', qty: 1, price: 0, discount: 0, tax: 0, total: 0 });
                },
                removeRow(index) {
                    this.rows.splice(index, 1);
                    this.calculateAll();
                },
                selectItem(index) {
                    const row = this.rows[index];
                    const selectElement = document.querySelectorAll('select[name="item_id[]"]')[index];
                    const selectedOption = selectElement.options[selectElement.selectedIndex];
                    
                    if (selectedOption.value) {
                        row.price = parseFloat(selectedOption.dataset.price || 0);
                        row.unit = selectedOption.dataset.unit || '';
                        row.description = selectedOption.dataset.desc || '';
                        this.calculate(row);
                    }
                },
                calculate(row) {
                    let lineBase = row.qty * row.price;
                    let discountAmount = lineBase * (row.discount / 100);
                    let taxableAmount = lineBase - discountAmount;
                    let taxAmount = taxableAmount * (row.tax / 100);
                    row.total = taxableAmount + taxAmount;
                    this.calculateAll();
                },
                calculateAll() {
                    this.subtotal = this.rows.reduce((sum, row) => sum + (row.qty * row.price), 0);
                    this.totalDiscount = this.rows.reduce((sum, row) => sum + ((row.qty * row.price) * (row.discount / 100)), 0);
                    this.totalTax = this.rows.reduce((sum, row) => {
                        let lineBase = row.qty * row.price;
                        let disc = lineBase * (row.discount / 100);
                        return sum + ((lineBase - disc) * (row.tax / 100));
                    }, 0);
                    this.updateGrandTotal();
                },
                updateGrandTotal() {
                    this.grandTotal = this.subtotal - this.totalDiscount + this.totalTax + parseFloat(this.shippingCost || 0);
                    this.updateBalance();
                },
                updateBalance() {
                    this.balanceDue = this.grandTotal - parseFloat(this.paidAmount || 0);
                }
            }
        }
    </script>
</x-app-layout>