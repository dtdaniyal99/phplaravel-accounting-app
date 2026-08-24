<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Account') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 rounded shadow-md">
                
                <form method="POST" action="{{ route('accounts.update', $account) }}">
                    @csrf
                    @method('PUT') <!-- Update ke liye PUT method zaroori hai -->
                    
                    <div class="mb-3">
                        <label class="block text-sm font-medium">Account Name</label>
                        <input type="text" name="name" value="{{ $account->name }}" class="w-full border rounded p-2" required>
                    </div>

                    <div class="mb-3">
                        <label class="block text-sm font-medium">Account Code (Read Only)</label>
                        <input type="text" value="{{ $account->code }}" class="w-full border rounded p-2 bg-gray-100" readonly>
                    </div>

                    <div class="mb-3">
                        <label class="block text-sm font-medium">Type</label>
                        <select name="type" class="w-full border rounded p-2">
                            <option value="asset" {{ ($account->type == 'asset') ? 'selected' : '' }}>Asset</option>
                            <option value="liability" {{ ($account->type == 'liability') ? 'selected' : '' }}>Liability</option>
                            <option value="income" {{ ($account->type == 'income') ? 'selected' : '' }}>Income</option>
                            <option value="equity" {{ ($account->type == 'equity') ? 'selected' : '' }}>Equity</option>
                            <option value="expense" {{ ($account->type == 'expense') ? 'selected' : '' }}>Expense</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="block text-sm font-medium">Opening Balance</label>
                        <input type="number" name="opening_balance" value="{{ $account->opening_balance }}" class="w-full border rounded p-2">
                        <select name="opening_balance_type" class="w-full border rounded p-2 mt-1">
                            <option value="debit" {{ ($account->opening_balance_type == 'debit') ? 'selected' : '' }}>Debit (Dr)</option>
                            <option value="credit" {{ ($account->opening_balance_type == 'credit') ? 'selected' : '' }}>Credit (Cr)</option>
                        </select>
                    </div>

                    <div class="mb-3 flex items-center gap-4">
                        <label class="flex items-center gap-2">
                            <input type="checkbox" name="is_bank_account" value="1" class="rounded" {{ $account->is_bank_account ? 'checked' : '' }}>
                            <span class="text-sm font-medium">Ye Bank Account hai?</span>
                        </label>
                        <label class="flex items-center gap-2">
                            <input type="checkbox" name="is_active" value="1" class="rounded" {{ $account->is_active ? 'checked' : '' }}>
                            <span class="text-sm font-medium">Active hai?</span>
                        </label>
                    </div>

                    <div class="flex items-center gap-2">
                        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Update Account</button>
                        <a href="{{ route('accounts.index') }}" class="bg-gray-300 text-black px-4 py-2 rounded">Cancel</a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>