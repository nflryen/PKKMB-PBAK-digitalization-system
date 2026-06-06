<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        // 1. Validasi input dari Frontend
        $request->validate([
            'username_nim' => 'required|string',
            'password' => 'required|string',
        ]);

        // 2. Cari user berdasarkan username/NIM
        $user = User::where('username_nim', $request->username_nim)->first();

        // 3. Cek apakah user ada dan password cocok
        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Username atau Password salah!'
            ], 401);
        }

        // 4. Generate Token Sanctum
        $token = $user->createToken('panitia_auth_token')->plainTextToken;

        // 5. Kembalikan respons sukses beserta token dan data role
        return response()->json([
            'status' => 'success',
            'message' => 'Login berhasil',
            'data' => [
                'access_token' => $token,
                'token_type' => 'Bearer',
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'role' => $user->role
                ]
            ]
        ], 200);
    }
}