<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'login' => 'required|string',
            'password' => 'required|string',
        ]);
        $user = User::where('login', $request->login)->first();
        if (!$user || !Hash::check($request->password, $user->password) || !$user->active) {
            return response()->json(['message' => 'Identifiants invalides'], 401);
        }
        $token = $user->createToken('api')->accessToken;
        return response()->json([
            'token' => $token,
            'user' => $user,
        ]);
    }
}