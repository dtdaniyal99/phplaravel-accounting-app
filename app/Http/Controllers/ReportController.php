<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\CashVoucherEntry;
use App\Models\JournalEntry;
use App\Models\BankTransaction; // Yeh add kiya gaya hai
use Illuminate\Http\Request;
use App\Models\CashVoucher;
use App\Models\Item;
use App\Models\SaleItem;
use App\Models\PurchaseItem;
use App\Models\SaleReturnItem;

class ReportController extends Controller
{
    public function trialBalance()
    {
        $accounts = Account::where('is_active', true)
                    ->doesntHave('children')
                    ->orderBy('code')
                    ->get();

        $groupedData = [];
        $totalDr = 0;
        $totalCr = 0;

        // Standard Accounting Types ke naam
        $types = [
            'asset' => 'Assets', 
            'liability' => 'Liabilities', 
            'equity' => 'Equity', 
            'income' => 'Income', 
            'expense' => 'Expenses'
        ];

        foreach ($accounts as $account) {
            $openingDr = ($account->opening_balance_type == 'debit') ? $account->opening_balance : 0;
            $openingCr = ($account->opening_balance_type == 'credit') ? $account->opening_balance : 0;

            $cashDr = CashVoucherEntry::where('account_id', $account->id)->sum('debit_amount');
            $cashCr = CashVoucherEntry::where('account_id', $account->id)->sum('credit_amount');

            $journalDr = JournalEntry::where('account_id', $account->id)->sum('debit_amount');
            $journalCr = JournalEntry::where('account_id', $account->id)->sum('credit_amount');

            $bankDr = BankTransaction::where('account_id', $account->id)->sum('debit_amount');
            $bankCr = BankTransaction::where('account_id', $account->id)->sum('credit_amount');

            $netDr = $openingDr + $cashDr + $journalDr + $bankDr;
            $netCr = $openingCr + $cashCr + $journalCr + $bankCr;

            $balance = $netDr - $netCr;

            if ($balance != 0) {
                $type = $account->type;
                if (!isset($groupedData[$type])) {
                    $groupedData[$type] = [];
                }
                
                if ($balance > 0) {
                    $groupedData[$type][] = [
                        'code' => $account->code,
                        'name' => $account->name,
                        'debit' => abs($balance),
                        'credit' => 0
                    ];
                    $totalDr += abs($balance);
                } else {
                    $groupedData[$type][] = [
                        'code' => $account->code,
                        'name' => $account->name,
                        'debit' => 0,
                        'credit' => abs($balance)
                    ];
                    $totalCr += abs($balance);
                }
            }
        }

        return view('reports.trial-balance', compact('groupedData', 'types', 'totalDr', 'totalCr'));
    }

    public function ledger(Request $request)
    {
        $accounts = Account::where('is_active', true)->doesntHave('children')->orderBy('name')->get();
        
        $transactions = collect();
        $account = null;
        $openingBalance = 0;

        if ($request->has('account_id')) {
            $account = Account::find($request->account_id);
            
            // 1. Opening Balance
            $openingDr = ($account->opening_balance_type == 'debit') ? $account->opening_balance : 0;
            $openingCr = ($account->opening_balance_type == 'credit') ? $account->opening_balance : 0;
            $openingBalance = $openingDr - $openingCr;

            // 2. Cash Book Entries
            $cashEntries = CashVoucherEntry::with('cashVoucher')->where('account_id', $account->id)->get();
            foreach ($cashEntries as $entry) {
                $transactions->push([
                    'date' => $entry->cashVoucher->date,
                    'reference' => $entry->cashVoucher->voucher_no,
                    'description' => $entry->description,
                    'debit' => $entry->debit_amount,
                    'credit' => $entry->credit_amount,
                    'source' => 'Cash Book'
                ]);
            }

            // 3. Journal Entries (Sale/Purchase/JV)
            $journalEntries = JournalEntry::where('account_id', $account->id)->get();
            foreach ($journalEntries as $entry) {
                $transactions->push([
                    'date' => $entry->date,
                    'reference' => $entry->reference,
                    'description' => $entry->description,
                    'debit' => $entry->debit_amount,
                    'credit' => $entry->credit_amount,
                    'source' => 'Journal'
                ]);
            }

            // 4. Bank Book Entries
            $bankEntries = BankTransaction::where('account_id', $account->id)->get();
            foreach ($bankEntries as $entry) {
                $transactions->push([
                    'date' => $entry->date,
                    'reference' => $entry->voucher_no,
                    'description' => $entry->description,
                    'debit' => $entry->debit_amount,
                    'credit' => $entry->credit_amount,
                    'source' => 'Bank Book'
                ]);
            }

            // Sab entries ko Date ke hisaab se sort karna
            $transactions = $transactions->sortBy('date')->values();
        }

        return view('reports.ledger', compact('accounts', 'account', 'transactions', 'openingBalance'));
    }
    public function printLedger(Account $account)
    {
        $transactions = collect();
        $openingBalance = 0;

        // Opening Balance
        $openingDr = ($account->opening_balance_type == 'debit') ? $account->opening_balance : 0;
        $openingCr = ($account->opening_balance_type == 'credit') ? $account->opening_balance : 0;
        $openingBalance = $openingDr - $openingCr;

        // Fetch Cash Book Entries
        $cashEntries = CashVoucherEntry::with('cashVoucher')->where('account_id', $account->id)->get();
        foreach ($cashEntries as $entry) {
            $transactions->push([
                'date' => $entry->cashVoucher->date,
                'reference' => $entry->cashVoucher->voucher_no,
                'description' => $entry->description,
                'debit' => $entry->debit_amount,
                'credit' => $entry->credit_amount,
                'source' => 'Cash Book'
            ]);
        }

        // Fetch Journal Entries
        $journalEntries = JournalEntry::where('account_id', $account->id)->get();
        foreach ($journalEntries as $entry) {
            $transactions->push([
                'date' => $entry->date,
                'reference' => $entry->reference,
                'description' => $entry->description,
                'debit' => $entry->debit_amount,
                'credit' => $entry->credit_amount,
                'source' => 'Journal'
            ]);
        }

        // Fetch Bank Book Entries
        $bankEntries = BankTransaction::where('account_id', $account->id)->get();
        foreach ($bankEntries as $entry) {
            $transactions->push([
                'date' => $entry->date,
                'reference' => $entry->voucher_no,
                'description' => $entry->description,
                'debit' => $entry->debit_amount,
                'credit' => $entry->credit_amount,
                'source' => 'Bank Book'
            ]);
        }

        // Sort by date
        $transactions = $transactions->sortBy('date')->values();

        return view('reports.print-ledger', compact('account', 'transactions', 'openingBalance'));
    }
    public function stockReport()
    {
        $items = Item::where('is_active', true)->orderBy('name')->get();
        $reportData = [];

        foreach ($items as $item) {
            // Database se Total Purchased aur Sold Qty nikal rahe hain
            $purchasedQty = PurchaseItem::where('item_id', $item->id)->sum('qty');
            $soldQty = SaleItem::where('item_id', $item->id)->sum('qty');
            
            // Current Stock nikalna
            $currentStock = $item->opening_stock + $purchasedQty - $soldQty;

            $purchasedQty = PurchaseItem::where('item_id', $item->id)->sum('qty');
            $soldQty = SaleItem::where('item_id', $item->id)->sum('qty');
            $returnedQty = SaleReturnItem::where('item_id', $item->id)->sum('qty'); // Yeh line add karein
            
            // Current Stock nikalna (Returned qty plus hoga)
            $currentStock = $item->opening_stock + $purchasedQty - $soldQty + $returnedQty;

            $reportData[] = [
                'code' => $item->code,
                'name' => $item->name,
                'opening' => $item->opening_stock,
                'purchased' => $purchasedQty,
                'sold' => $soldQty,
                'current' => $currentStock,
                'reorder' => $item->reorder_level,
                'is_low' => $currentStock <= $item->reorder_level // Agar stock kam hai toh highlight karein
            ];
        }

        return view('reports.stock', compact('reportData'));
    }
    public function incomeStatement()
    {
        $accounts = Account::where('is_active', true)->doesntHave('children')->get();
        
        $incomes = [];
        $expenses = [];
        $totalIncome = 0;
        $totalExpense = 0;

        foreach ($accounts as $account) {
            // Balance calculation (Trial Balance jaisa)
            $openingDr = ($account->opening_balance_type == 'debit') ? $account->opening_balance : 0;
            $openingCr = ($account->opening_balance_type == 'credit') ? $account->opening_balance : 0;

            $cashDr = CashVoucherEntry::where('account_id', $account->id)->sum('debit_amount');
            $cashCr = CashVoucherEntry::where('account_id', $account->id)->sum('credit_amount');
            $journalDr = JournalEntry::where('account_id', $account->id)->sum('debit_amount');
            $journalCr = JournalEntry::where('account_id', $account->id)->sum('credit_amount');
            $bankDr = BankTransaction::where('account_id', $account->id)->sum('debit_amount');
            $bankCr = BankTransaction::where('account_id', $account->id)->sum('credit_amount');

            $netDr = $openingDr + $cashDr + $journalDr + $bankDr;
            $netCr = $openingCr + $cashCr + $journalCr + $bankCr;

            // Income accounts ke liye (Credit - Debit = Income)
            if ($account->type == 'income') {
                $balance = $netCr - $netDr;
                if ($balance != 0) {
                    $incomes[] = ['name' => $account->name, 'amount' => abs($balance)];
                    $totalIncome += abs($balance);
                }
            } 
            // Expense accounts ke liye (Debit - Credit = Expense)
            elseif ($account->type == 'expense') {
                $balance = $netDr - $netCr;
                if ($balance != 0) {
                    $expenses[] = ['name' => $account->name, 'amount' => abs($balance)];
                    $totalExpense += abs($balance);
                }
            }
        }

        $netProfit = $totalIncome - $totalExpense;

        return view('reports.income-statement', compact('incomes', 'expenses', 'totalIncome', 'totalExpense', 'netProfit'));
    }
}