<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\BusinessProfile;
use App\Models\Hotel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
class BusinessProfileController extends Controller
{
public function registerBusiness(Request $request)
{
    // 1. التحقق من البيانات (Validation) بناءً على حقول الواجهة تماماً
    $validator = Validator::make($request->all(), [
        'name'            => 'required|string|max:255', // Manager Full Name
        'email'           => 'required|string|email|max:255|unique:users',
        'password'        => 'required|string|min:8|confirmed', // يطابق Password و Confirm Password
        'business_type'   => 'required|in:hotel,restaurant', // تحديد النوع من الواجهة
        'business_name'   => 'required|string|max:255', // Business Name (Hotel or Restaurant)
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => false,
            'errors' => $validator->errors()
        ], 422);
    }

    // 2. استخدام DB Transaction لضمان إنشاء كافة السجلات معاً أو إلغاء العملية كاملة
    DB::beginTransaction();

    try {
        // أ- إنشاء المستخدم في جدول users
        $user = User::create([
            'name'      => $request->name,
            'email'     => $request->email,
            'password'  => Hash::make($request->password),
            'role_type' => 'business', // نثبته كبزنس لأننا في واجهة البزنس
        ]);

        // ب- إنشاء الملف التجاري في جدول business_profiles
        $profile = BusinessProfile::create([
            'user_id'       => $user->id,
            'business_name' => $request->business_name,
            'business_type' => $request->business_type,
        ]);

        // ج- الربط السحري الذكي الفوري بناءً على نوع العمل
        $hotelData = null;
        $restaurantData = null;

        if ($request->business_type === 'hotel') {
            $hotelData = \App\Models\Hotel::create([
                'business_profile_id' => $profile->id, // 💡 ربط الفندق بمعرف الجهة التجارية مباشرة كما بالداتابيز
                'user_id'             => $user->id, // ربط الفندق بمعرف التاجر الحالي
                'name'                => $request->business_name, // استخدام اسم الفندق الممرر من الواجهة
                'cost_per_night'      => 0.00, // قيمة افتراضية لمنع قيود SQL
                'description'         => 'تم إنشاؤه تلقائياً عند تسجيل الحساب التجاري للفندق',
                'email'               => $request->email, // استخدام بريد التاجر كبريد للفندق منعاً لخطأ default value
                'status'              => 'active', // ينزل نشط فوراً ليراه المستخدم العادي ويحجز فيه
            ]);
        } elseif ($request->business_type === 'restaurant') {
            // إضافة المطعم تلقائياً في جدول المطاعم
            $restaurantData = \App\Models\Restaurant::create([
                'business_profile_id' => $profile->id, // 💡 ربط المطعم بمعرف الجهة التجارية مباشرة كما بالداتابيز
                'user_id'             => $user->id, // ربط المطعم بمعرف التاجر الحالي
                'name'                => $request->business_name, // استخدام اسم المطعم الممرر من الواجهة
                'description'         => 'تم إنشاؤه تلقائياً عند تسجيل الحساب التجاري للمطعم',
                'status'              => 'active', // ينزل نشط فوراً
                'destination_id'      => 1, // 💡 القيمة الافتراضية لحل مشكلة قيد الـ SQL للـ destination
            ]);
        }

        DB::commit();

        // د- توليد التوكن للدخول الفوري
        $token = $user->createToken('auth_token')->plainTextToken;

        // تجهيز مصفوفة البيانات الراجعة ديناميكياً لتكون نظيفة للفرونت إند
        $responseData = [
            'user'    => $user,
            'profile' => $profile,
        ];

        if ($hotelData) {
            $responseData['hotel'] = $hotelData;
        }
        if ($restaurantData) {
            $responseData['restaurant'] = $restaurantData;
        }

        return response()->json([
            'status'       => true,
            'message'      => 'Business account and profiles registered successfully!',
            'access_token' => $token,
            'token_type'   => 'Bearer',
            'data'         => $responseData
        ], 201);

    } catch (\Exception $e) {
        DB::rollBack(); // التراجع التام في حال حدوث أي خطأ لمنع تراكم بيانات معطوبة
        return response()->json([
            'status'  => false,
            'message' => 'Registration failed: ' . $e->getMessage()
        ], 500);
    }
}
  public function updateFullProfile(Request $request)
{
    $user = Auth::user();
    $profile = $user->businessProfile;

    if (!$profile) {
        return response()->json(['status' => false, 'message' => 'Business profile not found.'], 404);
    }

    // 1. التحقق من المدخلات بما فيها الصورة والسعر بالليلة
    $validator = Validator::make($request->all(), [
        'business_name'   => 'required|string|max:255',
        'description'     => 'required|string',
        'Avg_price_per_person'     => 'nullable|string|max:100' , 
        'price_per_night' => 'nullable|numeric', 
        'address'         => 'required|string|max:255',
        'phone_number'    => 'required|string|max:20',
        'email'           => 'required|email|max:255',
        'website'         => 'nullable|url|max:255',
        'logo'            => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // حد أقصى 2MB
        'amenities'       => 'nullable|json', 
        'working_hours'   => 'nullable|json', 
    ]);

    if ($validator->fails()) {
        return response()->json(['status' => false, 'errors' => $validator->errors()], 422);
    }

    // 2. معالجة رفع صورة البروفايل (Logo) لو كانت موجودة
    $logoPath = $profile->getRawOriginal('logo') ?? $profile->logo; // الاحتفاظ بالمسار القديم كافتراضي
    
    if ($request->hasFile('logo')) {
        // حذف الصورة القديمة من السيرفر لو وجدت لتوفير المساحة
        if ($profile->logo) {
            // استخراج المسار الحقيقي بدون الـ URL الكامل للحذف
            $oldPath = str_replace('storage/', '', $profile->logo);
            Storage::delete('public/' . $oldPath);
        }
        // تخزين الصورة الجديدة داخل مجلد storage/app/public/logos
        $logoPath = $request->file('logo')->store('logos', 'public');
    }

    // 3. تحويل نصوص الـ JSON القادمة إلى المصفوفات لكي يفهمها الـ Casts
    $amenities = $request->amenities ? json_decode($request->amenities, true) : $profile->amenities;
    $working_hours = $request->working_hours ? json_decode($request->working_hours, true) : $profile->working_hours;

    // لضمان سلامة قاعدة البيانات، نفتح Transaction لتحديث الجدولين معاً
    DB::beginTransaction();

    try {
        // 4. تحديث البيانات في جدول الملفات التجارية (business_profiles)
        $profile->update([
            'business_name'   => $request->business_name,
            'description'     => $request->description,
            'price_range'     => $request->price_range,
            'price_per_night' => $request->price_per_night, 
            'address'         => $request->address,
            'phone_number'    => $request->phone_number,
            'email'           => $request->email,
            'website'         => $request->website,
            'logo'            => $logoPath, 
            'amenities'       => $amenities,
            'working_hours'   => $working_hours,
        ]);

        //  5. التحديث التلقائي الفوري لجدول الفنادق (hotels) 
        // نقوم بفحص ما إذا كان نوع الحساب فندقاً ليتم نقل البيانات لجدول الفنادق
        if ($profile->business_type === 'hotel') {
            
            // نبحث عن الفندق المرتبط بهذا التاجر عبر الـ user_id
            $hotel = \App\Models\Hotel::where('user_id', $user->id)->first();

            $hotelData = [
                'name'           => $request->business_name, // نقل الاسم الجديد
                'cost_per_night' => $request->price_per_night, // نقل السعر الجديد بالليلة
                'description'    => $request->description, // نقل الوصف الجديد
                'location'       => $request->address, // نقل العنوان الجديد ليصبح هو الموقع
                'email'          => $request->email, // نقل الإيميل المحدث
                'image'          => $logoPath, // جعل شعار الملف هو صورة الفندق أيضاً
                'status'         => 'active'
            ];

            if ($hotel) {
                // إذا كان الفندق موجوداً مسبقاً، قم بتحديث بياناته فوراً
                $hotel->update($hotelData);
            } else {
                // حالة احتياطية: إذا لم يكن لديه سطر في جدول الفنادق، نقوم بإنشائه
                $hotelData['user_id'] = $user->id;
                \App\Models\Hotel::create($hotelData);
            }
        }

        DB::commit();

        // تحويل مسار اللوجو إلى رابط كامل لكي يفتح مباشرة في المتصفح والتطبيق
        if ($profile->logo && !filter_var($profile->logo, FILTER_VALIDATE_URL)) {
            $profile->logo = asset('storage/' . $profile->logo);
        }

        return response()->json([
            'status' => true,
            'message' => 'Business Profile and Hotel table updated successfully together!',
            'data' => $profile
        ], 200);

    } catch (\Exception $e) {
        DB::rollBack(); // التراجع عن التعديلات في الجدولين لو حدث خطأ في أحدهما
        return response()->json([
            'status' => false,
            'message' => 'Failed to update profile data',
            'error' => $e->getMessage()
        ], 500);
    }
}
/**
 *  API تسجيل خروج الواجهة التجارية (Logout)
 * يقوم بحذف التوكن الحالي لتبطيل صلاحية الدخول فوراً
 */
public function logout(Request $request)
{
    // جلب التوكن الحالي المستخدم في الطلب وحذفه
    $request->user()->currentAccessToken()->delete();

    return response()->json([
        'status' => true,
        'message' => 'Logged out successfully. Token revoked.'
    ], 200);
}
}