<?php

use App\Livewire\Auth\ForgotPassword;
use App\Livewire\Auth\ResetPassword;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;

test('reset password link screen can be rendered', function () {
    $this->get(route('password.request'))->assertOk();
});

test('reset code can be requested for a phone account', function () {
    $user = User::factory()->create(['phone' => '+201000000010']);

    Livewire::test(ForgotPassword::class)
        ->set('countryCode', '+20')
        ->set('phone', '1000000010')
        ->call('sendResetCode')
        ->assertHasNoErrors();

    expect(Cache::has('cirvo.password_reset_otp.+201000000010'))->toBeTrue();
});

test('reset password screen can be rendered', function () {
    $this->get(route('phone.password.reset'))->assertOk();
});

test('password can be reset with valid phone OTP', function () {
    $user = User::factory()->create(['phone' => '+201000000011']);
    Cache::put(
        'cirvo.password_reset_otp.+201000000011',
        Hash::make('1234'),
        now()->addMinutes(15),
    );

    Livewire::test(ResetPassword::class)
        ->set('phone', '+201000000011')
        ->set('otp1', '1')
        ->set('otp2', '2')
        ->set('otp3', '3')
        ->set('otp4', '4')
        ->set('password', 'password')
        ->set('password_confirmation', 'password')
        ->call('resetPassword')
        ->assertHasNoErrors();

    expect(Hash::check('password', $user->fresh()->password))->toBeTrue();
});
