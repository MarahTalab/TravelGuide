<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tour extends Model
{
    // الحقول المسموح بتعبئتها بالتطابق مع جدول الـ Migration
    protected $fillable = ['tour_ref', 'name', 'location', 'description', 'image', 'price'];

    // علاقة الرحلة بالحجوزات التابعة لها (الرحلة الواحدة لها عدة حجوزات)
    public function bookings()
    {
        return $this->hasMany(TourBooking::class);
    }
}