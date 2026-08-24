<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    protected $fillable = ['invoice_no', 'date', 'due_date', 'customer_id', 'billing_address', 'shipping_address', 'subtotal', 'total_discount', 'total_tax', 'shipping_cost', 'grand_total', 'paid_amount', 'balance_due', 'notes', 'staff_notes'];

    public function items()
    {
        return $this->hasMany(SaleItem::class);
    }

    public function customer()
    {
        return $this->belongsTo(Account::class, 'customer_id');
    }
}
