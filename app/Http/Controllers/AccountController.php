<?php

namespace App\Http\Controllers;

use App\Models\Account;
use Illuminate\Http\Request;

class AccountController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $type = $request->input('type');

        // Parent accounts hamesha chahiye dropdown ke liye
        $parentAccounts = Account::where('level', '<', 4)->orderBy('code')->get();

        // Agar user ne search ya filter kiya hai
        if ($search || $type) {
            $query = Account::query();

            if ($search) {
                $query->where(function($q) use ($search) {
                    $q->where('name', 'like', '%' . $search . '%')
                      ->orWhere('code', 'like', '%' . $search . '%');
                });
            }
            if ($type && $type != 'all') {
                $query->where('type', $type);
            }

            // Search mein simple list aayegi, tree nahi
            $accounts = $query->orderBy('code')->get();
            $isSearching = true;

            return view('accounts.index', compact('accounts', 'parentAccounts', 'isSearching', 'search', 'type'));
        }

        // Normal page load hone par Tree view aayega
        $rootAccounts = Account::whereNull('parent_id')->with('children.children.children')->orderBy('code')->get();
        $isSearching = false;

        return view('accounts.index', compact('rootAccounts', 'parentAccounts', 'isSearching', 'search', 'type'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'type' => 'required|string',
            'parent_id' => 'nullable|exists:accounts,id'
        ]);

        $level = 1;
        $code = '';

        $typeCodes = [
            'asset' => '1',
            'liability' => '2',
            'income' => '3',
            'equity' => '4',
            'expense' => '5'
        ];

        if ($request->parent_id) {
            $parent = Account::find($request->parent_id);
            $level = $parent->level + 1;

            if ($level > 4) {
                return back()->withError('Aap sirf 4 levels tak accounts bana sakte hain!');
            }

            $siblingCount = Account::where('parent_id', $parent->id)->count();
            $nextSequence = $siblingCount + 1;
            $code = $parent->code . '.' . $nextSequence;

        } else {
            $code = $typeCodes[$request->type];
            $existing = Account::whereNull('parent_id')->where('type', $request->type)->count();
            if ($existing > 0) {
                $code = $typeCodes[$request->type] . '.' . ($existing + 1);
            }
        }

        Account::create([
            'name' => $request->name,
            'code' => $code,
            'type' => $request->type,
            'parent_id' => $request->parent_id,
            'level' => $level,
            'opening_balance' => $request->opening_balance ?? 0,
            'opening_balance_type' => $request->opening_balance_type,
            'is_active' => $request->has('is_active') ? 1 : 0,
            'is_bank_account' => $request->has('is_bank_account') ? 1 : 0,
        ]);

        return redirect()->route('accounts.index')->with('success', 'Account Successfully Add Ho Gaya!');
    }

    // 1. Edit Form Dikhana
    public function edit(Account $account)
    {
        $parentAccounts = Account::where('level', '<', 4)->where('id', '!=', $account->id)->orderBy('code')->get();
        return view('accounts.edit', compact('account', 'parentAccounts'));
    }

    // 2. Update Database
    public function update(Request $request, Account $account)
    {
        $request->validate([
            'name' => 'required|string',
            'type' => 'required|string',
        ]);

        $account->update([
            'name' => $request->name,
            'type' => $request->type,
            'opening_balance' => $request->opening_balance ?? 0,
            'opening_balance_type' => $request->opening_balance_type,
            'is_active' => $request->has('is_active') ? 1 : 0,
            'is_bank_account' => $request->has('is_bank_account') ? 1 : 0,
        ]);

        return redirect()->route('accounts.index')->with('success', 'Account Updated Successfully!');
    }

    // 3. Delete from Database
    public function destroy(Account $account)
    {
        $account->delete();
        return redirect()->route('accounts.index')->with('success', 'Account Deleted Successfully!');
    }
}