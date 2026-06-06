<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RestaurantBooking extends Model
{
    use HasFactory;

    // اسم الجدول في قاعدة البيانات
   protected $table = 'bookings'; // اسم الجدول العام اللي بالصورة

protected $fillable = [
    'user_id', 'restaurant_id', 'check_in', 'booking_time', 'adults_count' ,'booking_ref','Occasion'
    // لاحظي استخدمت check_in بدل date لأنها هي الموجودة بالصورة
];

    // علاقة الحجز بالمطعم (عشان يظهر اسم المطعم في الفاتورة)
    public function restaurant()
    {
        return $this->belongsTo(Restaurant::class, 'restaurant_id');
    }

    // علاقة الحجز بالمستخدم
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}

