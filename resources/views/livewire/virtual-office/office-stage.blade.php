<div class="space-y-5">
    <!-- Main Canvas Header -->
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold tracking-tight text-slate-900">Virtual office</h2>
            <p class="mt-0.5 text-sm text-slate-500">
                {{ auth()->user()?->company?->name ?? 'Masar HQ' }} - walk close to someone to start talking
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            @foreach ($this->zones as $zoneKey => $zoneMeta)
                <button
                    type="button"
                    wire:key="zone-pill-{{ $zoneKey }}"
                    wire:click="moveToZone('{{ $zoneKey }}')"
                    class="rounded-full px-3.5 py-1.5 text-xs font-semibold transition {{ $currentZone === $zoneKey ? 'bg-blue-600 text-white shadow-xs' : 'border border-slate-200/80 bg-white text-slate-600 hover:bg-slate-50' }}"
                >
                    {{ $zoneMeta['label'] }}
                </button>
            @endforeach

            <button
                type="button"
                wire:click="openInviteModal"
                class="inline-flex items-center gap-1.5 rounded-full border border-blue-200 bg-blue-50 px-3.5 py-1.5 text-xs font-semibold text-blue-700 transition hover:bg-blue-100"
            >
                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M18 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0ZM3 19.235v-.11a6.375 6.375 0 0 1 12.75 0v.109A12.318 12.318 0 0 1 9.374 21c-2.331 0-4.512-.645-6.374-1.766Z" />
                </svg>
                <span>Invite</span>
            </button>
        </div>
    </div>

    <!-- Interactive Isometric 3D Office Stage -->
    <div class="relative h-[38rem] w-full overflow-hidden rounded-3xl border border-slate-800/80 bg-gradient-to-br from-[#090E1A] via-[#0F172A] to-[#111C33] shadow-xl">
        <!-- Ambient cyan / violet / blue lighting -->
        <div class="pointer-events-none absolute inset-0">
            <div class="absolute left-[24%] top-[28%] h-72 w-72 rounded-full bg-blue-600/20 blur-3xl"></div>
            <div class="absolute right-[18%] top-[22%] h-64 w-64 rounded-full bg-violet-600/20 blur-3xl"></div>
            <div class="absolute bottom-[12%] left-[44%] h-72 w-72 rounded-full bg-cyan-500/15 blur-3xl"></div>
        </div>

        <!-- Isometric 2.5D Architectural Floorplan SVG -->
        <svg viewBox="0 0 1200 680" class="pointer-events-none absolute inset-0 h-full w-full opacity-95" preserveAspectRatio="xMidYMid slice">
            <defs>
                <linearGradient id="isoFloor" x1="0" y1="0" x2="1" y2="1">
                    <stop offset="0%" stop-color="#1E293B" stop-opacity="0.7" />
                    <stop offset="100%" stop-color="#0F172A" stop-opacity="0.92" />
                </linearGradient>
                <linearGradient id="isoGlowCyan" x1="0" y1="0" x2="1" y2="0">
                    <stop offset="0%" stop-color="#22D3EE" stop-opacity="0.55" />
                    <stop offset="100%" stop-color="#2563EB" stop-opacity="0.25" />
                </linearGradient>
                <linearGradient id="isoGlowViolet" x1="0" y1="0" x2="1" y2="1">
                    <stop offset="0%" stop-color="#8B5CF6" stop-opacity="0.5" />
                    <stop offset="100%" stop-color="#2563EB" stop-opacity="0.2" />
                </linearGradient>
                <pattern id="isoGrid" width="48" height="28" patternUnits="userSpaceOnUse">
                    <path d="M 24 0 L 48 14 L 24 28 L 0 14 Z" fill="none" stroke="#334155" stroke-opacity="0.35" stroke-width="0.8" />
                </pattern>
            </defs>

            <!-- Isometric Main Platform -->
            <polygon points="600,65 1090,335 600,615 110,335" fill="url(#isoFloor)" stroke="#334155" stroke-width="1.5" />
            <polygon points="600,65 1090,335 600,615 110,335" fill="url(#isoGrid)" />
            <polygon points="110,335 600,615 600,636 110,356" fill="#0B1120" />
            <polygon points="1090,335 600,615 600,636 1090,356" fill="#070B14" />

            <!-- Zone 1: Studio A (Meeting Table & Chairs) -->
            <polygon points="390,195 570,295 415,380 235,280" fill="#172554" fill-opacity="0.45" stroke="url(#isoGlowCyan)" stroke-width="1.5" />
            <!-- Conference Table -->
            <polygon points="405,245 485,290 420,326 340,281" fill="#1E3A8A" stroke="#38BDF8" stroke-width="1.2" />
            <polygon points="340,281 420,326 420,336 340,291" fill="#0F172A" />
            <!-- Chairs around table -->
            <circle cx="372" cy="248" r="8" fill="#3B82F6" fill-opacity="0.85" />
            <circle cx="448" cy="248" r="8" fill="#3B82F6" fill-opacity="0.85" />
            <circle cx="332" cy="300" r="8" fill="#38BDF8" fill-opacity="0.85" />
            <circle cx="448" cy="336" r="8" fill="#38BDF8" fill-opacity="0.85" />

            <!-- Zone 2: Lounge (Sofas & Coffee Table) -->
            <polygon points="755,155 955,265 815,342 615,232" fill="#2E1065" fill-opacity="0.38" stroke="url(#isoGlowViolet)" stroke-width="1.5" />
            <!-- L-shaped Lounge Sofa -->
            <polygon points="735,195 825,245 800,260 710,210" fill="#6D28D9" stroke="#A78BFA" stroke-width="1" />
            <polygon points="825,245 875,218 898,231 848,258" fill="#5B21B6" stroke="#A78BFA" stroke-width="1" />
            <!-- Coffee Table -->
            <ellipse cx="785" cy="268" rx="34" ry="18" fill="#1E1B4B" stroke="#22D3EE" stroke-opacity="0.7" stroke-width="1.2" />

            <!-- Zone 3: Mentor Desks (Bookshelves & Workstations) -->
            <polygon points="415,390 585,485 435,568 265,473" fill="#083344" fill-opacity="0.45" stroke="#22D3EE" stroke-opacity="0.55" stroke-width="1.5" />
            <!-- Desks -->
            <polygon points="365,435 435,474 410,488 340,449" fill="#0E7490" stroke="#67E8F9" stroke-width="1" />
            <polygon points="455,485 525,524 500,538 430,499" fill="#0E7490" stroke="#67E8F9" stroke-width="1" />
            <!-- Bookshelf partition -->
            <polygon points="295,435 360,398 360,425 295,462" fill="#1E293B" stroke="#38BDF8" stroke-opacity="0.5" stroke-width="1" />

            <!-- Zone 4: Focus Room (Quiet Glass Pod) -->
            <polygon points="775,355 965,460 815,542 625,437" fill="#064E3B" fill-opacity="0.35" stroke="#34D399" stroke-opacity="0.55" stroke-width="1.5" />
            <polygon points="755,412 845,462 805,484 715,434" fill="#065F46" stroke="#6EE7B7" stroke-width="1" />
        </svg>

        <!-- Clickable Zone Markers -->
        @foreach ($this->zones as $zoneKey => $zoneMeta)
            <button
                type="button"
                wire:key="stage-zone-{{ $zoneKey }}"
                wire:click="moveToZone('{{ $zoneKey }}')"
                style="left: {{ $zoneMeta['x'] }}%; top: {{ $zoneMeta['y'] }}%;"
                class="group absolute z-10 -translate-x-1/2 -translate-y-1/2 rounded-full border px-3 py-1 text-[11px] font-semibold backdrop-blur-md transition {{ $currentZone === $zoneKey ? 'border-cyan-400 bg-cyan-500/20 text-cyan-200 shadow-[0_0_20px_rgba(34,211,238,0.35)]' : 'border-slate-600/70 bg-slate-900/70 text-slate-300 hover:border-blue-400 hover:text-white' }}"
            >
                {{ $zoneMeta['label'] }}
            </button>
        @endforeach

        <!-- Live Occupant Avatars on Stage -->
        @foreach ($this->onlineRoster as $member)
            @php
                $isMe = $member['id'] === $userId;
                $isNear = ! $isMe && $this->proximityPeers->contains('id', $member['id']);
            @endphp
            <button
                type="button"
                wire:key="stage-avatar-{{ $member['id'] }}"
                wire:click="focusMember({{ $member['id'] }})"
                style="left: {{ $member['x'] }}%; top: {{ $member['y'] }}%;"
                class="group absolute z-20 -translate-x-1/2 -translate-y-1/2 transition-all duration-500 ease-out focus:outline-none"
            >
                <div class="relative flex flex-col items-center">
                    @if ($member['hand'])
                        <span class="mb-1 rounded-full bg-amber-400 px-1.5 py-0.5 text-[9px] font-bold text-slate-950 shadow">
                            ✋
                        </span>
                    @endif

                    <div class="relative flex h-10 w-10 items-center justify-center rounded-full border-2 text-xs font-bold text-white shadow-lg transition {{ $isMe ? 'border-cyan-300 ring-4 ring-cyan-400/25 ' . $member['color'] : ($isNear ? 'border-emerald-400 ring-4 ring-emerald-400/25 ' . $member['color'] : 'border-slate-900 ' . $member['color']) }}">
                        {{ $member['initials'] }}

                        @if (! $member['mic'])
                            <span class="absolute -bottom-1 -right-1 flex h-4 w-4 items-center justify-center rounded-full bg-rose-600 text-[8px] text-white ring-2 ring-slate-900">
                                ✕
                            </span>
                        @endif
                    </div>

                    <span class="mt-1 rounded-md bg-slate-950/85 px-2 py-0.5 text-[10px] font-medium text-slate-200 backdrop-blur-xs">
                        {{ $isMe ? 'You' : \Illuminate\Support\Str::before($member['name'], ' ') }}
                    </span>
                </div>
            </button>
        @endforeach

        <!-- Floating Online Roster Card (Top-Left) -->
        <aside class="absolute left-5 top-5 z-30 w-60 rounded-2xl border border-slate-700/70 bg-slate-900/90 p-4 text-white shadow-2xl backdrop-blur-md">
            <div class="flex items-center justify-between border-b border-slate-800 pb-3">
                <div class="flex items-center gap-2">
                    <span class="h-2 w-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    <span class="text-xs font-semibold tracking-wide text-white">
                        Online · {{ $this->onlineRoster->count() }}
                    </span>
                </div>
                <button
                    type="button"
                    wire:click="openInviteModal"
                    class="rounded-md bg-blue-600/25 px-2 py-0.5 text-[10px] font-semibold text-blue-300 hover:bg-blue-600/40"
                >
                    + Invite
                </button>
            </div>

            <div class="mt-3 max-h-72 space-y-1.5 overflow-y-auto pr-1">
                @foreach ($this->onlineRoster as $member)
                    <button
                        type="button"
                        wire:key="roster-row-{{ $member['id'] }}"
                        wire:click="focusMember({{ $member['id'] }})"
                        class="flex w-full items-center justify-between gap-2.5 rounded-xl px-2 py-1.5 text-left transition {{ $focusedUserId === $member['id'] ? 'bg-blue-600/25 ring-1 ring-blue-400/50' : 'hover:bg-slate-800/80' }}"
                    >
                        <div class="flex min-w-0 items-center gap-2.5">
                            <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full {{ $member['color'] }} text-[10px] font-bold text-white">
                                {{ $member['initials'] }}
                            </span>
                            <div class="min-w-0">
                                <p class="truncate text-xs font-semibold text-white">
                                    {{ $member['name'] }}{{ $member['id'] === $userId ? ' (You)' : '' }}
                                </p>
                                <p class="truncate text-[10px] text-slate-400">{{ $member['zone'] }}</p>
                            </div>
                        </div>

                        @if ($member['hand'])
                            <span class="text-xs">✋</span>
                        @elseif (! $member['mic'])
                            <span class="text-[10px] text-rose-400">Muted</span>
                        @endif
                    </button>
                @endforeach
            </div>
        </aside>

        <!-- Incoming Real-Time Invite Banner (Top-Center) -->
        @if ($pendingInvite !== null)
            <div class="absolute left-1/2 top-5 z-40 flex -translate-x-1/2 items-center gap-3 rounded-2xl border border-cyan-400/50 bg-slate-900/95 px-4 py-2.5 text-white shadow-2xl backdrop-blur-md">
                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-blue-600 text-xs font-bold text-white">
                    {{ $pendingInvite['inviter_initials'] }}
                </span>
                <div class="text-xs">
                    <p class="font-semibold text-white">{{ $pendingInvite['inviter_name'] }} invited you</p>
                    <p class="text-[11px] text-cyan-300">Join {{ $pendingInvite['zone'] }}</p>
                </div>
                <button
                    type="button"
                    wire:click="acceptPendingInvite"
                    class="rounded-lg bg-blue-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-blue-700"
                >
                    Join
                </button>
                <button
                    type="button"
                    wire:click="dismissPendingInvite"
                    class="rounded-lg px-2 py-1 text-xs text-slate-400 hover:text-white"
                >
                    ✕
                </button>
            </div>
        @endif

        <!-- Proximity Voice Status Pill (Top-Right) -->
        @if ($this->proximityPeers->isNotEmpty())
            <div class="absolute right-5 top-5 z-30 flex items-center gap-2 rounded-full border border-emerald-400/40 bg-emerald-950/85 px-3.5 py-1.5 text-xs font-medium text-emerald-200 backdrop-blur-md">
                <span class="h-2 w-2 rounded-full bg-emerald-400 animate-ping"></span>
                Talking near {{ $this->proximityPeers->pluck('name')->map(fn (string $n): string => \Illuminate\Support\Str::before($n, ' '))->implode(', ') }}
            </div>
        @endif

        <!-- Current User Tile (Bottom-Right) -->
        <div class="absolute bottom-5 right-5 z-30 flex h-28 w-40 flex-col justify-between rounded-xl border-2 border-cyan-400/70 bg-teal-950/90 p-3 text-white shadow-[0_0_25px_rgba(34,211,238,0.2)] backdrop-blur-md">
            <div class="flex items-center justify-between">
                <span class="rounded-md bg-cyan-500/20 px-1.5 py-0.5 text-[10px] font-semibold text-cyan-200">
                    {{ $currentZone }}
                </span>
                <div class="flex items-center gap-1 text-[10px]">
                    <span class="{{ $micEnabled ? 'text-emerald-300' : 'text-rose-400' }}">
                        {{ $micEnabled ? 'Mic' : 'Muted' }}
                    </span>
                </div>
            </div>

            <div class="flex items-end justify-between">
                <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-gradient-to-br from-cyan-400 to-blue-600 text-sm font-bold text-white shadow">
                    {{ auth()->user()?->initials() }}
                </span>
                <span class="text-xs font-semibold text-cyan-100">You</span>
            </div>
        </div>

        <!-- Floating Bottom Control Dock (Centered Pill Bar) -->
        <div class="absolute bottom-5 left-1/2 z-30 flex -translate-x-1/2 items-center gap-2.5 rounded-full border border-slate-700/80 bg-slate-900/90 px-3 py-2 shadow-2xl backdrop-blur-md">
            <button
                type="button"
                wire:click="leaveOffice"
                class="inline-flex items-center gap-2 rounded-full bg-rose-600 px-4 py-2 text-xs font-semibold text-white transition hover:bg-rose-700"
            >
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
                </svg>
                <span>Leave</span>
            </button>

            <button
                type="button"
                wire:click="toggleCamera"
                title="Toggle Camera"
                class="flex h-9 w-9 items-center justify-center rounded-full border transition {{ $cameraEnabled ? 'border-blue-400 bg-blue-600 text-white' : 'border-slate-700 bg-slate-800 text-slate-300 hover:bg-slate-700 hover:text-white' }}"
            >
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m15.75 10.5 4.72-4.72a.75.75 0 0 1 1.28.53v11.38a.75.75 0 0 1-1.28.53l-4.72-4.72M4.5 18.75h9a2.25 2.25 0 0 0 2.25-2.25v-9a2.25 2.25 0 0 0-2.25-2.25h-9A2.25 2.25 0 0 0 2.25 7.5v9a2.25 2.25 0 0 0 2.25 2.25Z" />
                </svg>
            </button>

            <button
                type="button"
                wire:click="toggleMic"
                title="Toggle Microphone"
                class="flex h-9 w-9 items-center justify-center rounded-full border transition {{ $micEnabled ? 'border-slate-700 bg-slate-800 text-emerald-400 hover:bg-slate-700' : 'border-rose-500/60 bg-rose-600 text-white' }}"
            >
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 18.75a6 6 0 0 0 6-6v-1.5m-6 7.5a6 6 0 0 1-6-6v-1.5m6 7.5v3.75m-3.75 0h7.5M12 15.75a3 3 0 0 1-3-3V4.5a3 3 0 1 1 6 0v8.25a3 3 0 0 1-3 3Z" />
                </svg>
            </button>

            <button
                type="button"
                wire:click="toggleHand"
                title="Raise Hand / Proximity Ping"
                class="flex h-9 w-9 items-center justify-center rounded-full border transition {{ $handRaised ? 'border-amber-400 bg-amber-500 text-slate-950' : 'border-slate-700 bg-slate-800 text-slate-300 hover:bg-slate-700 hover:text-white' }}"
            >
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.05 4.575a1.575 1.575 0 1 0-3.15 0v3m3.15-3v-1.5a1.575 1.575 0 0 1 3.15 0v1.5m-3.15 0 .075 5.925m3.075.75V4.575m0 0a1.575 1.575 0 0 1 3.15 0V15M6.9 7.575a1.575 1.575 0 1 0-3.15 0v8.175a6.75 6.75 0 0 0 6.75 6.75h2.018a5.25 5.25 0 0 0 3.712-1.538l1.732-1.732a5.25 5.25 0 0 0 1.538-3.712l.003-2.024a.668.668 0 0 1 .198-.471 1.575 1.575 0 1 0-2.228-2.228 3.818 3.818 0 0 0-1.12 2.687M6.9 7.575V12m6.27 4.318A4.49 4.49 0 0 1 16.35 15" />
                </svg>
            </button>
        </div>
    </div>

    <!-- Invite Modal -->
    @if ($showInviteModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/50 p-4 backdrop-blur-xs">
            <div class="w-full max-w-lg rounded-2xl border border-slate-200 bg-white p-6 shadow-2xl">
                <div class="flex items-start justify-between border-b border-slate-100 pb-4">
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Invite to {{ $currentZone }}</h3>
                        <p class="mt-0.5 text-xs text-slate-500">Send a live ping, copy the room link, or invite by email.</p>
                    </div>
                    <button type="button" wire:click="closeInviteModal" class="rounded-lg p-1 text-slate-400 hover:bg-slate-100 hover:text-slate-700">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                @if ($inviteFeedback)
                    <div class="mt-4 rounded-xl border border-emerald-200 bg-emerald-50 px-3.5 py-2 text-xs font-medium text-emerald-700">
                        {{ $inviteFeedback }}
                    </div>
                @endif

                <!-- Shareable Link -->
                <div class="mt-4" x-data="{ copied: false }">
                    <label class="block text-xs font-semibold text-slate-700">Shareable Zone Link</label>
                    <div class="mt-1.5 flex items-center gap-2">
                        <input
                            type="text"
                            readonly
                            value="{{ $this->inviteLink }}"
                            class="flex-1 rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-xs text-slate-600"
                        />
                        <button
                            type="button"
                            @click="navigator.clipboard.writeText(@js($this->inviteLink)); copied = true; setTimeout(() => copied = false, 2000)"
                            class="shrink-0 rounded-lg bg-slate-900 px-3.5 py-2 text-xs font-semibold text-white hover:bg-slate-800"
                        >
                            <span x-show="!copied">Copy link</span>
                            <span x-show="copied" style="display: none;">Copied!</span>
                        </button>
                    </div>
                </div>

                <!-- Invite Workspace Member Live -->
                <div class="mt-5">
                    <div class="flex items-center justify-between">
                        <label class="text-xs font-semibold text-slate-700">Invite Teammate Live</label>
                        <input
                            type="search"
                            wire:model.live.debounce.200ms="inviteSearch"
                            placeholder="Filter teammates..."
                            class="w-44 rounded-lg border border-slate-200 bg-slate-50 px-2.5 py-1 text-xs text-slate-900 focus:border-blue-600 focus:bg-white focus:outline-none"
                        />
                    </div>

                    <div class="mt-2.5 max-h-44 divide-y divide-slate-100 overflow-y-auto rounded-xl border border-slate-200">
                        @forelse ($this->invitableUsers as $person)
                            <div wire:key="inv-user-{{ $person->id }}" class="flex items-center justify-between gap-3 px-3 py-2.5">
                                <div class="flex min-w-0 items-center gap-2.5">
                                    <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-blue-600 text-[10px] font-bold text-white">
                                        {{ $person->initials() }}
                                    </span>
                                    <div class="min-w-0">
                                        <p class="truncate text-xs font-semibold text-slate-900">{{ $person->name }}</p>
                                        <p class="truncate text-[11px] text-slate-500">{{ $person->role->label() }} · {{ $person->presence_status->label() }}</p>
                                    </div>
                                </div>
                                <button
                                    type="button"
                                    wire:click="inviteUser({{ $person->id }})"
                                    class="shrink-0 rounded-lg bg-blue-50 px-3 py-1.5 text-xs font-semibold text-blue-700 hover:bg-blue-100"
                                >
                                    Invite
                                </button>
                            </div>
                        @empty
                            <p class="p-4 text-center text-xs text-slate-400">No teammates found.</p>
                        @endforelse
                    </div>
                </div>

                <!-- Invite by Email -->
                <form wire:submit="sendEmailInvite" class="mt-5 border-t border-slate-100 pt-4">
                    <label class="block text-xs font-semibold text-slate-700">Invite via Email</label>
                    <div class="mt-1.5 flex items-center gap-2">
                        <input
                            type="email"
                            wire:model="inviteEmail"
                            required
                            placeholder="colleague@company.com"
                            class="flex-1 rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs text-slate-900 focus:border-blue-600 focus:outline-none"
                        />
                        <button
                            type="submit"
                            wire:loading.attr="disabled"
                            class="shrink-0 rounded-lg bg-blue-600 px-4 py-2 text-xs font-semibold text-white hover:bg-blue-700 disabled:opacity-60"
                        >
                            Send Email
                        </button>
                    </div>
                    @error('inviteEmail')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </form>
            </div>
        </div>
    @endif
</div>
