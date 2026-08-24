<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Purchase extends Model
{
    protected $fillable = ['bill_no', 'date', 'due_date', 'supplier_id', 'billing_address', 'subtotal', 'total_discount', 'total_tax', 'shipping_cost', 'grand_total', 'paid_amount', 'balance_due', 'notes', 'staff_notes'];

    public function items()
    {
        return $this->hasMany(PurchaseItem::class);
    }

    public function supplier()
    {
        return $this->belongsTo(Account::class, 'supplier_id');
    }
}
