@props([
    'variant' => 'horizontal',
    'tone' => 'default',
    'alt' => null,
])
@php
    $suffix = match ($tone) {
        'dark' => '-dark',
        'white' => '-white',
        default => '',
    };
    $file = $variant === 'symbol' ? 'logo-symbol.svg' : 'logo-'.$variant.$suffix.'.svg';
@endphp
<img
    src="{{ asset(trim(config('scali-ui.assets_url'), '/').'/images/'.$file) }}"
    alt="{{ $alt ?? config('scali-ui.brand.name') }}"
    {{ $attributes }}
>
