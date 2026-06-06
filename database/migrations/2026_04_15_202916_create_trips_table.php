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
       Schema::create('trips', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->text('description')->nullable();
    $table->decimal('cost', 10, 2); // السعر
    $table->integer('stars')->default(5);
    $table->string('email')->nullable();
    $table->text('imgs')->nullable(); // صور الرحلة
    
    // أعمدة إضافية للرحلات
    $table->date('start_date');
    $table->date('end_date');
    $table->integer('max_capacity')->default(20); // السعة القصوى
    $table->string('meeting_point')->nullable();
    $table->text('included_services')->nullable(); // الخدمات المشمولة
    
    // أعمدة الربط
    $table->foreignId('destination_id')->constrained()->onDelete('cascade'); // الوجهة
    $table->foreignId('user_id')->constrained()->onDelete('cascade'); // المنظم (Business)

    $table->boolean('is_active')->default(true);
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
        Schema::dropIfExists('trips');
    }
};
