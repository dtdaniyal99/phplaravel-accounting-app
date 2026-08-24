<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BankTransaction extends Model
{
    protected $fillable = ['voucher_no', 'date', 'bank_account_id', 'account_id', 'debit_amount', 'credit_amount', 'cheque_no', 'description'];

    public function bankAccount()
    {
        return $this->belongsTo(Account::class, 'bank_account_id');
    }

    public function account()
    {
        return $this->belongsTo(Account::class, 'account_id');
    }
}
