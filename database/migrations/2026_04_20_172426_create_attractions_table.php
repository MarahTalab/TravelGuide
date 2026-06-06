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
 Schema::create('attractions', function (Blueprint $table) {
    $table->id();
    $table->string('name'); 
    $table->text('description'); 
    $table->string('location'); 
    $table->string('opening_hours'); // "09:00 AM - 10:00 PM"
    $table->decimal('latitude', 10, 8); 
    $table->decimal('longitude', 11, 8);
    $table->decimal('adult_price', 8, 2); // سعر تذكرة البالغ
    $table->decimal('child_price', 8, 2); // سعر تذكرة الطفل
    $table->decimal('senior_price', 8, 2); // سعر تذكرة كبار السن
    $table->float('rating_avg')->default(0);
    $table->string('image')->nullable();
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
        Schema::dropIfExists('attractions');
    }
};
