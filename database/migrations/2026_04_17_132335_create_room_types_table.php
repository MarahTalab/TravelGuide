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
        Schema::create('room_types', function (Illuminate\Database\Schema\Blueprint $table) {
            $table->id();
            $table->foreignId('hotel_id')->constrained('hotels')->onDelete('cascade');
            $table->string('name'); 
            $table->decimal('price_per_night', 10, 2);
            $table->integer('capacity'); 
            $table->string('bed_type')->nullable();
            $table->string('room_image')->nullable();
            $table->text('amenities')->nullable(); 
            $table->integer('available_rooms')->default(1);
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
        Schema::dropIfExists('room_types');
    }
};
