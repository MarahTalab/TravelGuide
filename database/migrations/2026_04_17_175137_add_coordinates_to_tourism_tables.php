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
    // 1. جدول الوجهات
    Schema::table('destinations', function (Blueprint $table) {
        $table->decimal('lat', 10, 8)->nullable();
        $table->decimal('lng', 11, 8)->nullable();
    });

    // 2. جدول الفنادق
    Schema::table('hotels', function (Blueprint $table) {
        $table->decimal('lat', 10, 8)->nullable();
        $table->decimal('lng', 11, 8)->nullable();
    });

    // 3. جدول المطاعم
    Schema::table('restaurants', function (Blueprint $table) {
        $table->decimal('lat', 10, 8)->nullable();
        $table->decimal('lng', 11, 8)->nullable();
    });
}

public function down()
{
    // لحذف الأعمدة في حال أردت التراجع
    Schema::table('destinations', function ($table) { $table->dropColumn(['lat', 'lng']); });
    Schema::table('hotels', function ($table) { $table->dropColumn(['lat', 'lng']); });
    Schema::table('restaurants', function ($table) { $table->dropColumn(['lat', 'lng']); });
}
};
