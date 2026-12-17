<?php

use Laravel\Fortify\Features;
use Livewire\Livewire;
use App\Livewire\Auth\RegisterCompany;

beforeEach(function () {
    $this->skipUnlessFortifyHas(Features::registration());
});

test('registration screen can be rendered', function () {
    $response = $this->get(route('register'));

    $response->assertOk();
});

test('new users can register', function () {
    Livewire::test(RegisterCompany::class)
        ->set('name', 'John Doe')
        ->set('companyName', 'Test Academy')
        ->set('countryCode', '+20')
        ->set('phone', '1000000000')
        ->set('studentCount', '21–50')
        ->set('password', 'password')
        ->set('password_confirmation', 'password')
        ->set('terms', true)
        ->call('register')
        ->assertHasNoErrors()
        ->assertRedirect(route('dashboard', absolute: false));

    $this->assertAuthenticated();
});
