<?php

declare(strict_types=1);

namespace App\Livewire\Member;

use App\Models\Attendance;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.cirvo')]
#[Title('My Sessions')]
final class MySessions extends Component
{
    /**
     * @return Collection<int, Attendance>
     */
    #[Computed]
    public function sessions(): Collection
    {
        return Attendance::query()
            ->with(['schedule.room', 'schedule.host'])
            ->where('user_id', Auth::id())
            ->whereNotNull('joined_at')
            ->orderByDesc('joined_at')
            ->get();
    }

    public function render(): View
    {
        return view('livewire.member.my-sessions');
    }
}
