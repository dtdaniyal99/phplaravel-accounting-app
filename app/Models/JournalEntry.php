<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JournalEntry extends Model
{
    protected $fillable = ['date', 'reference', 'account_id', 'debit_amount', 'credit_amount', 'description'];

    public function account()
    {
        return $this->belongsTo(Account::class);
    }
}
