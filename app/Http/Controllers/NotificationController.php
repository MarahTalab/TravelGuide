<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Notification;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    //  1. دالتك الأصلية لجلب إشعارات اليوزر
    public function getUserNotifications(Request $request)
    {
        $userId = $request->query('user_id') ?? auth()->id() ?? 6;
        $notifications = Notification::where('user_id', $userId)->orderBy('created_at', 'desc')->get();

        $formattedNotifications = $notifications->map(function($notif) {
            return [
                'id'         => $notif->id,
                'title'      => $notif->title,
                'body'       => $notif->body,
                'type'       => $notif->type,
                'is_read'    => $notif->read_at ? true : false,
                'created_at' => Carbon::parse($notif->created_at)->diffForHumans()
            ];
        });

        return response()->json(['status' => true, 'notifications' => $formattedNotifications], 200);
    }

  
    public function markAllAsRead(Request $request)
    {
        $userId = $request->json('user_id') ?? $request->input('user_id') ?? auth()->id() ?? 6;
        Notification::where('user_id', $userId)->whereNull('read_at')->update(['read_at' => Carbon::now()]);
        return response()->json(['status' => true, 'message' => 'All notifications marked as read'], 200);
    }

 
public function getTabsNotifications(Request $request)
{
    // جلب معرف المستخدم الحالي (صاحب المنشأة التجارية أو الزبون)
    $userId = Auth::id() ?? 6;

    // جلب كل الإشعارات الخاصة به مرتبة من الأحدث للأقدم
    $all = Notification::where('user_id', $userId)
        ->orderBy('created_at', 'desc')
        ->get();

    // تنسيق المصفوفة لتطابق الحقول المطلوبة في الـ JSON تَبَعِك
    $formatted = $all->map(function($n) {
        
        $bookingDetails = null;
        
        // 💡 تعديل شرط الفحص ليشمل التذكيرات (reminder) أيضاً لجلب بيانات الفندق أو المطعم
        if ($n->type === 'booking' || $n->type === 'reminder' || !empty($n->booking_id)) {
            // محاولة جلب الحجز بناءً على العمود أو البيانات المخزنة
            $bookingId = $n->booking_id ?? ($n->data['booking_id'] ?? null);
            
            if ($bookingId) {
                $booking = \App\Models\Booking::with(['hotel', 'restaurant', 'tour'])->find($bookingId);
                if ($booking) {
                    $reservedName = 'غير محدد';
                    if ($booking->hotel) {
                        $reservedName = $booking->hotel->name;
                    } elseif ($booking->restaurant) {
                        $reservedName = $booking->restaurant->name;
                    } elseif ($booking->tour) {
                        $reservedName = $booking->tour->title ?? $booking->tour->name;
                    }

                    $bookingDetails = [
                        'booking_id'   => $booking->id,
                        'booking_date' => $booking->booking_date,
                        'status'       => $booking->status,
                        'reserved_for' => $reservedName, // اسم الفندق أو المطعم المحجوز
                        'cost'         => $booking->total_price ?? $booking->cost ?? 0
                    ];
                }
            }
        }

        // بناء بنية الإشعار الواحد تماماً مثل الـ JSON تَبَعِك
        $notificationData = [
            'id'         => $n->id,
            'title'      => $n->title,
            'body'       => $n->body,
            'type'       => $n->type,
            'is_read'    => $n->read_at ? true : false,
            'created_at' => Carbon::parse($n->created_at)->diffForHumans()
        ];

        // إذا كان هناك معلومات حجز، نرفقها كحقل إضافي لتسهيل عمل الفرونت إند
        if ($bookingDetails) {
            $notificationData['booking_info'] = $bookingDetails;
        }

        return $notificationData;
    });

    // إرجاع الرد النهائي وتوزيع التبويبات بشكل ذكي
    return response()->json([
        'status'       => true,
        'unread_count' => $all->whereNull('read_at')->count(),
        'tabs'         => [
            'all'      => $formatted->values()->all(),
            // 💡 التعديل السحري هنا: جعل تبويب الحجوزات يقبل نوع booking أو reminder لتظهر الإشعارات والتذكيرات معاً
            'booking'  => $formatted->whereIn('type', ['booking', 'reminder'])->values()->all(),
            'reviews'  => $formatted->whereIn('type', ['review', 'reviews'])->values()->all(), 
            'system'   => $formatted->where('type', 'system')->values()->all(),
        ]
    ], 200);
}

    // 📱 4. دالتك الأصلية getNotifications
    public function getNotifications(Request $request)
    {
        $notifications = \App\Models\Notification::where('user_id', Auth::id())->orderBy('created_at', 'desc')->get();
        return response()->json(['status' => true, 'notifications' => $notifications]);
    }

    // 📱 5. دالتك الأصلية getBusinessNotifications
    public function getBusinessNotifications(Request $request)
    {
        $user = Auth::user();
        $notifications = Notification::where('user_id', $user->id)->orderBy('created_at', 'desc')->get();
        return response()->json(['status' => true, 'notifications' => $notifications]);
    }

    // 📱 6. دالتك الأصلية markAsRead
    public function markAsRead($id)
    {
        $notification = Notification::where('id', $id)->where('user_id', Auth::id())->first();
        if ($notification) {
            $notification->update(['read_at' => now()]);
            return response()->json(['status' => true, 'message' => 'Notification marked as read']);
        }
        return response()->json(['status' => false, 'message' => 'Not found'], 404);
    }
}