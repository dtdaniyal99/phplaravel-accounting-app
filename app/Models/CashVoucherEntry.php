<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CashVoucherEntry extends Model
{
    protected $fillable = ['cash_voucher_id', 'account_id', 'debit_amount', 'credit_amount', 'description'];

    // Yeh function add karein
    public function cashVoucher()
    {
        return $this->belongsTo(CashVoucher::class);
    }

    public function account()
    {
        return $this->belongsTo(Account::class);
    }
}