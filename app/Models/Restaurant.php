<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use TCG\Voyager\Traits\Translatable; // سطر الاستدعاء
class Restaurant extends Model
{
    use HasFactory;
    protected $fillable = ['name', 'description', 'stars', 'lat', 'lng', 'image', 'location','business_profile_id',];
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
    public function businessProfile()
{
    return $this->belongsTo(\App\Models\BusinessProfile::class, 'business_profile_id');
}

}
