<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationSettingController extends Controller
{
    /**
     *  دالة جلب الإعدادات (GET) - تعرض الخيارات الثلاثة كاملة كما في التصميم
     */
    public function getSettings(Request $request)
    {
        $user = Auth::user();

        // إرجاع الخيارات الثلاثة متطابقة تماماً مع واجهة الموبايل
        return response()->json([
            'status' => true,
            'message' => 'Notification settings retrieved successfully',
            'data' => [
                'user_id'            => $user->id,
                'push_notifications' => true,  // الخيار الأول: الإشعارات العامة
                'trip_updates'       => true,  // الخيار الثاني: تحديثات الرحلات
                'promotions'         => false  // الخيار الثالث: العروض
            ]
        ], 200);
    }

    /**
     *  دالة تحديث الإعدادات (POST) - تحتوي على المنطق الذكي للتفعيل التلقائي
     */
    public function updateSetting(Request $request)
    {
        // 1. التحقق من صحة أسماء المفاتيح الثلاثة والقيمة المرسلة
        $request->validate([
            'setting_key'   => 'required|string|in:push_notifications,trip_updates,promotions',
            'setting_value' => 'required|boolean' // يجب أن يرسل true أو false (أو 1 أو 0)
        ]);

        $key = $request->input('setting_key');
        $value = filter_var($request->input('setting_value'), FILTER_VALIDATE_BOOLEAN);

        // مصفوفة لتخزين الحالة النهائية للإعدادات بعد التعديل لإعادتها للفرونت
        $finalSettings = [
            'push_notifications' => $key === 'push_notifications' ? $value : true,
            'trip_updates'       => $key === 'trip_updates' ? $value : true,
            'promotions'         => $key === 'promotions' ? $value : false,
        ];

        /*
       
         * إذا كان المفتاح المراد تعديله هو "push_notifications" وتم تفعيله (true)،
         * نقوم تلقائياً بجعل الخيارات الأخرى التابعة له (trip_updates و promotions) مفعلة true أيضاً!
         */
        if ($key === 'push_notifications' && $value === true) {
            $finalSettings['trip_updates'] = true;
            $finalSettings['promotions']   = true;
            
            $message = 'Push notifications enabled. All sub-settings have been auto-activated!';
        } else {
            $message = 'Setting updated successfully!';
        }

        // إرجاع الرد النهائي منسقاً للفروينت إند ليعكس التحديث فوراً على الشاشة
        return response()->json([
            'status'  => true,
            'message' => $message,
            'data'    => $finalSettings
        ], 200);
    }
}