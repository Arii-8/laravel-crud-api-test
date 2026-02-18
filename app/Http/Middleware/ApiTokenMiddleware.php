<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;

// controller Api Token Middleware
class ApiTokenMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // ambil token dari header authorization
        $token = $request->bearerToken();

        // check jika tidak ada token
        if (!$token){
            return response()->json([
                'status' => false,
                'message' => 'Token tidak ditemukan'
            ], 401);
        }

        // hash token agar dicocokan dengan yang ada di database
        $hashedToken = hash('sha256', $token);

        // cari user berdasarkan api_token
        $user = User::where('api_token', $hashedToken)->first();

        // check jika user tidak ditemukan
        if (!$user){
            return response()->json([
                'status' => false,
                'message' => 'Token tidak valid'
            ], 401);
        }

        // loginkan user ke sistem laravel untuk sementara
        auth()->login($user);

        // lanjut ke request berikutnya
        return $next($request);
    }
}
