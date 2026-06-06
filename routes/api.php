<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Models\User;
use App\Http\Controllers\Api\PlaceController;
use App\Models\Favorite;
use App\Http\Controllers\Api\FavoriteController;
use App\Models\Place;
use App\Http\Controllers\Api\BookingController;
use App\Models\Booking;
use App\Models\Category;
use App\Http\Controllers\RestaurantController;
use App\Http\Controllers\RestaurantBookingController;
use App\Models\RestaurantBooking;
use App\Http\Controllers\Api\AttractionController;
use App\Models\Attraction;
use App\Models\Review;
use App\Models\AttractionBooking;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\SupportController;
use App\Http\Controllers\Api\CurrencyController;
use App\Http\Controllers\Api\LanguageController;
use App\Http\Controllers\Api\NotificationSettingController;
use App\Http\Controllers\Api\PromotionController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\TourController;
use App\Http\Controllers\NotificationController;
 use Illuminate\Support\Facades\Schedule;
use App\Http\Controllers\ReviewController;

use App\Http\Controllers\Api\BusinessProfileController;
use App\Http\Controllers\Api\RestaurantMealController;
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
// مسارات محمية (يجب إرسال التوكن معها)
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
});


// مسار جلب بيانات واجهة الاستكشاف
Route::get('/discover', [PlaceController::class, 'discover']);
Route::get('/search', [PlaceController::class, 'search']);
// مسار خاص للبحث على الخريطة
Route::get('/map/search', [PlaceController::class, 'searchOnMap']);
// هذا الرابط يرجع كل الأماكن للخريطة
Route::get('/map/all-places', [PlaceController::class, 'allPlacesForMap']);
Route::get('/category/{id}', [PlaceController::class, 'getPlacesByCategory']);
Route::get('/places/search', [PlaceController::class, 'searchInCategory']);
Route::middleware('auth:sanctum')->group(function () {
   
    Route::get('/places/{id}', [PlaceController::class, 'show']);
    Route::middleware('auth:sanctum')->group(function () {
    // جلب غرف فندق معين
    Route::get('/hotels/{id}/rooms', [BookingController::class, 'getRoomTypes']);
    
    // تنفيذ عملية الحجز
    Route::post('/bookings/store', [BookingController::class, 'storeBooking']);
});


// رابط جلب قائمة المطاعم
Route::get('/restaurants', [RestaurantController::class, 'index']);
// الرابط يمرر معه id المطعم
Route::get('/restaurants/{id}', [RestaurantController::class, 'show']);


Route::post('/restaurant/book', [RestaurantBookingController::class, 'store'])->middleware('auth:sanctum');
Route::get('/my-booking', [RestaurantBookingController::class, 'myReservations']);
Route::post('/toggleFavorite', [FavoriteController::class, 'toggleFavorite']);
Route::get('/my-favorites', [FavoriteController::class, 'myFavorites']);
Route::get('/reservations/{id}', [RestaurantBookingController::class, 'showReservation']);


Route::get('/attractions', [AttractionController::class, 'index']);
Route::get('/attraction-details/{id}', [AttractionController::class, 'getAttractionDetails']);
Route::post('/attractions/book', [BookingController::class, 'storeAttractionBooking']);


Route::middleware('auth:sanctum')->group(function () {
    // رابط جلب بيانات البروفايل
    Route::get('/profile', [UserController::class, 'getProfile']);
    
});
Route::middleware('auth:sanctum')->group(function () {
    
    // رابط جلب بيانات البروفايل والإحصائيات
    Route::get('/user/profile', [UserController::class, 'getProfile']);
    
    // رابط تحديث صورة البروفايل (سواء من الكاميرا أو الاستوديو)
    Route::post('/user/update-avatar', [UserController::class, 'updateAvatar']);
    
});
Route::middleware('auth:sanctum')->group(function () {
// غيرها لهيك إذا بدك تستخدم PUT في بوست مان
Route::put('/user/update-profile', [UserController::class, 'updateProfile']);
});
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/my-bookings', [BookingController::class, 'getUserBookings']);

});


Route::middleware('auth:sanctum')->group(function () {
    
    // --- رابط التفاصيل الديناميكي (View Details) ---
    // الـ {type} هو نوع الحجز (Hotel, Restaurant, Attraction)
    // الـ {id} هو معرف الحجز في قاعدة البيانات
    Route::get('/booking-details/{type}/{id}', [BookingController::class, 'getBookingDetails']);
});
Route::post('/bookings/cancel/{type}/{id}', [BookingController::class, 'cancelBooking']);
Route::post('/user/change-password', [AuthController::class, 'changePassword']);
Route::post('/support/contact', [SupportController::class, 'sendInquiry']);


Route::middleware('auth:sanctum')->group(function () {
    // رابط إرسال الدعم الفني
    Route::post('/support/contact', [SupportController::class, 'sendInquiry']);
});
Route::get('/currencies', [CurrencyController::class, 'index']);
Route::middleware('auth:sanctum')->post('/user/update-currency', [CurrencyController::class, 'updatePrimaryCurrency']);


// لجلب القائمة (مفتوح للكل)
Route::get('/languages', [LanguageController::class, 'index']);

// لتحديث اختيار المستخدم (محمي بـ Token)
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/user/update-language', [LanguageController::class, 'updateLanguage']);
});


Route::middleware('auth:sanctum')->group(function () {
    // جلب الإعدادات
    Route::get('/notification-settings', [NotificationSettingController::class, 'getSettings']);
    
    // تحديث إعداد معين
    Route::post('/notification-settings/update', [NotificationSettingController::class, 'updateSetting']);
});


// لا يحتاج توكن (غالباً العروض عامة) أو حطه داخل الـ middleware إذا بدك
Route::get('/promotions', [PromotionController::class, 'index']);
Route::post('/process-payment', [PaymentController::class, 'processPayment']);


// راوت جلب تفاصيل الجولة (GET)
Route::get('/tours', [TourController::class, 'getAllTours']);
Route::get('/tours/{id}', [TourController::class, 'getTourDetails']);

// راوت الحجز الفعلي وإصدار التذكرة (POST)
Route::post('/tours/book', [TourController::class, 'bookTourTicket']);

});

Route::post('/tours/custom', [TourController::class, 'createUserCustomTour']);

// راوت جلب الإشعارات للمستخدم الحالي (GET)
Route::get('/notifications', [NotificationController::class, 'getUserNotifications']);

// راوت تحويل الإشعارات إلى مقروءة بالكامل (POST)
Route::post('/notifications/mark-read', [NotificationController::class, 'markAllAsRead']);


// راوت لإرسال تقييم جديد (POST)
Route::post('/reviews', [ReviewController::class, 'storeReview']);

// راوت لجلب تقييمات مكان معين (GET)
Route::get('/reviews', [ReviewController::class, 'getReviews']);



Route::post('/register/business', [BusinessProfileController::class, 'registerBusiness']);
Route::middleware('auth:sanctum')->group(function () {
    // راوت تحديث بيانات الملف التجاري الشامل
    Route::post('/business/profile/update-all', [BusinessProfileController::class, 'updateFullProfile']);
});
Route::middleware('auth:sanctum')->group(function () {
    
    // راوت تسجيل الخروج للتاجر
    Route::post('/business/logout', [BusinessProfileController::class, 'logout']);
    
});
Route::middleware('auth:sanctum')->group(function () {
    
    // 1. راوت جلب الإحصائيات والتقييمات مقسمة الجاهزة للرسم بالواجهات (GET)
    Route::get('/business/reviews', [ReviewController::class, 'getHotelReviews']);
    
    // 2. راوت الرد على تقييم معين أو تعديله (POST) ويمرر رقم التقييم بالرابط
    Route::post('/business/reviews/{id}/reply', [ReviewController::class, 'replyToReview']);

});
Route::middleware('auth:sanctum')->group(function () {
    // هذا الروت هو الأساسي الذي سيعطيكِ التبويبات الأربعة (All, Booking, Reviews, System)
    Route::get('/notifications/tabs', [NotificationController::class, 'getTabsNotifications']);
    
    // باقي الروات الخاصة بكِ (لا تحذفيها)

    Route::post('/notifications/mark-all-as-read', [NotificationController::class, 'markAllAsRead']);
    Route::post('/notifications/{id}/mark-as-read', [NotificationController::class, 'markAsRead']);
});
Route::middleware('auth:sanctum')->group(function () {
    // ... الروات السابقة
    Route::post('/bookings/{id}/update-status', [BookingController::class, 'updateBookingStatus']);
});

Route::get('/business/analytics', [BookingController::class, 'getBusinessAnalytics']);
Route::get('/hotels', [BookingController::class, 'index']);

    // روت إضافة فندق جديد لجهة تجارية
 Route::middleware('auth:sanctum')->group(function () {
    // روت إضافة فندق جديد للجهة التجارية
    Route::post('/hotels/store', [BookingController::class, 'store']);
});
Route::post('/bookings/{id}/update-status', [BookingController::class, 'updateBookingStatus']);
Route::group(['middleware' => ['auth:sanctum']], function () {
    // ضعي الروت هنا بالداخل حتماً لكي يشتغل الـ auth()->id()
    Route::post('/bookings/{id}/messages', [BookingController::class, 'sendMessageToCustomer']);
});
Route::get('/bookings/{id}/invoice-details', [BookingController::class, 'getSingleBookingInvoiceDetails']);
Route::middleware('auth:sanctum')->group(function () {
    // مسار الإحصائيات المتقدمة
    Route::get('/business/advanced-stats', [BookingController::class, 'getBusinessAdvancedStats']);
});
Route::group(['middleware' => ['auth:sanctum']], function () {
    // روت الداشبورد الرئيسي للتاجر
    Route::get('/business/dashboard-overview', [BookingController::class, 'getBusinessDashboardOverview']);
});
Route::group(['middleware' => ['auth:sanctum']], function () {
    // لعرض قائمة العروض (صفحة العروض)
    Route::get('/business/promotions', [PromotionController::class, 'index']);
    
    // لحفظ عرض جديد (واجهة إنشاء عرض)
    Route::post('/business/promotions/store', [PromotionController::class, 'store']);
    
    // لحذف عرض (اختياري، تحتاجه غالباً في الواجهات)
    Route::delete('/business/promotions/delete/{id}', [PromotionController::class, 'destroy']);
});
Route::group(['middleware' => ['auth:sanctum']], function () {
    // جلب قائمة العروض مع الإحصائيات
    Route::get('/business/promotions', [PromotionController::class, 'index']);
    
    // إضافة عرض ترويجي جديد
    Route::post('/business/promotions/store', [PromotionController::class, 'store']);
    Route::get('/promotions', [PromotionController::class, 'indexbusiness']);
});
Route::middleware('auth:sanctum')->group(function () {
    // مسار حجز طاولة جديدة للمطعم
    Route::post('/restaurant/reserve-table', [BookingController::class, 'reserveTable']);
});



Route::middleware('auth:sanctum')->group(function () {
    // روابط نظام المنيو (قائمة الطعام) الجديد والمستقر
    Route::get('/restaurant/meals', [RestaurantMealController::class, 'getMeals']);
    Route::post('/restaurant/meals/save', [RestaurantMealController::class, 'addOrSaveMeal']);
    Route::delete('/restaurant/meals/{id}', [RestaurantMealController::class, 'deleteMeal']);
});