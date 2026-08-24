<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('New Cash Entry') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 rounded shadow-md">
                
                <form method="POST" action="{{ route('cash-book.store') }}">
                    @csrf
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="mb-3">
                            <label class="block text-sm font-medium">Date</label>
                            <input type="date" name="date" value="{{ date('Y-m-d') }}" class="w-full border rounded p-2" required>
                        </div>

                        <div class="mb-3">
                            <label class="block text-sm font-medium">Entry Type</label>
                            <select name="type" class="w-full border rounded p-2" required>
                                <option value="receipt">Cash Received (Aaamdani / Debit)</option>
                                <option value="payment">Cash Paid (Kharcha / Credit)</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="block text-sm font-medium">Account (Party)</label>
                            <select name="account_id" class="w-full border rounded p-2" required>
                                <option value="">-- Select Account --</option>
                                @foreach($accounts as $account)
                                    <option value="{{ $account->id }}">{{ $account->code }} - {{ $account->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="block text-sm font-medium">Amount (Rs.)</label>
                            <input type="number" name="amount" step="0.01" class="w-full border rounded p-2" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="block text-sm font-medium">Description / Narration</label>
                        <textarea name="description" rows="2" class="w-full border rounded p-2"></textarea>
                    </div>

                    <div class="flex items-center gap-2 mt-4">
                        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Save Entry</button>
                        <a href="{{ route('cash-book.index') }}" class="bg-gray-300 text-black px-4 py-2 rounded">Cancel</a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>