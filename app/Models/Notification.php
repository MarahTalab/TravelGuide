<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    // الحقول المسموح بحفظها وتعبئتها
    protected $fillable = ['user_id','hotel_booking_id',       // الحقل الجديد
    'restaurant_booking_id', 'tour_booking_id', 'title', 'body', 'business_profile_id','type', 'read_at'];

    // العلاقة: الإشعار ينتمي لمستخدم واحد
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // العلاقة: الإشعار قد يرتبط بحجز معين
    public function booking()
    {
        return $this->belongsTo(TourBooking::class, 'tour_booking_id');
    }
}