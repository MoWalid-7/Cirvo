<?php

declare(strict_types=1);

namespace App\Livewire\Auth;

use App\Enums\PresenceStatus;
use App\Models\User;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.auth')]
#[Title('Sign in')]
final class Login extends Component
{
    public string $phone = '';

    public string $countryCode = '+20';

    public string $password = '';

    public bool $remember = false;

    public function authenticate(): void
    {
        $this->validate([
            'phone' => ['required', 'string', 'regex:/^[0-9]{7,14}$/'],
            'countryCode' => ['required', 'string', 'in:+20,+966,+971,+962,+974,+965,+973,+968,+961,+970'],
            'password' => ['required', 'string'],
        ]);

        $phoneInput = trim($this->phone);
        $phoneDigits = preg_replace('/\D/', '', $phoneInput) ?? '';
        $phone = str_starts_with($phoneInput, '+')
            ? '+'.$phoneDigits
            : $this->countryCode.$phoneDigits;
        $throttleKey = Str::transliterate($phone.'|'.request()->ip());

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            event(new Lockout(request()));
            $seconds = RateLimiter::availableIn($throttleKey);

            throw ValidationException::withMessages([
                'phone' => trans('auth.throttle', [
                    'seconds' => $seconds,
                    'minutes' => (int) ceil($seconds / 60),
                ]),
            ]);
        }

        if (! Auth::attempt(['phone' => $phone, 'password' => $this->password], $this->remember)) {
            RateLimiter::hit($throttleKey);

            throw ValidationException::withMessages([
                'phone' => trans('auth.failed'),
            ]);
        }

        RateLimiter::clear($throttleKey);
        Session::regenerate();

        $user = Auth::user();
        if ($user instanceof User && $user->current_room_id === null) {
            $user->forceFill(['presence_status' => PresenceStatus::Online])->save();
        }

        $this->redirectIntended(default: route('dashboard', absolute: false), navigate: true);
    }

    public function render(): View
    {
        return view('livewire.auth.login');
    }
}
