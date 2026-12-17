<?php

declare(strict_types=1);

namespace App\Livewire;

use DateTimeZone;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.cirvo')]
#[Title('Workspace Settings')]
final class Settings extends Component
{
    public string $name = '';

    public string $phone = '';

    public string $timezone = 'UTC';

    public bool $saved = false;

    public function mount(): void
    {
        $user = Auth::user();

        if ($user !== null) {
            $this->name = $user->name;
            $this->phone = $user->phone ?? '';
            $this->timezone = $user->timezone;
        }
    }

    /**
     * @return array<int, string>
     */
    #[Computed]
    public function timezones(): array
    {
        return DateTimeZone::listIdentifiers();
    }

    public function save(): void
    {
        $user = Auth::user();

        if ($user === null) {
            return;
        }

        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'regex:/^\+?[0-9]{8,15}$/', 'unique:users,phone,'.$user->id],
            'timezone' => ['required', 'string', 'timezone'],
        ]);

        $user->forceFill($validated)->save();
        $this->saved = true;
    }

    public function render(): View
    {
        return view('livewire.settings');
    }
}
