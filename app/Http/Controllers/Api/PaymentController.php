<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Warranty;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class PaymentController
{
    public function updatePayment(Request $request, $payment_link)
    {
        $request->validate([
            'status' => 'required|in:pending,paid,failed',
            'payment_id' => 'nullable|string',
        ]);

        $payment = Payment::where('payment_link_id', $payment_link)->first();

        if (!$payment) {
            return response()->json([
                'message' => 'Payment not found',
            ], 404);
        }

        $order = Order::find($payment->order_id);

        $payment->status = $request->status;
        $payment->payment_id = $request->payment_id ?? $payment->payment_id;
        $payment->paid_at = $request->status === 'paid' ? now() : null;
        $payment->save();

        if ($order) {
            $order->payment_status = $request->status;

            if ($request->status === 'paid' && in_array($order->status, ['installation_completed', 'payment_pending'])) {
                $order->status = 'completed';
            }

            $order->save();
        }

        return response()->json([
            'message' => 'Payment updated successfully',
            'payment' => $payment,
            'order' => $order,
        ]);
    }

    public function callback(Request $request)
    {
        $linkId = $request->razorpay_payment_link_id;
        $paymentId = $request->razorpay_payment_id;
        $status = $request->razorpay_payment_link_status;

        $payment = Payment::where('payment_link_id', $linkId)->first();

        if (!$payment) {
            return "Payment not found";
        }

        $order = Order::find($payment->order_id);

        if ($status == 'paid') {
            $payment->payment_id = $paymentId;
            $payment->status = 'paid';
            $payment->paid_at = now();
            $payment->save();

            $order->payment_status = 'paid';
            if (in_array($order->status, ['installation_completed', 'payment_pending'])) {
                $order->status = 'completed';
            }
            $order->save();

            if (!$order->warranty) {
                Warranty::create([
                    'order_id' => $order->id,
                    'warranty_number' => 'WAR-' . strtoupper(uniqid()),
                    'start_date' => now()->toDateString(),
                    'end_date' => now()->addYear()->toDateString(),
                    'status' => 'active',
                ]);
            }

            return view("payment_callback");
        } else {
            $payment->status = 'failed';
            $payment->save();

            $order->payment_status = 'failed';
            $order->save();

            return "Payment Failed ❌";
        }
    }
}
