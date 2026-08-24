<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Chart of Accounts (4 Levels)') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if (session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    {{ session('error') }}
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                
                <!-- Form to Add New Account -->
                <div class="bg-white p-6 rounded shadow-md md:col-span-1">
                    <h3 class="text-lg font-bold mb-4">Naya Account Add Karein</h3>
                    <form method="POST" action="{{ route('accounts.store') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="block text-sm font-medium">Account Name</label>
                            <input type="text" name="name" class="w-full border rounded p-2" required>
                        </div>
                        <div class="mb-3">
                            <label class="block text-sm font-medium">Type</label>
                            <select name="type" class="w-full border rounded p-2">
                                <option value="asset">Asset</option>
                                <option value="liability">Liability</option>
                                <option value="income">Income</option>
                                <option value="equity">Equity</option>
                                <option value="expense">Expense</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="block text-sm font-medium">Opening Balance</label>
                            <input type="number" name="opening_balance" value="0" class="w-full border rounded p-2">
                            <select name="opening_balance_type" class="w-full border rounded p-2 mt-1">
                                <option value="debit">Debit (Dr)</option>
                                <option value="credit">Credit (Cr)</option>
                            </select>
                        </div>

                        <div class="mb-3 flex items-center gap-4">
                            <label class="flex items-center gap-2">
                                <input type="checkbox" name="is_bank_account" value="1" class="rounded">
                                <span class="text-sm font-medium">Ye Bank Account hai?</span>
                            </label>
                            <label class="flex items-center gap-2">
                                <input type="checkbox" name="is_active" value="1" checked class="rounded">
                                <span class="text-sm font-medium">Active hai?</span>
                            </label>
                        </div>
                        <div class="mb-3">
                            <label class="block text-sm font-medium">Parent Account (Optional)</label>
                            <select name="parent_id" class="w-full border rounded p-2">
                                <option value="">-- None (Main Group) --</option>
                                @foreach($parentAccounts as $parent)
                                    <option value="{{ $parent->id }}">
                                        {{ $parent->code }} - {{ $parent->name }} (Lvl {{ $parent->level }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="bg-blue-600 text-black px-4 py-2 rounded w-full">Save Account</button>
                    </form>
                </div>

                <!-- Tree View of Accounts -->
                <div class="bg-white p-6 rounded shadow-md md:col-span-2">
                                    <!-- Tree View of Accounts / Search Results -->
                <div class="bg-white p-6 rounded shadow-md md:col-span-2">
                    
                    <!-- Search & Filter Form -->
                    <form method="GET" action="{{ route('accounts.index') }}" class="mb-4 flex gap-2">
                        <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Search by Name or Code..." class="border rounded p-2 flex-grow">
                        <select name="type" class="border rounded p-2">
                            <option value="all">All Types</option>
                            <option value="asset" {{ ($type ?? '') == 'asset' ? 'selected' : '' }}>Asset</option>
                            <option value="liability" {{ ($type ?? '') == 'liability' ? 'selected' : '' }}>Liability</option>
                            <option value="income" {{ ($type ?? '') == 'income' ? 'selected' : '' }}>Income</option>
                            <option value="equity" {{ ($type ?? '') == 'equity' ? 'selected' : '' }}>Equity</option>
                            <option value="expense" {{ ($type ?? '') == 'expense' ? 'selected' : '' }}>Expense</option>
                        </select>
                        <button type="submit" class="bg-gray-800 text-white px-4 py-2 rounded">Search</button>
                        <a href="{{ route('accounts.index') }}" class="bg-gray-300 text-black px-4 py-2 rounded">Reset</a>
                    </form>

                    <h3 class="text-lg font-bold mb-4">{{ $isSearching ? 'Search Results' : 'Accounts Tree' }}</h3>
                    
                    <div class="overflow-x-auto">
                        @if($isSearching)
                            <!-- Agar search chal raha hai to simple list -->
                            <ul class="list-disc pl-5">
                                @forelse($accounts as $account)
                                    <li>
                                        <span class="font-bold text-blue-600">{{ $account->code }}</span> - 
                                        {{ $account->name }} 
                                        <span class="text-xs text-gray-400">(Lvl {{ $account->level }})</span>
                                        <a href="{{ route('accounts.edit', $account) }}" class="text-xs text-green-600 ml-2 hover:underline">Edit</a>
                                        <form action="{{ route('accounts.destroy', $account) }}" method="POST" style="display:inline;" onsubmit="return confirm('Delete this account?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-xs text-red-600 ml-1 hover:underline">Delete</button>
                                        </form>
                                    </li>
                                @empty
                                    <li class="text-red-500">Koi account nahi mila!</li>
                                @endforelse
                            </ul>
                        @else
                            <!-- Agar search nahi chal raha to Tree view -->
                            @include('accounts.tree', ['accounts' => $rootAccounts])
                        @endif
                    </div>
                </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>