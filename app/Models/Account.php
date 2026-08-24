<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Account extends Model
{
    protected $fillable = ['name', 'code', 'type', 'parent_id', 'level', 'opening_balance', 'opening_balance_type', 'is_active', 'is_bank_account'];

    protected $casts = [
        'is_active' => 'boolean',
        'is_bank_account' => 'boolean',
    ];

    public function parent()
    {
        return $this->belongsTo(Account::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(Account::class, 'parent_id');
    }
}
