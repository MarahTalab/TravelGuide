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
    Schema::create('tour_bookings', function (Blueprint $table) {
        $table->id();
        $table->string('ticket_reference')->unique(); // كود التذكرة والـ Barcode للواجهة الأخيرة
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->foreignId('tour_id')->constrained()->onDelete('cascade');
        $table->integer('tickets_count'); // عدد الأشخاص القادم من الـ Counter
        $table->date('booking_date');     // تاريخ الحجز المحدد من واجهة الكاليندر
        $table->decimal('total_paid', 10, 2); // الإجمالي المدفوع بالعملة المحولة
        $table->string('status')->default('active');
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
        Schema::dropIfExists('tour_bookings');
    }
};
