<?php

namespace App\Domains\HumanResources\Controllers;

use App\Domains\HumanResources\Services\AuthService;
use App\Domains\HumanResources\Models\User;
use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    protected $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    /**
     * Login user and return token
     */
    public function login(LoginRequest $request): JsonResponse
    {
        try {
            $result = $this->authService->login([
                'email' => $request->email,
                'password' => $request->password,
            ]);

            return response()->json([
                'message' => 'Login successful',
                'data' => $result,
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Login failed',
                'errors' => $e->errors(),
            ], 422);
        }
    }

    /**
     * Logout user
     */
    public function logout(): JsonResponse
    {
        $this->authService->logout();

        return response()->json([
            'message' => 'Logged out successfully',
        ]);
    }

    /**
     * Logout from all devices
     */
    public function logoutFromAllDevices(): JsonResponse
    {
        $this->authService->logoutFromAllDevices();

        return response()->json([
            'message' => 'Logged out from all devices successfully',
        ]);
    }

    /**
     * Refresh token
     */
    public function refreshToken(): JsonResponse
    {
        $result = $this->authService->refreshToken();

        return response()->json([
            'message' => 'Token refreshed successfully',
            'data' => $result,
        ]);
    }

    /**
     * Get current authenticated user
     */
    public function me(): JsonResponse
    {
        $user = $this->authService->getCurrentUser();

        return response()->json([
            'data' => $user->load(['branch', 'warehouse', 'userProfile', 'roles.permissions']),
        ]);
    }

    /**
     * Change password
     */
    public function changePassword(Request $request): JsonResponse
    {
        $request->validate([
            'current_password' => 'required|string',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = auth()->user();

        $this->authService->changePassword(
            $user,
            $request->current_password,
            $request->password
        );

        return response()->json([
            'message' => 'Password changed successfully',
        ]);
    }

    /**
     * Get user sessions
     */
    public function sessions(): JsonResponse
    {
        $user = auth()->user();
        $sessions = $this->authService->getUserSessions($user);

        return response()->json([
            'data' => $sessions,
        ]);
    }

    /**
     * Revoke specific session/token
     */
    public function revokeSession(Request $request): JsonResponse
    {
        $request->validate([
            'token_id' => 'required|integer',
        ]);

        $result = $this->authService->revokeToken($request->token_id);

        if ($result) {
            return response()->json([
                'message' => 'Session revoked successfully',
            ]);
        }

        return response()->json([
            'message' => 'Session not found',
        ], 404);
    }

    /**
     * Validate token
     */
    public function validateToken(Request $request): JsonResponse
    {
        $request->validate([
            'token' => 'required|string',
        ]);

        $user = $this->authService->validateToken($request->token);

        if ($user) {
            return response()->json([
                'valid' => true,
                'user' => $user->only(['id', 'username', 'email', 'full_name']),
            ]);
        }

        return response()->json([
            'valid' => false,
        ], 401);
    }
}