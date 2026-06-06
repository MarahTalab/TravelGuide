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
    Schema::create('currencies', function (Blueprint $table) {
        $table->id();
        $table->string('name');    // مثلاً: Syrian Pound
        $table->string('code');    // مثلاً: SYP
        $table->string('symbol');  // مثلاً: ل.س
        $table->decimal('exchange_rate', 15, 6)->default(1.000000); // السعر مقابل الدولار
        $table->boolean('is_active')->default(true);
        $table->timestamps();
    });

    // إضافة الربط في جدول المستخدمين (تعديل جدول موجود)
    Schema::table('users', function (Blueprint $table) {
        $table->foreignId('currency_id')->nullable()->constrained('currencies')->onDelete('set null');
    });
}

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('currencies');
    }
};
