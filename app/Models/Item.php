<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    protected $fillable = ['code', 'name', 'category_id', 'unit_id', 'purchase_price', 'sale_price', 'opening_stock', 'reorder_level', 'is_active'];

    public function category()
    {
        return $this->belongsTo(ItemCategory::class);
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }
}
