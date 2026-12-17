<div class="space-y-6">
    <!-- Controls Bar -->
    <div class="flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-slate-200 bg-white p-5">
        <div class="flex flex-wrap items-center gap-2">
            @foreach (['all' => 'All Rooms', 'office' => 'Offices', 'classroom' => 'Classrooms', 'meeting' => 'Meetings'] as $value => $label)
                <button
                    type="button"
                    wire:click="$set('typeFilter', '{{ $value }}')"
                    class="rounded-xl px-3.5 py-1.5 text-xs font-semibold transition {{ $typeFilter === $value ? 'bg-[#2563EB] text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}"
                >
                    {{ $label }}
                </button>
            @endforeach
        </div>

        <div class="flex items-center gap-2">
            <button
                type="button"
                wire:click="setPresence('online')"
                class="rounded-xl border border-slate-200 px-3 py-1.5 text-xs font-semibold text-emerald-700 hover:bg-emerald-50"
            >
                Online
            </button>
            <button
                type="button"
                wire:click="setPresence('away')"
                class="rounded-xl border border-slate-200 px-3 py-1.5 text-xs font-semibold text-amber-700 hover:bg-amber-50"
            >
                Away
            </button>
            @if (auth()->user()?->current_room_id)
                <button
                    type="button"
                    wire:click="leaveCurrentRoom"
                    class="rounded-xl border border-rose-200 bg-rose-50 px-3 py-1.5 text-xs font-semibold text-rose-700 hover:bg-rose-100"
                >
                    Leave Current Room
                </button>
            @endif
        </div>
    </div>

    <!-- Room Grid -->
    <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
        @foreach ($this->rooms as $room)
            @php
                $isHere = auth()->user()?->current_room_id === $room->id;
                $activeSession = $room->schedules->first();
            @endphp
            <div wire:key="office-room-{{ $room->id }}" class="flex flex-col justify-between rounded-2xl border {{ $isHere ? 'border-[#2563EB] ring-2 ring-blue-100' : 'border-slate-200' }} bg-white p-6">
                <div>
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <h3 class="text-base font-bold text-slate-900">{{ $room->name }}</h3>
                            <p class="mt-0.5 text-xs text-slate-500">{{ $room->type->label() }} • Capacity {{ $room->capacity }}</p>
                        </div>
                        @if ($activeSession)
                            <span class="rounded-full bg-emerald-50 px-2.5 py-0.5 text-[11px] font-semibold text-emerald-700">
                                Session Live
                            </span>
                        @endif
                    </div>

                    @if ($activeSession)
                        <div class="mt-3 rounded-xl border border-blue-100 bg-blue-50/70 px-3 py-2 text-xs text-slate-700">
                            <span class="font-semibold text-[#2563EB]">{{ $activeSession->title }}</span>
                            <span class="block text-[11px] text-slate-500">
                                {{ $activeSession->starts_at->format('H:i') }} – {{ $activeSession->ends_at->format('H:i') }} ({{ $activeSession->grace_period_minutes }}m grace)
                            </span>
                        </div>
                    @endif

                    <!-- Live Occupant Avatars -->
                    <div class="mt-5 space-y-2">
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                            Inside ({{ $room->occupants->count() }})
                        </p>
                        <div class="flex flex-wrap gap-2">
                            @forelse ($room->occupants as $occupant)
                                <div wire:key="occ-{{ $room->id }}-{{ $occupant->id }}" class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-slate-50 py-1 pl-1 pr-2.5">
                                    <span class="flex h-6 w-6 items-center justify-center rounded-full bg-[#2563EB] text-[10px] font-bold text-white">
                                        {{ $occupant->initials() }}
                                    </span>
                                    <span class="text-xs font-medium text-slate-700">{{ $occupant->name }}</span>
                                    <span class="h-2 w-2 rounded-full {{ $occupant->presence_status->value === 'away' ? 'bg-amber-400' : 'bg-emerald-500' }}"></span>
                                </div>
                            @empty
                                <p class="text-xs text-slate-400">No one inside yet</p>
                            @endforelse
                        </div>
                    </div>
                </div>

                <div class="mt-6 flex items-center justify-between border-t border-slate-200 pt-4">
                    <span class="text-xs text-slate-500">/{{ $room->slug }}</span>
                    @if ($isHere)
                        <a href="{{ route('rooms.show', $room) }}" wire:navigate class="rounded-xl bg-emerald-600 px-4 py-2 text-xs font-semibold text-white hover:bg-emerald-700">
                            Open Room
                        </a>
                    @else
                        <button
                            type="button"
                            wire:click="enterRoom({{ $room->id }})"
                            class="rounded-xl bg-[#2563EB] px-4 py-2 text-xs font-semibold text-white hover:bg-blue-700"
                        >
                            Walk In
                        </button>
                    @endif
                </div>
            </div>
        @endforeach
    </div>

    <!-- Lobby Users -->
    <div class="rounded-2xl border border-slate-200 bg-white p-6">
        <h3 class="text-sm font-semibold text-slate-900">Office Lobby ({{ $this->lobbyUsers->count() }})</h3>
        <div class="mt-3 flex flex-wrap gap-2">
            @forelse ($this->lobbyUsers as $person)
                <span class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-slate-50 px-3 py-1.5 text-xs font-medium text-slate-700">
                    <span class="h-2 w-2 rounded-full {{ $person->presence_status->value === 'away' ? 'bg-amber-400' : 'bg-emerald-500' }}"></span>
                    {{ $person->name }}
                </span>
            @empty
                <span class="text-xs text-slate-400">No teammates waiting in the lobby.</span>
            @endforelse
        </div>
    </div>
</div>
