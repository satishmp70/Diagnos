<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::guard('tenant')->attempt($credentials)) {
            $user = Auth::guard('tenant')->user();
            $token = $user->createToken('tenant-token')->plainTextToken;

            return response()->json([
                'token' => $token,
                'user' => $user,
                'tenant_id' => tenant('id'),
            ]);
        }

        return response()->json(['message' => 'Invalid credentials'], 401);
    }
}
