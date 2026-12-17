<?php

declare(strict_types=1);

namespace App\Livewire\Auth;

use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.auth')]
#[Title('Reset your password')]
final class ForgotPassword extends Component
{
    public string $phone = '';

    public string $countryCode = '+20';

    public function sendResetCode(): void
    {
        $validated = $this->validate([
            'phone' => ['required', 'string', 'regex:/^[0-9]{7,14}$/'],
            'countryCode' => ['required', 'string', 'in:+20,+966,+971,+962,+974,+965,+973,+968,+961,+970'],
        ]);

        $normalizedPhone = $validated['countryCode'].trim($validated['phone']);
        $user = User::query()->where('phone', $normalizedPhone)->first();

        if ($user !== null) {
            $otp = str_pad((string) random_int(0, 9999), 4, '0', STR_PAD_LEFT);
            Cache::put(
                "cirvo.password_reset_otp.{$normalizedPhone}",
                Hash::make($otp),
                now()->addMinutes(15),
            );
        }

        session()->flash('status', 'If an account matches that phone number, a 4-digit reset code has been sent.');
        session()->put('cirvo.reset_phone', $normalizedPhone);

        $this->redirect(route('phone.password.reset', ['phone' => $normalizedPhone], absolute: false), navigate: true);
    }

    public function render(): View
    {
        return view('livewire.auth.forgot-password');
    }
}
