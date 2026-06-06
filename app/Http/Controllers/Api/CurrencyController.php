<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Currency;
use Illuminate\Http\Request;

class CurrencyController extends Controller
{
    // الدالة اللي كانت ناقصة ومسببة المشكلة
    public function index()
    {
        $currencies = Currency::where('is_active', true)->get();
        
        return response()->json([
            'status' => true,
            'data' => $currencies
        ]);
    }

    // دالة تحديث عملة المستخدم
 // داخل الـ UserController مثلاً
public function updatePrimaryCurrency(Request $request)
{
    // 1. التحقق من صحة البيانات الممررة
    $request->validate([
        'currency_id' => 'required|exists:currencies,id',
        'user_id'     => 'required|exists:users,id' // نجعل الـ user_id إجباري للفحص المباشر
    ]);

    // 2. جلب المستخدم وتحديث حقل العملة فوراً
    $user = \App\Models\User::find($request->user_id);
    
    // التحديث الفعلي
    $user->currency_id = $request->currency_id;
    $user->save(); // إجبار لارافل على الحفظ في الـ phpMyAdmin

    return response()->json([
        'status' => true,
        'message' => 'تم تغيير العملة بنجاح والتحديث تلقائي الآن!',
    
    ]);
}
}