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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            
            // العلاقات الأساسية
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); 
            $table->foreignId('hotel_id')->nullable()->constrained('hotels')->onDelete('set null'); 
            $table->foreignId('room_type_id')->nullable()->constrained('room_types')->onDelete('set null'); 
            $table->foreignId('car_id')->nullable()->constrained('cars')->onDelete('set null'); 
            $table->foreignId('restaurant_id')->nullable()->constrained('restaurants')->onDelete('set null'); 
            
            // 💡 تم تعديل التسمية هنا لـ $table ليتوافق مع باقي الجدول
  

            // التوقيت (فنادق ومطاعم)
            $table->date('check_in')->nullable();         
            $table->date('check_out')->nullable();        
            $table->time('booking_time')->nullable();     

            // التفاصيل
            $table->integer('adults_count')->default(1);
            $table->integer('children_count')->default(0);
            $table->integer('rooms_count')->default(1);
            $table->string('seating_area')->nullable();   
            $table->string('occasion')->nullable();       
            $table->foreignId('currency_id')->nullable()->constrained('currencies');
            
            // التواصل
            $table->string('full_name');
            $table->string('email');
            $table->string('phone');
            $table->text('special_requests')->nullable();

            // الحالة والمالية
            $table->decimal('total_price', 10, 2)->default(0);
            $table->string('status')->default('pending'); 
$table->unsignedBigInteger('restaurant_table_id')->nullable()->after('restaurant_id');

            // 2. إعداد قيد الربط الأجنبي مع جدول الطاولات
            $table->foreign('restaurant_table_id')
                  ->references('id')
                  ->on('restaurant_tables')
                  ->onDelete('set null');
            $table->timestamps();

            // 💡 تم إصلاح المتغير هنا لربط القيد الأجنبي بنجاح
       
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // 💡 الترتيب الصحيح: نقوم بحذف الجدول بأكمله مباشرة إذا أردنا التراجع عن الهجرة
        Schema::dropIfExists('bookings');
        $table->dropForeign(['restaurant_table_id']);
            $table->dropColumn('restaurant_table_id');
    }
};