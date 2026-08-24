<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Account;
use App\Models\Item;
use App\Models\JournalEntry;
use Illuminate\Http\Request;

class SaleInvoiceController extends Controller
{
    public function index(Request $request)
    {
        $query = Sale::with('customer')->orderBy('date', 'desc');

        if ($request->has('from_date') && $request->from_date) {
            $query->where('date', '>=', $request->from_date);
        }
        if ($request->has('to_date') && $request->to_date) {
            $query->where('date', '<=', $request->to_date);
        }

        $sales = $query->get();
        $fromDate = $request->input('from_date');
        $toDate = $request->input('to_date');

        return view('sales.index', compact('sales', 'fromDate', 'toDate'));
    }

    public function create()
    {
        $customers = Account::where('is_active', true)->doesntHave('children')->orderBy('name')->get();
        $items = Item::where('is_active', true)->with('unit')->orderBy('name')->get();
        $incomeAccounts = Account::where('is_active', true)->where('type', 'income')->doesntHave('children')->orderBy('name')->get();

        // Fixed Invoice Number Logic (INV-2026-0001, 0002 sequence mein aayega)
        $lastSale = Sale::orderBy('id', 'desc')->first();
        $lastNumber = 0;
        if ($lastSale && $lastSale->invoice_no) {
            $parts = explode('-', $lastSale->invoice_no);
            if (count($parts) > 1) {
                $lastNumber = (int)end($parts);
            }
        }
        $nextInvoiceNo = 'INV-2026-' . str_pad(($lastNumber + 1), 4, '0', STR_PAD_LEFT);

        return view('sales.create', compact('customers', 'items', 'nextInvoiceNo', 'incomeAccounts'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_id' => 'required|exists:accounts,id',
            'income_account_id' => 'required|exists:accounts,id',
            'date' => 'required|date',
            'item_id' => 'required|array',
            'qty' => 'required|array',
            'price' => 'required|array',
        ]);

        // --- STOCK VALIDATION LOGIC ---
        // Pehle ek hi item ki alag alag rows mein quantity ko jama (sum) karte hain
        $requestedQtys = [];
        foreach ($request->item_id as $key => $itemId) {
            if ($itemId) {
                $qty = (float)$request->qty[$key];
                if (isset($requestedQtys[$itemId])) {
                    $requestedQtys[$itemId] += $qty;
                } else {
                    $requestedQtys[$itemId] = $qty;
                }
            }
        }

        // Ab har item ka current stock check karenge
        foreach ($requestedQtys as $itemId => $reqQty) {
            $item = Item::find($itemId);
            if ($item) {
                // Stock Formula: Opening + Purchased - Sold = Current Stock
                $purchasedQty = \App\Models\PurchaseItem::where('item_id', $itemId)->sum('qty');
                $soldQty = \App\Models\SaleItem::where('item_id', $itemId)->sum('qty');
                $currentStock = $item->opening_stock + $purchasedQty - $soldQty;

                // Agar requested qty available stock se zyada hai, toh error do
                if ($reqQty > $currentStock) {
                    $unit = $item->unit?->short_code ?? 'pcs';
                    // back() se user wapas form par chala jayega aur error dikhayega
                    return back()->withError("Stock Error: '{$item->name}' ka stock kafi nahi hai! Available: {$currentStock} {$unit}, Requested: {$reqQty}")->withInput();
                }
            }
        }
        // -----------------------------

        // Invoice Number Generate
        $lastSale = Sale::orderBy('id', 'desc')->first();
        $lastNumber = 0;
        if ($lastSale && $lastSale->invoice_no) {
            $parts = explode('-', $lastSale->invoice_no);
            if (count($parts) > 1) {
                $lastNumber = (int)end($parts);
            }
        }
        $invoiceNo = 'INV-2026-' . str_pad(($lastNumber + 1), 4, '0', STR_PAD_LEFT);

        $sale = Sale::create([
            'invoice_no' => $invoiceNo,
            'date' => $request->date,
            'due_date' => $request->due_date,
            'customer_id' => $request->customer_id,
            'billing_address' => $request->billing_address,
            'subtotal' => $request->subtotal,
            'total_discount' => $request->total_discount,
            'total_tax' => $request->total_tax,
            'shipping_cost' => $request->shipping_cost,
            'grand_total' => $request->grand_total,
            'paid_amount' => $request->paid_amount,
            'balance_due' => $request->balance_due,
            'notes' => $request->notes,
            'staff_notes' => $request->staff_notes,
        ]);

        foreach ($request->item_id as $key => $itemId) {
            if ($itemId) {
                $item = Item::find($itemId);
                $lineTotal = $request->line_total[$key];
                
                SaleItem::create([
                    'sale_id' => $sale->id,
                    'item_id' => $itemId,
                    'description' => $request->description[$key] ?? $item->name,
                    'unit' => $request->unit[$key] ?? ($item->unit?->short_code ?? 'N/A'),
                    'qty' => $request->qty[$key],
                    'price' => $request->price[$key],
                    'discount_percent' => $request->discount[$key] ?? 0,
                    'tax_percent' => $request->tax[$key] ?? 0,
                    'total' => $lineTotal,
                ]);
            }
        }

        // --- AUTO JOURNAL ENTRY (Double Entry System) ---
        
        JournalEntry::create([
            'date' => $request->date,
            'reference' => $invoiceNo,
            'account_id' => $request->customer_id,
            'debit_amount' => $request->grand_total,
            'credit_amount' => 0,
            'description' => 'Sale Invoice: ' . $invoiceNo,
        ]);

        $netIncome = $request->subtotal - $request->total_discount + $request->total_tax;
        JournalEntry::create([
            'date' => $request->date,
            'reference' => $invoiceNo,
            'account_id' => $request->income_account_id,
            'debit_amount' => 0,
            'credit_amount' => $netIncome,
            'description' => 'Sale Income against: ' . $invoiceNo,
        ]);

        return redirect()->route('sales.index')->with('success', 'Invoice Created Successfully!');
    }

        // 1. Edit (Ab directly create.blade.php par data load karega)
        public function edit(Sale $sale)
        {
            $sale->load('items.item');
            $customers = Account::where('is_active', true)->doesntHave('children')->orderBy('name')->get();
            $items = Item::where('is_active', true)->with('unit')->orderBy('name')->get();
            $incomeAccounts = Account::where('is_active', true)->where('type', 'income')->doesntHave('children')->orderBy('name')->get();
            
            // Pata lagana ke pehle kon sa income account select tha
            $selectedJournal = JournalEntry::where('reference', $sale->invoice_no)->where('credit_amount', '>', 0)->first();
            $selectedExpenseId = $selectedJournal ? $selectedJournal->account_id : null;
    
            return view('sales.create', compact('sale', 'customers', 'items', 'incomeAccounts', 'selectedExpenseId'));
        }
    
        // 2. Update Database (With Stock Validation)
        public function update(Request $request, Sale $sale)
        {
            $request->validate([
                'customer_id' => 'required|exists:accounts,id',
                'income_account_id' => 'required|exists:accounts,id',
                'date' => 'required|date',
                'item_id' => 'required|array',
                'qty' => 'required|array',
                'price' => 'required|array',
            ]);
    
            // --- STOCK VALIDATION LOGIC (Update ke liye) ---
            $requestedQtys = [];
            foreach ($request->item_id as $key => $itemId) {
                if ($itemId) {
                    $qty = (float)$request->qty[$key];
                    $requestedQtys[$itemId] = ($requestedQtys[$itemId] ?? 0) + $qty;
                }
            }
    
            foreach ($requestedQtys as $itemId => $reqQty) {
                $item = Item::find($itemId);
                if ($item) {
                    $purchasedQty = \App\Models\PurchaseItem::where('item_id', $itemId)->sum('qty');
                    // Current sale ki qty exclude kar rahen hain taa ke total sahi nikle
                    $soldQty = \App\Models\SaleItem::where('item_id', $itemId)->where('sale_id', '!=', $sale->id)->sum('qty');
                    $currentStock = $item->opening_stock + $purchasedQty - $soldQty;
    
                    if ($reqQty > $currentStock) {
                        $unit = $item->unit?->short_code ?? 'pcs';
                        return back()->withError("Stock Error: '{$item->name}' ka stock kafi nahi hai! Available: {$currentStock} {$unit}, Requested: {$reqQty}")->withInput();
                    }
                }
            }
            // -----------------------------
    
            // 1. Main Invoice Update karna
            $sale->update([
                'date' => $request->date,
                'due_date' => $request->due_date,
                'customer_id' => $request->customer_id,
                'billing_address' => $request->billing_address,
                'subtotal' => $request->subtotal,
                'total_discount' => $request->total_discount,
                'total_tax' => $request->total_tax,
                'shipping_cost' => $request->shipping_cost,
                'grand_total' => $request->grand_total,
                'paid_amount' => $request->paid_amount,
                'balance_due' => $request->balance_due,
                'notes' => $request->notes,
                'staff_notes' => $request->staff_notes,
            ]);
    
            // 2. Purani Items Delete karke Nayi wapas insert karna
            $sale->items()->delete();
    
            foreach ($request->item_id as $key => $itemId) {
                if ($itemId) {
                    $item = Item::find($itemId);
                    $lineTotal = $request->line_total[$key];
                    
                    SaleItem::create([
                        'sale_id' => $sale->id,
                        'item_id' => $itemId,
                        'description' => $request->description[$key] ?? $item->name,
                        'unit' => $request->unit[$key] ?? ($item->unit?->short_code ?? 'N/A'),
                        'qty' => $request->qty[$key],
                        'price' => $request->price[$key],
                        'discount_percent' => $request->discount[$key] ?? 0,
                        'tax_percent' => $request->tax[$key] ?? 0,
                        'total' => $lineTotal,
                    ]);
                }
            }
    
            // 3. Purani Journal Entries Delete karna
            JournalEntry::where('reference', $sale->invoice_no)->delete();
    
            // 4. Nayi Journal Entries Create karna
            JournalEntry::create([
                'date' => $request->date,
                'reference' => $sale->invoice_no,
                'account_id' => $request->customer_id,
                'debit_amount' => $request->grand_total,
                'credit_amount' => 0,
                'description' => 'Sale Invoice Updated: ' . $sale->invoice_no,
            ]);
    
            $netIncome = $request->subtotal - $request->total_discount + $request->total_tax;
            JournalEntry::create([
                'date' => $request->date,
                'reference' => $sale->invoice_no,
                'account_id' => $request->income_account_id,
                'debit_amount' => 0,
                'credit_amount' => $netIncome,
                'description' => 'Sale Income Updated: ' . $sale->invoice_no,
            ]);
    
            return redirect()->route('sales.index')->with('success', 'Invoice Updated Successfully!');
        }

    public function destroy(Sale $sale)
    {
        // Purani Journal Entries delete karna
        JournalEntry::where('reference', $sale->invoice_no)->delete();
        
        $sale->delete();
        return redirect()->route('sales.index')->with('success', 'Invoice Deleted Successfully!');
    }
    public function print(Sale $sale)
    {
        // Invoice ki items aur customer load kar rahe hain
        $sale->load('items.item', 'customer');
        return view('sales.print', compact('sale'));
    }
}