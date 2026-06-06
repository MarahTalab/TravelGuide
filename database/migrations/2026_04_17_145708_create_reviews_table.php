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
    Schema::create('reviews', function (Blueprint $table) {
        $table->id();
        
        // --- العلاقات ---
        // من هو الشخص الذي قام بالتقييم؟
        $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); 
        
        // ربط التقييم بالخدمات (نستخدم nullable لأن التقييم يكون لواحد منها فقط في كل مرة)
        $table->foreignId('tour_id')->nullable()->constrained('tours')->onDelete('cascade');
        $table->foreignId('hotel_id')->nullable()->constrained('hotels')->onDelete('cascade');
        $table->foreignId('restaurant_id')->nullable()->constrained('restaurants')->onDelete('cascade');
        $table->foreignId('car_id')->nullable()->constrained('cars')->onDelete('cascade');
$table->integer('attraction_id'); // ربط مع المعلم
  $table->foreignId('business_profile_id')->nullable()->after('user_id')->constrained('business_profiles')->onDelete('cascade');
            
            // 2. إضافة حقل الرد الخاص بالجهة التجارية
            $table->text('reply')->nullable()->after('comment');
    $table->float('rating'); // عدد النجوم (1-5)
    $table->text('comment')->nullable(); // نص التعليق
        // --- بيانات التقييم ---
        // عدد النجوم (1-5)
       
        
        // حالة التقييم (لمراجعة الأدمن)
        $table->boolean('is_approved')->default(0); 
        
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
        Schema::dropIfExists('reviews');
        $table->dropForeign(['business_profile_id']);
            $table->dropColumn(['business_profile_id', 'reply']);
    }
};
