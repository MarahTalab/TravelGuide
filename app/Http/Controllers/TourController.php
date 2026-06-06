<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tour;
use App\Models\TourBooking;
use App\Models\User;
use App\Models\Currency;
use Illuminate\Support\Str;
class TourController extends Controller
{
    //  الدالة المحصنة لتحويل العملة ديناميكياً بناءً على اليوزر (سوري أو دولار)


    // 📱 1. دالة جلب التفاصيل (مطابقة للواجهة الأولى: image_dde0ac.jpg)
   // 📱 دالة جلب كل الرحلات (مطابقة لواجهة القائمة الرئيسية للـ Tours)
public function getAllTours(Request $request)
{
    // لقط الـ user_id لمعرفة العملة (سوري أو دولار)، وإذا مو ممرر بنحط القيمة الافتراضية 3
    $user_id = $request->query('user_id') ?? auth()->id() ?? 3;
    
    // جلب كل الرحلات الموجودة في قاعدة البيانات
    $tours = Tour::all();

    // عمل ماب (Map) على كل الرحلات لتحويل سعر كل رحلة حسب عملة المستخدم
    $formattedTours = $tours->map(function($tour) use ($user_id) {
        // استدعاء دالة تحويل العملة الذكية الموجودة بالكنترولر لكل تور
        $convertedPrice = $this->convertPrice($tour->price, $user_id);

        return [
            'id'              => $tour->id,
            'tour_code'       => $tour->tour_ref,
            'name'            => $tour->name,
            'location'        => $tour->location,
            'about'           => $tour->description,
            'image_url'       => $tour->image ? url('storage/' . $tour->image) : null,
            
            // بيانات الأسعار المحدثة والمحولة تلقائياً لليوزر
            // 'ticket_price'    => $convertedPrice['amount'],
            // 'currency_symbol' => $convertedPrice['symbol'],
            // 'formatted_price' => $convertedPrice['formatted']
        ];
    });

    // إرجاع النتيجة على شكل مصفوفة (Array) تضم كل الأنشطة
    return response()->json([
        'status' => true,
        'data'   => $formattedTours
    ], 200);
}
   /**
     * 1. جلب تفاصيل الجولة (تعيد كود الرحلة القابل للنسخ)
     */
    public function getTourDetails(Request $request, $id)
    {
        $user_id = $request->query('user_id') ?? auth()->id() ?? 3;
        
        $tour = Tour::find($id);
        if (!$tour) {
            return response()->json(['status' => false, 'message' => 'الرحلة غير موجودة'], 404);
        }

        // تحويل السعر ديناميكياً
        $convertedPrice = $this->convertPrice($tour->price, $user_id);

        return response()->json([
            'id'              => $tour->id,
            'tour_code'       => $tour->tour_ref,               // كود الرحلة القابل للنسخ في الواجهة
            'name'            => $tour->name,
            'location'        => $tour->location,
            'about'           => $tour->description,
            'image_url'       => $tour->image ? url('storage/' . $tour->image) : null,
            
            // بيانات السعر والرمز المنسق للبطاقة السفلية بالواجهة
            'ticket_price'    => $convertedPrice['amount'],
            'currency_symbol' => $convertedPrice['symbol'],
            'formatted_price' => $convertedPrice['formatted']
        ], 200);
    }

    /**
     * 2. دالة الحجز الفعلي وإصدار التذكرة مع فحص البرومو كود الديناميكي (كود الرحلة)
     */
    public function bookTourTicket(Request $request)
    {
        $request->validate([
            'tour_id'       => 'required|exists:tours,id',
            'tickets_count' => 'required|integer|min:1',
            'booking_date'  => 'required|date',
            'user_id'       => 'nullable|exists:users,id',
            'promo_code'    => 'nullable|string' // حقل استقبال الكود المنسوخ من الواجهة
        ]);

        $userId = $request->json('user_id') ?? $request->input('user_id') ?? auth()->id() ?? 3;
        $tour = Tour::find($request->tour_id);

        // حساب الإجمالي بالدولار أولاً بناءً على عداد الأشخاص المختارين (Counter)
        $totalUSD = $tour->price * $request->tickets_count;

        // متغيرات للتحقق من الخصم
        $discountAmountUSD = 0;
        $isPromoApplied = false;
        $promoError = null;

        // الفحص الذكي: إذا قام المستخدم بلصق البرومو كود
        if ($request->filled('promo_code')) {
            $enteredCode = trim($request->promo_code);

            // التحقق: هل الكود المدخل يطابق حقل الـ tour_ref الخاص بنفس هذه الرحلة؟
            if ($enteredCode === $tour->tour_ref) {
                $discountAmountUSD = $totalUSD * 0.15; // نمنحه خصم 15% ديناميكي فوراً!
                $totalUSD = $totalUSD - $discountAmountUSD;
                $isPromoApplied = true;
            } else {
                $promoError = "Invalid Promo Code for this tour"; // الكود لا يخص هذه الرحلة
            }
        }

        // تحويل المبلغ الإجمالي الكلي لعملة المستخدم المفضلة (بعد الخصم إن وجد)
        $convertedPrice = $this->convertPrice($totalUSD, $userId);

        // تحويل قيمة الخصم لعملة المستخدم لعرضها في تفاصيل الفاتورة
        $convertedDiscount = $this->convertPrice($discountAmountUSD, $userId);

        // توليد كود التذكرة الفريد الذي سيتحول لـ Barcode في الواجهة الأخيرة
        $ticketRef = 'TCK-' . strtoupper(Str::random(8));

        // حفظ حجز التذكرة النهائي بقاعدة البيانات بقيمة المدفوع الفعلي
        $booking = TourBooking::create([
            'ticket_reference' => $ticketRef,
            'user_id'          => $userId,
            'tour_id'          => $tour->id,
            'tickets_count'    => $request->tickets_count,
            'booking_date'     => $request->booking_date,
            'total_paid'       => $convertedPrice['amount'],
            'status'           => 'active'
        ]);

        // الرد النهائي النظيف الجاهز للحقن المباشر بداخل شاشة التذكرة
        return response()->json([
            'status'  => true,
            'message' => $isPromoApplied ? 'Booking Successful with Tour Discount!' : 'Booking Successful',
            'promo_status' => [
                'is_applied'    => $isPromoApplied,
                'promo_code'    => $isPromoApplied ? $tour->tour_ref : null,
                'discount'      => $convertedDiscount['formatted'], // مقدار الخصم بالعملة المحلية
                'error_message' => $promoError
            ],
            'ticket_data'    => [
                'ticket_id'         => $booking->id,
                'ticket_code'       => $booking->ticket_reference,     // كود الباركود بالتذكرة
                'tour_name'         => $tour->name,                    // اسم الجولة
                'booking_date'      => date('d M Y', strtotime($booking->booking_date)), // التاريخ منسق
                'booking_time'      => '09:00 AM',                      // وقت صباحي افتراضي للرحلة
                'number_of_persons' => $booking->tickets_count . ' Person(s)', // النص المطابق لمنتصف التذكرة
                
                // المجموع المالي الكلي المطبوع بأسفل التذكرة (بعد الخصم)
                'total_amount'    => $convertedPrice['amount'],
                'currency_symbol' => $convertedPrice['symbol'],
                'formatted_total' => $convertedPrice['formatted']
            ]
        ], 201);
    }


/**
 * دالة تتيح للمستخدم إضافة نشاط مخصص من رأسه وحفظه بجدول النشاطات (tours)
 */
public function createUserCustomTour(Request $request)
{
    try {
        // 1. التحقق من المدخلات القادمة من واجهة المستخدم
        $request->validate([
            'tour_name'     => 'required|string|max:255', // اسم النشاط المخصص
            'max_persons'   => 'required|integer|min:1',  // عدد الأشخاص المختارين للنشاط
            'user_id'       => 'nullable|exists:users,id'
        ]);

        // تحديد معرف المستخدم الحالي (من التوكن أو المدخلات أو افتراضي)
        $userId = $request->json('user_id') ?? $request->input('user_id') ?? auth()->id() ?? 3;

        // 2. توليد كود فريد تلقائياً للنشاط المخصص لكي يعمل كـ برومو كود لاحقاً!
        $customTourRef = 'CST-' . strtoupper(Str::random(6));

        // 3. إنشاء وتخزين النشاط في جدول الـ tours
        // قمنا بملء الحقول الإلزامية بقيم افتراضية تناسب النشاط المخصص
        $tour = Tour::create([
            'tour_ref'    => $customTourRef,               // الكود التلقائي الفريد
            'name'        => $request->tour_name,          // الاسم الذي كتبه المستخدم من رأسه
            'max_people'  => $request->max_persons,        // عدد الأشخاص
            'price'       => 0.00,                         // السعر افتراضي 0 لأن المستخدم هو من اقترحه
            'location'    => 'Custom User Location',       // موقع افتراضي
            'description' => 'This is a custom user-defined activity created by User ID: ' . $userId,
            'image'       => null                          // لا توجد صورة مرفوعة حالياً
        ]);

        // 4. الرد السعيد والمنسق جداً ليعرض للفرونت إند نجاح العملية
        return response()->json([
            'status'  => true,
            'message' => 'Custom Activity Saved Successfully to Tours Table',
            'data'    => [
                'tour_id'       => $tour->id,
                'tour_code'     => $tour->tour_ref,        // كود النشاط المنسوخ
                'tour_name'     => $tour->name,            // الاسم الذي أدخله
                'max_persons'   => $tour->max_people,      // سعة الأشخاص المحددة
                'price'         => 0.00,
                'formatted_price' => '$ 0.00'
            ]
        ], 201);

    } catch (\Exception $e) {
        return response()->json([
            'status' => false,
            'message' => 'حدث خطأ أثناء حفظ النشاط المخصص',
            'error'  => $e->getMessage()
        ], 500);
    }
}
    }