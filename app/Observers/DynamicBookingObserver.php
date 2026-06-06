<?php
namespace App\Observers;

use App\Models\Booking;
use App\Models\Notification;

class DynamicBookingObserver
{
    /**
     * يشتغل هذا الكود تلقائياً فوراً بعد حفظ أي حجز جديد في النظام
     */
    public function created(Booking $booking)
{
    $businessProfileId = null;
    $placeName = '';

    // 1. التقاط معرف الملف التجاري من الفندق أو المطعم المحجوز
    if (!empty($booking->hotel_id)) {
        $hotel = \App\Models\Hotel::find($booking->hotel_id);
        if ($hotel) {
            $businessProfileId = $hotel->business_profile_id;
            $placeName = $hotel->name;
        }
    } elseif (!empty($booking->restaurant_id)) {
        $restaurant = \App\Models\Restaurant::find($booking->restaurant_id);
        if ($restaurant) {
            $businessProfileId = $restaurant->business_profile_id;
            $placeName = $restaurant->name;
        }
    }

    // 2. إذا عثرنا على الملف التجاري، نصل إلى التاجر (صاحب الحساب) لنرسل له الإشعار
    if ($businessProfileId) {
        $profile = \App\Models\BusinessProfile::find($businessProfileId);
        
        if ($profile && $profile->user_id) {
            \App\Models\Notification::create([
                'user_id'    => $profile->user_id, // يذهب للتاجر صاحب المنشأة
                'title'      => '🔔 طلب حجز جديد!',
                'body'       => "مرحباً، تم تسجيل حجز جديد في منشأتك ($placeName) للعميل " . ($booking->full_name ?? 'نزيل'),
                'type'       => 'booking',
                'booking_id' => $booking->id,
                'read_at'    => null
            ]);
        }
    }
}
}