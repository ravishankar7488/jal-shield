<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Support\Facades\Http;

class RazorpayPaymentLinkService
{
    public function ensurePaymentLink(Order $order): Payment
    {
        $payment = $order->payments()
            ->whereIn('status', ['pending', 'paid'])
            ->latest('id')
            ->first();

        if ($payment && $payment->payment_link_id && $payment->payment_link_url) {
            return $payment;
        }

        if (!$payment) {
            $payment = Payment::create([
                'order_id' => $order->id,
                'payment_link_id' => null,
                'payment_link_url' => null,
                'payment_id' => null,
                'amount' => $order->amount,
                'status' => 'pending',
                'paid_at' => null,
            ]);
        }

        $response = Http::withBasicAuth(
            config('services.razorpay.key_id'),
            config('services.razorpay.key_secret')
        )->post('https://api.razorpay.com/v1/payment_links', [
            'amount' => (int) round($order->amount * 100),
            'currency' => 'INR',
            'description' => 'Order Payment #' . $order->order_number,
            'callback_url' => url('/api/razorpay/callback'),
            'callback_method' => 'get',
            'customer' => [
                'name' => $order->customer->name ?? null,
                'contact' => $order->customer->phone ?? null,
            ],
            'notes' => [
                'order_id' => (string) $order->id,
                'order_number' => $order->order_number,
            ],
        ]);

        if (!$response->successful()) {
            throw new \Exception('Failed to generate Razorpay payment link');
        }

        $data = $response->json();

        if (empty($data['id']) || empty($data['short_url'])) {
            throw new \Exception('Razorpay did not return a payment link URL');
        }

        $payment->update([
            'payment_link_id' => $data['id'],
            'payment_link_url' => $data['short_url'],
            'amount' => $order->amount,
            'status' => 'pending',
        ]);

        $order->payment_status = 'pending';
        $order->save();

        return $payment;
    }
}
