<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseItem extends Model
{
    protected $fillable = ['purchase_id', 'item_id', 'description', 'unit', 'qty', 'price', 'discount_percent', 'tax_percent', 'total'];

    public function item()
    {
        return $this->belongsTo(Item::class);
    }
}
