<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AttractionBooking extends Model
{
  protected $fillable = [
    'user_id', 'attraction_id', 'visit_date', 'selected_session',
    'adult_qty', 'child_qty', 'senior_qty', 
    'lead_full_name', 'lead_email', 'lead_phone',
    'subtotal', 'service_fee', 'total_price', 'status','booking_ref'
];

    // علاقة لجلب بيانات المعلم السياحي المرتبط بهذا الحجز
    public function attraction()
    {
        return $this->belongsTo(Attraction::class);
    }

    // علاقة لجلب بيانات المستخدم الذي قام بالحجز
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}