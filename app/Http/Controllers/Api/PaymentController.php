<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Payment;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    public function processPayment(Request $request)
    {
        $rules = [
            'booking_id'     => 'required|integer',
            'booking_type'   => 'required|string', 
            'amount'         => 'required|numeric',
            'payment_method' => 'required|string', 
        ];

        if (in_array($request->payment_method, ['credit_card', 'debit_card'])) {
            $rules['card_number']      = 'required|digits:16';
            $rules['card_holder_name'] = 'required|string';
            $rules['expiry_date']      = 'required|string'; 
            $rules['cvv']              = 'required|digits:3';
        }

        $request->validate($rules);

        switch ($request->payment_method) {
            case 'credit_card':
            case 'debit_card':
                return $this->handleCardPayment($request);
            case 'paypal':
                return $this->handlePayPalPayment($request);
            default:
                return $this->handleMobileWalletPayment($request);
        }
    }

    private function handleCardPayment($request) {
        return $this->saveAndResponse($request, 'Payment Successful via Card');
    }

    private function handlePayPalPayment($request) {
        return $this->saveAndResponse($request, 'Payment Successful via PayPal');
    }

    private function handleMobileWalletPayment($request) {
        return $this->saveAndResponse($request, 'Payment Successful via Wallet');
    }

    private function saveAndResponse($request, $message) {
        $transactionId = 'PAY-' . strtoupper(Str::random(12));

        $payment = Payment::create([
            'user_id'        => auth()->id() ?? 5,
            'booking_id'     => $request->booking_id,
            'booking_type'   => $request->booking_type,
            'amount'         => $request->amount,
            'payment_method' => $request->payment_method,
            'transaction_id' => $transactionId,
            'status'         => 'completed',
        ]);

        // استدعاء الدالة التي كانت تسبب الخطأ
        $this->updateBookingStatus($request->booking_id, $request->booking_type);

        return response()->json([
            'status'  => true,
            'message' => $message,
            'data'    => $payment
        ]);
    }

    // هذه هي الدالة التي كانت مفقودة في الكود السابق
    private function updateBookingStatus($id, $type) 
    {
        if ($type == 'Restaurant') {
            \App\Models\RestaurantBooking::where('id', $id)->update(['status' => 'paid']);
        } elseif ($type == 'Hotel') {
            // تأكدي أن اسم الموديل عندك هو RoomBooking أو غيريه حسب مشروعك
            \App\Models\RoomBooking::where('id', $id)->update(['status' => 'paid']);
        }
    }
} 