<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

// controller auth api login & register
class AuthController extends Controller
{
    // login
    public function login(Request $request)
    {
        // validasi input
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        // cari user berdasarkan email
        $user = User::where('email', $request->email)->first();

        // check apakah user ada dan password user tersebut benar
        if (!$user || !Hash::check($request->password, $user->password)){
            return response()->json([
                'status' => false,
                'message' => 'Email atau Password Salah',
            ], 401);
        }

        // generate token random
        $plainToken = Str::random(60);

        // simpan hash password ke database
        $user->api_token = hash('sha256', $plainToken);
        $user->save();

        // return token asli ke client
        return response()->json([
            'status' => true,
            'message' => 'Login Berhasil!',
            'token' => $plainToken
        ]);
    }
}
