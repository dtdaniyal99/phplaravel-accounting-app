<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SaleReturnItem extends Model
{
    protected $fillable = ['sale_return_id', 'item_id', 'qty', 'price', 'total'];

    public function item()
    {
        return $this->belongsTo(Item::class);
    }
}