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
  public function up(): void
{
    Schema::create('users', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('email')->unique();
        $table->timestamp('email_verified_at')->nullable();
        $table->string('password');
        $table->boolean('push_notification')->default(true); // الإشعارات العامة
        $table->boolean('trip_update')->default(true);       // تحديثات الرحلة
        $table->boolean('promotion')->default(false);
        // الإضافات الخاصة بمشروعك (بدون كلمة after لأن الجدول يُنشأ الآن)
       DB::statement("ALTER TABLE users MODIFY COLUMN role_type ENUM('traveler', 'business', 'admin') DEFAULT 'traveler'");
        // $table->foreignId('destination_id')->nullable()->constrained()->onDelete('set null');
       $table->unsignedBigInteger('destination_id')->nullable();
// امسح السطر الذي يحتوي على constrained() حالياً
        $table->string('phone')->nullable();
$table->string('address')->nullable();
        $table->string('avatar')->nullable(); 
        $table->text('bio')->nullable();
        $table->boolean('is_active')->default(true);

        $table->rememberToken();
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
        DB::statement("ALTER TABLE users MODIFY COLUMN role_type ENUM('traveler', 'business', 'admin') DEFAULT 'traveler'");
        Schema::dropIfExists('users');
    }
};
