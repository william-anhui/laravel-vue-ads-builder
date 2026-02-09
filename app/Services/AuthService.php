<?php

namespace App\Services;

use App\Models\User;
use App\Repositories\UserRepository;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Support\Facades\Hash;
use Tymon\JWTAuth\Facades\JWTAuth;

class AuthService
{
    public function __construct(private readonly UserRepository $users)
    {
    }

    public function register(array $data): User
    {
        return $this->users->create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);
    }

    /**
     * Authenticate and return user + JWT token.
     *
     * @return array{user: User, token: string}
     */
    public function login(string $email, string $password): array
    {
        $token = JWTAuth::attempt(['email' => $email, 'password' => $password]);

        if (!$token) {
            throw new AuthenticationException('Invalid credentials.');
        }

        /** @var User $user */
        $user = auth()->user();

        return [
            'user'  => $user,
            'token' => $token,
        ];
    }

    /**
     * Issue a token for an already-authenticated user (e.g. after registration).
     */
    public function issueToken(User $user): string
    {
        return JWTAuth::fromUser($user);
    }

    public function logout(): void
    {
        JWTAuth::invalidate(JWTAuth::getToken());
    }

    public function updateProfile(User $user, array $data): User
    {
        $payload = [
            'name' => $data['name'],
            'email' => $data['email'],
        ];

        if (!empty($data['password'])) {
            $payload['password'] = Hash::make($data['password']);
        }

        return $this->users->update($user, $payload);
    }
}