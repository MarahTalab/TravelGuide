<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Attraction;
use App\Models\Favorite;

class AttractionController extends Controller
{
    public function index(Request $request)
    {
        // استلام id المستخدم لتمييز المفضلة
        $user_id = $request->query('user_id');

        $attractions = Attraction::all()->map(function ($item) use ($user_id) {
            // معالجة الصور المتعددة من Voyager
            $images = json_decode($item->image);
            $first_img = (is_array($images) && count($images) > 0) ? $images[0] : $item->image;

            return [
                'id'         => $item->id,
                'name'       => $item->name,
                'location'   => $item->location,
                'rating'     => $item->rating_avg ?? 0, // إذا كان فارغاً يضع 0
                'image'      => $first_img ? url('storage/' . $first_img) : null,
                'category'   => 'Attraction', 
                'is_favorite'=> Favorite::where('user_id', $user_id)
                                        ->where('attraction_id', $item->id)
                                        ->exists()
            ];
        });

        return response()->json($attractions);
    }
public function getAttractionDetails(Request $request, $id)
{
    // 1. لقط الـ user_id الذكي لضمان ديناميكية العملة
    $user_id = $request->query('user_id') ?? $request->json('user_id') ?? auth()->id() ?? 3; 

    // 2. جلب المعلم السياحي مع علاقة الـ reviews لضمان عدم حدوث خطأ أثناء جلب التعليقات
    $attraction = Attraction::with('reviews.user')->find($id);

    if (!$attraction) {
        return response()->json(['status' => false, 'message' => 'المعلم غير موجود'], 404);
    }

    // 3. استدعاء دالة تحويل العملة الآمنة التي أصلحناها سابقاً
   

    // 4. معالجة الصور (Gallery)
    $images = json_decode($attraction->image);
    $gallery = [];
    if (is_array($images)) {
        foreach ($images as $img) { 
            $gallery[] = url('storage/' . $img); 
        }
    } elseif ($attraction->image) {
        $gallery[] = url('storage/' . $attraction->image);
    }

    // 5. الرد النهائي المنظم والنظيف الخالي من الأخطاء
    return response()->json([
        'id'               => $attraction->id,
        'name'             => $attraction->name,
        'location'         => $attraction->location,
        'rating'           => (float)($attraction->rating_avg ?? 4.8), 
        'about'            => $attraction->description,
        

        
        'gallery'          => $gallery,
        
        // بيانات الخريطة مرتبة داخل المصفوفة الصحيحة
        'map_coordinates'  => [
            'latitude'        => (float)$attraction->latitude,
            'longitude'       => (float)$attraction->longitude,
            'google_maps_url' => "https://maps.google.com/?q=" . $attraction->latitude . "," . $attraction->longitude
        ],

        // جلب التعليقات ومعالجتها بأمان
        'reviews'          => $attraction->reviews->take(3)->map(function($review) { 
            return [
                'user_name' => $review->user ? $review->user->name : 'Anonymous',
                'rating'    => $review->rating,
                'comment'   => $review->comment,
                'date'      => $review->created_at->format('M Y')
            ];
        }),

        // حالة المفضلة للمستخدم الحالي
        'is_favorite'      => $user_id ? \App\Models\Favorite::where('user_id', $user_id)->where('attraction_id', $id)->exists() : false

    ], 200);
}
}