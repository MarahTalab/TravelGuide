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
    Schema::create('restaurant_tables', function (Blueprint $table) {
        $table->id();
        
        // 💡 الربط بجدول الملف التجاري (المطعم)
        // تأكدي من مسمى العمود والجدول ليتطابق مع مشروعك (هنا افترضنا أن الجدول اسمه business_profiles)
        $table->foreignId('business_profile_id')
              ->constrained('business_profiles')
              ->onDelete('cascade'); 
        
        $table->string('table_number'); // مسمى الطاولة مثل: T1, Table 2, Outdoor-5
        $table->integer('capacity');    // سعة الطاولة: 2, 4, 6 أشخاص
        $table->string('zone')->default('Indoor'); // موقع الطاولة (Indoor / Outdoor / Rooftop) لتغذية شاشتك
        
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
        Schema::dropIfExists('restaurant_tables');
    }
};
