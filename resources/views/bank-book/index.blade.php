<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight flex items-center gap-2">
            <span>🏦</span> Bank Book
        </h2>
    </x-slot>

    <div class="py-8 bg-slate-50/50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            @if (session('success'))
                <div class="bg-emerald-500/10 border border-emerald-500/20 text-emerald-800 p-4 rounded-2xl text-sm font-semibold">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="bg-rose-500/10 border border-rose-500/20 text-rose-800 p-4 rounded-2xl text-sm font-semibold">{{ session('error') }}</div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                
                               <!-- Left Column: Voucher Form -->
                               <div class="lg:col-span-5">
                    <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-200/60 lg:sticky lg:top-8">
                        
                        @php
                            $formAction = $editVoucherNo ? route('bank-book.update', $editVoucherNo) : route('bank-book.store');
                            $btnText = $editVoucherNo ? 'Update Voucher' : 'Save Voucher';
                            $btnColor = $editVoucherNo ? 'bg-emerald-600 hover:bg-emerald-700' : 'bg-blue-600 hover:bg-blue-700';

                            // Initial rows for Alpine.js
                            $initialRows = [];
                            if ($editVoucherNo && $editRows->isNotEmpty()) {
                                foreach($editRows as $row) {
                                    $initialRows[] = [
                                        'account_id' => (string)$row->account_id,
                                        'search' => $row->account->code . ' - ' . $row->account->name,
                                        'cheque_no' => (string)$row->cheque_no,
                                        'debit' => (string)$row->debit_amount,
                                        'credit' => (string)$row->credit_amount,
                                        'description' => (string)$row->description
                                    ];
                                }
                            }
                            if (empty($initialRows)) {
                                $initialRows = [['account_id' => '', 'search' => '', 'cheque_no' => '', 'debit' => '', 'credit' => '', 'description' => '']];
                            }
                        @endphp

                        <h3 class="text-base font-bold text-slate-900 mb-4 border-b pb-2">
                            {{ $editVoucherNo ? 'Edit Voucher: ' . $editVoucherNo : 'New Bank Voucher' }}
                        </h3>
                        
                        <form method="POST" action="{{ $formAction }}" x-data="bankForm()">
                            @csrf
                            @if($editVoucherNo) @method('PUT') @endif
                            
                            <div class="mb-3">
                                <label class="block text-xs font-bold uppercase text-slate-500 mb-1.5">Select Bank</label>
                                <select name="bank_account_id" class="w-full border border-slate-200 rounded-xl p-2 text-sm" required>
                                    <option value="">-- Select Bank --</option>
                                    @foreach($bankAccounts as $bank)
                                        <option value="{{ $bank->id }}" {{ ($masterData && $masterData->bank_account_id == $bank->id) ? 'selected' : '' }}>{{ $bank->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="grid grid-cols-2 gap-3 mb-3">
                                <div>
                                    <label class="block text-xs font-bold uppercase text-slate-500 mb-1.5">Voucher #</label>
                                    <input type="text" value="{{ $editVoucherNo ? $editVoucherNo : $nextVoucherNo }}" class="w-full bg-slate-100 border border-slate-200 rounded-xl p-2 text-xs font-bold text-slate-600" readonly>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold uppercase text-slate-500 mb-1.5">Date</label>
                                    <input type="date" name="date" value="{{ $masterData ? \Carbon\Carbon::parse($masterData->date)->format('Y-m-d') : date('Y-m-d') }}" class="w-full border border-slate-200 rounded-xl p-2 text-sm" required>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="block text-xs font-bold uppercase text-slate-500 mb-1.5">Memo / Description</label>
                                <textarea name="master_description" rows="2" class="w-full border border-slate-200 rounded-xl p-2 text-sm">{{ $masterData ? $masterData->description : '' }}</textarea>
                            </div>

                            <!-- Dynamic Rows Area -->
                            <div class="space-y-3">
                                <template x-for="(row, index) in rows" :key="index">
                                    <div class="row-wrapper p-3 bg-slate-50 border border-slate-200 rounded-xl space-y-2" x-data="{ open: false }">
                                        
                                        <!-- Searchable Dropdown for Account -->
                                        <div class="relative" @click.outside="open = false">
                                            <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Account</label>
                                            <input type="text" @click="open = true" @input="open = true" @keydown.enter.prevent="open = false" x-model="row.search" placeholder="Search Account..." class="w-full border border-slate-200 rounded-xl p-2 text-sm" required>
                                            <input type="hidden" name="account_id[]" x-model="row.account_id" required>
                                            
                                            <div x-show="open" class="absolute z-10 mt-1 w-full bg-white border border-slate-300 rounded-lg shadow-lg max-h-48 overflow-y-auto">
                                                <template x-for="acc in accounts.filter(a => (a.name.toLowerCase().includes(row.search.toLowerCase()) || a.code.toLowerCase().includes(row.search.toLowerCase())))" :key="acc.id">
                                                    <div @click="row.account_id = acc.id; row.search = acc.code + ' - ' + acc.name; open = false" class="p-2 hover:bg-gray-100 cursor-pointer text-sm border-b border-gray-100">
                                                        <span x-text="acc.code + ' - ' + acc.name"></span>
                                                    </div>
                                                </template>
                                                <div x-show="accounts.filter(a => a.name.toLowerCase().includes(row.search.toLowerCase())).length === 0" class="p-2 text-gray-400 text-sm text-center">No account found</div>
                                            </div>
                                        </div>

                                        <div class="grid grid-cols-12 gap-2">
                                            <input type="text" name="cheque_no[]" x-model="row.cheque_no" placeholder="Cheque #" class="col-span-6 border border-slate-200 rounded-xl p-2 text-xs">
                                            <input type="number" name="debit[]" x-model="row.debit" step="0.01" placeholder="Dr" class="col-span-3 border border-slate-200 rounded-xl p-2 text-sm text-green-600 font-semibold">
                                            <input type="number" name="credit[]" x-model="row.credit" step="0.01" placeholder="Cr" class="col-span-3 border border-slate-200 rounded-xl p-2 text-sm text-red-600 font-semibold">
                                        </div>
                                        
                                        <input type="text" name="description[]" x-model="row.description" placeholder="Row Description / Narration" class="w-full border border-slate-200 rounded-xl p-2 text-xs text-slate-500">
                                        
                                        <button type="button" @click="rows.splice(index, 1)" x-show="rows.length > 1" class="w-full text-red-500 text-xs font-semibold">&times; Remove</button>
                                    </div>
                                </template>
                            </div>

                            <button type="button" @click="rows.push({ account_id: '', search: '', cheque_no: '', debit: '', credit: '', description: '' })" class="w-full mt-2 text-white bg-gray-500 hover:bg-gray-600 text-sm py-1.5 rounded-xl font-semibold">+ Add Row</button>

                            <button type="submit" class="w-full mt-4 {{ $btnColor }} text-white px-4 py-2.5 rounded-xl font-bold text-sm">
                                {{ $btnText }}
                            </button>
                            @if($editVoucherNo)
                                <a href="{{ route('bank-book.index') }}" class="block text-center mt-2 text-slate-400 hover:text-slate-600 text-xs font-semibold">Cancel Edit</a>
                            @endif
                        </form>
                    </div>
                </div>

                <!-- Right Column: Vouchers Table -->
                <div class="lg:col-span-7">
                    <div class="bg-white rounded-3xl shadow-sm border border-slate-200/60 overflow-hidden">
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200 whitespace-nowrap">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-600 uppercase">Voucher</th>
                                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-600 uppercase">Date</th>
                                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-600 uppercase">Entries (Dr / Cr)</th>
                                        <th class="px-4 py-3 text-right text-xs font-bold text-gray-600 uppercase">Total</th>
                                        <th class="px-4 py-3 text-center text-xs font-bold text-gray-600 uppercase">Action</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-100 text-xs">
                                    @forelse($vouchers as $voucher)
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-4 py-3 font-bold text-blue-600">{{ $voucher->voucher_no }}</td>
                                            <td class="px-4 py-3 text-gray-600">{{ \Carbon\Carbon::parse($voucher->date)->format('d M, Y') }}</td>
                                            <td class="px-4 py-3 text-gray-600">
                                                @php
                                                    $entries = \App\Models\BankTransaction::where('voucher_no', $voucher->voucher_no)->with('account')->get();
                                                @endphp
                                                @foreach($entries as $entry)
                                                    <div class="mb-1">
                                                        <span class="font-medium">{{ $entry->account->name }}</span>
                                                        @if($entry->description)
                                                            <span class="text-gray-400 italic text-[10px]">({{ $entry->description }})</span>
                                                        @endif
                                                        <span class="font-bold {{ $entry->debit_amount > 0 ? 'text-green-600' : 'text-red-600' }}">
                                                            [{{ $entry->debit_amount > 0 ? 'Dr: ' . number_format($entry->debit_amount, 0) : 'Cr: ' . number_format($entry->credit_amount, 0) }}]
                                                        </span>
                                                    </div>
                                                @endforeach
                                            </td>
                                            <td class="px-4 py-3 text-right font-bold text-gray-800">Rs. {{ number_format($voucher->total_amount, 2) }}</td>
                        
                                            <td class="px-4 py-3 text-center">
                                                <div class="flex items-center justify-center gap-3">
                                                    <!-- Edit Button -->
                                                    <a href="{{ route('bank-book.edit', $voucher->voucher_no) }}" class="text-blue-600 hover:text-blue-800 font-semibold">Edit</a>
                                                    
                                                    <!-- Delete Button -->
                                                    <form action="{{ route('bank-book.destroy', $voucher->voucher_no) }}" method="POST" onsubmit="return confirm('Delete this Voucher?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="text-red-600 hover:text-red-800 font-semibold">Delete</button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="px-6 py-10 text-center text-gray-400">No Bank Vouchers found.</td>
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

    <!-- Pure Alpine.js Script (No raw HTML injection) -->
    
    <script>
        function bankForm() {
            return {
                accounts: @json($accounts),
                rows: @json($initialRows)
            }
        }
    </script>
    
</x-app-layout>