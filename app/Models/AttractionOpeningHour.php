<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AttractionOpeningHour extends Model
{
    protected $fillable = [
        'attraction_id', 
        'day_name', 
        'open_time', 
        'close_time'
    ];

    // علاقة عكسية: هذه الساعة تابعة لمعلم واحد
    public function attraction()
    {
        return $this->belongsTo(Attraction::class);
    }
    protected $table = 'attraction_opening_hours'; // تأكدي أن هذا هو اسم الجدول في قاعدة البيانات
}