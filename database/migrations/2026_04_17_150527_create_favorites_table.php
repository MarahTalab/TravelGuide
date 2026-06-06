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
    Schema::create('favorites', function (Blueprint $table) {
        $table->id();
        
        // 1. من هو المستخدم الذي أضاف للمفضلة؟
        $table->foreignId('user_id')->constrained('users')->onDelete('cascade');

        // 2. ما هو الشيء الذي تمت إضافته؟ (فندق، مطعم، أو سيارة)
        // نستخدم nullable لأن السجل الواحد يمثل نوعاً واحداً فقط
        $table->foreignId('hotel_id')->nullable()->constrained('hotels')->onDelete('cascade');
        $table->foreignId('restaurant_id')->nullable()->constrained('restaurants')->onDelete('cascade');
        $table->foreignId('car_id')->nullable()->constrained('cars')->onDelete('cascade');
$table->foreignId('place_id')->constrained()->onDelete('cascade');
$table->integer('attraction_id');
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
        Schema::dropIfExists('favorites');
    }
};
