<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\UserRewear;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthApiController extends Controller
{
    // POST: Login API
    public function login(Request $request)
    {
        $validated = $request->validate([
            'EMAIL' => 'required|email',
            'PASSWORD' => 'required|string',
        ]);

        $user = UserRewear::where(
            'EMAIL',
            $validated['EMAIL']
        )->first();

        // Memeriksa email dan password
        if (
            !$user ||
            !Hash::check($validated['PASSWORD'], $user->PASSWORD)
        ) {
            return response()->json([
                'message' => 'Email atau password salah.',
            ], 401);
        }

        // Membuat token Sanctum
        $token = $user->createToken('rewear-api')->plainTextToken;

        return response()->json([
            'message' => 'Login berhasil.',
            'token_type' => 'Bearer',
            'access_token' => $token,
            'user' => [
                'ID_USER' => $user->ID_USER,
                'NAMA' => $user->NAMA,
                'EMAIL' => $user->EMAIL,
                'ROLE' => $user->ROLE,
            ],
        ], 200);
    }

    // GET: Menampilkan profil pengguna yang login
    public function me(Request $request)
    {
        $user = $request->user();

        return response()->json([
            'message' => 'Data pengguna berhasil diambil.',
            'data' => [
                'ID_USER' => $user->ID_USER,
                'NAMA' => $user->NAMA,
                'EMAIL' => $user->EMAIL,
                'ALAMAT' => $user->ALAMAT,
                'NO_HP' => $user->NO_HP,
                'ROLE' => $user->ROLE,
            ],
        ], 200);
    }

    // POST: Logout API
    public function logout(Request $request)
    {
        // Menghapus token yang sedang digunakan
        $request->user()->currentAccessToken()?->delete();

        return response()->json([
            'message' => 'Logout berhasil.',
        ], 200);
    }
}
