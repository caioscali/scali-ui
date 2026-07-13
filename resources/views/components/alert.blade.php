@props(['variant' => 'info', 'title' => null, 'dismissible' => false])
@php
    $icon = match($variant) {
        'success' => 'check',
        'danger' => 'x',
        default => 'info',
    };
@endphp
<div role="alert" {{ $attributes->class(['scali-alert', 'scali-alert-'.$variant]) }}>
    <x-scali::icon :name="$icon" />
    <div>
        @if($title)<p class="scali-alert-title">{{ $title }}</p>@endif
        <div class="scali-alert-content">{{ $slot }}</div>
    </div>
    @if($dismissible)
        <button type="button" class="scali-alert-dismiss" data-scali-dismiss aria-label="Fechar">&times;</button>
    @endif
</div>
