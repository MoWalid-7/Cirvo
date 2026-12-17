@props([
    'sidebar' => false,
])

<a {{ $attributes->merge(['class' => 'inline-flex items-center']) }}>
    <x-cirvo-logo size="sm" theme="light" />
</a>
