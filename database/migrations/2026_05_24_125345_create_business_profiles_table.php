<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('business_profiles', function (Blueprint $table) {
            $table->id();
            
            //  الربط مع جدول المستخدمين الأساسي (المشترك)
            $table->foreignId('user_id')->unique()->constrained('users')->onDelete('cascade');
            
            // الهوية والبيانات التجارية المطلوبة بالواجهات
            $table->string('business_name');
            $table->enum('business_type', ['hotel', 'restaurant', 'guide_agency']); // تحديد نوع المنشأة
            $table->string('tax_number')->nullable(); // السجل التجاري
            $table->text('bio')->nullable(); // نبذة ووصف المنشأة
            
            //  بيانات التواصل والعناوين
            $table->string('public_email')->nullable();
            $table->string('phone_number')->nullable();
            $table->string('website')->nullable();
            $table->string('address')->nullable();
            
            //  النطاق السعري والتقييم والرسوم
            $table->string('price_range')->nullable(); // مثال: "150 - 500"
            $table->decimal('registration_cost', 8, 2)->default(0); 
            $table->integer('stars')->default(0); // تقييم المنشأة ككل
            
            // المرفقات وشعار المنشأة
            $table->string('logo')->nullable(); 
            $table->json('imgs')->nullable(); // مصفوفة لصور المعرض (الفندق أو المطعم)
            
            // حالة التوثيق من لوحة الإشراف (Admin)
            $table->boolean('is_verified')->default(false); 
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('business_profiles');
    }
};