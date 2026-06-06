<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller; 
use Illuminate\Http\Request;
use App\Models\Favorite;

class FavoriteController extends Controller
{
    public function toggleFavorite(Request $request)
    {
        // استخدام ID المستخدم المسجل أو القيمة الافتراضية 3 للتجربة
        $userId = auth()->id() ?? 3;

        // استلام القيم من الـ Request (أضفنا attraction_id)
        $hotelId = $request->get('hotel_id');
        $restaurantId = $request->get('restaurant_id');
        $carId = $request->get('car_id');
        $placeId = $request->get('place_id');
        $attractionId = $request->get('attraction_id'); // الإضافة الجديدة هنا

        // تحديد البيانات للبحث أو الإضافة
        $data = [
            'user_id'       => $userId,
            'hotel_id'      => $hotelId,
            'restaurant_id' => $restaurantId,
            'car_id'        => $carId,
            'place_id'      => $placeId,
            'attraction_id' => $attractionId, // أضفناها للمصفوفة
        ];

        // البحث عن السجل (هل هذا العنصر موجود مسبقاً في مفضلة هذا المستخدم؟)
        $favorite = Favorite::where($data)->first();

        if ($favorite) {
            $favorite->delete();
            return response()->json([
                'status' => true, 
                'is_favorite' => false, 
                'message' => 'تمت الإزالة من المفضلة'
            ]);
        }

        // إذا لم يكن موجوداً، يتم إنشاؤه
        Favorite::create($data);
        
        return response()->json([
            'status' => true, 
            'is_favorite' => true, 
            'message' => 'تمت الإضافة إلى المفضلة'
        ]);
    }

    // جلب قائمة المفضلات للمستخدم (مع بيانات كل عنصر)
  public function myFavorites(Request $request)
{
    // 1. يقرأ الـ id القادم من الطلب (Request) أو من التوكن، وإذا لم يوجد شيء نضع خطأ حماية
    $userId = $request->input('user_id') ?? auth()->id();
    
    // 2. التحقق من أننا حصلنا على رقم مستخدم بالفعل
    if (!$userId) {
        return response()->json([
            'status' => false,
            'message' => 'عذراً، يجب تحديد رقم المستخدم (user_id) أو تسجيل الدخول.'
        ], 400);
    }
    
    // 3. جلب المفضلات الخاصة بهذا المستخدم تحديداً مع علاقاتها
    $favorites = Favorite::where('user_id', $userId)
        ->with(['restaurant', 'hotel', 'car', 'attraction']) 
        ->get();

    return response()->json([
        'status' => true,
        'user_id_viewed' => $userId, // حقل إضافي لتتأكدي في البوست مان أي مستخدم تشاهدين الآن
        'data' => $favorites
    ]);
}
};