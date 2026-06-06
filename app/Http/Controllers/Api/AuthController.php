<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        // 1. التحقق من صحة البيانات (Validation)
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed', // confirmed تبحث تلقائياً عن password_confirmation
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'خطأ في البيانات',
                'errors' => $validator->errors()
            ], 422);
        }

        // 2. إنشاء المستخدم في قاعدة البيانات
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password), // تشفير كلمة السر ضروري جداً
        ]);

        // 3. إنشاء التوكن (Token) باستخدام Sanctum
        $token = $user->createToken('auth_token')->plainTextToken;

        // 4. الرد بنتيجة النجاح (JSON)
        return response()->json([
            'status' => true,
            'message' => 'تم إنشاء الحساب بنجاح!',
            'access_token' => $token,
            'token_type' => 'Bearer',
            'user' => $user
        ], 201);
    }
    public function login(Request $request)
{
    // 1. التحقق من أن المستخدم أدخل البيانات
    $validator = Validator::make($request->all(), [
        'email'    => 'required|email',
        'password' => 'required',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => false,
            'message' => 'يرجى التأكد من الحقول',
            'errors' => $validator->errors()
        ], 422);
    }

    // 2. البحث عن المستخدم بالبريد الإلكتروني
    $user = \App\Models\User::where('email', $request->email)->first();

    // 3. التحقق من كلمة المرور
    // Hash::check تقارن النص العادي مع النص المشفر في قاعدة البيانات
    if (!$user || !\Illuminate\Support\Facades\Hash::check($request->password, $user->password)) {
        return response()->json([
            'status' => false,
            'message' => 'بيانات الاعتماد غير صحيحة!',
        ], 401);
    }

    // 4. إنشاء توكن (Token) جديد لهذا المستخدم
    $token = $user->createToken('auth_token')->plainTextToken;

    return response()->json([
        'status' => true,
        'message' => 'أهلاً بكِ من جديد!',
        'access_token' => $token,
        'token_type' => 'Bearer',
        'user' => $user
    ], 200);
}
public function logout(Request $request)
{
    // حذف التوكن الحالي الذي استخدمه المستخدم للدخول
    $request->user()->currentAccessToken()->delete();

    return response()->json([
        'status' => true,
        'message' => 'تم تسجيل الخروج بنجاح!'
    ], 200);
}
public function changePassword(Request $request)
{
    // 1. التحقق من البيانات
    $request->validate([
        'current_password' => 'required',
        'new_password'     => 'required|min:8|confirmed', // confirmed يعني لازم تبعت حقل اسمه new_password_confirmation
    ]);

    $user = auth()->user();

    // 2. التأكد أن الباسورد القديم يطابق الموجود في الداتابيز
    if (!\Hash::check($request->current_password, $user->password)) {
        return response()->json([
            'status' => false,
            'message' => 'كلمة المرور الحالية غير صحيحة'
        ], 400);
    }

    // 3. تحديث كلمة المرور
    $user->update([
        'password' => \Hash::make($request->new_password)
    ]);

    return response()->json([
        'status' => true,
        'message' => 'تم تغيير كلمة المرور بنجاح'
    ]);
}
}
