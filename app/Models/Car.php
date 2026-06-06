<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use TCG\Voyager\Traits\Translatable; // سطر الاستدعاء
class Car extends Model
{
    use HasFactory;
    public function destination() { return $this->belongsTo(Destination::class); }
public function owner() { return $this->belongsTo(User::class, 'user_id'); }

// علاقات Polymorphic (متعددة الأشكال) للتقييم والمفضلة والحجز
public function reviews() { return $this->morphMany(Review::class, 'reviewable'); }
public function favorites() { return $this->morphMany(Favorite::class, 'favoritable'); }
public function bookings() { return $this->morphMany(Booking::class, 'bookable'); }
use Translatable; // تفعيل الميزة

    // الحقول التي ستظهر لها أيقونات اللغات الخمس في Voyager
    protected $translatable = ['name', 'description', 'address']; 
    
    protected $guarded = [];
}
