@props(['variant' => 'info', 'dismissible' => true])
<div role="status" {{ $attributes->class(['scali-toast', 'scali-alert-'.$variant]) }}>
    <div>{{ $slot }}</div>
    @if($dismissible)<button type="button" class="scali-alert-dismiss" data-scali-dismiss aria-label="Fechar">&times;</button>@endif
</div>
