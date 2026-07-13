@props(['interactive' => false, 'padding' => true])
<article {{ $attributes->class(['scali-card', 'scali-card-interactive' => $interactive]) }}>
    @isset($header)<header class="scali-card-header">{{ $header }}</header>@endisset
    <div @class(['scali-card-body' => $padding])>{{ $slot }}</div>
    @isset($footer)<footer class="scali-card-footer">{{ $footer }}</footer>@endisset
</article>
