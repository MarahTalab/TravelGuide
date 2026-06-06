<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use TCG\Voyager\Traits\Translatable; // سطر الاستدعاء
class Destination extends Model
{
    use HasFactory;
    protected $fillable = ['name', 'description', 'stars', 'lat', 'lng'];
    public function hotels() { return $this->hasMany(Hotel::class); }
public function restaurants() { return $this->hasMany(Restaurant::class); }
public function cars() { return $this->hasMany(Car::class); }
public function trips() { return $this->hasMany(Trip::class); }
public function users() { return $this->hasMany(User::class); } // المستخدمين المقيمين بالمدينة
use Translatable; // تفعيل الميزة

    // الحقول التي ستظهر لها أيقونات اللغات الخمس في Voyager
    protected $translatable = ['name', 'description', 'address']; 
    
    protected $guarded = [];
}
