<?php

namespace App\Http\Controllers;

use App\Models\Restaurant;
use Illuminate\Http\Request;

class RestaurantController extends Controller
{
    public function index()
    {
        // نختار الأعمدة بناءً على ما ظهر في صورة الداتابيز (address, stars, imgs)
        $restaurants = Restaurant::select('id', 'name', 'location', 'stars', 'imgs')->get();

        // تحسين البيانات لتناسب الواجهة
        $restaurants->transform(function ($restaurant) {
            // 1. معالجة رابط الصورة
            if ($restaurant->imgs) {
                // نستخدم url لإنشاء رابط كامل يفتح الصورة
                $restaurant->imgs = url('storage/' . $restaurant->imgs);
            }

            // 2. تحويل التقييم لرقم (اختياري لضمان دقة العرض)
            $restaurant->stars = (float) $restaurant->stars;

            return $restaurant;
        });

        return response()->json([
            'status' => true,
            'message' => 'تم جلب المطاعم بنجاح',
            'data' => $restaurants
        ]);
    }
    // أضيفي هذه الدالة تحت دالة index السابقة
public function show($id)
{
    // هنا نحدد فقط الأعمدة التي تظهر في واجهة التفاصيل
    // الاسم (name)، التقييم (stars)، العنوان (address)، الصورة (imgs)، والوصف (description)
    $restaurant = \App\Models\Restaurant::select('id', 'name', 'stars', 'location', 'imgs', 'description')
        ->find($id);

    if (!$restaurant) {
        return response()->json([
            'status' => false,
            'message' => 'المطعم غير موجود'
        ], 404);
    }

    // معالجة رابط الصورة ليفتح مباشرة
    if ($restaurant->imgs) {
        $restaurant->imgs = url('storage/' . $restaurant->imgs);
    }

    // تحويل التقييم لرقم عشري (Float)
    $restaurant->stars = (float) $restaurant->stars;

    return response()->json([
        'status' => true,
        'message' => 'تفاصيل المطعم ',
        'data' => $restaurant
    ]);
}  

}