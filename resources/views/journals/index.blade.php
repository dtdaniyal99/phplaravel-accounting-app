<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight flex items-center gap-2">
            <span>⚖️</span> Journal Vouchers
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
                
                <!-- Left Column: JV Form -->
                <div class="lg:col-span-6">
                    <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-200/60 lg:sticky lg:top-8">
                        <div class="flex items-center justify-between pb-4 mb-6 border-b border-slate-100">
                            <h3 class="text-base font-bold text-slate-900">Create Journal Voucher</h3>
                        </div>

                        <form method="POST" action="{{ route('jv.store') }}" class="space-y-5">
                            @csrf
                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">Voucher #</label>
                                    <input type="text" value="{{ $nextVoucherNo }}" class="w-full bg-slate-100 border border-slate-200 rounded-xl px-3 py-2 text-xs font-bold text-slate-600" readonly>
                                </div>
                                <div>
                                    <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">Date</label>
                                    <input type="date" name="date" value="{{ date('Y-m-d') }}" class="w-full border border-slate-200 rounded-xl px-3 py-2 text-sm" required>
                                </div>
                            </div>

                            <div>
                                <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">Memo / Master Description</label>
                                <textarea name="master_description" rows="2" placeholder="Overall purpose of this voucher..." class="w-full border border-slate-200 rounded-xl px-3 py-2 text-sm"></textarea>
                            </div>

                            <!-- Dynamic Rows -->
                            <div class="space-y-3">
                                <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500">Account Allocations (Dr / Cr)</label>
                                <div id="rows-container" class="space-y-3">
                                    <div class="row-wrapper p-3.5 bg-slate-50 border border-slate-200/80 rounded-2xl space-y-2.5">
                                        <select name="account_id[]" class="w-full border border-slate-200 rounded-xl p-2 text-sm" required>
                                            <option value="">-- Select Account --</option>
                                            @foreach($accounts as $acc)
                                                <option value="{{ $acc->id }}">{{ $acc->code }} - {{ $acc->name }}</option>
                                            @endforeach
                                        </select>
                                        <div class="grid grid-cols-12 gap-2 items-center">
                                            <input type="number" name="debit[]" step="0.01" placeholder="Debit (Dr)" class="col-span-5 border border-slate-200 rounded-xl p-2 text-sm font-semibold text-emerald-700">
                                            <input type="number" name="credit[]" step="0.01" placeholder="Credit (Cr)" class="col-span-5 border border-slate-200 rounded-xl p-2 text-sm font-semibold text-rose-700">
                                            <button type="button" onclick="removeRow(this)" class="col-span-2 text-red-500 font-bold text-xl">&times;</button>
                                        </div>
                                        <input type="text" name="description[]" placeholder="Line Description (Optional)" class="w-full border border-slate-200 rounded-xl p-2 text-xs text-slate-500">
                                    </div>
                                </div>

                                <button type="button" onclick="addRow()" class="w-full py-2.5 px-3 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 text-xs font-bold rounded-xl border border-indigo-100">+ Add Row</button>
                            </div>

                            <div class="pt-2">
                                <button type="submit" class="w-full bg-slate-900 text-white py-3 rounded-xl font-bold text-xs uppercase tracking-wider">Post Voucher</button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Right Column: JV List -->
                <div class="lg:col-span-6">
                    <div class="bg-white rounded-3xl shadow-sm border border-slate-200/60 overflow-hidden">
                        <div class="px-5 py-4 border-b border-slate-100">
                            <h3 class="text-base font-bold text-slate-900">Journal Register</h3>
                            <p class="text-[11px] text-slate-400">Posted journal entries</p>
                        </div>
                        
                        <div class="w-full overflow-x-auto">
                            <table class="w-full text-left table-fixed min-w-[500px]">
                                <thead class="bg-slate-50/80 border-b border-slate-100 text-[10px] uppercase font-bold text-slate-400">
                                    <tr>
                                        <th class="w-[25%] px-3 py-2.5">JV No</th>
                                        <th class="w-[20%] px-3 py-2.5">Date</th>
                                        <th class="w-[35%] px-3 py-2.5 text-right">Amount</th>
                                        <th class="w-[20%] px-3 py-2.5 text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 text-xs">
                                    @forelse($journals as $journal)
                                        <tr class="hover:bg-slate-50/60">
                                            <td class="px-3 py-3 font-bold text-slate-900">{{ $journal->reference }}</td>
                                            <td class="px-3 py-3 text-slate-500">{{ \Carbon\Carbon::parse($journal->date)->format('d M, Y') }}</td>
                                            <td class="px-3 py-3 text-right font-black text-slate-900">Rs. {{ number_format($journal->total_amount, 2) }}</td>
                                            <td class="px-3 py-3 text-center">
                                                <form action="{{ route('jv.destroy', $journal->reference) }}" method="POST" onsubmit="return confirm('Delete this JV?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-rose-500 hover:text-rose-700 font-semibold">Delete</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="px-4 py-8 text-center text-slate-400 text-xs">No Journal Vouchers found.</td>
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

    <script>
        function addRow() {
            const container = document.getElementById('rows-container');
            const wrapper = document.createElement('div');
            wrapper.className = 'row-wrapper p-3.5 bg-slate-50 border border-slate-200/80 rounded-2xl space-y-2.5';
            
            let optionsHtml = '<option value="">-- Select Account --</option>';
            @foreach($accounts as $acc)
                optionsHtml += `<option value="{{ $acc->id }}">{{ $acc->code }} - {{ $acc->name }}</option>`;
            @endforeach

            wrapper.innerHTML = `
                <select name="account_id[]" class="w-full border border-slate-200 rounded-xl p-2 text-sm" required>${optionsHtml}</select>
                <div class="grid grid-cols-12 gap-2 items-center">
                    <input type="number" name="debit[]" step="0.01" placeholder="Debit (Dr)" class="col-span-5 border border-slate-200 rounded-xl p-2 text-sm font-semibold text-emerald-700">
                    <input type="number" name="credit[]" step="0.01" placeholder="Credit (Cr)" class="col-span-5 border border-slate-200 rounded-xl p-2 text-sm font-semibold text-rose-700">
                    <button type="button" onclick="removeRow(this)" class="col-span-2 text-red-500 font-bold text-xl">&times;</button>
                </div>
                <input type="text" name="description[]" placeholder="Line Description (Optional)" class="w-full border border-slate-200 rounded-xl p-2 text-xs text-slate-500">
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