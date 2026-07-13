@props(['id', 'title', 'open' => false])
<div id="{{ $id }}" @class(['scali-modal-backdrop', 'is-open' => $open]) aria-hidden="{{ $open ? 'false' : 'true' }}" role="presentation">
    <section role="dialog" aria-modal="true" aria-labelledby="{{ $id }}-title" {{ $attributes->class('scali-modal') }}>
        <header class="scali-modal-header">
            <h2 id="{{ $id }}-title" class="scali-card-title">{{ $title }}</h2>
            <button type="button" class="scali-alert-dismiss" data-scali-modal-close aria-label="Fechar">&times;</button>
        </header>
        <div class="scali-modal-body">{{ $slot }}</div>
        @isset($footer)<footer class="scali-modal-footer">{{ $footer }}</footer>@endisset
    </section>
</div>
