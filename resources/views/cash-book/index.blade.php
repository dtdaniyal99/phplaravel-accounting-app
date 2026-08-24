<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex items-center gap-3">
                <div class="p-2.5 bg-gradient-to-tr from-indigo-600 to-violet-500 text-white rounded-xl shadow-md shadow-indigo-500/20">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div>
                    <h2 class="font-bold text-xl text-gray-900 tracking-tight">
                        {{ __('Cash Book') }}
                    </h2>
                    <p class="text-xs text-gray-500 font-medium mt-0.5">Track daily ledger transactions, balances, and entries</p>
                </div>
            </div>

            <div class="inline-flex items-center gap-2 px-3 py-1.5 bg-white border border-gray-200/80 rounded-xl shadow-xs">
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-ping"></span>
                <span class="text-xs font-semibold text-gray-600">Active Register</span>
            </div>
        </div>
    </x-slot>

    <div class="py-8 bg-slate-50/50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Cash In Hand Hero Banner -->
            <div class="relative overflow-hidden bg-slate-900 rounded-3xl p-6 sm:p-8 text-white shadow-xl shadow-slate-900/10">
                <div class="absolute -right-10 -bottom-10 w-64 h-64 bg-emerald-500/10 rounded-full blur-3xl pointer-events-none"></div>
                <div class="absolute -left-10 -top-10 w-64 h-64 bg-indigo-500/10 rounded-full blur-3xl pointer-events-none"></div>

                <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
                    <div>
                        <div class="inline-flex items-center gap-2 px-3 py-1 bg-white/10 backdrop-blur-md rounded-full border border-white/10 text-xs font-medium text-emerald-300 mb-3">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                            </svg>
                            Live Net Balance
                        </div>
                        <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-white">
                            <span class="text-emerald-400 font-semibold text-2xl">Rs.</span> {{ number_format($currentCashBalance, 2) }}
                        </h1>
                        <p class="text-xs text-slate-400 mt-1 font-medium">Available liquid cash in primary account</p>
                    </div>

                    <div class="flex items-center gap-3">
                        <div class="bg-white/5 border border-white/10 p-4 rounded-2xl backdrop-blur-md">
                            <span class="block text-[10px] text-slate-400 uppercase tracking-wider font-semibold">Total Vouchers</span>
                            <span class="text-lg font-bold text-slate-100">{{ is_countable($vouchers) ? count($vouchers) : 0 }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Alerts -->
            @if (session('success'))
                <div class="bg-emerald-500/10 border border-emerald-500/20 text-emerald-800 p-4 rounded-2xl text-xs font-semibold flex items-center gap-3 shadow-xs">
                    <div class="p-1.5 bg-emerald-500 text-white rounded-lg">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if (session('error'))
                <div class="bg-rose-500/10 border border-rose-500/20 text-rose-800 p-4 rounded-2xl text-xs font-semibold flex items-center gap-3 shadow-xs">
                    <div class="p-1.5 bg-rose-500 text-white rounded-lg">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </div>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            <!-- Main Workspace Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

                <!-- Left Column: Entry Form (6 Cols) -->
                <div class="lg:col-span-6">
                    <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-200/60 lg:sticky lg:top-8">
                        @php
                            $formAction = $editVoucher ? route('cash-book.update', $editVoucher) : route('cash-book.store');
                            $btnText = $editVoucher ? 'Update Transaction' : 'Post Voucher';
                            $btnColor = $editVoucher ? 'bg-emerald-600 hover:bg-emerald-700 focus:ring-emerald-500' : 'bg-slate-900 hover:bg-slate-800 focus:ring-slate-900';
                        @endphp

                        <div class="flex items-center justify-between pb-4 mb-6 border-b border-slate-100">
                            <div>
                                <h3 class="text-base font-bold text-slate-900">
                                    {{ $editVoucher ? 'Edit Voucher Record' : 'Create Cash Entry' }}
                                </h3>
                                <p class="text-[11px] text-slate-400">Fill in debit or credit ledger allocations</p>
                            </div>
                            @if($editVoucher)
                                <span class="px-2.5 py-1 bg-amber-50 text-amber-700 border border-amber-200 text-xs font-bold rounded-lg">
                                    {{ $editVoucher->voucher_no }}
                                </span>
                            @endif
                        </div>

                        <form method="POST" action="{{ $formAction }}" class="space-y-5">
                            @csrf
                            @if($editVoucher) @method('PUT') @endif

                            @if ($errors->any())
                                <div class="bg-rose-50 border border-rose-200 text-rose-700 p-3.5 rounded-xl text-xs space-y-1">
                                    <p class="font-bold">Errors found:</p>
                                    <ul class="list-disc pl-4 space-y-0.5">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">Voucher #</label>
                                    <input type="text" value="{{ $editVoucher ? $editVoucher->voucher_no : $nextVoucherNo }}" class="w-full bg-slate-100 border border-slate-200 rounded-xl px-3 py-2 text-xs font-bold text-slate-600 cursor-not-allowed" readonly>
                                </div>
                                <div>
                                    <label for="date" class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">Posting Date</label>
                                    <input type="date" name="date" id="date" value="{{ $editVoucher ? \Carbon\Carbon::parse($editVoucher->date)->format('Y-m-d') : date('Y-m-d') }}" class="w-full border border-slate-200 rounded-xl px-3 py-2 text-xs font-medium focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all" required>
                                </div>
                            </div>

                            <div>
                                <label for="description" class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">Memo / Description</label>
                                <textarea name="master_description" id="description" rows="2" placeholder="Write transaction reference or note..." class="w-full border border-slate-200 rounded-xl px-3 py-2 text-xs font-medium focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all">{{ $editVoucher ? $editVoucher->description : '' }}</textarea>
                            </div>

                            <div class="space-y-3">
                                <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500">Account Allocations</label>
                                
                                <div id="rows-container" class="space-y-3">
                                    @if($editVoucher)
                                        @php
                                            $filteredEntries = $editVoucher->entries->filter(function($e) {
                                                return !str_contains(strtolower($e->account->name), 'cash');
                                            });
                                        @endphp
                                        @foreach($filteredEntries as $entry)
                                        <div class="row-wrapper p-3.5 bg-slate-50 border border-slate-200/80 rounded-2xl transition-all space-y-2.5">
                                            <select name="account_id[]" class="w-full border border-slate-200 rounded-xl p-2 text-xs font-medium focus:ring-2 focus:ring-indigo-500" required>
                                                <option value="">-- Select Target Account --</option>
                                                @foreach($accounts as $acc)
                                                    <option value="{{ $acc->id }}" {{ ($entry->account_id == $acc->id) ? 'selected' : '' }}>{{ $acc->code }} - {{ $acc->name }}</option>
                                                @endforeach
                                            </select>
                                            <div class="grid grid-cols-12 gap-2 items-center">
                                                <div class="col-span-5">
                                                    <input type="number" name="debit[]" value="{{ $entry->debit_amount }}" step="0.01" placeholder="Debit (Dr)" class="w-full border border-slate-200 rounded-xl p-2 text-xs font-semibold text-emerald-700 focus:ring-2 focus:ring-emerald-500">
                                                </div>
                                                <div class="col-span-5">
                                                    <input type="number" name="credit[]" value="{{ $entry->credit_amount }}" step="0.01" placeholder="Credit (Cr)" class="w-full border border-slate-200 rounded-xl p-2 text-xs font-semibold text-rose-700 focus:ring-2 focus:ring-rose-500">
                                                </div>
                                                <div class="col-span-2 text-right">
                                                    <button type="button" onclick="removeRow(this)" class="p-2 text-slate-400 hover:text-rose-600 rounded-lg hover:bg-rose-50 transition-colors">
                                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                        </svg>
                                                    </button>
                                                </div>
                                            </div>
                                            <input type="text" name="description[]" value="{{ $entry->description ?? '' }}" placeholder="Row Description / Narration" class="w-full border border-slate-200 rounded-xl p-2 text-[11px] text-slate-500 focus:ring-2 focus:ring-indigo-500 mt-1">
                                        </div>
                                        @endforeach
                                    @else
                                        <div class="row-wrapper p-3.5 bg-slate-50 border border-slate-200/80 rounded-2xl transition-all space-y-2.5">
                                            <select name="account_id[]" class="w-full border border-slate-200 rounded-xl p-2 text-xs font-medium focus:ring-2 focus:ring-indigo-500" required>
                                                <option value="">-- Select Target Account --</option>
                                                @foreach($accounts as $acc)
                                                    <option value="{{ $acc->id }}">{{ $acc->code }} - {{ $acc->name }}</option>
                                                @endforeach
                                            </select>
                                            <div class="grid grid-cols-12 gap-2 items-center">
                                                <div class="col-span-5">
                                                    <input type="number" name="debit[]" step="0.01" placeholder="Debit (Dr)" class="w-full border border-slate-200 rounded-xl p-2 text-xs font-semibold text-emerald-700 focus:ring-2 focus:ring-emerald-500">
                                                </div>
                                                <div class="col-span-5">
                                                    <input type="number" name="credit[]" step="0.01" placeholder="Credit (Cr)" class="w-full border border-slate-200 rounded-xl p-2 text-xs font-semibold text-rose-700 focus:ring-2 focus:ring-rose-500">
                                                </div>
                                                <div class="col-span-2 text-right">
                                                    <button type="button" onclick="removeRow(this)" class="p-2 text-slate-400 hover:text-rose-600 rounded-lg hover:bg-rose-50 transition-colors">
                                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                        </svg>
                                                    </button>
                                                </div>
                                            </div>
                                            <input type="text" name="description[]" placeholder="Row Description / Narration" class="w-full border border-slate-200 rounded-xl p-2 text-[11px] text-slate-500 focus:ring-2 focus:ring-indigo-500 mt-1">
                                        </div>
                                    @endif
                                </div>

                                <button type="button" onclick="addRow()" class="w-full py-2.5 px-3 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 text-xs font-bold rounded-xl border border-indigo-100 flex items-center justify-center gap-1.5 transition-colors">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                    </svg>
                                    Add Account Row
                                </button>
                            </div>

                            <div class="pt-2">
                                <button type="submit" class="w-full {{ $btnColor }} text-white py-3 px-4 rounded-xl font-bold text-xs uppercase tracking-wider shadow-md transition-all">
                                    {{ $btnText }}
                                </button>
                                @if($editVoucher)
                                    <a href="{{ route('cash-book.index') }}" class="block text-center mt-2.5 text-slate-400 hover:text-slate-600 text-xs font-semibold">
                                        Discard Changes
                                    </a>
                                @endif
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Right Column: Slim Ledger Table (6 Cols) -->
                <div class="lg:col-span-6">
                    <div class="bg-white rounded-3xl shadow-sm border border-slate-200/60 overflow-hidden">
                        <div class="px-5 py-4 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                            <div>
                                <h3 class="text-base font-bold text-slate-900">Voucher Journal</h3>
                                <p class="text-[11px] text-slate-400">Recent cash transactions log</p>
                            </div>
                            
                            <!-- SEARCH BOX -->
                            <form method="GET" action="{{ route('cash-book.index') }}" class="flex gap-2">
                                <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Search CV No" class="border border-slate-200 rounded-xl px-3 py-1.5 text-xs font-medium w-full sm:w-48 focus:ring-2 focus:ring-indigo-500">
                                <button type="submit" class="bg-slate-900 text-white px-3 py-1.5 rounded-xl text-xs font-bold">Search</button>
                                @if($search)
                                    <a href="{{ route('cash-book.index') }}" class="bg-slate-200 text-slate-700 px-3 py-1.5 rounded-xl text-xs font-bold">Reset</a>
                                @endif
                            </form>
                        </div>

                        <!-- Fixed Layout Table -->
                        <div class="w-full overflow-x-auto">
                            <table class="w-full text-left table-fixed min-w-[600px]">
                                <thead class="bg-slate-50/80 border-b border-slate-100 text-[10px] uppercase tracking-wider font-bold text-slate-400">
                                    <tr>
                                        <th class="w-[15%] px-3 py-2.5">Voucher</th>
                                        <th class="w-[15%] px-3 py-2.5">Date</th>
                                        <th class="w-[40%] px-3 py-2.5">Allocations</th>
                                        <th class="w-[15%] px-3 py-2.5 text-right">Amount</th>
                                        <th class="w-[15%] px-2 py-2.5 text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 text-xs">
                                    @forelse($vouchers as $voucher)
                                        <tr class="hover:bg-slate-50/60 transition-colors">
                                            <td class="px-3 py-2 font-bold text-slate-900 truncate">
                                                <span class="inline-block px-2 py-0.5 bg-slate-100 border border-slate-200 rounded text-[11px] text-slate-700">
                                                    {{ $voucher->voucher_no }}
                                                </span>
                                            </td>

                                            <td class="px-3 py-2 text-slate-500 font-medium text-[11px] truncate">
                                                {{ \Carbon\Carbon::parse($voucher->date)->format('d M, Y') }}
                                            </td>

                                            <td class="px-3 py-2">
                                                <div class="flex flex-wrap gap-1">
                                                    @foreach($voucher->entries as $entry)
                                                        <div class="inline-flex items-center gap-1 bg-slate-50 border border-slate-100 rounded px-1.5 py-0.5 text-[10px] max-w-full">
                                                            <span class="font-medium text-slate-700 truncate max-w-[100px]" title="{{ $entry->account->name }}">
                                                                {{ $entry->account->name }}
                                                            </span>
                                                            <span class="font-bold {{ $entry->debit_amount > 0 ? 'text-emerald-700' : 'text-rose-700' }}">
                                                                ({{ $entry->debit_amount > 0 ? 'Dr:' . number_format($entry->debit_amount, 0) : 'Cr:' . number_format($entry->credit_amount, 0) }})
                                                            </span>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </td>

                                            <td class="px-3 py-2 text-right font-black text-slate-900 text-xs truncate">
                                                Rs.{{ number_format($voucher->total_amount, 0) }}
                                            </td>

                                            <!-- Actions Column -->
                                            <td class="px-2 py-2 text-center">
                                                <div class="flex items-center justify-center gap-2">
                                                    
                                                    <!-- Edit Button -->
                                                    <a href="{{ route('cash-book.edit', $voucher) }}" class="p-1 text-indigo-600 hover:bg-indigo-50 rounded-md transition-colors" title="Edit">
                                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 210.3H3v-3.572L16.732 3.732z" />
                                                        </svg>
                                                    </a>

                                                    <!-- Print Button -->
                                                    <a href="{{ route('cash-book.print', $voucher) }}" target="_blank" class="p-1 text-slate-700 hover:bg-slate-100 rounded-md transition-colors" title="Print Voucher">
                                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                                                        </svg>
                                                    </a>

                                                    <!-- Delete Button -->
                                                    <div x-data="{ open: false }" class="inline-block">
                                                        <button @click="open = true" class="p-1 text-rose-500 hover:bg-rose-50 rounded-md transition-colors" title="Delete">
                                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                            </svg>
                                                        </button>

                                                        <div x-show="open" x-transition.opacity class="fixed inset-0 bg-slate-900/40 backdrop-blur-xs flex items-center justify-center z-50 p-4" style="display: none;">
                                                            <div class="bg-white rounded-2xl p-5 w-full max-w-xs text-center shadow-xl" @click.away="open = false">
                                                                <h4 class="text-xs font-bold text-slate-900 mb-1">Delete Voucher?</h4>
                                                                <p class="text-[11px] text-slate-500 mb-4">This action cannot be undone.</p>
                                                                <div class="flex gap-2">
                                                                    <button @click="open = false" type="button" class="flex-1 py-1.5 bg-slate-100 text-slate-700 rounded-lg text-xs font-semibold">Cancel</button>
                                                                    <form action="{{ route('cash-book.destroy', $voucher) }}" method="POST" class="flex-1">
                                                                        @csrf
                                                                        @method('DELETE')
                                                                        <button type="submit" class="w-full py-1.5 bg-rose-600 text-white rounded-lg text-xs font-semibold">Delete</button>
                                                                    </form>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="px-4 py-8 text-center text-slate-400">
                                                <p class="text-xs font-medium">No recorded vouchers found.</p>
                                            </td>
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

    <!-- JavaScript for Dynamic Rows -->
    <script>
        function addRow() {
            const container = document.getElementById('rows-container');
            const wrapper = document.createElement('div');
            wrapper.className = 'row-wrapper p-3.5 bg-slate-50 border border-slate-200/80 rounded-2xl transition-all space-y-2.5';
            
            let optionsHtml = '<option value="">-- Select Target Account --</option>';
            @foreach($accounts as $acc)
                optionsHtml += `<option value="{{ $acc->id }}">{{ $acc->code }} - {{ $acc->name }}</option>`;
            @endforeach

            wrapper.innerHTML = `
                <select name="account_id[]" class="w-full border border-slate-200 rounded-xl p-2 text-xs font-medium focus:ring-2 focus:ring-indigo-500" required>${optionsHtml}</select>
                <div class="grid grid-cols-12 gap-2 items-center">
                    <div class="col-span-5">
                        <input type="number" name="debit[]" step="0.01" placeholder="Debit (Dr)" class="w-full border border-slate-200 rounded-xl p-2 text-xs font-semibold text-emerald-700 focus:ring-2 focus:ring-emerald-500">
                    </div>
                    <div class="col-span-5">
                        <input type="number" name="credit[]" step="0.01" placeholder="Credit (Cr)" class="w-full border border-slate-200 rounded-xl p-2 text-xs font-semibold text-rose-700 focus:ring-2 focus:ring-rose-500">
                    </div>
                    <div class="col-span-2 text-right">
                        <button type="button" onclick="removeRow(this)" class="p-2 text-slate-400 hover:text-rose-600 rounded-lg hover:bg-rose-50 transition-colors">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                        </button>
                    </div>
                </div>
                <input type="text" name="description[]" placeholder="Row Description / Narration" class="w-full border border-slate-200 rounded-xl p-2 text-[11px] text-slate-500 focus:ring-2 focus:ring-indigo-500 mt-1">
            `;
            container.appendChild(wrapper);
        }

        function removeRow(button) {
            const container = document.getElementById('rows-container');
            if (container.querySelectorAll('.row-wrapper').length > 1) {
                button.closest('.row-wrapper').remove();
            } else {
                alert("At least one entry row is required.");
            }
        }
    </script>
</x-app-layout>