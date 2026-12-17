<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-white antialiased">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>{{ filled($title ?? null) ? $title . ' — Cirvo' : 'Cirvo — Virtual Office & Attendance' }}</title>
    <link rel="icon" href="/favicon.svg?v=3" type="image/svg+xml">
    <link rel="apple-touch-icon" href="/favicon.svg?v=3">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-white text-slate-900">
    <div class="grid min-h-screen lg:grid-cols-2">
        <!-- Left Branding Panel -->
        <aside class="relative hidden flex-col justify-between overflow-hidden bg-[#17254A] p-12 text-white lg:flex">
            <!-- Ambient radial glow & floating light dots -->
            <div class="pointer-events-none absolute inset-0">
                <div class="absolute left-1/2 top-[44%] h-[500px] w-[500px] -translate-x-1/2 -translate-y-1/2 rounded-full bg-[radial-gradient(circle,rgba(56,189,248,0.18)_0%,rgba(37,99,235,0.10)_48%,transparent_72%)] blur-2xl"></div>
                <span class="absolute left-[22%] top-[15%] h-2 w-2 rounded-full bg-sky-400/55"></span>
                <span class="absolute right-[20%] top-[25%] h-2 w-2 rounded-full bg-blue-400/50"></span>
                <span class="absolute left-[18%] bottom-[32%] h-2 w-2 rounded-full bg-cyan-300/55"></span>
                <span class="absolute right-[16%] bottom-[29%] h-2.5 w-2.5 rounded-full bg-violet-400/45"></span>
                <span class="absolute right-[30%] top-[70%] h-2 w-2 rounded-full bg-amber-300/70"></span>
                <span class="absolute left-[62%] top-[31%] h-1.5 w-1.5 rounded-full bg-sky-300/55"></span>
            </div>

            <!-- Top-left brand mark -->
            <a href="{{ route('home') }}" wire:navigate class="relative z-10 w-fit">
                <x-cirvo-logo size="sm" theme="dark" />
            </a>

            <!-- Center glowing geometric "C" emblem -->
            <div class="relative z-10 flex items-center justify-center py-8">
                <div class="relative flex h-72 w-[86%] max-w-[520px] items-center justify-center rounded-[32px] bg-[linear-gradient(145deg,#274DA4_0%,#17244F_74%)] shadow-[0_32px_70px_rgba(5,12,35,0.38)]">
                    <div class="absolute inset-5 rounded-[24px] border border-white/5"></div>
                    <x-cirvo-logo size="lg" theme="dark" :icon-only="true" class="scale-[2.15]" />
                </div>
            </div>

            <!-- Bottom-left caption -->
            <div class="relative z-10 max-w-sm">
                <p class="text-[19px] font-bold leading-snug text-white">
                    We stopped chasing attendance sheets. The report is ready before the session ends.
                </p>
                <p class="mt-4 text-sm leading-relaxed text-slate-300/90">
                    Mona Adel, Program Lead at Masar Bootcamp
                </p>
            </div>
        </aside>

        <!-- Right Form Panel -->
        <main class="flex items-center justify-center bg-white">
            <div class="mx-auto w-full max-w-lg px-6 py-10">
                <!-- Mobile logo -->
                <div class="mb-8 lg:hidden">
                    <x-cirvo-logo size="sm" theme="light" />
                </div>

                {{ $slot }}
            </div>
        </main>
    </div>
</body>
</html>
