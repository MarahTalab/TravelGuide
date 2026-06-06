<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use TCG\Voyager\Traits\Translatable; // سطر الاستدعاء
class Place extends Model
{
    use HasFactory;
    use Translatable; // تفعيل الميزة

    // الحقول التي ستظهر لها أيقونات اللغات الخمس في Voyager
    protected $translatable = ['name', 'description', 'address']; 
    
    protected $guarded = [];

    public function category() {
        return $this->belongsTo(Category::class);
    }

    public function hotel() {
        return $this->hasOne(Hotel::class, 'place_id');
    }
}
