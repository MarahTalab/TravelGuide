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
        Schema::create('destinations', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->string('slug')->unique(); // رابط صديق لمحركات البحث
    $table->string('country');
    $table->text('description')->nullable();
    $table->string('email')->nullable();
    
    $table->integer('stars')->default(5);
    $table->string('cost_avg')->nullable(); // مثال: "$$$" أو "متوسط"
    
    $table->text('imgs')->nullable(); // صور الوجهة
    $table->string('best_time_to_visit')->nullable();
    
    $table->boolean('is_trending')->default(false);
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
        Schema::dropIfExists('destinations');
    }
};
