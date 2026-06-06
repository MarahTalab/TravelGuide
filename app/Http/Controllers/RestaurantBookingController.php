<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class RestaurantBookingController extends Controller
{
    // دالة إنشاء الحجز (للمراحل الأربعة)
public function store(Request $request)
{
    // 1. التحقق من البيانات لضمان عدم وجود قيم null
    $request->validate([
        'restaurant_id' => 'required|exists:restaurants,id',
        'check_in'      => 'required|date',
        'booking_time'  => 'required',
        'adults_count'  => 'required|integer',
        'seating_area'  => 'required',
        'full_name'     => 'required|string',
        'email'         => 'required|email',
        'phone'         => 'required',
        'occasion'      => 'required',
    ]);

    // 2. حل مشكلة الوقت: تحويل (08:30 PM) إلى صيغة (20:30:00) لتقبله الداتابيز
    $formattedTime = date("H:i:s", strtotime($request->booking_time));

    // 3. توليد رقم مرجع الحجز (Booking Ref) ليتوافق مع نظام الفنادق والمعالم
    // سيظهر مثل: RES-A1B2C3
    $bookingRef = 'RES-' . strtoupper(\Illuminate\Support\Str::random(6));

    // 4. تخزين البيانات في جدول الحجوزات الموحد
    $booking = \App\Models\Booking::create([
        'booking_ref'       => $bookingRef,             // تم تغيير المسمى ليتناسب مع الجداول الأخرى
        'user_id'           => auth()->id() ?? 3,       // القيمة 3 للتجربة في بوست مان
        'restaurant_id'     => $request->restaurant_id,
        'check_in'          => $request->check_in,
        'check_out'         => $request->check_in,      // للمطاعم نضع نفس تاريخ الحجز
        'booking_time'      => $formattedTime,          // الوقت المنسق
        'adults_count'      => $request->adults_count,
        'children_count'    => $request->children_count ?? 0,
        'seating_area'      => $request->seating_area,
        'occasion'          => $request->occasion,
        'full_name'         => $request->full_name,
        'email'             => $request->email,
        'phone'             => $request->phone,
        'special_requests'  => $request->special_requests,
        // 'total_price'       => 0,                       // عادة حجز المطاعم لا يحسب سعراً فورياً
        'status'            => 'upcoming',              // تم التغيير لـ upcoming ليظهر في التاب الأول بالواجهة
    ]);

    // 5. الرد النهائي لبوست مان مع الـ Ref المطلوب للواجهة
    return response()->json([
        'status' => true,
        'message' => 'Reservation Confirmed Successfully!',
        'booking_ref' => $bookingRef, // نرجعه للموبايل لعرضه في شاشة النجاح وفي My Bookings
        'data' => $booking
    ], 201);
}

public function showReservation($id)
{
    // جلب الحجز مع بيانات المطعم المرتبط به
    $reservation = \App\Models\RestaurantBooking::with('restaurant')->find($id);

    if (!$reservation) {
        return response()->json(['status' => false, 'message' => 'الحجز غير موجود'], 404);
    }

    return response()->json([
        'status' => true,
        'data' => [
            // نستخدم الـ Ref الحقيقي اللي أنشأناه في دالة الـ Store
            'reservation_code' => $reservation->booking_ref ?? ('RES-' . $reservation->id), 
            'restaurant_name'  => $reservation->restaurant->name ?? 'Sea Restaurant',
            'location'         => $reservation->restaurant->location ?? 'City Center',
            'date'             => $reservation->check_in,
            'time'             => date("h:i A", strtotime($reservation->booking_time)), // تنسيق الوقت ليظهر (08:30 PM)
            'guests'           => ($reservation->adults_count + $reservation->children_count) . ' guests',
            'seating'          => $reservation->seating_area ?? 'Standard Seating', // جلب القيمة من الداتابيز
            'occasion'         => $reservation->occasion ?? 'No Special Occasion', // جلب القيمة من الداتابيز
            'status'           => $reservation->status // مهم عشان الواجهة تعرف اللون (أخضر أو أحمر)
        ]
    ]);
}
public function myReservations(Request $request)
{
    $userId = auth()->id() ?? 3; 

    // 1. جلب النوع والتأكد من طباعته (للتأكد من وصوله)
    $type = $request->query('type'); 

    // 2. بناء الاستعلام الأساسي
    $query = \App\Models\Booking::where('user_id', $userId);

    // 3. تطبيق الفلترة "بشرط" وجود القيمة
    if ($request->has('type') && !empty($request->type)) {
        $query->where('type', $request->type);
    }

    // 4. جلب البيانات النهائية
    $bookings = $query->orderBy('created_at', 'desc')->get();

    // 5. الرد
    return response()->json([
        "status" => "success",
        "requested_type" => $type, // أضفت هذا الحقل لتتأكدي في البوست مان أن النوع وصل للباك إند
        "count" => $bookings->count(),
        "data" => $bookings
    ]);
}
}