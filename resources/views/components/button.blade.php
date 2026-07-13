@props([
    'variant' => 'primary',
    'size' => null,
    'href' => null,
    'type' => 'button',
    'disabled' => false,
])
@php
    $classes = 'scali-btn scali-btn-'.$variant.($size ? ' scali-btn-'.$size : '');
@endphp
@if($href)
    <a href="{{ $disabled ? '#' : $href }}" @if($disabled) aria-disabled="true" tabindex="-1" @endif {{ $attributes->class([$classes, 'disabled' => $disabled]) }}>{{ $slot }}</a>
@else
    <button type="{{ $type }}" @disabled($disabled) {{ $attributes->class($classes) }}>{{ $slot }}</button>
@endif
