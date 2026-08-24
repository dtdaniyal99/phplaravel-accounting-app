<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = ['voucher_no', 'date', 'account_id', 'type', 'amount', 'description'];

    public function account()
    {
        return $this->belongsTo(Account::class);
    }
}
