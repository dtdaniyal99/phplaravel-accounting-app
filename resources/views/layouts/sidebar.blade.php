<!-- Desktop & Tablet Sidebar (Mini on Half Screen, Full on Large Screen) -->
<aside class="hidden md:flex flex-col fixed inset-y-0 left-0 bg-slate-900 text-white z-50 w-16 lg:w-64 transition-all duration-200">
    <!-- Logo -->
    <div class="h-16 flex items-center justify-center border-b border-slate-800 font-bold text-xl bg-slate-950">
        <span class="lg:hidden text-blue-400">Ac</span>
        <span class="hidden lg:inline"><span class="text-blue-400">Ac</span>counting Pro</span>
    </div>
    
    <!-- Nav Items -->
    <nav class="flex-1 overflow-y-auto py-4">
        @php
            $navItems = [
                ['url' => '/dashboard', 'icon' => '📊', 'label' => 'Dashboard'],
                ['url' => '/accounts', 'icon' => '🏦', 'label' => 'Chart of Accounts'],
                ['url' => '/items', 'icon' => '📦', 'label' => 'Items / Inventory'],
                ['url' => '/cash-book', 'icon' => '📒', 'label' => 'Cash Book'],
                ['url' => '/bank-book', 'icon' => '💰', 'label' => 'Bank Book'],
                ['url' => '/purchases', 'icon' => '🛒', 'label' => 'Purchase Bills'],
                ['url' => '/jv', 'icon' => '⚖️', 'label' => 'Journal Vouchers'],
                ['url' => '/reports/trial-balance', 'icon' => '📑', 'label' => 'Trial Balance'],
                ['url' => '/reports/ledger', 'icon' => '📖', 'label' => 'General Ledger'],
                ['url' => '/reports/stock', 'icon' => '📦', 'label' => 'Stock Report'],
                ['url' => '/reports/income-statement', 'icon' => '📈', 'label' => 'Income Statement'], // Yeh line add karein
            ];
        @endphp
        <div class="px-4 mb-2 text-xs font-bold text-slate-500 uppercase tracking-wider hidden lg:block">Main Menu</div>
        
        @foreach($navItems as $item)
            <a href="{{ url($item['url']) }}" class="flex items-center px-4 py-2.5 text-sm hover:bg-slate-800 transition-colors border-l-4 border-transparent hover:border-blue-500">
                <span class="text-lg mx-auto lg:mx-0 lg:mr-3">{{ $item['icon'] }}</span>
                <span class="hidden lg:inline">{{ $item['label'] }}</span>
            </a>
        @endforeach
                    <!-- Sale Dropdown (Alpine.js) -->
                    <div x-data="{ saleOpen: {{ (request()->routeIs('sales.*') || request()->routeIs('sale-returns.*')) ? 'true' : 'false' }} }">
                <button @click="saleOpen = !saleOpen" class="flex items-center justify-between w-full px-4 py-2.5 text-sm hover:bg-slate-800 transition-colors border-l-4 border-transparent hover:border-blue-500">
                    <div class="flex items-center">
                        <span class="mr-3 text-lg">📃</span>
                        <span>Sales</span>
                    </div>
                    <svg :class="saleOpen ? 'rotate-90' : ''" class="w-4 h-4 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                </button>
                
                <!-- Sub Menu -->
                <div x-show="saleOpen" x-transition class="mt-1 ml-4 pl-4 border-l border-slate-700 space-y-1">
                    <a href="/sales" class="flex items-center px-4 py-2 text-sm hover:bg-slate-800 rounded-lg transition-colors">
                        <span class="mr-3">🧾</span>
                        <span>Sale Invoices</span>
                    </a>
                    <a href="/sale-returns" class="flex items-center px-4 py-2 text-sm hover:bg-slate-800 rounded-lg transition-colors">
                        <span class="mr-3">↩️</span>
                        <span>Sale Returns</span>
                    </a>
                </div>
            </div>
    </nav>
    
    <!-- User Profile -->
    <div class="p-4 border-t border-slate-800">
        <div class="flex items-center justify-center lg:justify-start">
            <div class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center font-bold text-lg">
                {{ substr(Auth::user()?->name ?? 'A', 0, 1) }}
            </div>
            <div class="ml-3 hidden lg:block">
                <p class="text-sm font-medium">{{ Auth::user()?->name ?? 'Guest' }}</p>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-xs text-slate-400 hover:text-white">Logout</button>
                </form>
            </div>
        </div>
    </div>
</aside>

<!-- Mobile Sliding Sidebar (Drawer) - Shows only on small screens -->
<div x-show="sidebarOpen" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="translate-x-0" x-transition:leave-end="-translate-x-full" class="md:hidden fixed inset-0 z-50" style="display: none;">
    <!-- Dark Overlay Background -->
    <div class="absolute inset-0 bg-black/60" @click="sidebarOpen = false"></div>
    
    <!-- Sliding Menu Box -->
    <div class="absolute top-0 left-0 bottom-0 w-64 bg-slate-900 text-white shadow-xl overflow-y-auto">
        <div class="h-16 flex items-center justify-between border-b border-slate-800 font-bold text-xl px-4 bg-slate-950">
            <span class="text-blue-400">Ac</span>counting Pro
            <button @click="sidebarOpen = false" class="text-2xl text-slate-400 hover:text-white">&times;</button>
        </div>
        <nav class="flex-1 py-4">
            @foreach($navItems as $item)
                <a href="{{ url($item['url']) }}" class="flex items-center px-4 py-3 text-sm hover:bg-slate-800 transition-colors">
                    <span class="mr-3 text-lg">{{ $item['icon'] }}</span>
                    <span>{{ $item['label'] }}</span>
                </a>
            @endforeach
        </nav>
                    <!-- Sale Dropdown for Mobile -->
                    <div x-data="{ saleOpen: {{ (request()->routeIs('sales.*') || request()->routeIs('sale-returns.*')) ? 'true' : 'false' }} }">
                <button @click="saleOpen = !saleOpen" class="flex items-center justify-between w-full px-4 py-3 text-sm hover:bg-slate-800">
                    <div class="flex items-center">
                        <span class="mr-3 text-lg">📈</span>
                        <span>Sales</span>
                    </div>
                    <svg :class="saleOpen ? 'rotate-90' : ''" class="w-4 h-4 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                </button>
                
                <div x-show="saleOpen" x-transition class="mt-1 ml-4 pl-4 border-l border-slate-700 space-y-1">
                    <a href="/sales" class="flex items-center px-4 py-3 text-sm hover:bg-slate-800 rounded-lg">
                        <span class="mr-3">🧾</span> Sale Invoices
                    </a>
                    <a href="/sale-returns" class="flex items-center px-4 py-3 text-sm hover:bg-slate-800 rounded-lg">
                        <span class="mr-3">↩️</span> Sale Returns
                    </a>
                </div>
            </div>
    </div>
</div>