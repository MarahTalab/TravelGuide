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
    Schema::create('contact_supports', function (Blueprint $table) {
        $table->id();
        // الربط مع المستخدم (العلاقة: مستخدم واحد لعدة رسائل)
        $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
        
        $table->string('category'); // التصنيف (dropdown في الموبايل)
        $table->string('subject');  // العنوان
        $table->text('message');    // نص الرسالة
        $table->enum('status', ['pending', 'in_progress', 'resolved'])->default('pending');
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
        Schema::dropIfExists('contact_supports');
    }
};
