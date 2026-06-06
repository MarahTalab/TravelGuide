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
    Schema::create('payments', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        
        // نستخدم حقول polymorphic عشان يربط مع أي نوع حجز (فندق أو مطعم)
        $table->unsignedBigInteger('booking_id');
        $table->string('booking_type'); // سيسجل هنا اسم الموديل (مثلاً RestaurantBooking)

        $table->decimal('amount', 10, 2);
        $table->string('currency')->default('USD');
        $table->string('payment_method'); // Credit Card, PayPal, etc.
        $table->string('transaction_id')->unique();
        $table->enum('status', ['pending', 'completed', 'failed'])->default('pending');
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
        Schema::dropIfExists('payments');
    }
};
