<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role, 
            'age' => $request->age,
            'wallet' => 0
        ]);

        return response()->json(['token' => $user->createToken('auth_token')->plainTextToken]);
    }
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (!Auth::attempt($request->only('email', 'password'))) {
            return response()->json(['message' => 'Invalid email or password'], 401);
        }

        $user = User::where('email', $request->email)->firstOrFail();
        $user->tokens()->delete();
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'access_token' => $token,
            'token_type' => 'Bearer',
            'user' => $user->load(['enrolledCourses', 'submissions'])
        ]);
    }
    public function user(Request $request)
    {
        $user = $request->user()->load(['enrolledCourses', 'submissions']);
        Log::info("User Submissions Count: " . $user->submissions->count());

        return response()->json($user);
    }
    public function topUp(Request $request)
    {
        $user = Auth::user();
        $user->wallet += $request->amount;
        $user->save();

        return response()->json(['wallet' => $user->wallet, 'message' => 'Wallet updated!']);
    }
}
