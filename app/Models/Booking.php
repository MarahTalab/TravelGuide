<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Booking extends Model
{
    use HasFactory;
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * العلاقة مع الفندق (إذا كان الحجز لفندق)
     */
    public function hotel()
    {
        return $this->belongsTo(Hotel::class);
    }

    /**
     * العلاقة مع نوع الغرفة (Standard, Deluxe, Suite)
     */
    public function roomType()
    {
        return $this->belongsTo(RoomType::class);
    }

    /**
     * العلاقة مع السيارة (إذا كان الحجز لسيارة)
     */
    public function car()
    {
        return $this->belongsTo(Car::class);
    }

    /**
     * العلاقة مع المطعم (إذا كان الحجز لمطعم)
     */
    public function restaurant()
    {
        return $this->belongsTo(Restaurant::class);
    }
    // use Translatable; // تفعيل الميزة

    // // الحقول التي ستظهر لها أيقونات اللغات الخمس في Voyager
    // protected $translatable = ['name', 'description', 'address']; 
    
    // protected $guarded = [];

protected $fillable = [
    'user_id', 'restaurant_id', 'check_in', 'check_out', 'booking_time', 'seating_area', 'currency_id',// تأكدي من وجودهم هنا
    'adults_count','occasion', 'children_count', 'full_name', 'email','total_price', 'phone', 'status','booking_ref','hotel_id','tickets_count','cost_per_night','restaurant_table_id',
];
public function currency()
    {
        return $this->belongsTo(\App\Models\Currency::class, 'currency_id');
    }


    public function restaurantTable()
{
    return $this->belongsTo(RestaurantTable::class, 'restaurant_table_id');
}

}
