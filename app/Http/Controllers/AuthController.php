<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Models\UserCode;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (!Auth::attempt($credentials)) {
            return response()->json([
                'message' => 'Invalid credentials'
            ], 401);
        }

        $user = $request->user();
        $token = $user->createToken('api-token')->plainTextToken;

        // Get the last code generated for the user
        $userCode = UserCode::where('user_id', $user->id)->first();

        // Check if a code exists and whether 5 minutes have passed since it was created
        if (!$userCode || $userCode->updated_at->diffInMinutes(now()) >= 5) {
            
            // Generate a six-digit random code
            $code = random_int(100000, 999999);

            // Save or update the code in    the database
            UserCode::updateOrCreate(
                ['user_id' => $user->id], // only one code exists for the user
                ['code' => $code, 'created_at' => now()]
            );

            // Send the code to the user's email
            Mail::to($user->email)->queue(new \App\Mail\SendCodeMail($code));
        }

        return response()->json([
            'access_token' => $token,
            'token_type' => 'Bearer',
            'code'=>$userCode,
            'user' => $user
        ]);
    }

    public function verifyCode(Request $request)
    {
        try {
            // Validate the input to ensure it's a 6-digit numeric code
            $request->validate([
                'verificationcode' => 'required|digits:6',
            ]);

            // Retrieve the logged-in user's code
            $userCode = UserCode::where('user_id', auth()->id())
                ->where('code', $request->input('verificationcode'))
                ->first();

            // Check if the code is valid
            if (!$userCode) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid verification code. Please try again.'
                ], 422);
            }

            // If valid, you can return a success response with optional dashboard data
            return response()->json([
                'success' => true,
                'message' => 'Verification successful.',
                'data' => [ 
                    // You can include anything you'd usually show on the dashboard
                    // For example: 'user' => auth()->user(),
                ]
            ]);

        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => 'Failed, something went wrong.'
            ], 500);
        }
    }

}
