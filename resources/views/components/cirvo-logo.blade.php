@props([
    'size' => 'md',
    'theme' => 'dark',
    'iconOnly' => false,
])

@php
    $uid = \Illuminate\Support\Str::random(6);

    $sizes = match ($size) {
        'sm' => ['icon' => 'h-8 w-8', 'text' => 'text-xl', 'gap' => 'gap-2'],
        'lg' => ['icon' => 'h-14 w-14', 'text' => 'text-4xl', 'gap' => 'gap-3.5'],
        default => ['icon' => 'h-10 w-10', 'text' => 'text-2xl', 'gap' => 'gap-2.5'],
    };

    $wordmarkColor = $theme === 'light' ? 'text-[#0F172A]' : 'text-white';
@endphp

<div {{ $attributes->merge(['class' => "inline-flex items-center {$sizes['gap']} select-none"]) }}>
    <svg
        viewBox="0 0 64 64"
        fill="none"
        xmlns="http://www.w3.org/2000/svg"
        class="{{ $sizes['icon'] }} shrink-0 drop-shadow-[0_0_12px_rgba(34,211,238,0.42)]"
        aria-hidden="true"
    >
        <defs>
            <linearGradient id="cirvo-grad-main-{{ $uid }}" x1="8" y1="32" x2="54" y2="14" gradientUnits="userSpaceOnUse">
                <stop offset="0%" stop-color="#8B5CF6" />
                <stop offset="52%" stop-color="#2563EB" />
                <stop offset="100%" stop-color="#22D3EE" />
            </linearGradient>

            <linearGradient id="cirvo-grad-fold-{{ $uid }}" x1="12" y1="22" x2="54" y2="52" gradientUnits="userSpaceOnUse">
                <stop offset="0%" stop-color="#7C3AED" />
                <stop offset="48%" stop-color="#2563EB" />
                <stop offset="100%" stop-color="#22D3EE" />
            </linearGradient>

            <linearGradient id="cirvo-specular-{{ $uid }}" x1="10" y1="10" x2="52" y2="54" gradientUnits="userSpaceOnUse">
                <stop offset="0%" stop-color="#FFFFFF" stop-opacity="0.75" />
                <stop offset="50%" stop-color="#BAE6FD" stop-opacity="0.45" />
                <stop offset="100%" stop-color="#ECFEFF" stop-opacity="0.85" />
            </linearGradient>

            <radialGradient id="cirvo-node-{{ $uid }}" cx="50%" cy="50%" r="50%">
                <stop offset="0%" stop-color="#FFFFFF" />
                <stop offset="45%" stop-color="#67E8F9" />
                <stop offset="100%" stop-color="#22D3EE" stop-opacity="0" />
            </radialGradient>

            <filter id="cirvo-overlap-shadow-{{ $uid }}" x="-20%" y="-20%" width="140%" height="140%">
                <feDropShadow dx="0" dy="2" stdDeviation="2.2" flood-color="#0B1120" flood-opacity="0.55" />
            </filter>
        </defs>

        <!-- Back intertwined ribbon loop -->
        <path
            d="M49.5 19.5C44.5 13.5 36.2 10.5 27.8 12.2C17.4 14.3 10.5 23.6 10.5 33.8C10.5 44.8 18.8 53.5 30.2 53.5C38.6 53.5 45.4 49.4 49.8 43.2"
            stroke="url(#cirvo-grad-main-{{ $uid }})"
            stroke-width="10.5"
            stroke-linecap="round"
        />

        <!-- Inner shadow crease at ribbon crossing -->
        <path
            d="M23.5 14.2C14.8 18.5 11.2 28.4 13.4 37.8C15.5 46.6 23.5 52.8 33.4 52.4"
            stroke="#0F172A"
            stroke-opacity="0.35"
            stroke-width="11"
            stroke-linecap="round"
            filter="url(#cirvo-overlap-shadow-{{ $uid }})"
        />

        <!-- Front 3D flowing ribbon weave -->
        <path
            d="M47.8 18.2C41.2 11.8 29.8 11.4 21.8 17.8C14.2 23.9 12.8 35.2 18.2 43.4C23.8 51.9 35.8 54.4 45.6 48.2C47.7 46.8 49.4 45.1 50.8 43.1"
            stroke="url(#cirvo-grad-fold-{{ $uid }})"
            stroke-width="8.5"
            stroke-linecap="round"
            filter="url(#cirvo-overlap-shadow-{{ $uid }})"
        />

        <!-- Glossy specular edge highlights -->
        <path
            d="M46.5 16.4C40.1 10.8 29.5 10.4 21.6 16.4C15.4 21.1 12.7 29.1 14.1 36.6"
            stroke="url(#cirvo-specular-{{ $uid }})"
            stroke-width="1.3"
            stroke-linecap="round"
        />
        <path
            d="M17.2 42.6C22.6 50.8 34.8 53.5 44.8 47.6C46.9 46.3 48.5 44.7 49.8 42.8"
            stroke="url(#cirvo-specular-{{ $uid }})"
            stroke-width="1.2"
            stroke-linecap="round"
        />

        <!-- Embedded glowing light nodes -->
        <circle cx="15.4" cy="27.2" r="3.4" fill="url(#cirvo-node-{{ $uid }})" />
        <circle cx="15.4" cy="27.2" r="1.25" fill="#FFFFFF" />

        <circle cx="31.5" cy="51.1" r="3.2" fill="url(#cirvo-node-{{ $uid }})" />
        <circle cx="31.5" cy="51.1" r="1.15" fill="#ECFEFF" />

        <circle cx="48.8" cy="18.6" r="3.6" fill="url(#cirvo-node-{{ $uid }})" />
        <circle cx="48.8" cy="18.6" r="1.3" fill="#FFFFFF" />
    </svg>

    @unless ($iconOnly)
        <span class="font-sans font-bold tracking-[-0.04em] leading-none {{ $sizes['text'] }} {{ $wordmarkColor }}">
            c<span class="relative inline-block">&#305;<span aria-hidden="true" class="pointer-events-none absolute left-1/2 top-[0.08em] h-[0.21em] w-[0.21em] -translate-x-1/2 rounded-full bg-[radial-gradient(circle,#FFFFFF_0%,#22D3EE_60%,#2563EB_100%)] shadow-[0_0_8px_2px_rgba(34,211,238,0.8)]"></span></span>rvo
        </span>
    @endunless
</div>
