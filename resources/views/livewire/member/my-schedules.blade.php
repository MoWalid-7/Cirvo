<div class="rounded-2xl border border-slate-200 bg-white p-6">
    <h2 class="text-base font-semibold text-slate-900">My Schedules</h2>
    <div class="mt-4 grid gap-4 md:grid-cols-2 lg:grid-cols-3">
        @forelse ($this->schedules as $schedule)
            <div wire:key="my-sched-{{ $schedule->id }}" class="flex flex-col justify-between rounded-2xl border border-slate-200 bg-slate-50 p-5">
                <div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="rounded-full bg-blue-50 px-2.5 py-0.5 text-[11px] font-semibold text-[#2563EB]">
                            {{ $schedule->room?->name }}
                        </span>
                        @if ($schedule->isActiveAt())
                            <span class="rounded-full bg-emerald-50 px-2.5 py-0.5 text-[11px] font-semibold text-emerald-700">Live Now</span>
                        @endif
                    </div>
                    <h3 class="mt-3 text-sm font-bold text-slate-900">{{ $schedule->title }}</h3>
                    <p class="mt-1 text-xs text-slate-500">Host: {{ $schedule->host?->name }}</p>
                    <p class="mt-2 text-xs font-medium text-slate-700">
                        {{ $schedule->starts_at->format('M d, H:i') }} – {{ $schedule->ends_at->format('H:i') }}
                    </p>
                </div>

                @if ($schedule->room)
                    <button
                        type="button"
                        wire:click="enterSessionRoom({{ $schedule->room->id }})"
                        class="mt-4 w-full rounded-xl bg-[#2563EB] px-4 py-2 text-xs font-semibold text-white hover:bg-blue-700"
                    >
                        Enter Room
                    </button>
                @endif
            </div>
        @empty
            <p class="text-sm text-slate-500">No upcoming sessions scheduled.</p>
        @endforelse
    </div>
</div>
