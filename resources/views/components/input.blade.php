@props([
    'label' => null,
    'name',
    'type' => 'text',
    'help' => null,
    'error' => null,
])
@php($id = $attributes->get('id', $name))
<div class="scali-field">
    @if($label)<label class="scali-label" for="{{ $id }}">{{ $label }}</label>@endif
    <input
        id="{{ $id }}"
        name="{{ $name }}"
        type="{{ $type }}"
        @if($error) aria-invalid="true" aria-describedby="{{ $id }}-error" @elseif($help) aria-describedby="{{ $id }}-help" @endif
        {{ $attributes->except('id')->class(['scali-input', 'is-invalid' => $error]) }}
    >
    @if($error)<span class="scali-error" id="{{ $id }}-error">{{ $error }}</span>
    @elseif($help)<span class="scali-help" id="{{ $id }}-help">{{ $help }}</span>@endif
</div>
