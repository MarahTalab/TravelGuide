<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});


Route::group(['prefix' => 'admin'], function () {
    Voyager::routes();
});
Route::get('/run-reminders', function() {
    // استدعاء الكلاس مباشرة وتشغيله
    $command = new \App\Console\Commands\SendBookingReminders();
    $command->handle();
    return "تم تشغيل التذكيرات بنجاح، اذهبي للـ Postman وجربي الـ API الآن!";
});
