<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
  public function up()
{
    Schema::create('attraction_bookings', function (Blueprint $table) {
        $table->id();
        
        // الربط مع الجداول الأخرى
        $table->foreignId('user_id')->constrained()->onDelete('cascade'); // من سجل دخول
        $table->foreignId('attraction_id')->constrained()->onDelete('cascade'); // أي معلم حجز (مثلاً برج إيفل)
        
        // بيانات واجهة Date & Time
        $table->date('visit_date'); 
        $table->string('selected_session'); // Morning, Afternoon, etc.
        
        // بيانات واجهة Tickets (عدد التذاكر)
        $table->integer('adult_qty')->default(0);
        $table->integer('child_qty')->default(0);
        $table->integer('senior_qty')->default(0);
        
        // بيانات واجهة Your Info (Lead Visitor)
        $table->string('lead_full_name');
        $table->string('lead_email');
        $table->string('lead_phone');
        
        // بيانات واجهة Review (الحسابات المالية)
        $table->decimal('subtotal', 10, 2); // مجموع التذاكر قبل الضريبة
        $table->decimal('service_fee', 10, 2); // مبلغ الـ 5%
        $table->decimal('total_price', 10, 2); // المجموع النهائي
        
        // حالة الحجز
        $table->string('status')->default('pending'); // pending, confirmed, cancelled
        
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('attraction_bookings');
    }
};
