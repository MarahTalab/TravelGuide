<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RestaurantMeal extends Model
{
    use HasFactory;

    protected $table = 'restaurant_meals';

    protected $fillable = [
        'business_profile_id',
        'name',
        'category',
        'price'
    ];

    // الوجبة تنتمي لملف تجاري (مطعم) واحد
    public function businessProfile()
    {
        return $this->belongsTo(BusinessProfile::class, 'business_profile_id');
    }
}