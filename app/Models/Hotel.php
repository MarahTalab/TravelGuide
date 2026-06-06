<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use TCG\Voyager\Traits\Translatable; // سطر الاستدعاء

class Hotel extends Model
{
    protected $fillable = ['name', 'description', 'stars', 'lat', 'lng','cost_per_night','business_profile_id',];
    use HasFactory;
    
    public function destination() { return $this->belongsTo(Destination::class); }
public function owner() { return $this->belongsTo(User::class, 'user_id'); }

// علاقات Polymorphic (متعددة الأشكال) للتقييم والمفضلة والحجز
public function reviews() { return $this->morphMany(Review::class, 'reviewable'); }
public function favorites() { return $this->morphMany(Favorite::class, 'favoritable'); }
public function bookings() { return $this->morphMany(Booking::class, 'bookable'); }
// داخل كلاس Hotel
public function roomTypes()
{
    // تأكد أن اسم الموديل هو RoomType 
    // وأن جدول room_types يحتوي على hotel_id
    return $this->hasMany(RoomType::class, 'hotel_id');
}
use Translatable; // تفعيل الميزة

    // الحقول التي ستظهر لها أيقونات اللغات الخمس في Voyager
    protected $translatable = ['name', 'description', 'address']; 
    
    protected $guarded = [];
    public function businessProfile()
{
    return $this->belongsTo(\App\Models\BusinessProfile::class, 'business_profile_id');
}
}
