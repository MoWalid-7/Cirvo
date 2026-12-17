<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="bg-slate-50 antialiased">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Cirvo — Virtual Office &amp; Automated Attendance</title>
    <link rel="icon" href="/favicon.svg?v=3" type="image/svg+xml">
    <link rel="apple-touch-icon" href="/favicon.svg?v=3">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-900">
    <!-- Header -->
    <header class="sticky top-0 z-40 border-b border-slate-200 bg-white/90 backdrop-blur-xs">
        <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" class="flex items-center">
                <x-cirvo-logo size="sm" theme="light" />
            </a>

            <nav class="hidden items-center gap-7 text-sm font-medium text-slate-600 md:flex">
                <a href="#workflow" class="hover:text-slate-900">Workflow</a>
                <a href="#lateness" class="hover:text-slate-900">Lateness Engine</a>
                <a href="#drive-sync" class="hover:text-slate-900">Drive Sync</a>
                <a href="#features" class="hover:text-slate-900">Features</a>
            </nav>

            <div class="flex items-center gap-3">
                @auth
                    <a href="{{ route('dashboard') }}" class="rounded-xl bg-[#2563EB] px-4 py-2 text-sm font-semibold text-white shadow-xs hover:bg-blue-700">
                        Open Workspace
                    </a>
                @else
                    <a href="{{ route('login') }}" class="rounded-xl px-3.5 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100">
                        Sign in
                    </a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="rounded-xl bg-[#2563EB] px-4 py-2 text-sm font-semibold text-white shadow-xs hover:bg-blue-700">
                            Start Free
                        </a>
                    @endif
                @endauth
            </div>
        </div>
    </header>

    <!-- Hero -->
    <section class="mx-auto max-w-7xl px-4 pb-16 pt-14 sm:px-6 lg:px-8 lg:pt-20">
        <div class="grid items-center gap-12 lg:grid-cols-12">
            <div class="lg:col-span-6">
                <span class="inline-flex items-center gap-2 rounded-full border border-blue-200 bg-blue-50 px-3 py-1 text-xs font-semibold text-[#2563EB]">
                    <span class="h-1.5 w-1.5 rounded-full bg-[#2563EB]"></span>
                    Powered by Laravel Reverb Real-Time Presence
                </span>
                <h1 class="mt-5 text-4xl font-bold tracking-tight text-slate-900 sm:text-5xl">
                    The office your team walks into, and the attendance that proves it
                </h1>
                <p class="mt-5 text-lg leading-relaxed text-slate-600">
                    Cirvo pairs always-on virtual rooms with automated schedule-aware check-ins, grace-period lateness tracking, instant room chat, and Google Drive recording sync.
                </p>
                <div class="mt-8 flex flex-wrap items-center gap-3">
                    <a href="{{ auth()->check() ? route('office') : route('register') }}" class="rounded-xl bg-[#2563EB] px-5 py-3 text-sm font-semibold text-white shadow-xs hover:bg-blue-700">
                        Enter Virtual Office
                    </a>
                    <a href="#workflow" class="rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                        See 4-Step Workflow
                    </a>
                </div>
            </div>

            <!-- Live Preview Card -->
            <div class="lg:col-span-6">
                <div class="hero-office-card" aria-label="Live virtual office preview">
                    <div class="flat-office" aria-hidden="true">
                        <div class="flat-office-window flat-office-window-one"></div>
                        <div class="flat-office-window flat-office-window-two"></div>
                        <div class="flat-office-window flat-office-window-three"></div>

                        <div class="flat-office-wall">
                            <div class="flat-office-wall-screen">
                                <span></span>
                                <span></span>
                                <span></span>
                            </div>
                        </div>

                        <div class="flat-office-floor">
                            <div class="flat-meeting-zone">
                                <div class="flat-meeting-table">
                                    <span class="flat-table-laptop"></span>
                                </div>
                                <span class="flat-chair flat-chair-a"></span>
                                <span class="flat-chair flat-chair-b"></span>
                                <span class="flat-chair flat-chair-c"></span>
                                <span class="flat-chair flat-chair-d"></span>
                            </div>

                            <div class="flat-lounge">
                                <div class="flat-sofa">
                                    <span></span>
                                    <span></span>
                                    <span></span>
                                </div>
                                <div class="flat-coffee-table">
                                    <span></span>
                                </div>
                            </div>

                            <div class="flat-desk">
                                <span class="flat-monitor"></span>
                                <span class="flat-desk-leg flat-desk-leg-a"></span>
                                <span class="flat-desk-leg flat-desk-leg-b"></span>
                            </div>

                            <div class="flat-plant flat-plant-left">
                                <span class="flat-plant-leaf flat-plant-leaf-a"></span>
                                <span class="flat-plant-leaf flat-plant-leaf-b"></span>
                                <span class="flat-plant-leaf flat-plant-leaf-c"></span>
                                <span class="flat-plant-pot"></span>
                            </div>
                            <div class="flat-plant flat-plant-right">
                                <span class="flat-plant-leaf flat-plant-leaf-a"></span>
                                <span class="flat-plant-leaf flat-plant-leaf-b"></span>
                                <span class="flat-plant-leaf flat-plant-leaf-c"></span>
                                <span class="flat-plant-pot"></span>
                            </div>

                            <div class="flat-cirvo-badge">
                                <span>C</span>
                            </div>

                            <div class="flat-avatar flat-avatar-blue">
                                <span class="flat-avatar-head"></span>
                                <span class="flat-avatar-body"></span>
                            </div>
                            <div class="flat-avatar flat-avatar-teal">
                                <span class="flat-avatar-head"></span>
                                <span class="flat-avatar-body"></span>
                            </div>
                            <div class="flat-avatar flat-avatar-purple">
                                <span class="flat-avatar-head"></span>
                                <span class="flat-avatar-body"></span>
                            </div>
                        </div>
                    </div>
                    <svg class="hero-office-art" viewBox="0 0 720 520" role="img" aria-label="Isometric virtual office">
                        <defs>
                            <linearGradient id="hero-bg" x1="0" y1="0" x2="1" y2="1">
                                <stop offset="0" stop-color="#edf1ff"/>
                                <stop offset=".48" stop-color="#dfe5fb"/>
                                <stop offset="1" stop-color="#cbd3f3"/>
                            </linearGradient>
                            <linearGradient id="hero-floor" x1="0" y1="0" x2="1" y2="1">
                                <stop offset="0" stop-color="#fbfcff"/>
                                <stop offset=".55" stop-color="#edf2fc"/>
                                <stop offset="1" stop-color="#d8e2f4"/>
                            </linearGradient>
                            <linearGradient id="hero-blue" x1="0" y1="0" x2="1" y2="1">
                                <stop offset="0" stop-color="#72adff"/>
                                <stop offset=".55" stop-color="#3b82f6"/>
                                <stop offset="1" stop-color="#2455cf"/>
                            </linearGradient>
                            <linearGradient id="hero-purple" x1="0" y1="0" x2="1" y2="1">
                                <stop offset="0" stop-color="#a78bfa"/>
                                <stop offset="1" stop-color="#7047d7"/>
                            </linearGradient>
                            <linearGradient id="hero-glass" x1="0" y1="0" x2="1" y2="1">
                                <stop offset="0" stop-color="#9dc5fa" stop-opacity=".92"/>
                                <stop offset="1" stop-color="#557fd2" stop-opacity=".75"/>
                            </linearGradient>
                            <filter id="hero-shadow" x="-30%" y="-30%" width="160%" height="160%">
                                <feGaussianBlur stdDeviation="9"/>
                            </filter>
                            <filter id="hero-object-shadow" x="-30%" y="-30%" width="160%" height="160%">
                                <feDropShadow dx="0" dy="8" stdDeviation="7" flood-color="#526899" flood-opacity=".22"/>
                            </filter>
                            <filter id="hero-neon" x="-50%" y="-50%" width="200%" height="200%">
                                <feGaussianBlur stdDeviation="6" result="blur"/>
                                <feMerge><feMergeNode in="blur"/><feMergeNode in="SourceGraphic"/></feMerge>
                            </filter>
                        </defs>

                        <rect width="720" height="520" fill="url(#hero-bg)"/>
                        <ellipse cx="372" cy="238" rx="238" ry="174" fill="#fff" fill-opacity=".34"/>
                        <ellipse cx="362" cy="448" rx="260" ry="35" fill="#7c91c3" fill-opacity=".16" filter="url(#hero-shadow)"/>

                        <!-- office platform -->
                        <polygon points="360,92 664,270 360,448 56,270" fill="#8fa3c7" fill-opacity=".72"/>
                        <polygon points="360,82 664,260 360,438 56,260" fill="url(#hero-floor)" stroke="#fff" stroke-width="5"/>
                        <polygon points="56,260 360,438 360,448 56,270" fill="#aebed7"/>
                        <polygon points="664,260 360,438 360,448 664,270" fill="#9daed0"/>
                        <polygon points="360,438 664,260 664,270 360,448" fill="#93a3c2" fill-opacity=".72"/>

                        <!-- isometric floor grid -->
                        <g fill="none" stroke="#9fadd0" stroke-width="1.1" opacity=".38">
                            <path d="M108 290l252 147M158 260l252 147M208 230l252 147M258 200l252 147M308 170l252 147M358 140l252 147M408 110l252 147"/>
                            <path d="M106 230l252-147M156 260l252-147M206 290l252-147M256 320l252-147M306 350l252-147M356 380l252-147M406 410l252-147"/>
                        </g>

                        <!-- back walls -->
                        <polygon points="360,82 664,260 664,204 360,26" fill="#edf3ff"/>
                        <polygon points="360,82 56,260 56,204 360,26" fill="#dde7f7"/>
                        <polygon points="360,26 664,204 664,260 360,82" fill="#edf3ff" fill-opacity=".68"/>
                        <polygon points="360,26 56,204 56,214 360,36" fill="#c5d2e9"/>
                        <polygon points="360,26 664,204 664,214 360,36" fill="#c8d7ef"/>

                        <!-- upper-left wall screen -->
                        <g filter="url(#hero-object-shadow)">
                            <polygon points="132,178 248,244 248,286 132,220" fill="#8ba1c7"/>
                            <polygon points="140,174 256,240 256,282 140,216" fill="#edf5ff"/>
                            <polygon points="150,181 246,237 246,267 150,211" fill="#506fd1"/>
                            <polygon points="150,181 246,237 230,228 150,193" fill="#8fb1ef" fill-opacity=".6"/>
                            <polygon points="198,232 198,271 188,265 188,226" fill="#7892bd"/>
                        </g>

                        <!-- three upper-right glass window panels -->
                        <g filter="url(#hero-object-shadow)">
                            <polygon points="430,78 486,110 486,168 430,136" fill="url(#hero-glass)" stroke="#eef6ff" stroke-width="3"/>
                            <polygon points="500,119 556,151 556,209 500,177" fill="url(#hero-glass)" stroke="#eef6ff" stroke-width="3"/>
                            <polygon points="570,160 626,192 626,250 570,218" fill="url(#hero-glass)" stroke="#eef6ff" stroke-width="3"/>
                            <g stroke="#dceaff" stroke-width="2" opacity=".7">
                                <path d="M458 94v58M514 136v58M584 176v58"/>
                                <path d="M430 107l56 32M500 148l56 32M570 189l56 32"/>
                            </g>
                        </g>

                        <!-- meeting zone -->
                        <polygon points="142,248 286,331 232,365 88,282" fill="#e1e8f6" stroke="#fff" stroke-width="4" filter="url(#hero-object-shadow)"/>
                        <ellipse cx="187" cy="305" rx="72" ry="42" fill="#778ba9" opacity=".28" filter="url(#hero-shadow)" transform="rotate(30 187 305)"/>
                        <polygon points="112,289 211,346 211,366 112,309" fill="#7890b5"/>
                        <polygon points="211,346 280,306 280,326 211,366" fill="#667da2"/>
                        <ellipse cx="190" cy="286" rx="78" ry="44" fill="#fafdff" stroke="#dbe6f7" stroke-width="3" transform="rotate(30 190 286)"/>
                        <ellipse cx="190" cy="278" rx="70" ry="38" fill="#fff" opacity=".92" transform="rotate(30 190 278)"/>

                        <!-- chairs -->
                        <g filter="url(#hero-object-shadow)">
                            <g transform="rotate(30 120 270)">
                                <ellipse cx="120" cy="270" rx="18" ry="11" fill="#9fb9de"/>
                                <rect x="108" y="270" width="24" height="25" rx="7" fill="#7596c8"/>
                            </g>
                            <g transform="rotate(30 260 238)">
                                <ellipse cx="260" cy="238" rx="18" ry="11" fill="#9fb9de"/>
                                <rect x="248" y="238" width="24" height="25" rx="7" fill="#7596c8"/>
                            </g>
                            <g transform="rotate(30 278 330)">
                                <ellipse cx="278" cy="330" rx="18" ry="11" fill="#9fb9de"/>
                                <rect x="266" y="330" width="24" height="25" rx="7" fill="#7596c8"/>
                            </g>
                            <g transform="rotate(30 132 352)">
                                <ellipse cx="132" cy="352" rx="18" ry="11" fill="#9fb9de"/>
                                <rect x="120" y="352" width="24" height="25" rx="7" fill="#7596c8"/>
                            </g>
                        </g>

                        <!-- lounge -->
                        <polygon points="418,256 548,331 492,364 362,289" fill="#dfe7f5" stroke="#fff" stroke-width="4" filter="url(#hero-object-shadow)"/>
                        <polygon points="400,270 470,311 470,343 400,302" fill="#768da9"/>
                        <polygon points="470,311 548,266 548,298 470,343" fill="#617894"/>
                        <polygon points="394,250 462,289 462,312 394,273" fill="#91a8cb"/>
                        <polygon points="462,289 526,252 526,275 462,312" fill="#7f98bc"/>
                        <ellipse cx="478" cy="329" rx="43" ry="23" fill="#7a879f" opacity=".22" filter="url(#hero-shadow)" transform="rotate(30 478 329)"/>
                        <ellipse cx="474" cy="316" rx="42" ry="24" fill="#f3a94d" transform="rotate(30 474 316)"/>
                        <ellipse cx="474" cy="306" rx="42" ry="23" fill="#ffd58a" transform="rotate(30 474 306)"/>
                        <circle cx="469" cy="302" r="7" fill="#fff4c9"/>
                        <circle cx="488" cy="310" r="5" fill="#e4edf9"/>

                        <!-- desk zone -->
                        <polygon points="318,362 448,438 418,455 288,379" fill="#94a8c7"/>
                        <polygon points="288,379 418,455 418,465 288,389" fill="#7185a5"/>
                        <polygon points="418,455 448,438 448,448 418,465" fill="#607697"/>
                        <polygon points="310,360 378,399 352,414 284,375" fill="#edf3fb"/>
                        <polygon points="332,348 392,382 392,392 332,358" fill="#b9cae1"/>
                        <polygon points="340,351 384,376 384,386 340,361" fill="#6d96cf"/>

                        <!-- plants -->
                        <g filter="url(#hero-object-shadow)">
                            <ellipse cx="92" cy="244" rx="25" ry="13" fill="#7185a5" opacity=".25"/>
                            <polygon points="82,230 102,230 108,267 76,267" fill="#df9c55"/>
                            <path d="M92 230C68 221 61 196 77 189c15 5 20 20 15 41z" fill="#62b89a"/>
                            <path d="M92 230c24-9 31-34 15-41-15 5-20 20-15 41z" fill="#77cba9"/>
                            <path d="M92 230c-8-25 1-42 16-43 8 12 1 29-16 43z" fill="#48a58a"/>
                            <ellipse cx="620" cy="352" rx="25" ry="13" fill="#7185a5" opacity=".25"/>
                            <polygon points="610,338 630,338 636,375 604,375" fill="#df9c55"/>
                            <path d="M620 338c-24-9-31-34-15-41 15 5 20 20 15 41z" fill="#62b89a"/>
                            <path d="M620 338c24-9 31-34 15-41-15 5-20 20-15 41z" fill="#77cba9"/>
                            <path d="M620 338c-8-25 1-42 16-43 8 12 1 29-16 43z" fill="#48a58a"/>
                        </g>

                        <!-- circular Cirvo holographic emblem -->
                        <g transform="translate(360 254)" filter="url(#hero-neon)">
                            <ellipse cx="0" cy="54" rx="48" ry="15" fill="#5269ba" fill-opacity=".18"/>
                            <circle r="46" fill="#3b68e8" fill-opacity=".12" stroke="#74a5ff" stroke-width="3"/>
                            <circle r="36" fill="none" stroke="#8f74ee" stroke-width="8" stroke-linecap="round" stroke-dasharray="118 112" transform="rotate(-42)"/>
                            <path d="M12-24c-22-11-44 7-40 31 4 23 31 34 50 17" fill="none" stroke="#eef4ff" stroke-width="7" stroke-linecap="round"/>
                            <circle cx="22" cy="-15" r="5" fill="#a9c5ff"/>
                            <circle cx="-23" cy="20" r="4" fill="#b49cff"/>
                        </g>

                        <!-- stylized 3D avatars -->
                        <g>
                            <g filter="url(#hero-object-shadow)">
                                <ellipse cx="168" cy="342" rx="22" ry="10" fill="#52698d" opacity=".28"/>
                                <path d="M154 314c0-14 28-14 28 0l6 30h-40z" fill="url(#hero-blue)"/>
                                <circle cx="168" cy="294" r="16" fill="#c78e67"/>
                                <path d="M152 291c0-18 31-20 33-2-7-6-20-8-33 2z" fill="#354b79"/>
                                <circle cx="162" cy="295" r="1.5" fill="#263a61"/>
                                <circle cx="174" cy="295" r="1.5" fill="#263a61"/>
                            </g>
                            <g filter="url(#hero-object-shadow)">
                                <ellipse cx="516" cy="358" rx="22" ry="10" fill="#52698d" opacity=".28"/>
                                <path d="M502 330c0-14 28-14 28 0l6 30h-40z" fill="#35b2a7"/>
                                <circle cx="516" cy="310" r="16" fill="#8e5e42"/>
                                <path d="M500 308c0-19 32-20 33-2-9-5-20-7-33 2z" fill="#17233d"/>
                                <circle cx="510" cy="311" r="1.5" fill="#263a61"/>
                                <circle cx="522" cy="311" r="1.5" fill="#263a61"/>
                            </g>
                            <g filter="url(#hero-object-shadow)">
                                <ellipse cx="328" cy="404" rx="22" ry="10" fill="#52698d" opacity=".28"/>
                                <path d="M314 376c0-14 28-14 28 0l6 30h-40z" fill="url(#hero-purple)"/>
                                <circle cx="328" cy="356" r="16" fill="#d6a27c"/>
                                <path d="M312 353c0-18 31-20 33-2-7-6-20-8-33 2z" fill="#5b477f"/>
                                <circle cx="322" cy="357" r="1.5" fill="#263a61"/>
                                <circle cx="334" cy="357" r="1.5" fill="#263a61"/>
                            </g>
                        </g>
                    </svg>

                    <div class="hero-office-glow" aria-hidden="true"></div>

                    <aside class="hero-presence-toast" role="status" aria-live="polite">
                        <span class="hero-presence-dot" aria-hidden="true"></span>
                        <div>
                            <p>Sara joined <strong>Studio A</strong></p>
                            <span>6:07 PM · on time (grace 10 min)</span>
                        </div>
                    </aside>
                </div>
            </div>
        </div>
    </section>

    <!-- 4-Step Workflow -->
    <section id="workflow" class="border-t border-slate-200 bg-white py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl">
                <p class="text-xs font-semibold uppercase tracking-wider text-[#2563EB]">4-Step Workflow</p>
                <h2 class="mt-2 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Zero manual roll calls from entry to archive</h2>
            </div>

            <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ([
                    ['01', 'Walk Into a Room', 'Team members and students click any active office, classroom, or meeting room to enter instantly.'],
                    ['02', 'Reverb Broadcasts Presence', 'presence-office and presence-room channels update avatars, mic/cam state, and live room chat in milliseconds.'],
                    ['03', 'Auto-Log Attendance', 'Cirvo matches the active Schedule, evaluates starts_at + grace_period_minutes, and logs joined_at & duration_seconds.'],
                    ['04', 'Sync Drive Recordings', 'Session recordings link directly to Google Drive file IDs with verified duration and audit-ready reports.'],
                ] as [$step, $heading, $desc])
                    <div class="rounded-2xl border border-slate-200 bg-slate-50 p-6">
                        <span class="inline-flex h-8 w-8 items-center justify-center rounded-xl bg-blue-50 text-xs font-bold text-[#2563EB]">{{ $step }}</span>
                        <h3 class="mt-4 text-base font-semibold text-slate-900">{{ $heading }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $desc }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Lateness Breakdown Preview & Google Drive Sync -->
    <section id="lateness" class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="grid gap-8 lg:grid-cols-2">
            <!-- Lateness Breakdown -->
            <div class="rounded-2xl border border-slate-200 bg-white p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-[#2563EB]">Lateness Breakdown</p>
                        <h3 class="mt-1 text-xl font-bold text-slate-900">Grace-period precision</h3>
                    </div>
                    <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-700">Grace: 5 min</span>
                </div>
                <div class="mt-6 space-y-3">
                    @foreach ([
                        ['Sara Ahmed', '09:02:14', 'Present', '0m late', 'bg-emerald-50 text-emerald-700'],
                        ['Omar Khalid', '09:04:51', 'Present (Grace)', '0m late', 'bg-emerald-50 text-emerald-700'],
                        ['Lina Mansour', '09:11:20', 'Late', '11m late', 'bg-amber-50 text-amber-700'],
                        ['Yusuf Tariq', '—', 'Excused', 'Approved note', 'bg-blue-50 text-[#2563EB]'],
                    ] as [$person, $joined, $badge, $meta, $badgeClass])
                        <div class="flex items-center justify-between rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                            <div>
                                <p class="text-sm font-semibold text-slate-900">{{ $person }}</p>
                                <p class="text-xs text-slate-500">Joined: {{ $joined }}</p>
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="text-xs font-medium text-slate-500">{{ $meta }}</span>
                                <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $badgeClass }}">{{ $badge }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Google Drive Sync Showcase -->
            <div id="drive-sync" class="rounded-2xl border border-slate-200 bg-white p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-[#2563EB]">Google Drive Sync</p>
                        <h3 class="mt-1 text-xl font-bold text-slate-900">Session recordings indexed automatically</h3>
                    </div>
                    <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">Drive API Ready</span>
                </div>
                <div class="mt-6 space-y-3">
                    @foreach ([
                        ['Daily Engineering Standup', 'Cohort Lab A', '42m 18s', '1aBcD9xYzDriveFile01', 'Synced'],
                        ['Laravel 13 & Reverb Deep Dive', 'Lecture Hall 1', '1h 14m', '1aBcD9xYzDriveFile02', 'Synced'],
                        ['Weekly Product Critique', 'Design Studio', '35m 00s', 'Pending upload…', 'Processing'],
                    ] as [$recTitle, $roomName, $dur, $fileId, $status])
                        <div class="flex items-center justify-between rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold text-slate-900">{{ $recTitle }}</p>
                                <p class="truncate text-xs text-slate-500">{{ $roomName }} • {{ $dur }} • <code class="text-slate-600">{{ $fileId }}</code></p>
                            </div>
                            <span class="ml-3 shrink-0 rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $status === 'Synced' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                                {{ $status }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <!-- Features Grid -->
    <section id="features" class="border-t border-slate-200 bg-white py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <h2 class="text-2xl font-bold tracking-tight text-slate-900">Built for distributed teams &amp; live cohorts</h2>
            <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ([
                    ['Role-Based Workspaces', 'Tailored navigation and controls for Admins, Managers/Hosts, Members, and Students.'],
                    ['Live Presence & Room Chat', 'Sub-second room entry/exit avatars, mic/cam status toggles, and persistent room/DM messaging.'],
                    ['Real-Time Attendance Tables', 'Admin reports auto-refresh via Reverb private channels the moment someone walks in or leaves.'],
                    ['Timezone-Aware Schedules', 'Every user sets their local timezone while schedules compute UTC-accurate grace deadlines.'],
                    ['Excuse & Duration Auditing', 'Exact duration_seconds per session plus manager excuse notes and absent reconciliation.'],
                    ['Drive Metadata Pipeline', 'Attach and verify Google Drive recording links and video duration directly against schedules.'],
                ] as [$featTitle, $featDesc])
                    <div class="rounded-2xl border border-slate-200 bg-slate-50 p-6">
                        <h3 class="text-base font-semibold text-slate-900">{{ $featTitle }}</h3>
                        <p class="mt-2 text-sm text-slate-600">{{ $featDesc }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <footer class="border-t border-slate-200 bg-slate-50 py-8">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-4 text-xs text-slate-500 sm:px-6 lg:px-8">
            <span>&copy; {{ date('Y') }} Cirvo. Virtual Office &amp; Attendance.</span>
            <span>Laravel 13 • Livewire • Reverb • Tailwind CSS</span>
        </div>
    </footer>
</body>
</html>
