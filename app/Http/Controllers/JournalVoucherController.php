<?php

namespace App\Http\Controllers;

use App\Models\JournalEntry;
use App\Models\Account;
use Illuminate\Http\Request;

class JournalVoucherController extends Controller
{
    public function index()
    {
        $accounts = Account::where('is_active', true)
                    ->doesntHave('children')
                    ->orderBy('name')
                    ->get();
        
        // Group by reference taaki ek JV ki saari lines ek sath dikhien
        $journals = JournalEntry::with('account')
                    ->select('reference', 'date', \DB::raw('SUM(debit_amount) as total_amount'))
                    ->whereNotNull('reference')
                    ->where('reference', 'not like', 'INV-%') // Sale Invoice wali entry chhupani hai
                    ->groupBy('reference', 'date')
                    ->orderBy('date', 'desc')
                    ->get();

        // Next JV Number
        $lastJV = JournalEntry::where('reference', 'like', 'JV-%')->orderBy('id', 'desc')->first();
        $lastNumber = 0;
        if ($lastJV && $lastJV->reference) {
            $parts = explode('-', $lastJV->reference);
            if (count($parts) > 1) {
                $lastNumber = (int)end($parts);
            }
        }
        $nextVoucherNo = 'JV-' . str_pad(($lastNumber + 1), 4, '0', STR_PAD_LEFT);

        return view('journals.index', compact('accounts', 'journals', 'nextVoucherNo'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'account_id' => 'required|array',
            'account_id.*' => 'exists:accounts,id',
            'debit' => 'required|array',
            'credit' => 'required|array',
            'description' => 'nullable|array',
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

        // JV ka sabse bada rule: Debit aur Credit barabar hone chahiye
        if (abs($totalDebit - $totalCredit) > 0.01) {
            return back()->withError('Trial Balance out of balance! Total Debit ('.number_format($totalDebit,2).') aur Total Credit ('.number_format($totalCredit,2).') barabar nahi hain.');
        }

        if ($totalDebit == 0) {
            return back()->withError('Kam az kam ek amount daalein!');
        }

        // JV Number Generate
        $lastJV = JournalEntry::where('reference', 'like', 'JV-%')->orderBy('id', 'desc')->first();
        $lastNumber = 0;
        if ($lastJV && $lastJV->reference) {
            $parts = explode('-', $lastJV->reference);
            if (count($parts) > 1) {
                $lastNumber = (int)end($parts);
            }
        }
        $voucherNo = 'JV-' . str_pad(($lastNumber + 1), 4, '0', STR_PAD_LEFT);

        // Entries Save karna
        foreach ($request->account_id as $key => $accId) {
            $debit = !empty($request->debit[$key]) ? $request->debit[$key] : 0;
            $credit = !empty($request->credit[$key]) ? $request->credit[$key] : 0;
            
            if ($debit > 0 || $credit > 0) {
                JournalEntry::create([
                    'date' => $request->date,
                    'reference' => $voucherNo,
                    'account_id' => $accId,
                    'debit_amount' => $debit,
                    'credit_amount' => $credit,
                    'description' => $request->description[$key] ?? $request->master_description,
                ]);
            }
        }

        return redirect()->route('jv.index')->with('success', 'Journal Voucher Posted Successfully!');
    }

    public function destroy($reference)
    {
        // Us reference ki saari entries delete ho jayengi
        JournalEntry::where('reference', $reference)->delete();
        return redirect()->route('jv.index')->with('success', 'Journal Voucher Deleted!');
    }
}