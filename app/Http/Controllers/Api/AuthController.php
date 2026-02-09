<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\LoginRequest;
use App\Http\Requests\Api\RegisterRequest;
use App\Http\Requests\Api\UpdateProfileRequest;
use App\Http\Resources\UserResource;
use App\Services\AuthService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function __construct(private readonly AuthService $authService)
    {
    }

    public function register(RegisterRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $user  = $this->authService->register($validated);
        $token = $this->authService->issueToken($user);

        return api_res(true, 'ok', [
            'user' => new UserResource($user),
            'token' => $token,
        ], 201);
    }

    public function login(LoginRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $result = $this->authService->login($validated['email'], $validated['password']);

        return api_res(true, 'ok', [
            'user' => new UserResource($result['user']),
            'token' => $result['token'],
        ]);
    }

    public function logout(): JsonResponse
    {
        $this->authService->logout();

        return api_res(true, 'ok');
    }

    public function me(Request $request): JsonResponse
    {
        return api_res(true, 'ok', new UserResource($request->user()));
    }

    public function updateProfile(UpdateProfileRequest $request): JsonResponse
    {
        $user = $this->authService->updateProfile($request->user(), $request->validated());

        return api_res(true, 'ok', new UserResource($user));
    }

    public function refresh(): JsonResponse
    {
        $token = auth()->refresh();

        return api_res(true, 'ok', [
            'token' => $token,
        ]);
    }
}