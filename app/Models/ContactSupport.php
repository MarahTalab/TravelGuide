<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContactSupport extends Model
{
    use HasFactory;
    protected $fillable = ['user_id', 'category', 'subject', 'message', 'status'];

// علاقة عكسية: الرسالة تنتمي لمستخدم
public function user() {
    return $this->belongsTo(User::class);
}
}
