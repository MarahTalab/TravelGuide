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
    public function up() {
    Schema::create('places', function (Blueprint $table) {
        $table->id();
        // الربط: هذا العمود هو "الخيط" الذي يربط المكان بتصنيفه
        $table->foreignId('category_id')->constrained('categories')->onDelete('cascade');
        
        $table->string('name'); 
        $table->text('description')->nullable();
        $table->string('image')->nullable(); // لحفظ مسار الصورة
        $table->string('city'); 
        $table->double('rating')->default(0);
        $table->boolean('is_popular')->default(false);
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
        Schema::dropIfExists('places');
    }
};
