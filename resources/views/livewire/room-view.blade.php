<div class="space-y-6">
    <!-- Room Header & Media Controls -->
    <div class="flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-slate-200 bg-white p-6">
        <div>
            <div class="flex items-center gap-2.5">
                <h2 class="text-xl font-bold text-slate-900">{{ $this->room->name }}</h2>
                <span class="rounded-full bg-blue-50 px-2.5 py-0.5 text-xs font-semibold text-[#2563EB]">
                    {{ $this->room->type->label() }}
                </span>
            </div>
            @if ($this->activeSchedule)
                <p class="mt-1 text-sm text-slate-600">
                    Active Session: <span class="font-semibold text-slate-900">{{ $this->activeSchedule->title }}</span>
                    • Ends {{ $this->activeSchedule->ends_at->format('H:i') }}
                    @if ($this->myAttendance)
                        • Checked in:
                        <span class="font-semibold text-[#2563EB]">{{ $this->myAttendance->status->label() }}</span>
                        @if ($this->myAttendance->lateness_minutes > 0)
                            ({{ $this->myAttendance->lateness_minutes }}m late)
                        @endif
                    @endif
                </p>
            @else
                <p class="mt-1 text-sm text-slate-500">Drop-in room • No scheduled session currently active</p>
            @endif
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <button
                type="button"
                wire:click="toggleMic"
                class="rounded-xl border px-3.5 py-2 text-xs font-semibold {{ $micEnabled ? 'border-slate-200 bg-white text-slate-700 hover:bg-slate-50' : 'border-rose-200 bg-rose-50 text-rose-700' }}"
            >
                Mic: {{ $micEnabled ? 'On' : 'Muted' }}
            </button>
            <button
                type="button"
                wire:click="toggleCamera"
                class="rounded-xl border px-3.5 py-2 text-xs font-semibold {{ $cameraEnabled ? 'border-blue-200 bg-blue-50 text-[#2563EB]' : 'border-slate-200 bg-white text-slate-700 hover:bg-slate-50' }}"
            >
                Cam: {{ $cameraEnabled ? 'On' : 'Off' }}
            </button>
            <button
                type="button"
                wire:click="toggleAway"
                class="rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50"
            >
                {{ auth()->user()?->presence_status->value === 'away' ? 'Set Active' : 'Step Away' }}
            </button>
            <button
                type="button"
                wire:click="leaveRoom"
                class="rounded-xl bg-rose-600 px-4 py-2 text-xs font-semibold text-white hover:bg-rose-700"
            >
                Leave Room
            </button>
        </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-12">
        <!-- Live Participants Grid -->
        <div class="rounded-2xl border border-slate-200 bg-white p-6 lg:col-span-7">
            <div class="flex items-center justify-between">
                <h3 class="text-sm font-semibold text-slate-900">Participants ({{ $this->occupants->count() }})</h3>
                <span class="text-xs text-slate-400">presence-room.{{ $roomId }}</span>
            </div>
            <div class="mt-4 grid gap-4 sm:grid-cols-2">
                @foreach ($this->occupants as $participant)
                    <div wire:key="room-occ-{{ $participant->id }}" class="flex items-center gap-3 rounded-2xl border border-slate-200 bg-slate-50 p-4">
                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-[#2563EB] text-sm font-bold text-white">
                            {{ $participant->initials() }}
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-semibold text-slate-900">{{ $participant->name }}</p>
                            <p class="text-xs text-slate-500">{{ $participant->role->label() }}</p>
                        </div>
                        <span class="rounded-full px-2 py-0.5 text-[11px] font-semibold {{ $participant->presence_status->value === 'away' ? 'bg-amber-50 text-amber-700' : 'bg-emerald-50 text-emerald-700' }}">
                            {{ $participant->presence_status->label() }}
                        </span>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Instant Reverb Room Chat -->
        <div class="flex h-[32rem] flex-col rounded-2xl border border-slate-200 bg-white lg:col-span-5">
            <div class="border-b border-slate-200 px-5 py-4">
                <h3 class="text-sm font-semibold text-slate-900">Room Chat</h3>
            </div>

            <div class="flex-1 space-y-3 overflow-y-auto p-5">
                @forelse ($this->messages as $msg)
                    <div wire:key="room-msg-{{ $msg->id }}" class="rounded-xl border border-slate-200 bg-slate-50 p-3">
                        <div class="flex items-center justify-between text-xs">
                            <span class="font-semibold text-slate-900">{{ $msg->sender?->name }}</span>
                            <span class="text-slate-400">{{ $msg->created_at?->format('H:i') }}</span>
                        </div>
                        <p class="mt-1 text-sm text-slate-700">{{ $msg->body }}</p>
                    </div>
                @empty
                    <p class="text-center text-xs text-slate-400">No messages in this room yet.</p>
                @endforelse
            </div>

            <form wire:submit="sendMessage" class="flex items-center gap-2 border-t border-slate-200 p-4">
                <input
                    type="text"
                    wire:model="messageBody"
                    placeholder="Message everyone in {{ $this->room->name }}..."
                    class="flex-1 rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2 text-sm text-slate-900 focus:border-[#2563EB] focus:bg-white focus:outline-none"
                />
                <button type="submit" class="rounded-xl bg-[#2563EB] px-4 py-2 text-xs font-semibold text-white hover:bg-blue-700">
                    Send
                </button>
            </form>
        </div>
    </div>
</div>
