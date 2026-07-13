@props(['links' => []])
<nav {{ $attributes->class('scali-navbar') }}>
    <div class="scali-container scali-navbar-inner">
        <a class="scali-navbar-brand" href="{{ url('/') }}" aria-label="{{ config('scali-ui.brand.name') }}">
            <x-scali::logo style="height: 42px" />
        </a>
        <ul class="scali-navbar-links">
            @foreach($links as $label => $url)
                <li><a href="{{ $url }}">{{ $label }}</a></li>
            @endforeach
        </ul>
        @isset($action)<div>{{ $action }}</div>@endisset
    </div>
</nav>
