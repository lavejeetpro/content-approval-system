<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Responses\ApiResponse;
use App\Repositories\Interfaces\UserRepositoryInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Throwable;

class AuthController extends Controller
{
    public function __construct(private UserRepositoryInterface $users) {}

    public function login(LoginRequest $request): JsonResponse
    {
        try {
            $user = $this->users->findByEmail($request->email);

            if (! $user || ! Hash::check($request->password, $user->password_hash)) {
                return ApiResponse::unauthorized('Invalid credentials.');
            }

            if (! $user->is_active) {
                return ApiResponse::forbidden('Account is deactivated.');
            }

            $token = $user->createToken('api-token')->plainTextToken;

            return ApiResponse::success(
                [
                    'token' => $token,
                    'user'  => [
                        'id'    => $user->id,
                        'name'  => $user->name,
                        'email' => $user->email,
                        'role'  => $user->role->label(),
                    ],
                ],
                'Login successful.',
            );
        } catch (Throwable $e) {
            return ApiResponse::serverError(message: 'Login failed.', detail: $e->getMessage());
        }
    }

    public function logout(Request $request): JsonResponse
    {
        try {
            $request->user()->currentAccessToken()->delete();

            return ApiResponse::success(message: 'Logged out successfully.');
        } catch (Throwable $e) {
            return ApiResponse::serverError(message: 'Logout failed.', detail: $e->getMessage());
        }
    }
}
