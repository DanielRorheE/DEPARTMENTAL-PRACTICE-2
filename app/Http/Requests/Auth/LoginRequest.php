<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'identity' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'identity.required' => 'Enter your email address or username.',
            'password.required' => 'Enter your password.',
        ];
    }

    protected function prepareForValidation(): void
    {
        if (is_string($this->input('identity'))) {
            $this->merge(['identity' => trim($this->input('identity'))]);
        }
    }

    /**
     * An @ symbol means email; every other identity is treated as a username.
     */
    public function identityField(): string
    {
        return filter_var($this->input('identity'), FILTER_VALIDATE_EMAIL) ? 'email' : 'username';
    }

    /**
     * @return array<string, string>
     */
    public function credentials(): array
    {
        return [
            $this->identityField() => $this->input('identity'),
            'password' => $this->input('password'),
        ];
    }

    /** Stop brute-force attempts without locking the seeded demo account. */
    public function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        throw ValidationException::withMessages([
            'identity' => trans('auth.throttle', [
                'seconds' => RateLimiter::availableIn($this->throttleKey()),
                'minutes' => ceil(RateLimiter::availableIn($this->throttleKey()) / 60),
            ]),
        ]);
    }

    public function hitRateLimiter(): void
    {
        RateLimiter::hit($this->throttleKey(), 60);
    }

    public function clearRateLimiter(): void
    {
        RateLimiter::clear($this->throttleKey());
    }

    public function throttleKey(): string
    {
        return 'login|'.sha1(mb_strtolower((string) $this->input('identity')).'|'.$this->ip());
    }
}
