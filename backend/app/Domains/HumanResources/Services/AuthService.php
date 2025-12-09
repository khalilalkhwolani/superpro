<?php

namespace App\Domains\HumanResources\Services;

use App\Domains\HumanResources\Models\User;
use App\Domains\HumanResources\Events\UserCreated;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Laravel\Sanctum\PersonalAccessToken;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;

class AuthService
{
    /**
     * Register a new user
     */
    public function register(array $data): User
    {
        $user = User::create([
            'username' => $data['username'],
            'email' => $data['email'],
            'password_hash' => Hash::make($data['password']),
            'full_name' => $data['full_name'],
            'phone' => $data['phone'] ?? null,
            'branch_id' => $data['branch_id'] ?? null,
            'warehouse_id' => $data['warehouse_id'] ?? null,
            'is_active' => $data['is_active'] ?? true,
        ]);

        // Assign roles if provided
        if (isset($data['roles'])) {
            $user->syncRoles($data['roles']);
        }

        // Fire user created event
        event(new UserCreated($user));

        return $user;
    }

    /**
     * Authenticate user and create token
     */
    public function login(array $credentials): array
    {
        $user = User::where('email', $credentials['email'])->first();

        if (!$user || !Hash::check($credentials['password'], $user->password_hash)) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        if (!$user->is_active) {
            throw ValidationException::withMessages([
                'email' => ['Your account is deactivated.'],
            ]);
        }

        // Update last login
        $user->update(['last_login' => now()]);

        // Create token
        $token = $user->createToken('API Token')->plainTextToken;

        return [
            'user' => $user,
            'token' => $token,
            'token_type' => 'Bearer',
        ];
    }

    /**
     * Logout user by revoking current token
     */
    public function logout(): void
    {
        Auth::user()->currentAccessToken()->delete();
    }

    /**
     * Logout from all devices by revoking all tokens
     */
    public function logoutFromAllDevices(): void
    {
        Auth::user()->tokens()->delete();
    }

    /**
     * Refresh token
     */
    public function refreshToken(): array
    {
        $user = Auth::user();

        // Revoke current token
        $user->currentAccessToken()->delete();

        // Create new token
        $token = $user->createToken('API Token')->plainTextToken;

        return [
            'token' => $token,
            'token_type' => 'Bearer',
        ];
    }

    /**
     * Get current authenticated user with relationships
     */
    public function getCurrentUser(): User
    {
        return Auth::user()->load(['branch', 'warehouse', 'userProfile', 'roles.permissions']);
    }

    /**
     * Change user password
     */
    public function changePassword(User $user, string $currentPassword, string $newPassword): bool
    {
        if (!Hash::check($currentPassword, $user->password_hash)) {
            throw ValidationException::withMessages([
                'current_password' => ['The current password is incorrect.'],
            ]);
        }

        $user->update([
            'password_hash' => Hash::make($newPassword)
        ]);

        // Optionally revoke all tokens to force re-login
        if (isset($data['revoke_tokens']) && $data['revoke_tokens']) {
            $user->tokens()->delete();
        }

        return true;
    }

    /**
     * Validate token and return user
     */
    public function validateToken(string $token): ?User
    {
        $accessToken = PersonalAccessToken::findToken($token);

        if (!$accessToken || $accessToken->cant('*') || $accessToken->expires_at && $accessToken->expires_at->isPast()) {
            return null;
        }

        $user = $accessToken->tokenable;

        if (!$user || !$user->is_active) {
            return null;
        }

        return $user;
    }

    /**
     * Get user sessions/tokens
     */
    public function getUserSessions(User $user): array
    {
        return $user->tokens()->where('name', 'API Token')->get()->map(function ($token) {
            return [
                'id' => $token->id,
                'name' => $token->name,
                'abilities' => $token->abilities,
                'created_at' => $token->created_at,
                'last_used_at' => $token->last_used_at,
                'expires_at' => $token->expires_at,
            ];
        })->toArray();
    }

    /**
     * Revoke specific token
     */
    public function revokeToken(int $tokenId): bool
    {
        $token = Auth::user()->tokens()->find($tokenId);

        if ($token) {
            $token->delete();
            return true;
        }

        return false;
    }
}