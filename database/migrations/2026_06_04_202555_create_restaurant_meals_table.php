<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('restaurant_meals', function (Blueprint $table) {
            $table->id();
            
            // ربط الوجبة بالمنشأة التجارية (المطعم)
            $table->unsignedBigInteger('business_profile_id')->nullable();
            
            $table->string('name'); // اسم الوجبة مثل: Grilled Salmon
            $table->string('category'); // التصنيف: Starter, Main, Dessert, Drink, Special
            $table->decimal('price', 8, 2); // السعر
            $table->timestamps();

            // قيد الربط الأجنبي لضمان الحماية
            $table->foreign('business_profile_id')
                  ->references('id')
                  ->on('business_profiles')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('restaurant_meals');
    }
};