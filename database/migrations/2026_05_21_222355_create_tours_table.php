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
    Schema::create('tours', function (Blueprint $table) {
        $table->id();
        $table->string('tour_ref')->unique(); // كود الرحلة القابل للنسخ في الواجهة الأولى (مثال: TRP-XYZ)
        $table->string('name');              // اسم الجولة
        $table->string('location');          // الموقع
        $table->text('description');         // الوصف (About)
        $table->string('image')->nullable(); // صورة الغلاف للرحلة
        $table->decimal('price', 10, 2);     // السعر الأساسي بالدولار لكي تحوله دالة الأمان تلقائياً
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
        Schema::dropIfExists('tours');
    }
};
