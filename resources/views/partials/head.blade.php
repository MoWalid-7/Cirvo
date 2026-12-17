<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />

<title>
    {{ filled($title ?? null) ? $title.' — '.config('app.name', 'Cirvo') : config('app.name', 'Cirvo') }}
</title>

<link rel="icon" href="/favicon.svg?v=3" type="image/svg+xml">
<link rel="apple-touch-icon" href="/favicon.svg?v=3">

@fonts

@vite(['resources/css/app.css', 'resources/js/app.js'])
