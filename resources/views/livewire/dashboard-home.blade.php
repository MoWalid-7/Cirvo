<div class="space-y-6">
    @if (auth()->user()?->canManage())
        <livewire:admin.dashboard-overview />
    @else
    <!-- Top KPIs -->
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-2xl border border-slate-200 bg-white p-5">
            <p class="text-xs font-medium text-slate-500">Active People</p>
            <p class="mt-2 text-2xl font-bold text-slate-900">{{ $this->onlineUsersCount }}</p>
            <p class="mt-1 text-xs text-emerald-600">Live across workspace</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5">
            <p class="text-xs font-medium text-slate-500">Virtual Rooms</p>
            <p class="mt-2 text-2xl font-bold text-slate-900">{{ $this->activeRooms->count() }}</p>
            <p class="mt-1 text-xs text-slate-500">Ready to enter</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5">
            <p class="text-xs font-medium text-slate-500">Today On-Time Rate</p>
            <p class="mt-2 text-2xl font-bold text-[#2563EB]">{{ $this->todaySummary['on_time_rate'] }}%</p>
            <p class="mt-1 text-xs text-slate-500">{{ $this->todaySummary['present'] }} present / {{ $this->todaySummary['late'] }} late</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5">
            <p class="text-xs font-medium text-slate-500">Avg Lateness Today</p>
            <p class="mt-2 text-2xl font-bold text-slate-900">{{ $this->todaySummary['avg_lateness_minutes'] }}m</p>
            <p class="mt-1 text-xs text-slate-500">Grace-adjusted</p>
        </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-3">
        <!-- Active Rooms -->
        <div class="rounded-2xl border border-slate-200 bg-white p-6 lg:col-span-2">
            <div class="flex items-center justify-between">
                <h2 class="text-base font-semibold text-slate-900">Active Rooms</h2>
                <a href="{{ route('office') }}" wire:navigate class="text-xs font-semibold text-[#2563EB] hover:underline">View Floor</a>
            </div>
            <div class="mt-4 grid gap-4 sm:grid-cols-2">
                @foreach ($this->activeRooms as $room)
                    <div wire:key="dash-room-{{ $room->id }}" class="flex flex-col justify-between rounded-2xl border border-slate-200 bg-slate-50 p-4">
                        <div>
                            <div class="flex items-center justify-between">
                                <span class="text-sm font-semibold text-slate-900">{{ $room->name }}</span>
                                <span class="rounded-full bg-blue-50 px-2.5 py-0.5 text-[11px] font-semibold text-[#2563EB]">{{ $room->type->label() }}</span>
                            </div>
                            <div class="mt-3 flex flex-wrap items-center gap-1.5">
                                @forelse ($room->occupants as $occupant)
                                    <span title="{{ $occupant->name }}" class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-[#2563EB] text-[10px] font-bold text-white ring-2 ring-white">
                                        {{ $occupant->initials() }}
                                    </span>
                                @empty
                                    <span class="text-xs text-slate-400">Room empty</span>
                                @endforelse
                            </div>
                        </div>
                        <div class="mt-4 flex items-center justify-between border-t border-slate-200 pt-3">
                            <span class="text-xs text-slate-500">{{ $room->occupants->count() }} / {{ $room->capacity }} seats</span>
                            <button
                                type="button"
                                wire:click="quickJoin({{ $room->id }})"
                                class="rounded-xl bg-[#2563EB] px-3 py-1.5 text-xs font-semibold text-white hover:bg-blue-700"
                            >
                                Enter Room
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Upcoming Schedules -->
        <div class="rounded-2xl border border-slate-200 bg-white p-6">
            <h2 class="text-base font-semibold text-slate-900">Upcoming Sessions</h2>
            <div class="mt-4 space-y-3">
                @forelse ($this->upcomingSchedules as $schedule)
                    <div wire:key="dash-sched-{{ $schedule->id }}" class="rounded-xl border border-slate-200 bg-slate-50 p-3.5">
                        <div class="flex items-center justify-between gap-2">
                            <p class="truncate text-sm font-semibold text-slate-900">{{ $schedule->title }}</p>
                            @if ($schedule->isActiveAt())
                                <span class="shrink-0 rounded-full bg-emerald-50 px-2 py-0.5 text-[10px] font-semibold text-emerald-700">Live</span>
                            @endif
                        </div>
                        <p class="mt-1 text-xs text-slate-500">
                            {{ $schedule->room?->name }} • {{ $schedule->starts_at->format('M d, H:i') }}
                        </p>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">No upcoming sessions scheduled.</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Recent Attendance Activity -->
    <div class="rounded-2xl border border-slate-200 bg-white p-6">
        <h2 class="text-base font-semibold text-slate-900">Recent Check-Ins</h2>
        <div class="mt-4 overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead>
                    <tr class="text-left text-xs font-semibold uppercase tracking-wider text-slate-400">
                        <th class="pb-3">Member</th>
                        <th class="pb-3">Session</th>
                        <th class="pb-3">Joined</th>
                        <th class="pb-3">Status</th>
                        <th class="pb-3">Lateness</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($this->recentAttendances as $record)
                        <tr wire:key="dash-att-{{ $record->id }}">
                            <td class="py-3 font-medium text-slate-900">{{ $record->user?->name }}</td>
                            <td class="py-3 text-slate-600">{{ $record->schedule?->title }}</td>
                            <td class="py-3 text-slate-500">{{ $record->joined_at?->format('H:i:s') ?? '—' }}</td>
                            <td class="py-3">
                                <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-semibold text-slate-700">
                                    {{ $record->status->label() }}
                                </span>
                            </td>
                            <td class="py-3 text-slate-600">{{ $record->lateness_minutes }}m</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-4 text-center text-slate-500">No attendance logged yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @endif
</div>
