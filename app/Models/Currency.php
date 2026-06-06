<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Currency extends Model
{
    use HasFactory;
    protected $fillable = ['name', 'code', 'symbol', 'exchange_rate', 'is_active'];

// العلاقة: العملة الواحدة لها مستخدمين كثر
public function users() {
    return $this->hasMany(User::class);
}
}
