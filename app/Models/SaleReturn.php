<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SaleReturn extends Model
{
    protected $fillable = ['return_no', 'date', 'customer_id', 'total_amount', 'total_tax', 'description'];

    public function items()
    {
        return $this->hasMany(SaleReturnItem::class);
    }

    public function customer()
    {
        return $this->belongsTo(Account::class, 'customer_id');
    }
}