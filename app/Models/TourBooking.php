<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TourBooking extends Model
{
    // الحقول المسموح بتعبئتها للحجز والتذكرة
    protected $fillable = ['ticket_reference', 'user_id', 'tour_id', 'tickets_count', 'booking_date', 'total_paid', 'status'];

    // الحجز ينتمي لمستخدم واحد
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // الحجز ينتمي لرحلة (Tour) واحدة
    public function tour()
    {
        return $this->belongsTo(Tour::class);
    }
}