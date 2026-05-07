<?php

namespace App\Http\Controllers\Api;

// use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Order;
use App\Models\Customer;
use App\Models\Installation;
use App\Models\Payment;
use App\Models\Warranty;
use App\Services\RazorpayPaymentLinkService;
use Illuminate\Support\Facades\Http;


class OrderController
{
    public function store(Request $request)
    {
        $request->validate([
            'order_number' => 'required|string|unique:orders,order_number',
            'customer_id' => 'required|exists:customers,id',
            'product_type' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'status' => 'nullable|in:created,installation_started,installation_completed,payment_pending,completed',
            'payment_status' => 'nullable|in:pending,paid,failed',
        ]);

        $customer = Customer::where('id', $request->customer_id)
            ->where('created_by_partner_id', $request->user()->id)
            ->first();

        if (!$customer) {
            return response()->json([
                'message' => 'Customer not found for this partner'
            ], 403);
        }

        $order = Order::create([
            'order_number' => $request->order_number,
            'partner_id' => $request->user()->id,
            'customer_id' => $request->customer_id,
            'product_type' => $request->product_type,
            'amount' => $request->amount,
            'status' => $request->status ?? 'created',
            'payment_status' => $request->payment_status ?? 'pending',
        ]);

        $installation = Installation::create([
            'order_id' => $order->id,
            'started_at' => null,
            'completed_at' => null,
            'before_image' => null,
            'after_image' => null,
            'remarks' => null,
            'status' => 'started',
        ]);

        return response()->json([
            'message' => 'Order and installation created successfully',
            'order' => $order,
            'installation' => $installation,
        ], 201);
    }

    public function updateStatus(Request $request, $id, RazorpayPaymentLinkService $paymentLinkService)
    {
        $request->validate([
            'status' => 'required|in:created,installation_started,installation_completed,payment_pending,completed',
        ]);

        try {
            $data = DB::transaction(function () use ($request, $id) {

                $order = Order::where('id', $id)
                    ->where('partner_id', $request->user()->id)
                    ->first();

                if (!$order) {
                    return null;
                }

                if ($request->status == "completed" && $order->payment_status != "paid") {

                    return redirect()->back()
                        ->with('error', 'Order cannot be marked as completed until payment is paid.');
                }
                $installation = $order->installation;

                // 🔹 INSTALLATION LOGIC
                if ($installation) {
                    if ($request->status === 'installation_started') {
                        $installation->status = 'started';
                        $installation->completed_at = null;

                        if (!$installation->started_at) {
                            $installation->started_at = now();
                        }

                        $installation->save();
                    }

                    if (in_array($request->status, ['installation_completed', 'payment_pending', 'completed'])) {
                        $installation->status = 'completed';

                        if (!$installation->started_at) {
                            $installation->started_at = now();
                        }

                        if (!$installation->completed_at) {
                            $installation->completed_at = now();
                        }

                        $installation->save();
                    }
                }

                //  PAYMENT LOGIC
                if (
                    in_array($request->status, ['installation_completed', 'payment_pending', 'completed'])
                    && !$order->payments()->where('status', 'paid')->exists()
                ) {
                    $order->loadMissing('customer');
                    $paymentLinkService->ensurePaymentLink($order);
                }

                // 🔹 ORDER STATUS UPDATE
                
                $order->status = $request->status;
                $order->save();

                // 🔹 WARRANTY LOGIC
                if ($request->status === 'completed' && $order->payment_status === 'paid') {
                    if (!$order->warranty) {
                        Warranty::create([
                            'order_id' => $order->id,
                            'warranty_number' => 'WAR-' . strtoupper(uniqid()),
                            'start_date' => now()->toDateString(),
                            'end_date' => now()->addYear()->toDateString(),
                            'status' => 'active',
                        ]);
                    }
                }

                $order->load(['installation', 'payments', 'warranty']);

                return [
                    'order' => $order,
                    'installation' => $order->installation,
                    'payments' => $order->payments,
                    'warranty' => $order->warranty,
                ];
            });

            if (!$data) {
                return response()->json([
                    'message' => 'Order not found for this partner'
                ], 404);
            }

            return response()->json([
                'message' => 'Order status updated successfully',
                'data' => $data
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => $e->getMessage()
            ], 400);
        }
    }

    public function index(Request $request)
    {
        $orders = Order::with([
            'customer',
            'installation',
            'warranty',
            'payments'
        ])
            ->where('partner_id', $request->user()->id)
            ->latest('id')
            ->get();

        return response()->json([
            'message' => 'Orders fetched successfully',
            'orders' => $orders
        ]);
    }

    public function show(Request $request, $id)
    {
        $order = Order::where('id', $id)
            ->where('partner_id', $request->user()->id)
            ->with(['customer', 'installation', 'warranty', 'payments'])
            ->first();

        if (!$order) {
            return response()->json([
                'message' => 'Order not found'
            ], 404);
        }

        return response()->json([
            'message' => 'Order fetched successfully',
            'order' => $order
        ]);
    }
}
