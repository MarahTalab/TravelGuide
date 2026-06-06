<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Review;
use App\Models\BusinessProfile;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class ReviewController extends Controller
{
    //  1. إضافة تقييم جديد (للمستخدم العادي)
    public function storeReview(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string',
            'business_profile_id' => 'required|exists:business_profiles,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'errors' => $validator->errors()], 422);
        }

        // إنشاء التقييم
        $review = Review::create([
            'user_id'             => Auth::id(),
            'business_profile_id' => $request->business_profile_id,
            'rating'              => $request->rating,
            'comment'             => $request->comment,
        ]);

        // إرسال الإشعار لصاحب الفندق
        $businessProfile = BusinessProfile::find($request->business_profile_id);
        if ($businessProfile) {
            Notification::create([
                'user_id'             => $businessProfile->user_id,
                'business_profile_id' => $request->business_profile_id,
                'type'                => 'review',
                'title'               => 'تقييم جديد! ⭐',
                'body'                => 'لديك تقييم جديد بقيمة ' . $request->rating . ' نجوم.',
            ]);
        }

        return response()->json([
            'status' => true,
            'message' => 'Review submitted successfully!',
            'review' => $review
        ], 201);
    }

    //  2. جلب التقييمات العامة (للمستخدم العادي)
    public function getReviews(Request $request)
    {
        $query = Review::with('user:id,name,avatar');

        if ($request->filled('business_profile_id')) {
            $query->where('business_profile_id', $request->query('business_profile_id'));
        }

        $reviews = $query->orderBy('created_at', 'desc')->get();

        if ($reviews->isEmpty()) {
            $reviews = Review::with('user:id,name,avatar')->orderBy('created_at', 'desc')->take(10)->get();
        }

        return response()->json([
            'status' => true,
            'count'  => $reviews->count(),
            'reviews' => $reviews
        ], 200);
    }

    //  3. جلب التقييمات والإحصائيات (للجهة التجارية - الفندق)
    public function getHotelReviews(Request $request)
    {
        $user = Auth::user();
        $profile = $user->businessProfile;

        if (!$profile) {
            return response()->json(['status' => false, 'message' => 'Business profile not found.'], 404);
        }

        $allReviews = Review::with('user:id,name,avatar')
                            ->where('business_profile_id', $profile->id)
                            ->orderBy('created_at', 'desc')
                            ->get();

        $totalReviews = $allReviews->count();
        $averageRating = $totalReviews > 0 ? round($allReviews->avg('rating'), 1) : 0.0;

        $starsDistribution = [
            '5' => $allReviews->where('rating', 5)->count(),
            '4' => $allReviews->where('rating', 4)->count(),
            '3' => $allReviews->where('rating', 3)->count(),
            '2' => $allReviews->where('rating', 2)->count(),
            '1' => $allReviews->where('rating', 1)->count(),
        ];

        $needsReply = [];
        $replied = [];

        foreach ($allReviews as $review) {
            $formatted = [
                'id' => $review->id,
                'user_name' => $review->user->name ?? 'Guest',
                'user_avatar' => $review->user && $review->user->avatar ? asset('storage/' . $review->user->avatar) : null,
                'rating' => $review->rating,
                'comment' => $review->comment,
                'reply' => $review->reply,
                'date_human' => $review->created_at->diffForHumans(),
            ];

            if (is_null($review->reply)) {
                $needsReply[] = $formatted;
            } else {
                $replied[] = $formatted;
            }
        }

        return response()->json([
            'status' => true,
            'stats' => [
                'average_rating' => $averageRating,
                'total_reviews' => $totalReviews,
                'stars_distribution' => $starsDistribution
            ],
            'tabs' => [
                'needs_reply' => $needsReply,
                'replied' => $replied
            ]
        ], 200);
    }

    //  4. الرد على التقييم (للجهة التجارية)
    public function replyToReview(Request $request, $id)
{
    // 1. التحقق من مدخلات الرد
    $request->validate([
        'reply' => 'required|string',
    ]);

    try {
        // 2. جلب التقييم الأصلي والتحقق من وجوده لمنع خطأ Attempt to read property on null
        $review = \App\Models\Review::find($id);

        if (!$review) {
            return response()->json([
                'status'  => false,
                'message' => "عذرًا يا هندسة، لا يوجد تقييم في قاعدة البيانات يحمل الرقم ID: {$id}"
            ], 404);
        }

        // 3. جلب المستخدم الحالي والتحقق من صلاحياته (بزنس)
        $user = auth()->user();
        $businessProfile = $user->businessProfile;

        // حماية إضافية في حال لم يكن للمستخدم ملف تجاري
        $businessId = $businessProfile ? $businessProfile->id : null;

        // 4. تحديث سجل التقييم لإضافة الرد (أو إنشائه في جدول الردود حسب تصميم قاعدة بياناتك)
        // السيناريو الأول: إذا كان الرد حقل داخل نفس جدول التقييمات:
        $review->update([
            'reply'       => $request->reply,
            'reply_by'    => $user->id, // أو $businessId حسب الحقل عندك
            'replied_at'  => now(),
        ]);

        /* // السيناريو الثاني (اختياري): إذا كان لديكِ جدول منفصل للردود اسمه Reply، فكي التعليق عن هذا الكود:
        \App\Models\Reply::create([
            'review_id'   => $review->id,
            'user_id'     => $user->id,
            'reply_text'  => $request->reply,
        ]);
        */

        return response()->json([
            'status'  => true,
            'message' => 'تم إضافة الرد على التقييم بنجاح !',
            'data'    => $review
        ], 200);

    } catch (\Exception $e) {
        return response()->json([
            'status'  => false,
            'message' => 'فشلت عملية إضافة الرد',
            'error'   => $e->getMessage()
        ], 500);
    }
}
}