<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BusinessProfile extends Model
{
    use HasFactory;

    // الحقول المسموح بتعبئتها جماعياً (Mass Assignment)
    protected $fillable = [
        'user_id', 'business_name', 'business_type', 'tax_number', 
        'bio', 'public_email', 'phone_number', 'website', 
        'address', 'price_range', 'registration_cost', 'stars', 'logo', 'imgs', 'is_verified',
        'amenities',    
        'working_hours','description'
    ];

    // تحويل حقل الصور تلقائياً من JSON إلى مصفوفة (Array) والعكس
    
protected $casts = [
        'imgs'          => 'array',
        'amenities'     => 'array', //  تحويل تلقائي من وإلى مصفوفة
        'working_hours' => 'array', //  تحويل تلقائي من وإلى مصفوفة
        'is_verified'   => 'boolean'
    ];
    //  كل ملف منشأة ينتمي إلى مستخدم واحد (User)
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    // الفندق يملك العديد من التقييمات
public function reviews()
{
    return $this->hasMany(Review::class, 'business_profile_id');
}
public function hotel()
{
    return $this->hasOne(\App\Models\Hotel::class, 'business_profile_id');
}

public function restaurant()
{
    return $this->hasOne(\App\Models\Restaurant::class, 'business_profile_id');
}
public function tables()
{
    return $this->hasMany(RestaurantTable::class, 'business_profile_id');
}
public function restaurantMeals()
{
    return $this->hasMany(RestaurantMeal::class, 'business_profile_id');
}
}