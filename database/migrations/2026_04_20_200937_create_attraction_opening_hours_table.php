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
    Schema::create('attraction_opening_hours', function (Blueprint $table) {
        $table->id();
        // الربط مع جدول المعالم
        $table->unsignedBigInteger('attraction_id'); 
        
        $table->string('day_name');     // اسم اليوم (Monday, Tuesday...)
        $table->string('open_time');    // وقت الفتح (09:00 AM)
        $table->string('close_time');   // وقت الإغلاق (10:00 PM)
        
        $table->timestamps();

        // ربط مفتاح أجنبي لضمان عدم حذف المعلم وبقاء ساعاته
        $table->foreign('attraction_id')->references('id')->on('attractions')->onDelete('cascade');
    });
}

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('attraction_opening_hours');
    }
};
