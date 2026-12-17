<?php

declare(strict_types=1);

namespace App\Livewire\Auth;

use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password as PasswordBroker;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.auth')]
#[Title('Reset your password')]
final class ResetPassword extends Component
{
    #[Locked]
    public string $token = '';

    public string $phone = '';

    public string $countryCode = '+20';

    public string $otp1 = '';

    public string $otp2 = '';

    public string $otp3 = '';

    public string $otp4 = '';

    public string $password = '';

    public string $password_confirmation = '';

    public function mount(?string $token = null): void
    {
        $this->token = $token ?? '';
        $queryPhone = request()->query('phone');
        $sessionPhone = session('cirvo.reset_phone');

        if (is_string($queryPhone) && $queryPhone !== '') {
            $this->phone = $queryPhone;
        } elseif (is_string($sessionPhone) && $sessionPhone !== '') {
            $this->phone = $sessionPhone;
        }
    }

    public function resetPassword(): void
    {
        $rules = [
            'phone' => ['required', 'string', 'regex:/^\+?[0-9]{8,15}$/'],
            'password' => ['required', 'string', 'confirmed', Password::defaults()],
        ];

        if ($this->token === '') {
            $rules['otp1'] = ['required', 'digits:1'];
            $rules['otp2'] = ['required', 'digits:1'];
            $rules['otp3'] = ['required', 'digits:1'];
            $rules['otp4'] = ['required', 'digits:1'];
        }

        $validated = $this->validate($rules);
        $normalizedPhone = trim($validated['phone']);

        if ($this->token !== '') {
            $user = User::query()->where('phone', $normalizedPhone)->first();

            if ($user === null || blank($user->email)) {
                throw ValidationException::withMessages([
                    'phone' => trans('passwords.user'),
                ]);
            }

            $status = PasswordBroker::reset(
                [
                    'token' => $this->token,
                    'email' => $user->email,
                    'password' => $validated['password'],
                    'password_confirmation' => $this->password_confirmation,
                ],
                function (User $user, string $password): void {
                    $user->forceFill([
                        'password' => $password,
                        'remember_token' => Str::random(60),
                    ])->save();

                    event(new PasswordReset($user));
                },
            );

            if ($status !== PasswordBroker::PASSWORD_RESET) {
                throw ValidationException::withMessages([
                    'phone' => [trans($status)],
                ]);
            }
        } else {
            $code = $this->otp1.$this->otp2.$this->otp3.$this->otp4;
            $cacheKey = "cirvo.password_reset_otp.{$normalizedPhone}";
            $hashedOtp = Cache::get($cacheKey);

            if (! is_string($hashedOtp) || ! Hash::check($code, $hashedOtp)) {
                throw ValidationException::withMessages([
                    'otp1' => 'The 4-digit verification code is invalid or expired.',
                ]);
            }

            $user = User::query()->where('phone', $normalizedPhone)->first();

            if ($user === null) {
                throw ValidationException::withMessages([
                    'phone' => trans('passwords.user'),
                ]);
            }

            $user->forceFill([
                'password' => $validated['password'],
                'remember_token' => Str::random(60),
            ])->save();

            Cache::forget($cacheKey);
            session()->forget('cirvo.reset_phone');
            event(new PasswordReset($user));
        }

        session()->flash('status', 'Your password has been reset. You can now sign in.');

        $this->redirect(route('login', absolute: false), navigate: true);
    }

    public function render(): View
    {
        return view('livewire.auth.reset-password');
    }
}
