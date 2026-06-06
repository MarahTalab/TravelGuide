<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use App\Models\Currency;

class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    /**
     * دالة عالمية لتحويل وتنسيق السعر بناءً على عملة المستخدم
     */
 public function convertPrice($priceInUSD, $userId = null)
{
    // 1. جلب الـ ID للمستخدم الممرر أو الحالي
    $finalUserId = $userId ?? request()->json('user_id') ?? request()->input('user_id') ?? auth()->id();
    $user = \App\Models\User::find($finalUserId);
    
   
    if (!$user || is_null($user->currency_id)) {
        return [
            'amount'    => $priceInUSD,
            'symbol'    => '$',
            'formatted' => number_format($priceInUSD, 2) . ' $'
        ];
    }

    // 2. جلب العملة الخاصة بالمستخدم من جدول العملات
    $currency = \App\Models\Currency::find($user->currency_id); 

   
    if (!$currency) {
        return [
            'amount'    => $priceInUSD,
            'symbol'    => '$',
            'formatted' => number_format($priceInUSD, 2) . ' $'
        ];
    }

    // 3. الحسبة الديناميكية الصافية (إذا لقى العملة بنجاح سواء سوري أو غيره)
    $exchangeRate = $currency->exchange_rate ?? 1; // إذا مش حاطة قيمة صرف ياخد 1 (يعني دولار)
    $convertedAmount = $priceInUSD * $exchangeRate;

    // 4. النتيجة الديناميكية: بتجيب الرمز تلقائياً من العمود اللي بالفويجر (ل.س أو $)
    return [
        'amount'    => $convertedAmount,
        'symbol'    => $currency->symbol, 
        'formatted' => number_format($convertedAmount, 0) . ' ' . $currency->symbol
    ];
}
}
