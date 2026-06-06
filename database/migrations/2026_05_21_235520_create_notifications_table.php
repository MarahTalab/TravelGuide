<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // اليوزر المستهدف بالإشعار
            $table->foreignId('tour_booking_id')->nullable()->constrained()->onDelete('cascade'); // ربط الإشعار بالحجز مباشرة للتذكير
            $table->unsignedBigInteger('hotel_booking_id')->nullable()->after('tour_booking_id');
        $table->unsignedBigInteger('restaurant_booking_id')->nullable()->after('hotel_booking_id');
            $table->string('title');
                    // عنوان الإشعار (مثال: ⏰ تذكير بموعد رحلتك غداً!)
           
           $table->unsignedBigInteger('business_profile_id')->nullable();
                    $table->text('body');           // نص الإشعار التفصيلي
            $table->string('type');         // نوع الإشعار (reminder, confirmation)
            $table->timestamp('read_at')->nullable(); // لمعرفة هل قرأ اليوزر الإشعار أم لا
            $table->timestamps();   
                    // تاريخ ووقت إنشاء الإشعار (ومنها يحسب الفروينت 5m ago)
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifications');
        Schema::table('notifications', function (Blueprint $table) {
        $table->dropColumn(['hotel_booking_id', 'restaurant_booking_id']);
        Schema::table('notifications', function (Blueprint $table) {
        $table->dropColumn(['hotel_booking_id', 'restaurant_booking_id', 'type', 'business_profile_id', 'title', 'body']);
    });
    });
    }
};