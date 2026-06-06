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
    Schema::create('messages', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('booking_id');   // ربط الرسالة بالحجز
        $table->unsignedBigInteger('sender_id');    // التاجر المرسل
        $table->unsignedBigInteger('receiver_id');  // العميل المستقبل
        $table->text('message');                    // نص الرسالة (fghh)
        $table->boolean('is_read')->default(false); // حالة القراءة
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
        Schema::dropIfExists('messages');
    }
};
