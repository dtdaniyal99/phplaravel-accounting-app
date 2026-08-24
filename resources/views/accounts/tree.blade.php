<ul style="list-style: none; padding-left: 20px;">
    @foreach($accounts as $account)
        <li x-data="{ open: true }" class="mb-1 @if(!$account->is_active) text-gray-400 @endif">
            
            @if($account->children->count() > 0)
                <button @click="open = !open" class="font-bold w-6 text-left">
                    <span x-show="open">➖</span>
                    <span x-show="!open">➕</span>
                </button>
            @else
                <span class="inline-block w-6"></span>
            @endif

            <span class="font-bold text-blue-600">{{ $account->code }}</span> - 
            {{ $account->name }} 
            
            @if($account->is_bank_account)
                <span class="text-xs bg-yellow-200 text-yellow-800 px-1 rounded">🏦 Bank</span>
            @endif

            <span class="text-xs text-gray-400">( {{ $account->level }})</span>
            <span class="text-xs text-green-600">[Bal: {{ $account->opening_balance }} {{ $account->opening_balance_type }}]</span>
            @if(!$account->is_active)
                <span class="text-xs text-red-500">(Inactive)</span>
            @endif

            <a href="{{ route('accounts.edit', $account) }}" class="text-xs text-green-600 ml-2 hover:underline">Edit</a>
            
            <form action="{{ route('accounts.destroy', $account) }}" method="POST" style="display:inline;" onsubmit="return confirm('Kya aap waqai is account ko delete karna chahte hain?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="text-xs text-red-600 ml-1 hover:underline">Delete</button>
            </form>
            
            @if($account->children->count() > 0)
                <div x-show="open" x-transition>
                    @include('accounts.tree', ['accounts' => $account->children])
                </div>
            @endif

        </li>
    @endforeach
</ul>