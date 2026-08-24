<?php

namespace App\Http\Controllers;

use App\Models\CashVoucher;
use App\Models\Account;
use Illuminate\Http\Request;

class CashVoucherController extends Controller
{
    public function index()
    {
        $accounts = Account::where('is_active', true)
                    ->doesntHave('children')
                    ->where('name', 'not like', '%cash%')
                    ->orderBy('name')
                    ->get();
        
        // --- Search Logic ---
        $search = request()->input('search');
        $query = CashVoucher::with('entries.account')->orderBy('date', 'desc');
        
        if ($search) {
            $query->where('voucher_no', 'like', '%' . $search . '%');
        }
        
        $vouchers = $query->get();
        // ---------------------

        $lastVoucher = CashVoucher::orderBy('id', 'desc')->first();
        $lastNumber = 0;
        if ($lastVoucher && $lastVoucher->voucher_no) {
            $parts = explode('-', $lastVoucher->voucher_no);
            if (count($parts) > 1) {
                $lastNumber = (int)end($parts);
            }
        }
        $nextVoucherNo = 'CV-' . str_pad(($lastNumber + 1), 4, '0', STR_PAD_LEFT);

        $editVoucher = null;
        if (request()->has('edit')) {
            $editVoucher = CashVoucher::with('entries.account')->find(request()->edit);
        }

        $cashAccount = Account::where('name', 'LIKE', '%cash%')->first();
        $currentCashBalance = 0;

        if ($cashAccount) {
            $totalCashDebit = \App\Models\CashVoucherEntry::where('account_id', $cashAccount->id)->sum('debit_amount');
            $totalCashCredit = \App\Models\CashVoucherEntry::where('account_id', $cashAccount->id)->sum('credit_amount');
            $currentCashBalance = ($cashAccount->opening_balance ?? 0) + $totalCashDebit - $totalCashCredit;
        }

        return view('cash-book.index', compact('accounts', 'vouchers', 'nextVoucherNo', 'editVoucher', 'currentCashBalance', 'search'));
    }

    public function store(Request $request)
    {
        $request->validate([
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
                return back()->withError('Ek account ko ek hi row mein Dr aur Cr dono nahi kar sakte!');
            }
            $totalDebit += $debit;
            $totalCredit += $credit;
        }

        if ($totalDebit == 0 && $totalCredit == 0) {
            return back()->withError('Kam az kam ek amount daalein!');
        }

        // --- Same Voucher No logic yahan bhi ---
        $lastVoucher = CashVoucher::orderBy('id', 'desc')->first();
        $lastNumber = 0;
        if ($lastVoucher && $lastVoucher->voucher_no) {
            $parts = explode('-', $lastVoucher->voucher_no);
            if (count($parts) > 1) {
                $lastNumber = (int)end($parts);
            }
        }
        $voucherNo = 'CV-' . str_pad(($lastNumber + 1), 4, '0', STR_PAD_LEFT);
        // ----------------------------------------

        $type = ($totalCredit > $totalDebit) ? 'receipt' : 'payment';
        $totalAmount = max($totalDebit, $totalCredit);

        $voucher = CashVoucher::create([
            'voucher_no' => $voucherNo,
            'date' => $request->date,
            'type' => $type,
            'description' => $request->master_description, // Form se master description
            'total_amount' => $totalAmount,
        ]);

        $cashAccount = Account::where('name', 'LIKE', '%cash%')->first();
        if (!$cashAccount) return back()->withError('Cash account database mein nahi mil raha!');

        $this->saveEntries($voucher, $request, $cashAccount, $totalDebit, $totalCredit);

        return redirect()->route('cash-book.index')->with('success', 'Voucher Successfully Save Ho Gai!');
    }

    public function edit(CashVoucher $cashVoucher)
    {
        return redirect()->route('cash-book.index', ['edit' => $cashVoucher->id]);
    }

    public function update(Request $request, CashVoucher $cashVoucher)
    {
        $request->validate([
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
                return back()->withError('Ek account ko ek hi row mein Dr aur Cr dono nahi kar sakte!');
            }
            $totalDebit += $debit;
            $totalCredit += $credit;
        }

        if ($totalDebit == 0 && $totalCredit == 0) {
            return back()->withError('Kam az kam ek amount daalein!');
        }

        $type = ($totalCredit > $totalDebit) ? 'receipt' : 'payment';
        $totalAmount = max($totalDebit, $totalCredit);

        $cashVoucher->update([
            'date' => $request->date,
            'type' => $type,
            'description' => $request->master_description,
            'total_amount' => $totalAmount,
        ]);

        $cashVoucher->entries()->delete();

        $cashAccount = Account::where('name', 'LIKE', '%cash%')->first();
        if (!$cashAccount) return back()->withError('Cash account database mein nahi mil raha!');

        $this->saveEntries($cashVoucher, $request, $cashAccount, $totalDebit, $totalCredit);

        return redirect()->route('cash-book.index')->with('success', 'Voucher Successfully Update Ho Gai!');
    }

    private function saveEntries($voucher, $request, $cashAccount, $totalDebit, $totalCredit)
    {
        if ($totalDebit > 0) {
            \App\Models\CashVoucherEntry::create([
                'cash_voucher_id' => $voucher->id,
                'account_id' => $cashAccount->id,
                'debit_amount' => 0,
                'credit_amount' => $totalDebit,
                'description' => 'Auto Cash Entry (Credit)'
            ]);
        }
        
        if ($totalCredit > 0) {
            \App\Models\CashVoucherEntry::create([
                'cash_voucher_id' => $voucher->id,
                'account_id' => $cashAccount->id,
                'debit_amount' => $totalCredit,
                'credit_amount' => 0,
                'description' => 'Auto Cash Entry (Debit)'
            ]);
        }

        foreach ($request->account_id as $key => $accId) {
            $debit = !empty($request->debit[$key]) ? $request->debit[$key] : 0;
            $credit = !empty($request->credit[$key]) ? $request->credit[$key] : 0;
            
            if ($debit > 0 || $credit > 0) {
                \App\Models\CashVoucherEntry::create([
                    'cash_voucher_id' => $voucher->id,
                    'account_id' => $accId,
                    'debit_amount' => $debit,
                    'credit_amount' => $credit,
                    'description' => $request->description[$key] ?? null // Row description save hogi
                ]);
            }
        }
    }

    public function destroy(CashVoucher $cashVoucher)
    {
        $cashVoucher->delete();
        return redirect()->route('cash-book.index')->with('success', 'Voucher Delete Ho Gaya!');
    }
    public function print(CashVoucher $cashVoucher)
    {
        // Voucher ki entries load kar rahe hain
        $cashVoucher->load('entries.account');
        
        return view('cash-book.print', compact('cashVoucher'));
    }
}