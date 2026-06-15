<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        // 1. Validasi input dari React
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // 2. Cek kecocokan email dan password di database
        if (Auth::attempt($request->only('email', 'password'))) {

            /** @var \App\Models\User $user */
            $user = Auth::user();

            // 3. Buat token rahasia (Sanctum) untuk frontend
            $token = $user->createToken('admin-token')->plainTextToken;

            return response()->json([
                'message' => 'Login success',
                'token' => $token,
                'user' => $user
            ]);
        }

        // Jika salah, tolak aksesnya
        return response()->json(['message' => 'Email atau password salah!'], 401);
    }

    public function logout(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = $request->user();

        if ($user) {
            /** @var \Laravel\Sanctum\PersonalAccessToken $token */
            $token = $user->currentAccessToken();
            $token->delete();
        }

        return response()->json(['message' => 'Logged out successfully']);
    }
}
