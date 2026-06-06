<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Promotion extends Model
{
    use HasFactory;
    protected $fillable = [
        'title', 
        'description', 
        'discount_value', 
        'code', 
        'expiry_date', 
        'is_active',
        'business_profile_id', 
        'start_date',          
        'usage_count'          
    ];
}
