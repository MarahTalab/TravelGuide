<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use TCG\Voyager\Traits\Translatable; // سطر الاستدعاء
class Favorite extends Model
{
    protected $guarded = [];
    protected $fillable = ['user_id', 'hotel_id', 'restaurant_id', 'car_id', 'place_id', 'attraction_id'];

    // علاقة مع المستخدم
    public function user() {
        return $this->belongsTo(User::class);
    }
public function place() {
        return $this->belongsTo(Place::class);
    }

    // علاقة مع الفندق
    public function hotel() {
        return $this->belongsTo(Hotel::class);
    }

    // علاقة مع المطعم
    public function restaurant() {
        return $this->belongsTo(Restaurant::class);
    }

    // علاقة مع السيارة
    public function car() {
        return $this->belongsTo(Car::class);
    }
    public function attraction()
    {
        return $this->belongsTo(Attraction::class, 'attraction_id');
    }
    use Translatable; // تفعيل الميزة

    // الحقول التي ستظهر لها أيقونات اللغات الخمس في Voyager
    protected $translatable = ['name', 'description', 'address']; 
}