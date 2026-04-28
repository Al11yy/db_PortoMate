<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse; // Ubah ini
use Illuminate\Support\Facades\Auth;

class AuthenticatedSessionController extends Controller
{
    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): JsonResponse
    {
   
        $request->authenticate();


        $user = $request->user();

        $user->tokens()->delete();

        $token = $user->createToken('MobileAppToken')->plainTextToken;

    
        return response()->json([
            'message' => 'Login Berhasil',
            'user' => $user,
            'token' => $token 
        ], 200);
    }

    /**
     * Destroy an authenticated session (Logout).
     */
    public function destroy(Request $request): JsonResponse
    {
        // Hapus token saat ini
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Logged out berhasil']);
    }
}