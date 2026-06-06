<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attraction extends Model
{
    // المعلم الواحد له الكثير من الحجوزات
    public function bookings()
    {
        return $this->hasMany(AttractionBooking::class, 'attraction_id');
    }

   
    // المعلم الواحد يمكن أن يكون في مفضلة الكثير من المستخدمين
    public function favoritedBy()
    {
        return $this->hasMany(Favorite::class, 'attraction_id');
    }

public function opening_hours()
{
    // تأكدي أن اسم الكلاس AttractionOpeningHour صحيح
    return $this->hasMany(AttractionOpeningHour::class, 'attraction_id');
}

public function reviews()
{
    // تأكدي أن اسم الموديل Review موجود
    return $this->hasMany(Review::class, 'attraction_id');
}
}
