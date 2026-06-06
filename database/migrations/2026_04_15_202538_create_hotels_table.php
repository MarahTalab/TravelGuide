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
    Schema::create('hotels', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->decimal('cost_per_night', 8, 2); // السعر
    $table->integer('stars')->default(3);
    $table->string('email')->unique();
    $table->string('phone')->nullable(); // هاتف الفندق
    $table->text('description')->nullable();
    $table->text('imgs')->nullable(); // سيستخدمه Voyager لرفع الصور المتعددة
    
    // أعمدة الربط الهامة:
    $table->foreignId('destination_id')->constrained()->onDelete('cascade'); // مرتبط بجدول الوجهات
    $table->foreignId('user_id')->constrained()->onDelete('cascade'); // صاحب المنشأة (Business)
    
    $table->boolean('is_featured')->default(false); // هل هو فندق مميز ليظهر في الصفحة الأولى؟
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
        Schema::dropIfExists('hotels');
    }
};
