<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Account;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    // Cash Book dikhana
    public function index()
    {
        $accounts = Account::where('is_active', true)->orderBy('name')->get();
        
        $query = Transaction::with('account');
        
        // Agar edit parameter hai, toh usko pehle laao warna latest
        $editTransaction = null;
        if (request()->has('edit')) {
            $editTransaction = Transaction::find(request()->edit);
        }
        
        $transactions = $query->orderBy('date', 'asc')->orderBy('id', 'asc')->get();
        
        $lastId = Transaction::max('id') ?? 0;
        $nextVoucherNo = 'CV-' . str_pad(($lastId + 1), 4, '0', STR_PAD_LEFT);

        return view('cash-book.index', compact('accounts', 'transactions', 'nextVoucherNo', 'editTransaction'));
    }


   // Naya entry save karna
   public function store(Request $request)
   {
       $request->validate([
           'date' => 'required|date',
           'account_id' => 'required|exists:accounts,id',
           'type' => 'required|in:receipt,payment',
           'amount' => 'required|numeric|min:0.01',
           'description' => 'nullable|string',
       ]);

       // Voucher No generate karna
       $lastVoucher = Transaction::max('id');
       $voucherNo = 'CV-' . str_pad(($lastVoucher + 1), 4, '0', STR_PAD_LEFT);

       Transaction::create([
           'voucher_no' => $voucherNo,
           'date' => $request->date,
           'account_id' => $request->account_id,
           'type' => $request->type,
           'amount' => $request->amount,
           'description' => $request->description,
       ]);

       return redirect()->route('cash-book.index')->with('success', 'Entry successfully add ho gayi!');
   }

       // 1. Edit Form Data Load karna
       public function edit(Transaction $transaction)
       {
           return redirect()->route('cash-book.index', ['edit' => $transaction->id]);
       }
   
       // 2. Update Database
       public function update(Request $request, Transaction $transaction)
       {
           $request->validate([
               'date' => 'required|date',
               'account_id' => 'required|exists:accounts,id',
               'type' => 'required|in:receipt,payment',
               'amount' => 'required|numeric|min:0.01',
               'description' => 'nullable|string',
           ]);
   
           $transaction->update([
               'date' => $request->date,
               'account_id' => $request->account_id,
               'type' => $request->type,
               'amount' => $request->amount,
               'description' => $request->description,
           ]);
   
           return redirect()->route('cash-book.index')->with('success', 'Entry Successfully Update Ho Gai!');
       }
   
       // 3. Delete from Database
       public function destroy(Transaction $transaction)
       {
           $transaction->delete();
           return redirect()->route('cash-book.index')->with('success', 'Entry Successfully Delete Ho Gai!');
       }

}