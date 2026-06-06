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
        Schema::create('cars', function (Blueprint $table) {
    $table->id();
    $table->string('name'); // اسم الطراز
    $table->string('brand'); // الماركة
    $table->integer('model_year'); // سنة الصنع
    $table->enum('transmission', ['manual', 'automatic'])->default('automatic');
    $table->integer('seats')->default(4); // عدد الركاب
    
    $table->decimal('cost_per_day', 8, 2); // السعر اليومي
    $table->integer('stars')->default(0);
    $table->string('email')->nullable(); // بريد التواصل
    $table->text('description')->nullable();
    $table->text('imgs')->nullable(); // صور السيارة
    
    // أعمدة الربط
    $table->foreignId('user_id')->constrained()->onDelete('cascade'); // صاحب مكتب التأجير
    $table->foreignId('destination_id')->nullable()->constrained()->onDelete('set null'); // موقع السيارة

    $table->boolean('is_available')->default(true);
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
        Schema::dropIfExists('cars');
    }
};
