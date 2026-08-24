<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CashVoucher extends Model
{
    protected $fillable = ['voucher_no', 'date', 'type', 'description', 'total_amount'];

    // Ye function lazmi hona chahiye
    public function entries()
    {
        return $this->hasMany(CashVoucherEntry::class);
    }
}