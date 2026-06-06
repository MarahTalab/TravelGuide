<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AttractionBooking;
use App\Models\Review;

class UserController extends Controller
{
    public function getProfile(Request $request)
    {
        // نجلب المستخدم المسجل حالياً عن طريق الـ Token
        $user = $request->user(); 

        return response()->json([
            'status' => 'success',
            'data' => [
                'name'         => $user->name,
                'email'        => $user->email,
              
                // معالجة رابط الصورة: إذا لم توجد صورة نضع صورة افتراضية
                'avatar'       => $user->avatar ? url('storage/' . $user->avatar) : url('images/default-avatar.png'),
                'member_since' => $user->created_at->format('Y'),
                
                // الإحصائيات (Stats) المطلوبة في الواجهة
             'stats' => [
    'trips'    => 0, // يمكنكِ ربطها لاحقاً بجدول الرحلات إذا وُجد
    
    // هنا قمنا بجمع كل أنواع الحجوزات لتظهر كعدد إجمالي في الـ Profile
    'bookings' => \App\Models\AttractionBooking::where('user_id', $user->id)->count() +
                  \App\Models\Booking::where('user_id', $user->id)->count() ,
           
                  
    'reviews'  => \App\Models\Review::where('user_id', $user->id)->count(),
]
            ]
        ]);
    }
    public function updateAvatar(Request $request)
{
    // 1. التحقق من أن الملف صورة وبحجم معقول
    $request->validate([
        'avatar' => 'required|image|mimes:jpeg,png,jpg|max:5120', // حد أقصى 5 ميجا
    ]);

    $user = $request->user();

    if ($request->hasFile('avatar')) {
        // 2. حذف الصورة القديمة (اختياري لتوفير مساحة السيرفر)
        if ($user->avatar && \Storage::disk('public')->exists($user->avatar)) {
            \Storage::disk('public')->delete($user->avatar);
        }

        // 3. تخزين الصورة الجديدة في مجلد avatars
        // الدالة store ترجع مسار الملف الجديد
        $path = $request->file('avatar')->store('users/avatars', 'public');

        // 4. تحديث قاعدة البيانات بالمسار الجديد
        $user->update(['avatar' => $path]);

        return response()->json([
            'status' => 'success',
            'message' => 'تم تحديث الصورة بنجاح!',
            'avatar_url' => url('storage/' . $path) // نرجع الرابط الجديد للموبايل عشان يعرضه فوراً
        ]);
    }

    return response()->json(['message' => 'لم يتم رفع أي صورة'], 400);
}
public function updateProfile(Request $request)
{
    $user = $request->user(); // المستخدم اللي عامل Token

    $validatedData = $request->validate([
        'name'    => 'required|string|max:255',
        'email'   => 'required|email|unique:users,email,' . $user->id,
        'phone'   => 'nullable|string',
        'address' => 'nullable|string',
        'bio'     => 'nullable|string',
    ]);

    // السطر هاد هو اللي بيحفظ البيانات فعلياً بالداتابيز
    $user->update($validatedData);

    // نرجع المستخدم بعد التحديث عشان نشوف البيانات الجديدة
    return response()->json([
        'status'  => 'success',
        'message' => 'Profile updated successfully!'
        // 'data'    => $user->fresh() // كلمة fresh بتجيب البيانات "الطازة" من الداتابيز
    ]);
}

}