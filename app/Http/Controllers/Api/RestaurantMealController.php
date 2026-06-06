<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BusinessProfile;
use App\Models\RestaurantMeal;

class RestaurantMealController extends Controller
{
    /**
     * 1️⃣ جلب قائمة الطعام الحالية (متوافق مع واجهة عرض الوجبات والـ count العلوية)
     */
    public function getMeals(Request $request)
    {
        try {
            $businessUserId = auth()->id();
            
            // جلب المطعم التابع للتاجر الحالي
            $profile = BusinessProfile::where('user_id', $businessUserId)->first();
            if (!$profile) {
                $profile = BusinessProfile::first(); // Fallback للتجربة في بوستمان
            }

            if (!$profile) {
                return response()->json(['status' => false, 'message' => 'لم يتم العثور على منشأة تجارية لهذا الحساب'], 404);
            }

            // جلب الوجبات الحقيقية من الجدول الجديد
            $meals = RestaurantMeal::where('business_profile_id', $profile->id)->get();

            return response()->json([
                'status'  => true,
                'message' => 'تم جلب قائمة الوجبات بنجاح',
                'count'   => $meals->count(), // ليعرض بالواجهة عدد الوجبات مثل (5 items)
                'data'    => $meals->map(function($meal) {
                    return [
                        'id'       => $meal->id,
                        'category' => $meal->category, // Starter, Main, Dessert, Drink, Special
                        'name'     => $meal->name,
                        'price'    => (float) $meal->price
                    ];
                })
            ], 200);

        } catch (\Exception $e) {
            return response()->json(['status' => false, 'error' => $e->getMessage()], 500);
        }
    }

    /**
     * 2️⃣ إضافة وجبة جديدة وحفظها (متوافق مع نوافذ الـ Popups المنبثقة وزر Save Menu الأزرق)
     */
    public function addOrSaveMeal(Request $request)
    {
        try {
            // التحقق الصارم من المدخلات المطلوبة بالواجهة
            $request->validate([
                'category' => 'required|string|in:Starter,Main,Dessert,Drink,Special',
                'name'     => 'required|string|max:255',
                'price'    => 'required|numeric|min:0',
            ]);

            $businessUserId = auth()->id();
            $profile = BusinessProfile::where('user_id', $businessUserId)->first();
            if (!$profile) {
                $profile = BusinessProfile::first();
            }

            // إنشاء وجبة حية في قاعدة البيانات
            $meal = RestaurantMeal::create([
                'business_profile_id' => $profile->id,
                'category'            => $request->category,
                'name'                => $request->name,
                'price'               => $request->price,
            ]);

            return response()->json([
                'status'  => true,
                'message' => 'تم إضافة الوجبة بنجاح إلى قائمة الطعام',
                'data'    => [
                    'id'       => $meal->id,
                    'category' => $meal->category,
                    'name'     => $meal->name,
                    'price'    => (float) $meal->price
                ]
            ], 201);

        } catch (\Exception $e) {
            return response()->json(['status' => false, 'error' => $e->getMessage()], 500);
        }
    }

    /**
     * 3️⃣ حذف وجبة من القائمة (عند الضغط على أيقونة السلة الحمراء بالواجهة)
     */
    public function deleteMeal($id)
    {
        try {
            $meal = RestaurantMeal::find($id);

            if (!$meal) {
                return response()->json(['status' => false, 'message' => 'هذه الوجبة غير موجودة أو تم حذفها بالفعل'], 404);
            }

            $meal->delete();

            return response()->json([
                'status'  => true,
                'message' => 'تم حذف الوجبة من قائمة الطعام بنجاح'
            ], 200);

        } catch (\Exception $e) {
            return response()->json(['status' => false, 'error' => $e->getMessage()], 500);
        }
    }
}