<?php

namespace App\Http\Controllers\Api;

// use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Partner;
use App\Models\Otp;

class PartnerAuthController
{
    public function loginWithNumber(Request $request)
    {
        $request->validate([
            'phone' => 'required|digits:10',
        ]);

        $partner = Partner::where('phone', $request->phone)->first();

        if (!$partner) {
            return response()->json([
                'message' => 'Phone number not registered',
            ], 400);
        }

        // $generatedOtp = rand(1000, 9999);
        $generatedOtp = 1234;


        Otp::where('number', $request->phone)->delete();

        $otp = Otp::create([
            'number' => $request->phone,
            'otp' => $generatedOtp,
        ]);
        
        // return response()->json([
        //     'message' => 'OTP generated successfully',
        //     'otp' => $otp,
        //     'phone' => $request->phone,
        // ], 201);
        return redirect('partner/login/otp');
    }

    public function loginWithOtp(Request $request)
    {
        $request->validate([
            'otp' => 'required|digits:4',
            'phone' => 'required|digits:10',
        ]);

        $auth_data = Otp::where('number', $request->phone)->first();
        $partner = Partner::where('phone', $request->phone)->first();

        if (!$auth_data || ($request->otp != $auth_data->otp)) {
            return response()->json([
                'message' => 'Invalid Otp'
            ], 401);
        }

        if ($partner->status !== 'approved') {
            return response()->json([
                'message' => 'Your account is not approved yet'
            ], 403);
        }

        $token = $partner->createToken('partner-token')->plainTextToken;

        return response()->json([
            'message' => 'Login successful',
            'token' => $token,
            'partner' => $partner,
        ]);
    }

    public function profile(Request $request)
    {
        return response()->json($request->user());
    }

    public function logout(Request $request)
{
    if (!$request->user()) {
        return response()->json([
            'message' => 'User not authenticated'
        ], 401);
    }

    $user = $request->user();

    $user->currentAccessToken()->delete();

    Otp::where('number', $user->phone)->delete();

    return response()->json([
        'message' => 'Logged out successfully'
    ]);
}
}