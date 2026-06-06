<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use TCG\Voyager\Traits\Translatable;

class Review extends Model
{
    use Translatable;
protected $fillable = ['user_id', 'tour_id', 'hotel_id', 'restaurant_id', 'rating', 'comment','business_profile_id','reply'];
    protected $guarded = [];

    // الحقول التي ستظهر لها أيقونات اللغات الخمس في Voyager
    protected $translatable = ['name', 'description', 'address'];

    // العلاقة مع المستخدم
    public function user() {
        return $this->belongsTo(User::class);
    }
public function businessProfile()
    {
        return $this->belongsTo(BusinessProfile::class, 'business_profile_id');
    }
    
    // العلاقات مع الخدمات
    public function tour() {
        return $this->belongsTo(Tour::class);
    }
    public function hotel() {
        return $this->belongsTo(Hotel::class);
    }

    public function restaurant() {
        return $this->belongsTo(Restaurant::class);
    }

    public function car() {
        return $this->belongsTo(Car::class);
    }
    public function attraction()
    {
        return $this->belongsTo(Attraction::class, 'attraction_id');
    }

}