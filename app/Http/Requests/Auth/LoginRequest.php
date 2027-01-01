<?php

namespace App\Http\Requests\Auth;

use Illuminate\Auth\Events\Lockout;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginRequest extends FormRequest
{
    protected ?string $throttleKey = null;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ];
    }

    /**
     * Authentifier et vérifier l'accès au compte.
     */
    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();

        if (! Auth::attempt(
            $this->only('email', 'password'),
            $this->boolean('remember')
        )) {
            RateLimiter::hit($this->throttleKey());

            throw ValidationException::withMessages([
                'email' => trans('auth.failed'),
            ]);
        }

        $user = Auth::user();

        // Vérifier l'approbation.
        if ($user->approval_status === 'pending') {
            Auth::logout();

            throw ValidationException::withMessages([
                'email' => 'Votre inscription est en attente d’approbation par notre équipe INDOCILE.',
            ]);
        }

        if ($user->approval_status === 'rejected') {
            Auth::logout();

            throw ValidationException::withMessages([
                'email' => 'Votre demande d’inscription a été refusée. Vous pouvez communiquer avec notre équipe pour obtenir des renseignements.',
            ]);
        }

        // Vérifier si le compte est actif.
        if (! $user->is_active) {
            Auth::logout();

            throw ValidationException::withMessages([
                'email' => 'Votre compte est actuellement suspendu. Veuillez communiquer avec notre équipe.',
            ]);
        }

        RateLimiter::clear($this->throttleKey());
    }

    /**
     * Vérifier la limitation des tentatives.
     */
    public function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout($this));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'email' => trans('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    /**
     * Générer la clé de limitation.
     */
    public function throttleKey(): string
    {
        if ($this->throttleKey !== null) {
            return $this->throttleKey;
        }

        $email = $this->input('email');

        $user = is_string($email) && $email !== ''
            ? Auth::getProvider()->retrieveByCredentials([
                'email' => $email,
            ])
            : null;

        return $this->throttleKey = $user
            ? 'user:' . $user->getAuthIdentifier() . '|' . $this->ip()
            : Str::transliterate(
                Str::lower($this->string('email')) . '|' . $this->ip()
            );
    }
}
