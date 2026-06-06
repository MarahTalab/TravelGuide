<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'user_id', 'booking_id', 'booking_type', 'amount', 
        'currency', 'payment_method', 'transaction_id', 'status'
    ];

    // علاقة لجلب بيانات الحجز (ديناميكياً)
    public function booking()
    {
        return $this->morphTo();
    }
}