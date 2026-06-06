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
        Schema::create('restaurants', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->string('cuisine_type')->nullable(); // نوع المطبخ
    $table->enum('cost_category', ['low', 'medium', 'high'])->default('medium'); // فئة السعر
    $table->integer('stars')->default(0);
    $table->string('email')->nullable();
    $table->string('phone')->nullable();
    $table->text('address')->nullable();
    $table->text('description')->nullable();
    $table->text('imgs')->nullable(); // لتخزين مسارات الصور (متوافق مع Voyager)
    
    // أعمدة الربط الخارجية
    $table->foreignId('destination_id')->constrained()->onDelete('cascade'); // في أي مدينة؟
    $table->foreignId('user_id')->constrained()->onDelete('cascade'); // من التاجر المسؤول عنه؟

    $table->string('opening_hours')->nullable();
    $table->time('opening_time')->nullable();
        $table->time('closing_time')->nullable();
        $table->json('seating_options')->nullable(); // لتخزين Indoor, Outdoor
        $table->json('occasions')->nullable();
    $table->boolean('is_halal')->default(true); 
    // ميزة إضافية للدليل السياحي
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
        Schema::dropIfExists('restaurants');
    }
};
