<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Models\Partner;
use App\Models\Warranty;
use App\Models\Order;
use App\Models\Customer;
use App\Models\Installation;
use App\Models\Otp;
use App\Services\RazorpayPaymentLinkService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;


//Admin Routes
Route::get('/', function () {
    return view('welcome');
});

Route::get('/admin/login', function () {
    return view('admin-login');
});

Route::post('/admin', function (Request $request) {
    $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    if($request->email == "jalshield@admin.com" && $request->password == "admin123") {
        session(['admin_logged_in' => true]);
        return redirect("/orders");
    }

    return redirect('/admin/login')->withErrors([
        'email' => 'Invalid admin credentials.',
    ])->withInput();
});

Route::get('/admin/logout', function () {
    session()->forget('admin_logged_in');

    return redirect('/');
});

// Route::get('/', function () {

//Partner creation and updation for admin web page
Route::get('/partner/register', function () {
    return view('partner/create-partner');
});

Route::post('/partner/register', function (Request $request) {
    $request->validate([
        'name' => 'required|string|max:255',
        'phone' => 'required|digits:10|unique:partners,phone',
        'email' => 'required|email|unique:partners,email',
        'aadhaar_number' => 'nullable|digits:12|unique:partners,aadhaar_number',
        'company_name' => 'nullable|string|max:255',
        'address' => 'required|string',
        'city' => 'required|string|max:100',
        'state' => 'required|string|max:100',
        'pincode' => 'required|digits:6',
    ]);

    $partner = Partner::create([
        'name' => $request->name,
        'phone' => $request->phone,
        'email' => $request->email,
        'aadhaar_number' => $request->aadhaar_number,
        'company_name' => $request->company_name,
        'address' => $request->address,
        'city' => $request->city,
        'state' => $request->state,
        'pincode' => $request->pincode,
        'status' => 'pending',
    ]);
    return redirect()->back()->with('success', 'Partner created successfully');
});

Route::get('/all-partners', function () {
    $partners = Partner::latest('id')->get();
    return view('partner/all-partners', compact('partners'));
});
                                  
Route::get('/edit-partner/{id}', function ($id) {
    $partner = Partner::findOrFail($id);
    return view('partner/edit-partner', compact('partner'));
});                

Route::post('/update-partner/{id}', function (Request $request, $id) {
    $partner = Partner::findOrFail($id);

    $request->validate([
        'name' => 'required|string|max:255',
        'phone' => 'required|digits:10|unique:partners,phone,' . $partner->id,
        'email' => 'required|email|unique:partners,email,' . $partner->id,
        'aadhaar_number' => 'nullable|digits:12|unique:partners,aadhaar_number,' . $partner->id,
        'company_name' => 'nullable|string|max:255',
        'address' => 'required|string',
        'city' => 'required|string|max:100',
        'state' => 'required|string|max:100',
        'pincode' => 'required|digits:6',
        'status' => 'required|in:pending,approved,rejected',
    ]);

    $partner->update([
        'name' => $request->name,
        'phone' => $request->phone,
        'email' => $request->email,
        'aadhaar_number' => $request->aadhaar_number,
        'company_name' => $request->company_name,
        'address' => $request->address,
        'city' => $request->city,
        'state' => $request->state,
        'pincode' => $request->pincode,
        'status' => $request->status,
    ]);

    return redirect()->back()->with('success', 'Partner updated successfully');
});

//order creation
Route::post('/create-order', function (Request $request) {

    // ✅ Validation
    $request->validate([
        'order_number' => 'required|string|unique:orders,order_number',
        'partner_id' => 'required|exists:partners,id',
        'customer_id' => 'required|exists:customers,id',
        'product_type' => 'required|string|max:255',
        'amount' => 'required|numeric|min:0',
        'status' => 'required|in:created,installation_started,installation_completed,payment_pending,completed',
        'payment_status' => 'required|in:pending,paid,failed',
    ]);

    // ✅ Insert into DB
    $order = Order::create([
        'order_number' => $request->order_number,
        'partner_id' => $request->partner_id,
        'customer_id' => $request->customer_id,
        'product_type' => $request->product_type,
        'amount' => $request->amount,
        'status' => $request->status ?? 'created',
        'payment_status' => $request->payment_status ?? 'pending',
    ]);

    // ✅ Response
    return response()->json([
        'message' => 'Order created successfully',
        'data' => $order
    ]);
});

Route::get('/orders/create', function () {
    $partners = Partner::latest('id')->get();
    $customers = Customer::with('partner')->latest('id')->get();

    return view('orders.create', compact('partners', 'customers'));
});

Route::post('/orders/create', function (Request $request) {
    $request->validate([
        'order_number' => 'required|string|unique:orders,order_number',
        'partner_id' => 'required|exists:partners,id',
        'customer_id' => 'required|exists:customers,id',
        'product_type' => 'required|string|max:255',
        'amount' => 'required|numeric|min:0',
        'status' => 'required|in:created,installation_started,installation_completed,payment_pending,completed',
        'payment_status' => 'required|in:pending,paid,failed',
    ]);

    $order = Order::create([
        'order_number' => $request->order_number,
        'partner_id' => $request->partner_id,
        'customer_id' => $request->customer_id,
        'product_type' => $request->product_type,
        'amount' => $request->amount,
        'status' => $request->status,
        'payment_status' => $request->payment_status,
    ]);

    Installation::create([
        'order_id' => $order->id,
        'started_at' => null,
        'completed_at' => null,
        'before_image' => null,
        'after_image' => null,
        'remarks' => null,
        'status' => in_array($order->status, ['installation_completed', 'payment_pending', 'completed'])
            ? 'completed'
            : 'started',
    ]);

    return redirect('/orders')->with('success', 'Order created successfully');
});

Route::get('/warranties', function (Request $request) {
    $search = $request->search;

    $warranties = Warranty::with(['order.customer'])
        ->when($search, function ($query) use ($search) {
            $query->where('warranty_number', 'like', "%{$search}%")
                  ->orWhereHas('order.customer', function ($q) use ($search) {
                      $q->where('name', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                  });
        })
        ->latest('id')
        ->get();

    return view('warranties.index', compact('warranties', 'search'));
});

Route::get('/add-warranty', function () {
    $orders = Order::with(['customer', 'partner', 'warranty'])
        ->latest('id')
        ->get();

    return view('warranties.create', compact('orders'));
});

Route::post('/add-warranty', function (Request $request) {
    $request->validate([
        'order_id' => 'required|exists:orders,id|unique:warranties,order_id',
        'warranty_number' => 'required|string|max:255|unique:warranties,warranty_number',
        'start_date' => 'required|date',
        'end_date' => 'required|date|after_or_equal:start_date',
        'status' => 'required|in:active,expired',
    ]);

    Warranty::create([
        'order_id' => $request->order_id,
        'warranty_number' => $request->warranty_number,
        'start_date' => $request->start_date,
        'end_date' => $request->end_date,
        'status' => $request->status,
    ]);

    return redirect('/warranties')->with('success', 'Warranty created successfully');
});

Route::get('/edit-warranty/{id}', function ($id) {
    $warranty = Warranty::with(['order.customer', 'order.partner'])->findOrFail($id);
    $orders = Order::with(['customer', 'partner', 'warranty'])
        ->latest('id')
        ->get();

    return view('warranties.edit', compact('warranty', 'orders'));
});

Route::post('/update-warranty/{id}', function (Request $request, $id) {
    $warranty = Warranty::findOrFail($id);

    $request->validate([
        'order_id' => 'required|exists:orders,id|unique:warranties,order_id,' . $warranty->id,
        'warranty_number' => 'required|string|max:255|unique:warranties,warranty_number,' . $warranty->id,
        'start_date' => 'required|date',
        'end_date' => 'required|date|after_or_equal:start_date',
        'status' => 'required|in:active,expired',
    ]);

    $warranty->update([
        'order_id' => $request->order_id,
        'warranty_number' => $request->warranty_number,
        'start_date' => $request->start_date,
        'end_date' => $request->end_date,
        'status' => $request->status,
    ]);

    return redirect('/warranties')->with('success', 'Warranty updated successfully');
});

Route::get('/delete-warranty/{id}', function ($id) {
    $warranty = Warranty::findOrFail($id);
    $warranty->delete();

    return redirect('/warranties')->with('success', 'Warranty deleted successfully');
});

Route::get('/orders', function (Request $request) {
    $partnerId = $request->partner_id;
    $status = $request->status;
    $paymentStatus = $request->payment_status;
    $search = $request->search;

    $partners = Partner::latest('id')->get();

    $orders = Order::with(['partner', 'customer', 'installation', 'payments', 'warranty'])
        ->when($partnerId, function ($query) use ($partnerId) {
            $query->where('partner_id', $partnerId);
        })
        ->when($status, function ($query) use ($status) {
            $query->where('status', $status);
        })
        ->when($paymentStatus, function ($query) use ($paymentStatus) {
            $query->where('payment_status', $paymentStatus);
        })
        ->when($search, function ($query) use ($search) {
            $query->where('order_number', 'like', "%{$search}%")
                  ->orWhereHas('customer', function ($q) use ($search) {
                      $q->where('name', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                  })
                  ->orWhereHas('partner', function ($q) use ($search) {
                      $q->where('name', 'like', "%{$search}%")
                        ->orWhere('company_name', 'like', "%{$search}%");
                  });
        })
        ->latest('id')
        ->get();

    return view('orders', compact(
        'orders',
        'partners',
        'partnerId',
        'status',
        'paymentStatus',
        'search'
    ));
});

Route::get('/tickets', function () {
    return view('tickets.index');
});

Route::get('/partner/login/number', function () {
    return view('partner/partner-numberlogin-page');
});

Route::post('/partner/login/number', function (Request $request) {
    $request->validate([
        'phone' => 'required|digits:10',
    ]);

    $partner = Partner::where('phone', $request->phone)->first();

    if (!$partner) {
        return redirect()->back()->withErrors([
            'phone' => 'Phone number is not registered.',
        ])->withInput();
    }

    $generatedOtp = 1234;

    Otp::where('number', $request->phone)->delete();
    Otp::create([
        'number' => $request->phone,
        'otp' => $generatedOtp,
    ]);

    session([
        'partner_login_phone' => $request->phone,
        'partner_login_otp' => $generatedOtp,
    ]);

    return redirect('/partner/login/otp');
});

Route::get('/partner/login/otp', function () {
    if (!session('partner_login_phone')) {
        return redirect('/partner/login/number');
    }

    return view('partner/partner-otplogin-page', [
        'phone' => session('partner_login_phone'),
        'generatedOtp' => session('partner_login_otp'),
    ]);
});

Route::post('/partner/login/otp', function (Request $request) {
    $request->validate([
        'phone' => 'required|digits:10',
        'otp' => 'required|digits:4',
    ]);

    $otp = Otp::where('number', $request->phone)->first();
    $partner = Partner::where('phone', $request->phone)->first();

    if (!$otp || !$partner || (string) $otp->otp !== (string) $request->otp) {
        return redirect()->back()->withErrors([
            'otp' => 'Invalid OTP.',
        ]);
    }

    if ($partner->status !== 'approved') {
        return redirect()->back()->withErrors([
            'otp' => 'Your partner account is not approved yet.',
        ]);
    }

    session()->forget(['partner_login_phone', 'partner_login_otp']);
    session(['partner_id' => $partner->id]);

    Otp::where('number', $request->phone)->delete();

    return redirect('/partner/dashboard');
});

Route::get('/partner/logout', function () {
    session()->forget(['partner_id', 'partner_login_phone', 'partner_login_otp']);

    return redirect('/');
});

Route::get('/partner/dashboard', function () {
    $partner = Partner::find(session('partner_id'));

    if (!$partner) {
        return redirect('/partner/login/number');
    }

    $customersCount = Customer::where('created_by_partner_id', $partner->id)->count();
    $ordersCount = Order::where('partner_id', $partner->id)->count();
    $pendingOrders = Order::where('partner_id', $partner->id)->where('status', '!=', 'completed')->count();
    $completedOrders = Order::where('partner_id', $partner->id)->where('status', 'completed')->count();
    $recentOrders = Order::with(['customer', 'installation', 'warranty'])
        ->where('partner_id', $partner->id)
        ->latest('id')
        ->take(5)
        ->get();

    return view('partner.dashboard', compact(
        'partner',
        'customersCount',
        'ordersCount',
        'pendingOrders',
        'completedOrders',
        'recentOrders'
    ));
});

Route::get('/partner/customers', function () {
    $partner = Partner::find(session('partner_id'));

    if (!$partner) {
        return redirect('/partner/login/number');
    }

    $customers = Customer::withCount('orders')
        ->where('created_by_partner_id', $partner->id)
        ->latest('id')
        ->get();

    return view('partner.customers.index', compact('partner', 'customers'));
});

Route::get('/partner/customers/create', function () {
    $partner = Partner::find(session('partner_id'));

    if (!$partner) {
        return redirect('/partner/login/number');
    }

    return view('partner.customers.create', compact('partner'));
});

Route::post('/partner/customers/create', function (Request $request) {
    $partner = Partner::find(session('partner_id'));

    if (!$partner) {
        return redirect('/partner/login/number');
    }

    $request->validate([
        'name' => 'required|string|max:255',
        'phone' => 'required|digits:10|unique:customers,phone',
        'alternate_phone' => 'nullable|digits:10',
        'address' => 'required|string',
        'city' => 'required|string|max:100',
        'state' => 'required|string|max:100',
        'pincode' => 'required|digits:6',
    ]);

    Customer::create([
        'name' => $request->name,
        'phone' => $request->phone,
        'alternate_phone' => $request->alternate_phone,
        'address' => $request->address,
        'city' => $request->city,
        'state' => $request->state,
        'pincode' => $request->pincode,
        'created_by_partner_id' => $partner->id,
    ]);

    return redirect('/partner/customers')->with('success', 'Customer created successfully');
});

Route::get('/partner/orders', function (Request $request) {
    $partner = Partner::find(session('partner_id'));

    if (!$partner) {
        return redirect('/partner/login/number');
    }

    $search = $request->search;
    $status = $request->status;

    $orders = Order::with(['customer', 'installation', 'payments', 'warranty'])
        ->where('partner_id', $partner->id)
        ->when($status, function ($query) use ($status) {
            $query->where('status', $status);
        })
        ->when($search, function ($query) use ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                    ->orWhereHas('customer', function ($customerQuery) use ($search) {
                        $customerQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('phone', 'like', "%{$search}%");
                    });
            });
        })
        ->latest('id')
        ->get();

    return view('partner.orders.index', compact('partner', 'orders', 'search', 'status'));
});

Route::get('/partner/orders/create', function () {
    $partner = Partner::find(session('partner_id'));

    if (!$partner) {
        return redirect('/partner/login/number');
    }

    $customers = Customer::where('created_by_partner_id', $partner->id)
        ->latest('id')
        ->get();

    return view('partner.orders.create', compact('partner', 'customers'));
});

Route::post('/partner/orders/create', function (Request $request) {
    $partner = Partner::find(session('partner_id'));

    if (!$partner) {
        return redirect('/partner/login/number');
    }

    $request->validate([
        'order_number' => 'required|string|unique:orders,order_number',
        'customer_id' => 'required|exists:customers,id',
        'product_type' => 'required|string|max:255',
        'amount' => 'required|numeric|min:0',
    ]);

    $customer = Customer::where('id', $request->customer_id)
        ->where('created_by_partner_id', $partner->id)
        ->first();

    if (!$customer) {
        return redirect()->back()->withErrors([
            'customer_id' => 'Selected customer does not belong to your account.',
        ])->withInput();
    }

    $order = Order::create([
        'order_number' => $request->order_number,
        'partner_id' => $partner->id,
        'customer_id' => $customer->id,
        'product_type' => $request->product_type,
        'amount' => $request->amount,
        'status' => 'created',
        'payment_status' => 'pending',
    ]);

    Installation::create([
        'order_id' => $order->id,
        'started_at' => null,
        'completed_at' => null,
        'before_image' => null,
        'after_image' => null,
        'remarks' => null,
        'status' => 'started',
    ]);

    return redirect('/partner/orders')->with('success', 'Order created successfully');
});

Route::post('/partner/orders/{id}/status', function (Request $request, $id) {

    $partner = Partner::find(session('partner_id'));

    if (!$partner) {
        return redirect('/partner/login/number');
    }

    $request->validate([
        'status' => 'required|in:created,installation_started,installation_completed,payment_pending,completed',
    ]);

    try {

        DB::transaction(function () use ($request, $id, $partner) {

            $order = Order::where('id', $id)
                ->where('partner_id', $partner->id)
                ->first();

            if (!$order) {
                throw new \Exception('Order not found.');
            }

            // ✅ STOP ORDER COMPLETION IF PAYMENT NOT PAID
            if (
                $request->status === 'completed' &&
                $order->payment_status !== 'paid'
            ) {
                throw new \Exception('Order payment is still pending, cannot complete order.');
            }

            // ✅ INSTALLATION
            $installation = Installation::firstOrCreate(
                ['order_id' => $order->id],
                [
                    'started_at' => null,
                    'completed_at' => null,
                    'before_image' => null,
                    'after_image' => null,
                    'remarks' => null,
                    'status' => 'started',
                ]
            );

            // 🔹 INSTALLATION STARTED
            if ($request->status === 'installation_started') {

                $installation->status = 'started';
                $installation->completed_at = null;

                if (!$installation->started_at) {
                    $installation->started_at = now();
                }

                $installation->save();
            }

            // 🔹 INSTALLATION COMPLETED
            if (
                in_array($request->status, [
                    'installation_completed',
                    'payment_pending',
                    'completed'
                ])
            ) {

                $installation->status = 'completed';

                if (!$installation->started_at) {
                    $installation->started_at = now();
                }

                if (!$installation->completed_at) {
                    $installation->completed_at = now();
                }

                $installation->save();
            }

            // ✅ PAYMENT LOGIC
            if ($request->status === 'installation_completed') {

                // create payment link only if payment doesn't exist
                if (!$order->payments()->exists()) {

                    app(RazorpayPaymentLinkService::class)
                        ->ensurePaymentLink($order->loadMissing('customer'));
                }

                // update payment status if not paid
                if ($order->payment_status !== 'paid') {
                    $order->payment_status = 'pending';
                }
            }

            // ✅ ORDER STATUS UPDATE
            $order->status = $request->status;
            $order->save();

            // ✅ WARRANTY LOGIC
            if (
                $request->status === 'completed' &&
                $order->payment_status === 'paid'
            ) {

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
        });

        return redirect('/partner/orders')
            ->with('success', 'Order status updated successfully');

    } catch (\Exception $e) {

        return redirect()->back()->withErrors([
            'status' => $e->getMessage(),
        ]);
    }
});