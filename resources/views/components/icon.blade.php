@props(['name', 'size' => null, 'label' => null])
<svg
    @if($label) role="img" aria-label="{{ $label }}" @else aria-hidden="true" @endif
    {{ $attributes->class(['scali-icon', 'scali-icon-'.$size => $size]) }}
>
    <use href="{{ asset(trim(config('scali-ui.assets_url'), '/').'/icons/scali-icons.svg') }}#{{ $name }}"></use>
</svg>
