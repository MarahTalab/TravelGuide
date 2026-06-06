<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Language;
use Illuminate\Http\Request;

class LanguageController extends Controller
{
    // 1. جلب كل اللغات لعرضها في الشاشة التي أرسلت صورتها
    public function index()
    {
        $languages = Language::where('is_active', true)->get();
        return response()->json([
            'status' => true,
            'data' => $languages
        ]);
    }

    // 2. تحديث لغة المستخدم عند الضغط على اللغة
public function updateLanguage(Request $request)
{
    $request->validate([
        'language_id' => 'required|exists:languages,id'
    ]);

    $user = auth()->user();
    
    // تحديث لغة المستخدم
    $user->update([
        'language_id' => $request->language_id
    ]);

    // إعادة تحميل العلاقة للتأكد من وجودها
    $user->load('language');

    return response()->json([
        'status' => true,
        'message' => 'Language updated successfully',
        // استخدمنا ? لنتجنب الخطأ إذا كانت اللغة null لأي سبب
        'current_language' => $user->language ? $user->language->code : 'en' 
    ]);
}}
