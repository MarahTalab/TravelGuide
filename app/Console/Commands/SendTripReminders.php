<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\TourBooking;
use App\Models\Booking; // موديل الحجوزات الشامل (فنادق ومطاعم)
use App\Models\Notification;
use Carbon\Carbon;

class SendTripReminders extends Command
{
    protected $signature = 'trips:send-reminders';
    protected $description = 'فحص كافة حجوزات الغد (جولات، فنادق، مطاعم) وإرسال إشعارات تذكيرية للمستخدمين';

    public function handle()
    {
        // 1. تحديد تاريخ الغد بدقة
        $tomorrow = Carbon::tomorrow()->toDateString();
        $count = 0;

        // ==========================================
        // 🏛️ القسم الأول: تذكيرات الجولات السياحية (Tours)
        // ==========================================
        $tourBookings = TourBooking::where('booking_date', $tomorrow)->where('status', 'active')->get();
        foreach ($tourBookings as $booking) {
            $tour = $booking->tour;
            $user = $booking->user;

            if (!$tour || !$user) continue;

            $alreadyNotified = Notification::where('user_id', $user->id)
                                           ->where('tour_booking_id', $booking->id)
                                           ->where('type', 'reminder')
                                           ->exists();
            if (!$alreadyNotified) {
                Notification::create([
                    'user_id'         => $user->id,
                    'tour_booking_id' => $booking->id,
                    'title'           => '⏰ تذكير بموعد جولتك غداً!',
                    'body'            => "مرحباً يا {$user->name}، نود تذكيرك بأن موعد جولتك السياحية ({$tour->name}) هو غداً. يرجى التواجد في الوقت المحدد.",
                    'type'            => 'reminder'
                ]);
                $count++;
            }
        }

        // ==========================================
        // 🏨 + 🍽️ القسم الثاني والثالث: الفنادق والمطاعم (من جدول bookings الموحد)
        // ==========================================
        // جلب كل الحجوزات المجدولة لتاريخ الغد بناءً على عمود check_in في جدولكِ
        $genericBookings = Booking::where('check_in', $tomorrow)->get();

        foreach ($genericBookings as $gBooking) {
            $user = $gBooking->user; // علاقة الحجز بالمستخدم
            if (!$user) continue;

            // 🏨 حالة أ: السطر يمثل حجز فندق (hotel_id ليس Null)
            if (!is_null($gBooking->hotel_id)) {
                $hotel = $gBooking->hotel; // استدعاء علاقة الفندق المعرفة في موديل Booking
                
                if ($hotel) {
                    $alreadyNotified = Notification::where('user_id', $user->id)
                                                   ->where('hotel_booking_id', $gBooking->id)
                                                   ->where('type', 'reminder')
                                                   ->exists();
                    if (!$alreadyNotified) {
                        Notification::create([
                            'user_id'          => $user->id,
                            'hotel_booking_id' => $gBooking->id,
                            'title'            => '🏨 تذكير بموعد تسجيل الدخول للفندق غداً!',
                            'body'             => "مرحباً يا {$user->name}، نذكرك بأن موعد إقامتك في فندق ({$hotel->name}) يبدأ غداً. نتمنى لك وقتاً ممتعاً!",
                            'type'             => 'reminder'
                        ]);
                        $count++;
                    }
                }
            }

            // 🍽️ حالة ب: السطر يمثل حجز مطعم (restaurant_id ليس Null)
            if (!is_null($gBooking->restaurant_id)) {
                $restaurant = $gBooking->restaurant; // استدعاء علاقة المطعم المعرفة في موديل Booking
                
                if ($restaurant) {
                    $alreadyNotified = Notification::where('user_id', $user->id)
                                                   ->where('restaurant_booking_id', $gBooking->id)
                                                   ->where('type', 'reminder')
                                                   ->exists();
                    if (!$alreadyNotified) {
                        Notification::create([
                            'user_id'               => $user->id,
                            'restaurant_booking_id' => $gBooking->id,
                            'title'                 => '🍽️ تذكير بموعد حجز المطعم غداً!',
                            'body'                  => "مرحباً يا {$user->name}، نود تذكيرك بأن لديك حجز طاولة غداً في مطعم ({$restaurant->name}) عند الساعة {$gBooking->booking_time}. شهية طيبة!",
                            'type'                  => 'reminder'
                        ]);
                        $count++;
                    }
                }
            }
        }

        $this->info("تم فحص كافة الحجوزات بنجاح وإرسال ({$count}) تذكير شامل لليوم التالي!");
        return 0;
    }
}