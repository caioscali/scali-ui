@props(['variant' => 'primary'])
<span {{ $attributes->class(['scali-badge', 'scali-badge-'.$variant]) }}>{{ $slot }}</span>
