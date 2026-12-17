<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-[#F2F2F3] antialiased">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>{{ filled($title ?? null) ? $title . ' — Cirvo' : 'Dashboard — Cirvo' }}</title>
    <link rel="icon" href="/favicon.svg?v=3" type="image/svg+xml">
    <link rel="apple-touch-icon" href="/favicon.svg?v=3">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full bg-[#F2F2F3] text-slate-900" data-user-id="{{ auth()->id() }}">
    @php
        $user = auth()->user();
        $timezone = $user?->timezone ?? 'UTC';
        $companyName = $user?->company?->name ?? 'Mentorship HQ';
        $companyInitial = \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($companyName, 0, 1));
        $canManage = $user?->canManage() === true;

        $unreadMessagesCount = $user !== null
            ? \App\Models\Message::query()
                ->where('receiver_id', $user->id)
                ->whereNull('read_at')
                ->count()
            : 0;

        $todayAttendanceBadge = \App\Models\Attendance::query()
            ->whereDate('created_at', today())
            ->whereIn('status', [
                \App\Enums\AttendanceStatus::Late->value,
                \App\Enums\AttendanceStatus::Absent->value,
            ])
            ->count();

        $navLink = fn (bool $active): string => $active
            ? 'flex items-center gap-3 rounded-xl bg-[#EEF2FF] px-3 py-2 text-[13px] font-semibold text-[#2563EB]'
            : 'flex items-center gap-3 rounded-xl px-3 py-2 text-[13px] font-medium text-slate-600 hover:bg-slate-50 hover:text-slate-900 transition';
    @endphp

    <div
        x-data="{ sidebarOpen: false, searchQuery: '', globalInvite: null }"
        @cirvo-office-invite.window="globalInvite = $event.detail"
        @keydown.window.prevent.cmd.k="$refs.globalSearch?.focus()"
        @keydown.window.prevent.ctrl.k="$refs.globalSearch?.focus()"
        class="flex min-h-screen bg-[#F2F2F3]"
    >
        <!-- Mobile backdrop -->
        <div
            x-show="sidebarOpen"
            x-transition.opacity
            @click="sidebarOpen = false"
            class="fixed inset-0 z-40 bg-slate-900/30 backdrop-blur-xs lg:hidden"
            style="display: none;"
        ></div>

        <!-- Left Sidebar -->
        <aside
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
            class="fixed inset-y-0 left-0 z-50 flex w-64 shrink-0 flex-col border-r border-slate-200 bg-white transition-transform duration-200 lg:static lg:inset-auto"
        >
            <!-- Logo + Workspace Switcher -->
            <div class="space-y-3 border-b border-slate-100 px-4 pb-4 pt-4">
                <a href="{{ $canManage ? route('admin.overview') : route('dashboard') }}" wire:navigate class="inline-flex items-center px-1">
                    <x-cirvo-logo size="sm" theme="light" />
                </a>

                <div class="flex items-center justify-between rounded-xl border border-slate-200/80 bg-slate-50/70 px-3 py-2.5">
                    <div class="flex min-w-0 items-center gap-2.5">
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-[#2563EB] text-xs font-bold text-white">
                            {{ $companyInitial }}
                        </span>
                        <div class="min-w-0">
                            <p class="truncate text-xs font-semibold text-slate-900">{{ $companyName }}</p>
                            <p class="truncate text-[11px] text-slate-500">{{ $user?->role->label() }} · {{ $timezone }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Navigation -->
            <nav class="flex-1 space-y-5 overflow-y-auto px-3 py-4">
                <!-- Main -->
                <div class="space-y-1">
                    <a
                        href="{{ $canManage ? route('admin.overview') : route('dashboard') }}"
                        wire:navigate
                        class="{{ $navLink(request()->routeIs('admin.overview', 'dashboard')) }}"
                    >
                        <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" />
                        </svg>
                        <span>Overview</span>
                    </a>

                    <a href="{{ route('office') }}" wire:navigate class="{{ $navLink(request()->routeIs('office', 'rooms.show')) }}">
                        <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21" />
                        </svg>
                        <span>Virtual office</span>
                        @if ($user?->current_room_id)
                            <span class="ml-auto h-2 w-2 rounded-full bg-emerald-500"></span>
                        @endif
                    </a>

                    <a href="{{ route('messages') }}" wire:navigate class="{{ $navLink(request()->routeIs('messages')) }}">
                        <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 0 1 .865-.501 48.172 48.172 0 0 0 3.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0 0 12 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018Z" />
                        </svg>
                        <span>Message</span>
                        @if ($unreadMessagesCount > 0)
                            <span class="ml-auto inline-flex h-5 min-w-5 items-center justify-center rounded-full bg-[#FB7185] px-1.5 text-[11px] font-bold text-white">
                                {{ $unreadMessagesCount }}
                            </span>
                        @endif
                    </a>
                </div>

                <!-- Attendance -->
                <div>
                    <p class="mb-1.5 px-3 text-[11px] font-semibold uppercase tracking-wider text-slate-400">Attendance</p>
                    <div class="space-y-1">
                        <a
                            href="{{ $canManage ? route('reports.attendance') : route('my.attendance') }}"
                            wire:navigate
                            class="{{ $navLink(request()->routeIs('reports.attendance', 'my.attendance')) }}"
                        >
                            <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                            </svg>
                            <span>Today’s attendance</span>
                            @if ($todayAttendanceBadge > 0)
                                <span class="ml-auto inline-flex h-5 min-w-5 items-center justify-center rounded-full bg-amber-100 px-1.5 text-[11px] font-semibold text-amber-700">
                                    {{ $todayAttendanceBadge }}
                                </span>
                            @endif
                        </a>

                        <a
                            href="{{ $canManage ? route('manage.schedules') : route('my.schedules') }}"
                            wire:navigate
                            class="{{ $navLink(request()->routeIs('manage.schedules', 'my.schedules')) }}"
                        >
                            <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                            </svg>
                            <span>Schedules</span>
                        </a>

                        <a
                            href="{{ $canManage ? route('reports.attendance') : route('my.sessions') }}"
                            wire:navigate
                            class="{{ $navLink(request()->routeIs('my.sessions')) }}"
                        >
                            <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z" />
                            </svg>
                            <span>Reports</span>
                        </a>
                    </div>
                </div>

                <!-- Workspace -->
                @if ($canManage)
                    <div>
                        <p class="mb-1.5 px-3 text-[11px] font-semibold uppercase tracking-wider text-slate-400">Workspace</p>
                        <div class="space-y-1">
                            <a href="{{ route('manage.members') }}" wire:navigate class="{{ $navLink(request()->routeIs('manage.members')) }}">
                                <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                                </svg>
                                <span>Members</span>
                            </a>

                            <a href="{{ route('manage.members', ['roleFilter' => 'student']) }}" wire:navigate class="{{ $navLink(false) }}">
                                <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342" />
                                </svg>
                                <span>Student</span>
                            </a>

                            <a href="{{ route('manage.rooms') }}" wire:navigate class="{{ $navLink(request()->routeIs('manage.rooms')) }}">
                                <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 21v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21m0 0h4.5V3.545M12.75 21h7.5V10.75M2.25 21h1.5m18 0h-18M2.25 9l4.5-1.636M18.75 3l-1.5.545m0 6.205 3 1m1.5.5-1.5-.5M6.75 7.364V3h-3v18m3-13.636 10.5-3.819" />
                                </svg>
                                <span>Rooms</span>
                            </a>

                            <a href="{{ route('manage.recordings') }}" wire:navigate class="{{ $navLink(request()->routeIs('manage.recordings')) }}">
                                <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m15.75 10.5 4.72-4.72a.75.75 0 0 1 1.28.53v11.38a.75.75 0 0 1-1.28.53l-4.72-4.72M4.5 18.75h9a2.25 2.25 0 0 0 2.25-2.25v-9a2.25 2.25 0 0 0-2.25-2.25h-9A2.25 2.25 0 0 0 2.25 7.5v9a2.25 2.25 0 0 0 2.25 2.25Z" />
                                </svg>
                                <span>Recording</span>
                            </a>
                        </div>
                    </div>
                @endif

            </nav>

            <!-- User Profile Footer -->
            <div class="border-t border-slate-100 p-3">
                <div class="flex items-center gap-2.5 rounded-xl bg-slate-50 px-3 py-2.5 border border-slate-200/70">
                    <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#2563EB] text-xs font-bold text-white">
                        {{ $user?->initials() }}
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-xs font-semibold text-slate-900">{{ $user?->name }}</p>
                        <p class="truncate text-[11px] text-slate-500">{{ $user?->presence_status->label() }}</p>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" title="Sign out" class="rounded-lg p-1.5 text-slate-400 hover:bg-white hover:text-slate-700">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Main Column -->
        <div class="flex min-w-0 flex-1 flex-col">
            <!-- Top Header Bar -->
            <header class="sticky top-0 z-30 flex h-[72px] items-center justify-between gap-4 border-b border-slate-200/80 bg-white/95 px-4 backdrop-blur-xs sm:px-6 lg:px-8">
                <div class="flex items-center gap-3">
                    <button
                        type="button"
                        @click="sidebarOpen = true"
                        class="rounded-lg border border-slate-200 p-2 text-slate-600 hover:bg-slate-50 lg:hidden"
                    >
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                        </svg>
                    </button>
                    <div>
                        <h1 class="text-xl font-bold leading-tight text-slate-900">{{ $title ?? 'Dashboard' }}</h1>
                        <p class="text-xs text-slate-500">{{ now()->timezone($timezone)->format('l, F j') }}</p>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <div class="relative hidden sm:block">
                        <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                        </svg>
                        <input
                            x-ref="globalSearch"
                            type="search"
                            x-model="searchQuery"
                            @input.debounce.250ms="$dispatch('cirvo-global-search', { query: searchQuery })"
                            placeholder="Search members, sessions..."
                            class="w-64 rounded-lg border border-slate-200 bg-slate-50/80 py-2 pl-9 pr-12 text-xs text-slate-900 placeholder:text-slate-400 focus:border-blue-600 focus:bg-white focus:outline-none"
                        />
                        <kbd class="pointer-events-none absolute right-2.5 top-1/2 -translate-y-1/2 rounded border border-slate-200 bg-white px-1.5 py-0.5 text-[10px] font-semibold text-slate-400">
                            ⌘K
                        </kbd>
                    </div>

                    <a
                        href="{{ $user?->currentRoom ? route('rooms.show', $user->currentRoom) : route('office') }}"
                        wire:navigate
                        class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-xs font-semibold text-white shadow-xs transition hover:bg-blue-700"
                    >
                        <span>{{ $user?->currentRoom ? 'In: ' . $user->currentRoom->name : 'Enter office' }}</span>
                    </a>
                </div>
            </header>

            <main class="flex-1 p-4 sm:p-6 lg:p-8">
                <div class="mx-auto max-w-7xl">
                    {{ $slot }}
                </div>
            </main>
        </div>

        <!-- Global Live Office Invite Toast -->
        <div
            x-show="globalInvite"
            x-transition
            style="display: none;"
            class="fixed bottom-5 right-5 z-50 flex items-center gap-3 rounded-2xl border border-slate-700 bg-slate-900 px-4 py-3 text-white shadow-2xl"
        >
            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-blue-600 text-xs font-bold text-white" x-text="globalInvite?.inviter_initials || 'C'"></span>
            <div class="text-xs">
                <p class="font-semibold text-white" x-text="(globalInvite?.inviter_name || 'Teammate') + ' invited you'"></p>
                <p class="text-[11px] text-cyan-300" x-text="'Join ' + (globalInvite?.zone || 'Virtual Office')"></p>
            </div>
            <a
                :href="globalInvite?.join_url || '{{ route('office') }}'"
                wire:navigate
                @click="globalInvite = null"
                class="rounded-lg bg-blue-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-blue-700"
            >
                Join
            </a>
            <button type="button" @click="globalInvite = null" class="px-1.5 text-xs text-slate-400 hover:text-white">✕</button>
        </div>
    </div>
</body>
</html>
