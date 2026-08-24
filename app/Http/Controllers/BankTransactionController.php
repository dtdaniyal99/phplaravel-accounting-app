<?php

namespace App\Http\Controllers;

use App\Models\BankTransaction;
use App\Models\Account;
use Illuminate\Http\Request;

class BankTransactionController extends Controller
{
    public function index()
    {
        $bankAccounts = Account::where('is_active', true)->where('is_bank_account', true)->orderBy('name')->get();
        $accounts = Account::where('is_active', true)
                    ->doesntHave('children')
                    ->where('is_bank_account', false)
                    ->where('name', 'not like', '%cash%')
                    ->orderBy('name')
                    ->get();
        
        $vouchers = BankTransaction::with(['bankAccount', 'account'])
                    ->select('voucher_no', 'date', 'bank_account_id', \DB::raw('SUM(debit_amount) as total_amount'))
                    ->groupBy('voucher_no', 'date', 'bank_account_id')
                    ->orderBy('date', 'desc')
                    ->get();

        // Voucher No Generate
        $lastVoucher = BankTransaction::orderBy('id', 'desc')->first();
        $lastNumber = 0;
        if ($lastVoucher && $lastVoucher->voucher_no) {
            $parts = explode('-', $lastVoucher->voucher_no);
            if (count($parts) > 1) {
                $lastNumber = (int)end($parts);
            }
        }
        $nextVoucherNo = 'BV-' . str_pad(($lastNumber + 1), 4, '0', STR_PAD_LEFT);

        // Edit Voucher Logic (Ussi page par load karne ke liye)
        $editVoucherNo = request()->input('edit');
        $editRows = [];
        $masterData = null;

        if ($editVoucherNo) {
            $transactions = BankTransaction::where('voucher_no', $editVoucherNo)->with('account')->get();
            if ($transactions->isNotEmpty()) {
                $masterData = $transactions->first();
                $editRows = $transactions->filter(function($t) {
                    return !str_contains(strtolower($t->description), 'auto bank entry');
                })->values();
            }
        }

        return view('bank-book.index', compact('bankAccounts', 'accounts', 'vouchers', 'nextVoucherNo', 'editVoucherNo', 'editRows', 'masterData'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'bank_account_id' => 'required|exists:accounts,id',
            'date' => 'required|date',
            'account_id' => 'required|array',
            'account_id.*' => 'exists:accounts,id',
            'debit' => 'required|array',
            'debit.*' => 'nullable|numeric',
            'credit' => 'required|array',
            'credit.*' => 'nullable|numeric',
            'description' => 'nullable|array',
            'description.*' => 'nullable|string',
        ]);

        $totalDebit = 0;
        $totalCredit = 0;

        foreach ($request->account_id as $key => $accId) {
            $debit = !empty($request->debit[$key]) ? $request->debit[$key] : 0;
            $credit = !empty($request->credit[$key]) ? $request->credit[$key] : 0;
            
            if ($debit > 0 && $credit > 0) {
                return back()->withError('Ek account ko ek hi row mein Dr aur Cr dono nahi kar sate!');
            }
            $totalDebit += $debit;
            $totalCredit += $credit;
        }

        if ($totalDebit == 0 && $totalCredit == 0) {
            return back()->withError('Kam az kam ek amount daalein!');
        }

        // --- Voucher No Generate (String se) ---
        $lastVoucher = BankTransaction::orderBy('id', 'desc')->first();
        $lastNumber = 0;
        if ($lastVoucher && $lastVoucher->voucher_no) {
            $parts = explode('-', $lastVoucher->voucher_no);
            if (count($parts) > 1) {
                $lastNumber = (int)end($parts);
            }
        }
        $voucherNo = 'BV-' . str_pad(($lastNumber + 1), 4, '0', STR_PAD_LEFT);

        // 1. Bank Account ki Auto Entry
        if ($totalDebit > 0) {
            BankTransaction::create([
                'voucher_no' => $voucherNo,
                'date' => $request->date,
                'bank_account_id' => $request->bank_account_id,
                'account_id' => $request->bank_account_id,
                'debit_amount' => 0,
                'credit_amount' => $totalDebit,
                'description' => 'Auto Bank Entry (Credit)',
            ]);
        }
        
        if ($totalCredit > 0) {
            BankTransaction::create([
                'voucher_no' => $voucherNo,
                'date' => $request->date,
                'bank_account_id' => $request->bank_account_id,
                'account_id' => $request->bank_account_id,
                'debit_amount' => $totalCredit,
                'credit_amount' => 0,
                'description' => 'Auto Bank Entry (Debit)',
            ]);
        }

        // 2. Dusre Accounts ki Entries (Row Description ke sath)
        foreach ($request->account_id as $key => $accId) {
            $debit = !empty($request->debit[$key]) ? $request->debit[$key] : 0;
            $credit = !empty($request->credit[$key]) ? $request->credit[$key] : 0;
            $cheque = $request->cheque[$key] ?? null;
            
            if ($debit > 0 || $credit > 0) {
                BankTransaction::create([
                    'voucher_no' => $voucherNo,
                    'date' => $request->date,
                    'bank_account_id' => $request->bank_account_id,
                    'account_id' => $accId,
                    'debit_amount' => $debit,
                    'credit_amount' => $credit,
                    'cheque_no' => $cheque,
                    'description' => $request->description[$key] ?? $request->master_description,
                ]);
            }
        }

        return redirect()->route('bank-book.index')->with('success', 'Bank Voucher Successfully Save Ho Gai!');
    }

    public function destroy($voucherNo)
    {
        BankTransaction::where('voucher_no', $voucherNo)->delete();
        return redirect()->route('bank-book.index')->with('success', 'Bank Voucher Delete Ho Gaya!');
    }
    public function edit($voucherNo)
    {
        return redirect()->route('bank-book.index', ['edit' => $voucherNo]);
    }

    public function update(Request $request, $voucherNo)
    {
        $request->validate([
            'bank_account_id' => 'required|exists:accounts,id',
            'date' => 'required|date',
            'account_id' => 'required|array',
            'account_id.*' => 'exists:accounts,id',
            'debit' => 'required|array',
            'debit.*' => 'nullable|numeric',
            'credit' => 'required|array',
            'credit.*' => 'nullable|numeric',
            'description' => 'nullable|array',
            'description.*' => 'nullable|string',
        ]);

        $totalDebit = 0;
        $totalCredit = 0;

        foreach ($request->account_id as $key => $accId) {
            $debit = !empty($request->debit[$key]) ? $request->debit[$key] : 0;
            $credit = !empty($request->credit[$key]) ? $request->credit[$key] : 0;
            if ($debit > 0 && $credit > 0) {
                return back()->withError('Ek account ko ek hi row mein Dr aur Cr dono nahi kar sate!');
            }
            $totalDebit += $debit;
            $totalCredit += $credit;
        }

        if ($totalDebit == 0 && $totalCredit == 0) {
            return back()->withError('Kam az kam ek amount daalein!');
        }

        // Purani Entries Delete karna
        BankTransaction::where('voucher_no', $voucherNo)->delete();

        // 1. Bank Account ki Auto Entry
        if ($totalDebit > 0) {
            BankTransaction::create([
                'voucher_no' => $voucherNo,
                'date' => $request->date,
                'bank_account_id' => $request->bank_account_id,
                'account_id' => $request->bank_account_id,
                'debit_amount' => 0,
                'credit_amount' => $totalDebit,
                'description' => 'Auto Bank Entry (Credit)',
            ]);
        }
        
        if ($totalCredit > 0) {
            BankTransaction::create([
                'voucher_no' => $voucherNo,
                'date' => $request->date,
                'bank_account_id' => $request->bank_account_id,
                'account_id' => $request->bank_account_id,
                'debit_amount' => $totalCredit,
                'credit_amount' => 0,
                'description' => 'Auto Bank Entry (Debit)',
            ]);
        }

        // 2. Dusre Accounts ki Entries
        foreach ($request->account_id as $key => $accId) {
            $debit = !empty($request->debit[$key]) ? $request->debit[$key] : 0;
            $credit = !empty($request->credit[$key]) ? $request->credit[$key] : 0;
            $cheque = $request->cheque[$key] ?? null;
            
            if ($debit > 0 || $credit > 0) {
                BankTransaction::create([
                    'voucher_no' => $voucherNo,
                    'date' => $request->date,
                    'bank_account_id' => $request->bank_account_id,
                    'account_id' => $accId,
                    'debit_amount' => $debit,
                    'credit_amount' => $credit,
                    'cheque_no' => $cheque,
                    'description' => $request->description[$key] ?? $request->master_description,
                ]);
            }
        }

        return redirect()->route('bank-book.index')->with('success', 'Bank Voucher Updated Successfully!');
    }
}