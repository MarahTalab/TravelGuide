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
    Schema::create('restaurant_bookings', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
        $table->foreignId('restaurant_id')->constrained('restaurants')->onDelete('cascade');
        
        // بيانات الواجهة
        $table->date('date');           // للتاريخ: 24 Apr 2026
        $table->time('time');           // للوقت: 12:30 PM
        $table->integer('guests_count'); // لعدد الضيوف: 4 guests
        $table->string('seating_area');  // منطقة الجلوس: Bar, Indoor, Outdoor
        $table->string('occasion')->nullable(); // المناسبة: Birthday, Date Night
        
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
        Schema::dropIfExists('restaurant_bookings');
    }
};
