@props(['includeFont' => true, 'defer' => true])
@if($includeFont && config('scali-ui.font_url'))
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link rel="stylesheet" href="{{ config('scali-ui.font_url') }}">
@endif
<link rel="stylesheet" href="{{ asset(trim(config('scali-ui.assets_url'), '/').'/scali-ui.css') }}">
<script src="{{ asset(trim(config('scali-ui.assets_url'), '/').'/scali-ui.js') }}" @if($defer) defer @endif></script>
