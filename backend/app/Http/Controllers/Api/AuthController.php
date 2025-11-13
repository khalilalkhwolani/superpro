<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * Handle user login and return API token.
     */
    public function login(Request $request)
    {
        // Validate the incoming request
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        // Find user by email
        $user = User::where('email', $request->email)->first();

        // Check if user exists and password is correct
        if (!$user || !Hash::check($request->password, $user->password_hash)) {
            return response()->json([
                'message' => 'Invalid credentials',
                'error' => 'The provided email or password is incorrect.'
            ], 401);
        }

        // Create a new Sanctum API token
        $token = $user->createToken('api-token');

        // Return successful response with user data and token
        return response()->json([
            'message' => 'Login successful',
            'user' => [
                'id' => $user->id,
                'full_name' => $user->full_name,
                'email' => $user->email,
                'username' => $user->username,
            ],
            'token' => $token->plainTextToken,
        ], 200);
    }

    /**
     * Handle user registration and return API token.
     */
    public function register(Request $request)
    {
        // Validate the incoming request
        $request->validate([
            'username' => 'required|string|max:50|unique:users',
            'email' => 'required|string|email|max:100|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'full_name' => 'required|string|max:100',
            'branch_id' => 'required|exists:branches,id',
        ]);

        // Create the new user
        $user = User::create([
            'username' => $request->username,
            'email' => $request->email,
            'password_hash' => Hash::make($request->password),
            'full_name' => $request->full_name,
            'branch_id' => $request->branch_id,
            'is_active' => true,
        ]);

        // Create a new Sanctum API token
        $token = $user->createToken('api-token');

        // Return successful response with user data and token
        return response()->json([
            'message' => 'Registration successful',
            'user' => [
                'id' => $user->id,
                'full_name' => $user->full_name,
                'email' => $user->email,
                'username' => $user->username,
            ],
            'token' => $token->plainTextToken,
        ], 201);
    }

    /**
     * Handle user logout and revoke API token.
     */
    public function logout(Request $request)
    {
        // Revoke all tokens for the user
        $request->user()->tokens()->delete();

        // Return successful response
        return response()->json([
            'message' => 'Logout successful'
        ], 200);
    }

    /**
     * Get authenticated user details.
     */
    public function user(Request $request)
    {
        return response()->json([
            'user' => $request->user()
        ], 200);
    }
}
