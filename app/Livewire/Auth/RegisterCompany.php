<?php

declare(strict_types=1);

namespace App\Livewire\Auth;

use App\Enums\PresenceStatus;
use App\Enums\RoomType;
use App\Enums\UserRole;
use App\Models\Company;
use App\Models\Room;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.auth')]
#[Title('Register your company')]
final class RegisterCompany extends Component
{
    public string $name = '';

    public string $companyName = '';

    public string $phone = '';

    public string $countryCode = '+20';

    public string $studentCount = '';

    public string $password = '';

    public string $password_confirmation = '';

    public bool $terms = false;

    public function register(): void
    {
        $localPhone = preg_replace('/\D/', '', trim($this->phone)) ?? '';
        $this->phone = $localPhone;

        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'companyName' => ['required', 'string', 'max:160'],
            'phone' => ['required', 'string', 'regex:/^[0-9]{7,14}$/'],
            'countryCode' => ['required', 'string', 'in:+20,+966,+971,+962,+974,+965,+973,+968,+961,+970'],
            'studentCount' => ['required', 'string', 'max:40'],
            'password' => ['required', 'string', 'confirmed', Password::defaults()],
            'terms' => ['accepted'],
        ]);

        $phone = $validated['countryCode'].trim($validated['phone']);

        if (User::query()->where('phone', $phone)->exists()) {
            throw ValidationException::withMessages([
                'phone' => 'This phone number is already registered.',
            ]);
        }

        /** @var User $user */
        $user = DB::transaction(function () use ($validated, $phone): User {
            $company = Company::query()->create([
                'name' => $validated['companyName'],
                'slug' => Str::slug($validated['companyName']).'-'.Str::lower(Str::random(4)),
            ]);

            Room::query()->create([
                'name' => "{$company->name} Main Office",
                'slug' => Str::slug($company->name).'-office-'.Str::lower(Str::random(4)),
                'type' => RoomType::Office,
                'capacity' => 30,
                'is_active' => true,
                'settings' => ['mic_default' => true, 'recording_auto_sync' => true],
            ]);

            return User::query()->forceCreate([
                'company_id' => $company->id,
                'name' => $validated['name'],
                'phone' => $phone,
                'password' => $validated['password'],
                'role' => UserRole::Admin,
                'presence_status' => PresenceStatus::Online,
                'timezone' => 'UTC',
                'email_verified_at' => now(),
            ]);
        });

        event(new Registered($user));

        Auth::login($user);
        Session::regenerate();

        $this->redirect(route('dashboard', absolute: false), navigate: true);
    }

    public function render(): View
    {
        return view('livewire.auth.register-company');
    }
}
