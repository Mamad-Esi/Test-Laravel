<?php

namespace App\Actions\Auth;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

class AuthenticateAction
{
    public function handle(array $data, string $throttleKey, Request $request): array
    {
        if ($request->expectsJson()) {
            $user = $this->apiAuthenticate($data, $throttleKey);

            return [
                'token' => $user->createToken('api-token')->plainTextToken,
                'user' => $user
            ];
        }

        $user = $this->webAuthenticate($data, $throttleKey);

        return [
            'user' => $user
        ];
    }

    private function webAuthenticate(array $data, string $throttleKey): User
    {
        // Limit to 5 attempts per minute
        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            throw ValidationException::withMessages([
                'email' => [__('Too many login attempts. Please try again in :seconds seconds.', [
                    'seconds' => RateLimiter::availableIn($throttleKey)
                ])],
            ]);
        }
    
        if (! Auth::attempt($data)) {
            RateLimiter::hit($throttleKey, 600); // count failed attempt
    
            throw ValidationException::withMessages([
                'email' => ['Invalid credential'],
            ]);
        }
    
        RateLimiter::clear($throttleKey); // successful login clears the limiter
    
        $user = Auth::user();
    
        if (! $user->status) {
            Auth::logout();
    
            throw ValidationException::withMessages([
                'email' => ['Your account is inactive'],
            ]);
        }

        return $user;
    }

    private function apiAuthenticate(array $data, string $throttleKey): User
    {
        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            throw ValidationException::withMessages([
                'email' => [__('Too many login attempts. Please try again in :seconds seconds.', [
                    'seconds' => RateLimiter::availableIn($throttleKey)
                ])],
            ]);
        }

        if (! Auth::attempt($data)) {
            RateLimiter::hit($throttleKey, 600);
            throw ValidationException::withMessages([
                'email' => ['Invalid Credential.'],
            ]);
        }

        RateLimiter::clear($throttleKey); // successful login clears the limiter

        return Auth::user();
    }
}