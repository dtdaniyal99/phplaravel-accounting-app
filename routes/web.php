<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AccountController;
use Illuminate\Support\Facades\Route;
use App\Models\Account;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\BankTransactionController;
use App\Http\Controllers\CashVoucherController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SaleInvoiceController;

// Agar user login hai to dashboard par bhejo, warna login page par
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
});

Route::get('/dashboard', function () {
    $cashAccount = \App\Models\Account::where('name', 'LIKE', '%cash%')->first();
    $bankAccount = \App\Models\Account::where('is_bank_account', true)->first();

    // Cash Balance
    $currentCashBalance = 0;
    if ($cashAccount) {
        $currentCashBalance = $cashAccount->opening_balance 
            + \App\Models\CashVoucherEntry::where('account_id', $cashAccount->id)->sum('debit_amount')
            - \App\Models\CashVoucherEntry::where('account_id', $cashAccount->id)->sum('credit_amount')
            + \App\Models\JournalEntry::where('account_id', $cashAccount->id)->sum('debit_amount')
            - \App\Models\JournalEntry::where('account_id', $cashAccount->id)->sum('credit_amount');
    }

           // Bank Balance
    $currentBankBalance = 0;
    if ($bankAccount) {
        $currentBankBalance = $bankAccount->opening_balance 
            + \App\Models\BankTransaction::where('bank_account_id', $bankAccount->id)->sum('debit_amount') 
            - \App\Models\BankTransaction::where('bank_account_id', $bankAccount->id)->sum('credit_amount')
            + \App\Models\JournalEntry::where('account_id', $bankAccount->id)->sum('debit_amount')
            - \App\Models\JournalEntry::where('account_id', $bankAccount->id)->sum('credit_amount');
    }

    // Receivables (Customers jo Debit mein hain)
    $totalReceivables = 0;
    $customers = \App\Models\Account::where('type', 'asset')->doesntHave('children')->get();
    foreach($customers as $cust) {
        $bal = $cust->opening_balance 
            + \App\Models\JournalEntry::where('account_id', $cust->id)->sum('debit_amount')
            - \App\Models\JournalEntry::where('account_id', $cust->id)->sum('credit_amount');
        if($bal > 0) $totalReceivables += $bal;
    }

    // Payables (Suppliers jo Credit mein hain)
    $totalPayables = 0;
    $suppliers = \App\Models\Account::where('type', 'liability')->doesntHave('children')->get();
    foreach($suppliers as $supp) {
        $bal = $supp->opening_balance 
            + \App\Models\JournalEntry::where('account_id', $supp->id)->sum('credit_amount')
            - \App\Models\JournalEntry::where('account_id', $supp->id)->sum('debit_amount');
        if($bal > 0) $totalPayables += $bal;
    }

    return view('dashboard', compact('currentCashBalance', 'currentBankBalance', 'totalReceivables', 'totalPayables'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});



Route::get('/accounts', [AccountController::class, 'index'])->name('accounts.index')->middleware('auth');
Route::post('/accounts', [AccountController::class, 'store'])->name('accounts.store')->middleware('auth');
// Edit form dikhane ke liye
Route::get('/accounts/{account}/edit', [AccountController::class, 'edit'])->name('accounts.edit')->middleware('auth');;
// Update karne ke liye
Route::put('/accounts/{account}', [AccountController::class, 'update'])->name('accounts.update')->middleware('auth');
// Delete karne ke liye
Route::delete('/accounts/{account}', [AccountController::class, 'destroy'])->name('accounts.destroy')->middleware('auth');

// Cash Book Routes


// Double Entry Cash Book Routes
Route::get('/cash-book', [CashVoucherController::class, 'index'])->name('cash-book.index');
Route::post('/cash-book', [CashVoucherController::class, 'store'])->name('cash-book.store');
Route::get('/cash-book/{cashVoucher}/edit', [CashVoucherController::class, 'edit'])->name('cash-book.edit');
Route::put('/cash-book/{cashVoucher}', [CashVoucherController::class, 'update'])->name('cash-book.update');
Route::delete('/cash-book/{cashVoucher}', [CashVoucherController::class, 'destroy'])->name('cash-book.destroy');
Route::get('/cash-book/{cashVoucher}/print', [CashVoucherController::class, 'print'])->name('cash-book.print');


Route::get('/bank-book', [BankTransactionController::class, 'index'])->name('bank-book.index')->middleware('auth');
Route::post('/bank-book', [BankTransactionController::class, 'store'])->name('bank-book.store')->middleware('auth');
Route::get('/bank-book/{voucherNo}/edit', [BankTransactionController::class, 'edit'])->name('bank-book.edit')->middleware('auth');
Route::put('/bank-book/{voucherNo}', [BankTransactionController::class, 'update'])->name('bank-book.update')->middleware('auth');
Route::delete('/bank-book/{voucherNo}', [BankTransactionController::class, 'destroy'])->name('bank-book.destroy')->middleware('auth');

// Items Routes
Route::get('/items', [ItemController::class, 'index'])->name('items.index')->middleware('auth');
Route::post('/items', [ItemController::class, 'store'])->name('items.store')->middleware('auth');
Route::get('/items/{item}/edit', [ItemController::class, 'edit'])->name('items.edit');
Route::put('/items/{item}', [ItemController::class, 'update'])->name('items.update');
Route::delete('/items/{item}', [ItemController::class, 'destroy'])->name('items.destroy');
// Quick Add Routes for Category and Unit
Route::post('/item-categories', [ItemController::class, 'storeCategory'])->name('item-categories.store');
Route::post('/units', [ItemController::class, 'storeUnit'])->name('units.store');

Route::get('/reports/trial-balance', [ReportController::class, 'trialBalance'])->name('reports.trial-balance');




Route::get('/sales', [SaleInvoiceController::class, 'index'])->name('sales.index')->middleware('auth');
Route::get('/sales/create', [SaleInvoiceController::class, 'create'])->name('sales.create')->middleware('auth');
Route::post('/sales', [SaleInvoiceController::class, 'store'])->name('sales.store')->middleware('auth');
Route::delete('/sales/{sale}', [SaleInvoiceController::class, 'destroy'])->name('sales.destroy')->middleware('auth');
Route::get('/sales/{sale}/edit', [SaleInvoiceController::class, 'edit'])->name('sales.edit')->middleware('auth');
Route::put('/sales/{sale}', [SaleInvoiceController::class, 'update'])->name('sales.update')->middleware('auth');

use App\Http\Controllers\JournalVoucherController;

Route::get('/jv', [JournalVoucherController::class, 'index'])->name('jv.index')->middleware('auth');
Route::post('/jv', [JournalVoucherController::class, 'store'])->name('jv.store')->middleware('auth');
Route::delete('/jv/{reference}', [JournalVoucherController::class, 'destroy'])->name('jv.destroy')->middleware('auth');

use App\Http\Controllers\PurchaseInvoiceController;

Route::get('/purchases', [PurchaseInvoiceController::class, 'index'])->name('purchases.index')->middleware('auth');
Route::get('/purchases/create', [PurchaseInvoiceController::class, 'create'])->name('purchases.create')->middleware('auth');
Route::post('/purchases', [PurchaseInvoiceController::class, 'store'])->name('purchases.store')->middleware('auth');
Route::delete('/purchases/{purchase}', [PurchaseInvoiceController::class, 'destroy'])->name('purchases.destroy')->middleware('auth');
Route::get('/purchases/{purchase}/edit', [PurchaseInvoiceController::class, 'edit'])->name('purchases.edit')->middleware('auth');
Route::put('/purchases/{purchase}', [PurchaseInvoiceController::class, 'update'])->name('purchases.update')->middleware('auth');

Route::get('/sales/{sale}/print', [SaleInvoiceController::class, 'print'])->name('sales.print')->middleware('auth');
Route::get('/reports/ledger/{account}/print', [ReportController::class, 'printLedger'])->name('reports.ledger.print')->middleware('auth');
Route::get('/reports/stock', [ReportController::class, 'stockReport'])->name('reports.stock')->middleware('auth');
Route::get('/reports/ledger', [ReportController::class, 'ledger'])->name('reports.ledger')->middleware('auth');
Route::get('/reports/income-statement', [ReportController::class, 'incomeStatement'])->name('reports.income-statement')->middleware('auth');

use App\Http\Controllers\SaleReturnController;

Route::get('/sale-returns', [SaleReturnController::class, 'index'])->name('sale-returns.index')->middleware('auth');
Route::get('/sale-returns/create', [SaleReturnController::class, 'create'])->name('sale-returns.create')->middleware('auth');
Route::post('/sale-returns', [SaleReturnController::class, 'store'])->name('sale-returns.store')->middleware('auth');
Route::get('/sale-returns/{saleReturn}/edit', [SaleReturnController::class, 'edit'])->name('sale-returns.edit')->middleware('auth');
Route::put('/sale-returns/{saleReturn}', [SaleReturnController::class, 'update'])->name('sale-returns.update')->middleware('auth');
Route::delete('/sale-returns/{saleReturn}', [SaleReturnController::class, 'destroy'])->name('sale-returns.destroy')->middleware('auth');
require __DIR__.'/auth.php';
