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
    Schema::create('languages', function (Blueprint $table) {
        $table->id();
        $table->string('name');         // مثل: Arabic
        $table->string('native_name');  // مثل: العربية
        $table->string('code')->unique(); // مثل: ar
        $table->string('flag')->nullable(); // مسار صورة العلم
        $table->boolean('is_active')->default(true);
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
        Schema::dropIfExists('languages');
    }
};
