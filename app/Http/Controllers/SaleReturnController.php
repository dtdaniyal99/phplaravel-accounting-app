<?php

namespace App\Http\Controllers;

use App\Models\SaleReturn;
use App\Models\SaleReturnItem;
use App\Models\Account;
use App\Models\Item;
use App\Models\JournalEntry;
use Illuminate\Http\Request;

class SaleReturnController extends Controller
{
    public function index()
    {
        $returns = SaleReturn::with('customer')->orderBy('date', 'desc')->get();
        return view('sale-returns.index', compact('returns'));
    }

    public function create()
    {
        $customers = Account::where('is_active', true)->doesntHave('children')->orderBy('name')->get();
        $items = Item::where('is_active', true)->with('unit')->orderBy('name')->get();
        $incomeAccounts = Account::where('is_active', true)->where('type', 'income')->doesntHave('children')->orderBy('name')->get();
        
        // Tax accounts la rahe hain (Liability type)
        $taxAccounts = Account::where('is_active', true)->where('type', 'liability')->doesntHave('children')->orderBy('name')->get();

        $lastReturn = SaleReturn::orderBy('id', 'desc')->first();
        // ... baki waise hi rahega
        
        return view('sale-returns.create', compact('customers', 'items', 'incomeAccounts', 'taxAccounts', 'nextReturnNo'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_id' => 'required|exists:accounts,id',
            'return_account_id' => 'required|exists:accounts,id',
            'tax_account_id' => 'nullable|exists:accounts,id',
            'date' => 'required|date',
            'item_id' => 'required|array',
            'qty' => 'required|array',
            'price' => 'required|array',
        ]);

        $lastReturn = SaleReturn::orderBy('id', 'desc')->first();
        $lastNumber = 0;
        if ($lastReturn && $lastReturn->return_no) {
            $parts = explode('-', $lastReturn->return_no);
            if (count($parts) > 1) {
                $lastNumber = (int)end($parts);
            }
        }
        $returnNo = 'SR-2026-' . str_pad(($lastNumber + 1), 4, '0', STR_PAD_LEFT);

        $totalAmount = array_sum($request->line_total);
        $totalTax = $request->total_tax ?? 0;
        $grandTotal = $totalAmount + $totalTax;

        $saleReturn = SaleReturn::create([
            'return_no' => $returnNo,
            'date' => $request->date,
            'customer_id' => $request->customer_id,
            'total_amount' => $totalAmount,
            'total_tax' => $totalTax,
            'description' => $request->description,
        ]);

        foreach ($request->item_id as $key => $itemId) {
            if ($itemId) {
                SaleReturnItem::create([
                    'sale_return_id' => $saleReturn->id,
                    'item_id' => $itemId,
                    'qty' => $request->qty[$key],
                    'price' => $request->price[$key],
                    'total' => $request->line_total[$key],
                ]);
            }
        }

        // --- AUTO JOURNAL ENTRY (Double Entry System with Tax) ---
        
        // 1. Sales Return Account ko Debit karna (Net Amount)
        JournalEntry::create([
            'date' => $request->date,
            'reference' => $returnNo,
            'account_id' => $request->return_account_id,
            'debit_amount' => $totalAmount,
            'credit_amount' => 0,
            'description' => 'Sale Return: ' . $returnNo,
        ]);

        // 2. Tax Account ko Debit karna (Agar Tax hai)
        if ($totalTax > 0 && $request->tax_account_id) {
            JournalEntry::create([
                'date' => $request->date,
                'reference' => $returnNo,
                'account_id' => $request->tax_account_id,
                'debit_amount' => $totalTax,
                'credit_amount' => 0,
                'description' => 'Tax Reversed on Sale Return: ' . $returnNo,
            ]);
        }

        // 3. Customer ko Credit karna (Grand Total)
        JournalEntry::create([
            'date' => $request->date,
            'reference' => $returnNo,
            'account_id' => $request->customer_id,
            'debit_amount' => 0,
            'credit_amount' => $grandTotal,
            'description' => 'Sale Return by Customer: ' . $returnNo,
        ]);

        return redirect()->route('sale-returns.index')->with('success', 'Sale Return Posted Successfully!');
    }
        // 1. Edit (Same Create form par data load karna)
        public function edit(SaleReturn $saleReturn)
        {
            $saleReturn->load('items.item');
            $customers = Account::where('is_active', true)->doesntHave('children')->orderBy('name')->get();
            $items = Item::where('is_active', true)->with('unit')->orderBy('name')->get();
            $incomeAccounts = Account::where('is_active', true)->where('type', 'income')->doesntHave('children')->orderBy('name')->get();
            $taxAccounts = Account::where('is_active', true)->where('type', 'liability')->doesntHave('children')->orderBy('name')->get();
    
            // Pata lagana ke pehle kon se accounts select hue thay
            $journalEntries = JournalEntry::where('reference', $saleReturn->return_no)->get();
            $selectedReturnId = null;
            $selectedTaxId = null;
            
            foreach($journalEntries->where('debit_amount', '>', 0) as $entry) {
                $acc = Account::find($entry->account_id);
                if($acc && $acc->type == 'income') $selectedReturnId = $acc->id;
                if($acc && $acc->type == 'liability') $selectedTaxId = $acc->id;
            }
    
            return view('sale-returns.create', compact('saleReturn', 'customers', 'items', 'incomeAccounts', 'taxAccounts', 'selectedReturnId', 'selectedTaxId'));
        }
    
        // 2. Update Database
        public function update(Request $request, SaleReturn $saleReturn)
        {
            $request->validate([
                'customer_id' => 'required|exists:accounts,id',
                'return_account_id' => 'required|exists:accounts,id',
                'tax_account_id' => 'nullable|exists:accounts,id',
                'date' => 'required|date',
                'item_id' => 'required|array',
                'qty' => 'required|array',
                'price' => 'required|array',
            ]);
    
            $totalAmount = array_sum($request->line_total);
            $totalTax = $request->total_tax ?? 0;
            $grandTotal = $totalAmount + $totalTax;
    
            $saleReturn->update([
                'date' => $request->date,
                'customer_id' => $request->customer_id,
                'total_amount' => $totalAmount,
                'total_tax' => $totalTax,
                'description' => $request->description,
            ]);
    
            // Purani Items Delete karke Nayi wapas insert karna
            $saleReturn->items()->delete();
    
            foreach ($request->item_id as $key => $itemId) {
                if ($itemId) {
                    SaleReturnItem::create([
                        'sale_return_id' => $saleReturn->id,
                        'item_id' => $itemId,
                        'qty' => $request->qty[$key],
                        'price' => $request->price[$key],
                        'total' => $request->line_total[$key],
                    ]);
                }
            }
    
            // Purani Journal Entry Delete karke Nayi Create karna
            JournalEntry::where('reference', $saleReturn->return_no)->delete();
    
            // 1. Sales Return Account ko Debit karna
            JournalEntry::create([
                'date' => $request->date,
                'reference' => $saleReturn->return_no,
                'account_id' => $request->return_account_id,
                'debit_amount' => $totalAmount,
                'credit_amount' => 0,
                'description' => 'Sale Return Updated: ' . $saleReturn->return_no,
            ]);
    
            // 2. Tax Account ko Debit karna
            if ($totalTax > 0 && $request->tax_account_id) {
                JournalEntry::create([
                    'date' => $request->date,
                    'reference' => $saleReturn->return_no,
                    'account_id' => $request->tax_account_id,
                    'debit_amount' => $totalTax,
                    'credit_amount' => 0,
                    'description' => 'Tax Reversed on Sale Return Updated: ' . $saleReturn->return_no,
                ]);
            }
    
            // 3. Customer ko Credit karna
            JournalEntry::create([
                'date' => $request->date,
                'reference' => $saleReturn->return_no,
                'account_id' => $request->customer_id,
                'debit_amount' => 0,
                'credit_amount' => $grandTotal,
                'description' => 'Sale Return by Customer Updated: ' . $saleReturn->return_no,
            ]);
    
            return redirect()->route('sale-returns.index')->with('success', 'Sale Return Updated Successfully!');
        }
    public function destroy(SaleReturn $saleReturn)
    {
        // Purani Journal Entry delete karna
        JournalEntry::where('reference', $saleReturn->return_no)->delete();
        
        $saleReturn->delete();
        return redirect()->route('sale-returns.index')->with('success', 'Sale Return Deleted Successfully!');
    }
}