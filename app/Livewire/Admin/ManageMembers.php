<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.cirvo')]
#[Title('Manage Members')]
final class ManageMembers extends Component
{
    public string $search = '';

    public string $roleFilter = 'all';

    public function mount(): void
    {
        $role = request()->query('roleFilter');
        if (is_string($role)) {
            $enum = UserRole::tryFrom($role);
            if ($enum !== null) {
                $this->roleFilter = $enum->value;
            }
        }
    }

    /**
     * @return Collection<int, User>
     */
    #[Computed]
    public function members(): Collection
    {
        return User::query()
            ->with('currentRoom')
            ->when($this->search !== '', function ($query): void {
                $term = "%{$this->search}%";
                $query->where(fn ($q) => $q->where('name', 'like', $term)->orWhere('phone', 'like', $term));
            })
            ->when($this->roleFilter !== 'all', fn ($q) => $q->where('role', $this->roleFilter))
            ->orderBy('name')
            ->get();
    }

    public function updateRole(int $userId, string $role): void
    {
        abort_unless(Auth::user()?->canManage() === true, 403);

        $enum = UserRole::tryFrom($role);

        if ($enum === null || $userId === Auth::id()) {
            return;
        }

        User::query()->whereKey($userId)->update(['role' => $enum->value]);
        unset($this->members);
    }

    public function render(): View
    {
        return view('livewire.admin.manage-members');
    }
}
