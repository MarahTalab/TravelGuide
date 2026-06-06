<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends \TCG\Voyager\Models\User
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
  protected $fillable = [
    'name',
    'email',
    'password',
    'phone',    // تأكد من إضافة هذا
    'address',  // تأكد من إضافة هذا
    'bio',      // تأكد من إضافة هذا
    'avatar',
    'push_notifications',
    'trip_updates',
    'promotions',
    'currency_id',
];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];
public function language()
{
    return $this->belongsTo(Language::class, 'language_id');
}
    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];
    // داخل ملف User.php
 
public function bookings() { return $this->hasMany(Booking::class); }
public function favorites() { return $this->hasMany(Favorite::class); }
public function reviews() { return $this->hasMany(Review::class); }
public function notifications() { return $this->hasMany(Notification::class); }

// علاقات الملكية (للتاجر)
public function hotels() { return $this->hasMany(Hotel::class); }
public function restaurants() { return $this->hasMany(Restaurant::class); }
public function cars() { return $this->hasMany(Car::class); } // الربط مع السيارات هنا
public function trips() { return $this->hasMany(Trip::class); }
public function destination() {
    return $this->belongsTo(Destination::class);
}

// لجلب كل حجوزات المعالم الخاصة بهذا اليوزر
public function attractionBookings()
{
    return $this->hasMany(AttractionBooking::class);
}
// كل مستخدم من نوع بزنس يملك ملف منشأة تجارية واحد
public function businessProfile()
{
    return $this->hasOne(BusinessProfile::class, 'user_id');
}
}
