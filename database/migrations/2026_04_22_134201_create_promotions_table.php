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
        Schema::create('promotions', function (Blueprint $table) {
            $table->id();
            
            // الأعمدة القديمة (كما هي)
            $table->string('title');           // مثلاً: Welcome Offer
            $table->text('description');       // Get 20% off on your first trip
            $table->string('discount_value');  // مثلاً: 20% OFF
            $table->string('code');            // مثلاً: WELCOME20
            $table->date('expiry_date');       // تاريخ الانتهاء
            $table->boolean('is_active')->default(true);
            
 // للربط مع التاجر
            $table->date('start_date')->nullable();                       // تاريخ البدء
            $table->integer('usage_count')->default(0);                  // عدد الاستخدامات
           
        // إضافة الأعمدة الجديدة
        $table->foreignId('business_profile_id')->after('id')->constrained()->onDelete('cascade');
        $table->string('code')->after('discount_value')->unique();
        $table->renameColumn('expiry_date', 'end_date'); // تغيير اسم العمود القديم ليتناسب مع التعديل
        $table->date('start_date')->after('discount_value'); // إضافة تاريخ البدء
        $table->integer('usage_count')->default(0)->after('end_date');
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
        Schema::dropIfExists('promotions');
        Schema::table('promotions', function (Blueprint $table) {
        // في حال احتجتِ للتراجع (Down)
        $table->dropForeign(['business_profile_id']);
        $table->dropColumn(['business_profile_id', 'code', 'start_date', 'usage_count']);
        $table->renameColumn('end_date', 'expiry_date');
    });
    }
};