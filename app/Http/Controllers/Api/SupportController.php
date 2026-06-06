<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SupportController extends Controller
{
    public function sendInquiry(Request $request)
{
    // التحقق
    $request->validate([
        'category' => 'required|string',
        'subject'  => 'required|string',
        'message'  => 'required|string',
    ]);

    // التخزين
    $support = \App\Models\ContactSupport::create([
        'user_id'  => auth()->id(), // نأخذ الآي دي من التوكن
        'category' => $request->category,
        'subject'  => $request->subject,
        'message'  => $request->message,
    ]);

    return response()->json([
        'status' => true,
        'message' => 'Your message has been sent successfully!'
    ], 201);
}
}
