<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RestaurantTable extends Model
{
    use HasFactory;

    // 💡 تحديد اسم الجدول في قاعدة البيانات
    protected $table = 'restaurant_tables';

    // 💡 السماح بإدخال البيانات في هذه الأعمدة
    protected $fillable = [
        'business_profile_id',
        'table_number',
        'capacity',
        'zone'
    ];

    // علاقة الطاولة بالمطعم (الملف التجاري)
    public function businessProfile()
    {
        return $this->belongsTo(BusinessProfile::class, 'business_profile_id');
    }
    public function bookings()
{
    return $this->hasMany(Booking::class, 'restaurant_table_id');
}
}
