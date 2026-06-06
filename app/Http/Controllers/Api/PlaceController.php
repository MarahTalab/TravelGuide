<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Place;
use Illuminate\Http\Request;

class PlaceController extends Controller
{
public function discover()
{
    // 1. جلب كل التصنيفات
    $categories = Category::all();
    
    // تعديل روابط صور التصنيفات (إذا كان للتصنيف صورة/أيقونة)
    foreach ($categories as $category) {
        if ($category->image) {
            $category->image = asset('storage/' . $category->image);
        }
    }

    // 2. جلب الأماكن المشهورة
    $popularPlaces = Place::where('is_popular', true)->get();

    // تعديل روابط صور الأماكن المشهورة
    foreach ($popularPlaces as $place) {
        if ($place->image) {
            $place->image = asset('storage/' . $place->image);
        }
    }

    // 3. إرسال البيانات النهائية
    return response()->json([
        'status' => true,
        'data' => [
            'categories' => $categories,
            'popular_places' => $popularPlaces
        ]
    ]);
}


public function search(Request $request)
{
    // 1. الكلمة اللي كتبها المستخدم بالمربع (مثلاً: مطعم)
    $word = $request->input('query'); 

    // 2. البحث في جدول الـ Places
    $results = Place::with('category') // بنجيب معه اسم الفئة
        ->where('name', 'LIKE', '%' . $word . '%')     // ابحث بالاسم
        ->orWhere('city', 'LIKE', '%' . $word . '%')   // أو ابحث بالمدينة
        ->get();

    // تعديل مسار الصورة ليصبح رابطاً كاملاً يبدأ بـ http://
    $formattedResults = $results->map(function ($place) {
        // إذا كانت الصورة مخزنة بمسار مجلد مثل public/uploads/image.jpg أو مجرد اسم
        // دالة asset ستقوم بتحويلها إلى رابط كامل بناءً على رابط السيرفر الحالي الخاص بكِ
        if ($place->image) {
            $place->image = asset('storage/' . $place->image); 
            // ملاحظة: إذا كنتِ تخزنين الصور مباشرة في مجلد public بدون الـ storage، اجعليها هكذا:
            // $place->image = asset($place->image);
        }
        return $place;
    });

    // 3. نرجع النتيجة
    return response()->json([
        'status' => true,
        'data' => $formattedResults
    ]);
}

public function searchOnMap(Request $request)
{
    // 1. استلام كلمة البحث (مثلاً: قلعة)
    $query = $request->query('query');

    // 2. إذا كانت الكلمة موجودة، ابحث في الاسم أو المدينة
    if ($query) {
        $results = Place::where('name', 'LIKE', '%' . $query . '%')
                        ->orWhere('city', 'LIKE', '%' . $query . '%')
                        ->select('id', 'name', 'city', 'lat', 'long', 'image', 'category_id') // ركزنا على الإحداثيات
                        ->get();

        // تعديل مسار الصورة هنا أيضاً ليظهر الرابط بالـ http://
        $results = $results->map(function ($place) {
            if ($place->image) {
                $place->image = asset('storage/' . $place->image);
                // أو asset($place->image) حسب مكان تخزين الملفات عندكِ
            }
            return $place;
        });
    } else {
        $results = [];
    }

    // 3. نرسل النتيجة
    return response()->json([
        'status' => true,
        'message' => 'نتائج البحث على الخريطة',
        'data' => $results
    ]);
}
public function allPlacesForMap()
{
    // 1. جلب كل الأماكن من القاعدة
    $allPlaces = Place::all();

    // 2. تعديل رابط الصورة لكل مكان في القائمة
    foreach ($allPlaces as $place) {
        if ($place->image) {
            // هذا السطر هو اللي بيعمل السحر وبيحول المسار لرابط كامل
            $place->image = asset('storage/' . $place->image);
        }
    }

    // 3. إرسال البيانات بعد التعديل
    return response()->json([
        'status' => true,
        'message' => 'جميع الأماكن المتاحة على الخريطة مع روابط الصور الكاملة',
        'data' => $allPlaces
    ]);
}
public function getPlacesByCategory($categoryId)
{
    // هون حددنا بس الأعمدة اللي ظاهرة بالصورة:
    // id: عشان لما يضغط يروح للتفاصيل
    // name: اسم الفندق
    // city: المدينة
    // rating: التقييم (النجوم)
    // image: الصورة الرئيسية
    $places = Place::where('category_id', $categoryId)
        ->select('id', 'name', 'city', 'rating', 'image') 
        ->get();

    foreach ($places as $place) {
        // تحويل مسار الصورة لرابط كامل
        $place->image = $place->image ? asset('storage/' . $place->image) : null;
        
        // ملاحظة: إذا لسه ما عملتوا نظام المفضلات، اتركي هاد السطر
        // حالياً رح نبعته false كقيمة افتراضية للواجهة
        $place->is_favorite = false; 
    }

    return response()->json([
        'status' => true,
        'count' => $places->count(),
        'data' => $places
    ]);
}
public function searchInCategory(Request $request)
{
    // 1. استلام البيانات من الطلب (رقم التصنيف وكلمة البحث)
    $categoryId = $request->query('category_id');
    $searchTerm = $request->query('name');

    // 2. البحث داخل القاعدة مع تحديد الأعمدة المطلوبة فقط للواجهة
    $results = Place::where('category_id', $categoryId)
        ->where('name', 'LIKE', '%' . $searchTerm . '%')
        ->select('id', 'name', 'city', 'rating', 'image') // التزاماً بالواجهة
        ->get();

    // 3. معالجة الصور وحالة المفضلة
    foreach ($results as $place) {
        $place->image = $place->image ? asset('storage/' . $place->image) : null;
        $place->is_favorite = false; // قيمة افتراضية حتى نربط الـ Auth
    }

    return response()->json([
        'status' => true,
        'count' => $results->count(),
        'data' => $results
    ]);
}
public function show($id)
{
    // 1. جلب المكان مع الفندق وأنواع الغرف التابعة له (Eager Loading)
    $place = Place::with(['hotel.roomTypes'])->find($id);

    if (!$place) {
        return response()->json([
            'status' => false, 
            'message' => 'المكان غير موجود'
        ], 404);
    }

    $user = auth('sanctum')->user();

    // 2. تجهيز بيانات الغرف مع تحويل الأسعار
    $rooms = [];
    if ($place->hotel && $place->hotel->roomTypes) {
        foreach ($place->hotel->roomTypes as $room) {
            
            // استخدام دالة التحويل من الـ Base Controller
            // نمرر سعر الغرفة (price) الموجود في جدول room_types
           $converted = $this->convertPrice($room->price_per_night); // غير price لاسم العمود الصحيح

$rooms[] = [
    'room_id'         => $room->id,
    'room_name'       => $room->name, 
    'original_price'  => $room->price_per_night, // هنا أيضاً
    'display_price'   => $converted['amount'],
    'currency_symbol' => $converted['symbol'],
    'formatted_price' => $converted['formatted'],
];
        }
    }

    // 3. الاستجابة النهائية
    return response()->json([
        'status' => true,
        'data' => [
            'id'          => $place->id,
            'name'        => $place->name,
            'city'        => $place->city,
            'rating'      => $place->rating,
            'about'       => $place->hotel ? $place->hotel->description : 'لا يوجد وصف متاح لهذا الفندق',
            'image'       => $place->image ? asset('storage/' . $place->image) : null,
            'is_favorite' => $user ? $user->favorites()->where('place_id', $place->id)->exists() : false,
            
            // قائمة الغرف بأسعارها المحولة جاهزة للعرض في الموبايل
            'rooms'       => $rooms 
        ]
    ]);
}
}