<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use TCG\Voyager\Traits\Translatable; // سطر الاستدعاء
class RoomType extends Model
{
    use HasFactory;
    use Translatable; // تفعيل الميزة
    
    protected $guarded = []; // للسماح بإدخال البيانات
// داخل كلاس RoomType
public function hotel()
{
    return $this->belongsTo(Hotel::class, 'hotel_id');
}
    // الحقول التي ستظهر لها أيقونات اللغات الخمس في Voyager
    protected $translatable = ['name', 'description', 'address'];

    
}
