<?php

namespace App\Domains\User\Controllers;

use App\Domains\User\Actions\LoginUserAction;
use App\Domains\User\Actions\RegisterUserAction;
use App\Domains\User\DTOs\LoginUserDTO;
use App\Domains\User\DTOs\RegisterUserDTO;
use App\Domains\User\Requests\LoginRequest;
use App\Domains\User\Requests\RegisterRequest;
use App\Domains\User\Resources\UserResource;
use App\Shared\Helpers\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class AuthController extends Controller
{
    public function register(RegisterRequest $request, RegisterUserAction $action): JsonResponse
    {
        $user = $action->execute(RegisterUserDTO::fromArray($request->validated()));

        return ApiResponse::created([
            'user' => new UserResource($user),
        ], 'Registration successful. Please verify your email.');
    }

    public function login(LoginRequest $request, LoginUserAction $action): JsonResponse
    {
        $result = $action->execute(LoginUserDTO::fromArray($request->validated()));

        return ApiResponse::success([
            'user' => new UserResource($result['user']),
            'token' => $result['token'],
        ], 'Login successful.');
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return ApiResponse::success(message: 'Logged out successfully.');
    }

    public function me(Request $request): JsonResponse
    {
        return ApiResponse::success(new UserResource($request->user()));
    }
}
