<?php

namespace App\Http\Controllers;

use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\Account;
use App\Models\Item;
use App\Models\JournalEntry;
use Illuminate\Http\Request;

class PurchaseInvoiceController extends Controller
{
    public function index(Request $request)
    {
        $query = Purchase::with('supplier')->orderBy('date', 'desc');

        if ($request->has('from_date') && $request->from_date) {
            $query->where('date', '>=', $request->from_date);
        }
        if ($request->has('to_date') && $request->to_date) {
            $query->where('date', '<=', $request->to_date);
        }

        $purchases = $query->get();
        $fromDate = $request->input('from_date');
        $toDate = $request->input('to_date');

        return view('purchases.index', compact('purchases', 'fromDate', 'toDate'));
    }

    public function create()
    {
        $suppliers = Account::where('is_active', true)->doesntHave('children')->orderBy('name')->get();
        $items = Item::where('is_active', true)->with('unit')->orderBy('name')->get();
        $expenseAccounts = Account::where('is_active', true)->where('type', 'expense')->doesntHave('children')->orderBy('name')->get();

        $lastPurchase = Purchase::orderBy('id', 'desc')->first();
        $nextNumber = $lastPurchase ? (int)filter_var($lastPurchase->bill_no, FILTER_SANITIZE_NUMBER_INT) + 1 : 1;
        $nextBillNo = 'PUR-2026-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

        return view('purchases.create', compact('suppliers', 'items', 'nextBillNo', 'expenseAccounts'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'supplier_id' => 'required|exists:accounts,id',
            'expense_account_id' => 'required|exists:accounts,id',
            'date' => 'required|date',
            'item_id' => 'required|array',
            'qty' => 'required|array',
            'price' => 'required|array',
        ]);

        $lastPurchase = Purchase::orderBy('id', 'desc')->first();
        $nextNumber = $lastPurchase ? (int)filter_var($lastPurchase->bill_no, FILTER_SANITIZE_NUMBER_INT) + 1 : 1;
        $billNo = 'PUR-2026-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

        $purchase = Purchase::create([
            'bill_no' => $billNo,
            'date' => $request->date,
            'due_date' => $request->due_date,
            'supplier_id' => $request->supplier_id,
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
                
                PurchaseItem::create([
                    'purchase_id' => $purchase->id,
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
        // Purchase mein: Supplier (Creditor) ko Credit karte hain, aur Purchase/Expense ko Debit.
        
        // 1. Purchase/Expense Account ko Debit karna
        $netCost = $request->subtotal - $request->total_discount + $request->total_tax;
        JournalEntry::create([
            'date' => $request->date,
            'reference' => $billNo,
            'account_id' => $request->expense_account_id,
            'debit_amount' => $netCost,
            'credit_amount' => 0,
            'description' => 'Purchase Bill: ' . $billNo,
        ]);

        // 2. Supplier ko Credit karna (Pura Grand Total)
        JournalEntry::create([
            'date' => $request->date,
            'reference' => $billNo,
            'account_id' => $request->supplier_id,
            'debit_amount' => 0,
            'credit_amount' => $request->grand_total,
            'description' => 'Purchase Bill Payable: ' . $billNo,
        ]);

        return redirect()->route('purchases.index')->with('success', 'Purchase Bill Created Successfully!');
    }

    public function destroy(Purchase $purchase)
    {
        // Purani Journal Entries delete karna
        JournalEntry::where('reference', $purchase->bill_no)->delete();
        
        $purchase->delete();
        return redirect()->route('purchases.index')->with('success', 'Purchase Bill Deleted Successfully!');
    }
        // 1. Edit (Same Create form par data load karna)
        public function edit(Purchase $purchase)
        {
            $purchase->load('items.item');
            $suppliers = Account::where('is_active', true)->doesntHave('children')->orderBy('name')->get();
            $items = Item::where('is_active', true)->with('unit')->orderBy('name')->get();
            $expenseAccounts = Account::where('is_active', true)->where('type', 'expense')->doesntHave('children')->orderBy('name')->get();
            
            // Pata lagana ke pehle kon sa expense account select tha (Journal Entry se)
            $selectedExpense = \App\Models\JournalEntry::where('reference', $purchase->bill_no)->where('debit_amount', '>', 0)->first();
            $selectedExpenseId = $selectedExpense ? $selectedExpense->account_id : null;
    
            return view('purchases.create', compact('purchase', 'suppliers', 'items', 'expenseAccounts', 'selectedExpenseId'));
        }
    
        // 2. Update Database
        public function update(Request $request, Purchase $purchase)
        {
            $request->validate([
                'supplier_id' => 'required|exists:accounts,id',
                'expense_account_id' => 'required|exists:accounts,id',
                'date' => 'required|date',
                'item_id' => 'required|array',
                'qty' => 'required|array',
                'price' => 'required|array',
            ]);
    
            $purchase->update([
                'date' => $request->date,
                'due_date' => $request->due_date,
                'supplier_id' => $request->supplier_id,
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
    
            $purchase->items()->delete();
    
            foreach ($request->item_id as $key => $itemId) {
                if ($itemId) {
                    $item = Item::find($itemId);
                    $lineTotal = $request->line_total[$key];
                    
                    PurchaseItem::create([
                        'purchase_id' => $purchase->id,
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
    
            // Journal Entry Update
            JournalEntry::where('reference', $purchase->bill_no)->delete();
    
            $netCost = $request->subtotal - $request->total_discount + $request->total_tax;
            JournalEntry::create([
                'date' => $request->date,
                'reference' => $purchase->bill_no,
                'account_id' => $request->expense_account_id,
                'debit_amount' => $netCost,
                'credit_amount' => 0,
                'description' => 'Purchase Bill: ' . $purchase->bill_no,
            ]);
    
            JournalEntry::create([
                'date' => $request->date,
                'reference' => $purchase->bill_no,
                'account_id' => $request->supplier_id,
                'debit_amount' => 0,
                'credit_amount' => $request->grand_total,
                'description' => 'Purchase Bill Payable: ' . $purchase->bill_no,
            ]);
    
            return redirect()->route('purchases.index')->with('success', 'Purchase Bill Updated Successfully!');
        }
}