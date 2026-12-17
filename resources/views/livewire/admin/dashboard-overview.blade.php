<div class="space-y-6">
    <!-- Greeting & Filter Strip -->
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold tracking-tight text-slate-900">
                Good {{ $this->timeOfDayGreeting }}, {{ auth()->user()?->name }}
            </h2>
            <p class="mt-1 text-sm text-slate-500">
                {{ $this->todayLabel }} · {{ $this->kpis['expected'] }} members expected today
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            @foreach ($this->teamFilters as $filterKey => $filterLabel)
                <button
                    type="button"
                    wire:key="team-filter-{{ $filterKey }}"
                    wire:click="setTeamFilter('{{ $filterKey }}')"
                    class="rounded-full px-3.5 py-1.5 text-xs font-semibold transition {{ $teamFilter === (string) $filterKey ? 'bg-slate-900 text-white shadow-xs' : 'border border-slate-200/80 bg-white text-slate-600 hover:bg-slate-50' }}"
                >
                    {{ $filterLabel }}
                </button>
            @endforeach
        </div>
    </div>

    <!-- Top KPI Cards Row (4 Cards) -->
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <!-- Card 1: Featured Blue Gradient -->
        <div class="rounded-2xl bg-gradient-to-br from-blue-600 to-blue-500 p-5 text-white shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-xs font-medium text-blue-100">Present now</p>
                <span class="inline-flex h-2 w-2 rounded-full bg-emerald-300 animate-pulse"></span>
            </div>
            <div class="mt-3 flex items-baseline gap-2.5">
                <span class="text-3xl font-bold tracking-tight">{{ $this->kpis['present'] }}</span>
                <span class="text-xs font-medium text-blue-100">of {{ $this->kpis['expected'] }} expected</span>
            </div>
        </div>

        <!-- Card 2: Late -->
        <div class="rounded-2xl border border-slate-200/80 bg-white p-5">
            <p class="text-xs font-medium text-slate-500">Late</p>
            <div class="mt-3 flex items-baseline gap-2.5">
                <span class="text-3xl font-bold tracking-tight text-slate-900">{{ $this->kpis['late'] }}</span>
                <span class="inline-flex items-center gap-0.5 rounded-full bg-amber-50 px-2 py-0.5 text-[11px] font-semibold text-amber-700">
                    ▲ {{ $this->kpis['late_delta'] }}
                </span>
            </div>
        </div>

        <!-- Card 3: Absent -->
        <div class="rounded-2xl border border-slate-200/80 bg-white p-5">
            <p class="text-xs font-medium text-slate-500">Absent</p>
            <div class="mt-3 flex items-baseline gap-2.5">
                <span class="text-3xl font-bold tracking-tight text-slate-900">{{ $this->kpis['absent'] }}</span>
                <span class="text-xs text-slate-400">final after window</span>
            </div>
        </div>

        <!-- Card 4: Pending / Needs Review -->
        <div class="rounded-2xl border border-slate-200/80 bg-white p-5">
            <p class="text-xs font-medium text-slate-500">Pending</p>
            <div class="mt-3 flex items-baseline gap-2.5">
                <span class="text-3xl font-bold tracking-tight text-slate-900">{{ $this->kpis['pending'] }}</span>
                <span class="text-xs text-slate-400">needs review</span>
            </div>
        </div>
    </div>

    <!-- Main Content Grid (~68% Left / ~32% Right) -->
    <div class="grid gap-6 lg:grid-cols-12">
        <!-- Left Analytics Column -->
        <div class="space-y-6 lg:col-span-8">
            <!-- Attendance by date Card -->
            <div class="rounded-2xl border border-slate-200/80 bg-white p-6">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-4">
                    <div>
                        <h3 class="text-base font-semibold text-slate-900">Attendance by date</h3>
                        <p class="mt-0.5 text-xs text-slate-500">{{ $this->selectedDateLabel }}</p>
                    </div>
                    <div class="flex items-center gap-1.5">
                        <button
                            type="button"
                            wire:click="shiftDate(-1)"
                            title="Previous day"
                            class="rounded-lg border border-slate-200 p-1.5 text-slate-500 hover:bg-slate-50"
                        >
                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                            </svg>
                        </button>
                        <button
                            type="button"
                            wire:click="resetToToday"
                            class="rounded-full px-3 py-1 text-xs font-semibold {{ $this->isTodaySelected ? 'bg-[#EEF2FF] text-[#2563EB]' : 'border border-slate-200 text-slate-600 hover:bg-slate-50' }}"
                        >
                            Today
                        </button>
                        <button
                            type="button"
                            wire:click="shiftDate(1)"
                            title="Next day"
                            class="rounded-lg border border-slate-200 p-1.5 text-slate-500 hover:bg-slate-50"
                        >
                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="mt-5 grid gap-4 sm:grid-cols-2">
                    <!-- Late Sub-panel -->
                    <div class="rounded-xl border border-slate-200/80 bg-[#FAFAFA] p-4">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-semibold text-slate-900">
                                Late ({{ $this->attendanceByDate['late']->count() }})
                            </span>
                            <span class="rounded-md bg-amber-50 px-2 py-0.5 text-[10px] font-semibold text-amber-700">
                                Mobile
                            </span>
                        </div>

                        <div class="mt-3 space-y-2.5">
                            @forelse ($this->attendanceByDate['late'] as $lateRecord)
                                <div wire:key="ov-late-{{ $lateRecord->id }}" class="flex items-center justify-between gap-2.5 rounded-xl bg-white p-2.5 border border-slate-200/70">
                                    <div class="flex min-w-0 items-center gap-2.5">
                                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-amber-100 text-xs font-bold text-amber-800">
                                            {{ $lateRecord->user?->initials() }}
                                        </span>
                                        <div class="min-w-0">
                                            <p class="truncate text-xs font-semibold text-slate-900">{{ $lateRecord->user?->name }}</p>
                                            <p class="truncate text-[11px] text-slate-500">+1 202 555 {{ str_pad((string) (($lateRecord->user_id * 37) % 10000), 4, '0', STR_PAD_LEFT) }}</p>
                                        </div>
                                    </div>
                                    <span class="shrink-0 text-[11px] font-semibold text-amber-600">
                                        +{{ $lateRecord->lateness_minutes }}m
                                    </span>
                                </div>
                            @empty
                                <p class="py-3 text-xs text-slate-400">No late arrivals on this date.</p>
                            @endforelse
                        </div>
                    </div>

                    <!-- Absent Sub-panel -->
                    <div class="rounded-xl border border-slate-200/80 bg-[#FAFAFA] p-4">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-semibold text-slate-900">
                                Absent ({{ $this->attendanceByDate['absent']->count() }})
                            </span>
                            <span class="rounded-md bg-rose-50 px-2 py-0.5 text-[10px] font-semibold text-rose-700">
                                Window closed
                            </span>
                        </div>

                        <div class="mt-3 space-y-2.5">
                            @forelse ($this->attendanceByDate['absent'] as $absentRecord)
                                <div wire:key="ov-abs-{{ $absentRecord->id }}" class="flex items-center justify-between gap-2.5 rounded-xl bg-white p-2.5 border border-slate-200/70">
                                    <div class="flex min-w-0 items-center gap-2.5">
                                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-rose-100 text-xs font-bold text-rose-700">
                                            {{ $absentRecord->user?->initials() }}
                                        </span>
                                        <div class="min-w-0">
                                            <p class="truncate text-xs font-semibold text-slate-900">{{ $absentRecord->user?->name }}</p>
                                            <p class="truncate text-[11px] text-slate-500">{{ $absentRecord->schedule?->title }}</p>
                                        </div>
                                    </div>
                                    <span class="shrink-0 text-[11px] font-semibold text-rose-600">Absent</span>
                                </div>
                            @empty
                                <p class="py-3 text-xs text-slate-400">Zero absences recorded on this date.</p>
                            @endforelse
                        </div>
                    </div>
                </div>

                <p class="mt-3 text-[11px] text-slate-400">Sample phone numbers shown.</p>
            </div>

            <!-- Punctuality, last 14 days Card -->
            <div class="rounded-2xl border border-slate-200/80 bg-white p-6">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <h3 class="text-base font-semibold text-slate-900">Punctuality, last 14 days</h3>
                    <div class="flex items-center gap-4 text-xs font-medium text-slate-600">
                        <span class="inline-flex items-center gap-1.5">
                            <span class="h-2.5 w-2.5 rounded-xs bg-blue-600"></span> On time
                        </span>
                        <span class="inline-flex items-center gap-1.5">
                            <span class="h-2.5 w-2.5 rounded-xs bg-amber-500"></span> Late
                        </span>
                        <span class="inline-flex items-center gap-1.5">
                            <span class="h-2.5 w-2.5 rounded-xs bg-rose-400"></span> Absent
                        </span>
                    </div>
                </div>

                <div class="mt-6 grid grid-cols-14 items-end gap-2 h-44">
                    @foreach ($this->punctuality14Days as $day)
                        @php
                            $hasData = ($day['on_time'] + $day['late'] + $day['absent']) > 0;
                        @endphp
                        <div class="group relative flex h-full flex-col items-center justify-end gap-2">
                            <!-- Tooltip -->
                            <div class="pointer-events-none absolute -top-11 left-1/2 z-20 hidden -translate-x-1/2 whitespace-nowrap rounded-lg bg-slate-900 px-2.5 py-1 text-[10px] font-medium text-white shadow-md group-hover:block">
                                {{ $day['date'] }}: {{ $day['on_time'] }} on time · {{ $day['late'] }} late · {{ $day['absent'] }} absent
                            </div>

                            <!-- Stacked Bar -->
                            <div class="flex h-36 w-full max-w-[22px] flex-col-reverse overflow-hidden rounded-md bg-slate-100">
                                @if ($hasData)
                                    @if ($day['on_time_pct'] > 0)
                                        <div class="w-full bg-blue-600 transition-all" style="height: {{ $day['on_time_pct'] }}%"></div>
                                    @endif
                                    @if ($day['late_pct'] > 0)
                                        <div class="w-full bg-amber-500 transition-all" style="height: {{ $day['late_pct'] }}%"></div>
                                    @endif
                                    @if ($day['absent_pct'] > 0)
                                        <div class="w-full bg-rose-400 transition-all" style="height: {{ $day['absent_pct'] }}%"></div>
                                    @endif
                                @else
                                    <div class="h-2 w-full bg-slate-200"></div>
                                @endif
                            </div>

                            <span class="text-[10px] font-medium text-slate-400">{{ $day['short'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Right Column: Live Activity / Quick Watch -->
        <div class="rounded-2xl border border-slate-200/80 bg-white p-6 lg:col-span-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                <div>
                    <h3 class="text-base font-semibold text-slate-900">Live Activity</h3>
                    <p class="mt-0.5 text-xs text-slate-500">Real-time presence &amp; check-ins</p>
                </div>
                <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-0.5 text-[11px] font-semibold text-emerald-700">
                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                    Live
                </span>
            </div>

            <div class="mt-4 divide-y divide-slate-100">
                @forelse ($this->liveWatchMembers as $member)
                    @php
                        $statusDot = match ($member->presence_status->value) {
                            'in_room' => 'bg-blue-600',
                            'online' => 'bg-emerald-500',
                            'away' => 'bg-amber-400',
                            default => 'bg-slate-300',
                        };
                        $latestAtt = $member->attendances->first();
                    @endphp
                    <div wire:key="watch-{{ $member->id }}" class="flex items-center justify-between gap-3 py-3 first:pt-1 last:pb-1">
                        <div class="flex min-w-0 items-center gap-3">
                            <div class="relative flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-slate-100 text-xs font-bold text-slate-700">
                                {{ $member->initials() }}
                                <span class="absolute -bottom-0.5 -right-0.5 h-2.5 w-2.5 rounded-full border-2 border-white {{ $statusDot }}"></span>
                            </div>
                            <div class="min-w-0">
                                <p class="truncate text-xs font-semibold text-slate-900">{{ $member->name }}</p>
                                <p class="truncate text-[11px] text-slate-500">
                                    {{ $member->currentRoom?->name ?? $member->presence_status->label() }}
                                </p>
                            </div>
                        </div>

                        <div class="shrink-0 text-right">
                            @if ($latestAtt)
                                <span class="inline-block rounded-full px-2 py-0.5 text-[10px] font-semibold {{ $latestAtt->status->value === 'late' ? 'bg-amber-50 text-amber-700' : ($latestAtt->status->value === 'absent' ? 'bg-rose-50 text-rose-700' : 'bg-blue-50 text-blue-700') }}">
                                    {{ $latestAtt->status->label() }}
                                </span>
                                <p class="mt-0.5 text-[10px] text-slate-400">
                                    {{ $latestAtt->joined_at?->format('H:i') ?? '—' }}
                                </p>
                            @else
                                <span class="text-[11px] text-slate-400">{{ $member->role->label() }}</span>
                            @endif
                        </div>
                    </div>
                @empty
                    <p class="py-6 text-center text-xs text-slate-400">No matching members found.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
