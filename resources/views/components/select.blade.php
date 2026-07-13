@props(['label' => null, 'name', 'help' => null, 'error' => null])
@php($id = $attributes->get('id', $name))
<div class="scali-field">
    @if($label)<label class="scali-label" for="{{ $id }}">{{ $label }}</label>@endif
    <select id="{{ $id }}" name="{{ $name }}" {{ $attributes->except('id')->class(['scali-select', 'is-invalid' => $error]) }}>{{ $slot }}</select>
    @if($error)<span class="scali-error">{{ $error }}</span>@elseif($help)<span class="scali-help">{{ $help }}</span>@endif
</div>
