<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;

use Carbon\Carbon;


use Illuminate\Http\Request; 
use App\Models\Promotion;

class PromotionController extends Controller
{
    public function index()
    {
        // جلب العروض المفعلة فقط
        $promotions = Promotion::where('is_active', true)->get();

        $data = $promotions->map(function ($item) {
            // حساب عدد الأيام المتبقية
            $daysLeft = Carbon::now()->diffInDays($item->expiry_date, false);

            return [
                'id'             => $item->id,
                'title'          => $item->title,
                'description'    => $item->description,
                'discount'       => $item->discount_value,
                'promo_code'     => $item->code,
                'expires_in'     => $daysLeft > 0 ? "Expires in $daysLeft days" : "Expired",
            ];
        });

        return response()->json([
            'status' => true,
            'data'   => $data
        ]);
    }
   public function store(Request $request)
{
    // 1. التحقق من البيانات
    $request->validate([
        'title'          => 'required',
        'start_date'     => 'required',
        'expiry_date'    => 'required',
        // ... بقية الـ validate
    ]);

    try {
        // 2. تحويل التواريخ بشكل قسري (Force Format)
        $startDate = \Carbon\Carbon::parse($request->start_date)->toDateString(); // يحولها لـ 2026-06-01
        $endDate   = \Carbon\Carbon::parse($request->expiry_date)->toDateString();

        // 3. الحفظ
        $promotion = \App\Models\Promotion::create([
            'business_profile_id' => auth()->user()->businessProfile->id,
            'title'               => $request->title,
            'description'         => $request->description,
            'discount_value'      => $request->discount_value,
            'code'                => $request->code,
            'start_date'          => $startDate,  // نستخدم القيم المنظفة
            'expiry_date'         => $endDate,    // نستخدم القيم المنظفة
            'usage_count'         => 0,
            'is_active'           => true,
        ]);

        return response()->json(['status' => true, 'message' => 'تم الحفظ بنجاح!'], 201);

    } catch (\Exception $e) {
        return response()->json(['status' => false, 'message' => 'خطأ في التاريخ', 'error' => $e->getMessage()], 400);
    }
}
public function getPromotionStats(Request $request)
{
    $businessId = auth()->id();
    
    // حساب عدد العروض النشطة
    $activeCount = \App\Models\Promotion::where('business_profile_id', $businessId)
        ->where('is_active', true)
        ->count();

    // حساب العروض التي ستنتهي قريباً (خلال 7 أيام)
    $expiringCount = \App\Models\Promotion::where('business_profile_id', $businessId)
        ->where('expiry_date', '>=', now())
        ->where('expiry_date', '<=', now()->addDays(7))
        ->count();

    // مجموع الاستخدامات
    $totalUses = \App\Models\Promotion::where('business_profile_id', $businessId)
        ->sum('usage_count');

    return response()->json([
        'active' => $activeCount,
        'expiring' => $expiringCount,
        'total_uses' => $totalUses
    ]);
}
public function indexbusiness(Request $request)
{
    // ابدأ بالاستعلام عن العروض المفعلة فقط
    $query = Promotion::where('is_active', true);

    // 💡 الفلترة الذكية المضمونة باستخدام الـ business_profile_id المتوفر في جدولكِ
    if ($request->has('business_profile_id')) {
        $query->where('business_profile_id', $request->business_profile_id);
    }

    // جلب البيانات بعد الفلترة
    $promotions = $query->get();

    $data = $promotions->map(function ($item) {
        // حساب عدد الأيام المتبقية
        $daysLeft = \Carbon\Carbon::now()->diffInDays($item->expiry_date, false);

        return [
            'id'             => $item->id,
            'title'          => $item->title,
            'description'    => $item->description,
            'discount'       => $item->discount_value,
            'promo_code'     => $item->code,
            'expires_in'     => $daysLeft > 0 ? "Expires in $daysLeft days" : "Expired",
        ];
    });

    return response()->json([
        'status' => true,
        'data'   => $data
    ]);
}
}
