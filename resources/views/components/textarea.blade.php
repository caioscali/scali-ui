@props(['label' => null, 'name', 'help' => null, 'error' => null, 'rows' => 4])
@php($id = $attributes->get('id', $name))
<div class="scali-field">
    @if($label)<label class="scali-label" for="{{ $id }}">{{ $label }}</label>@endif
    <textarea id="{{ $id }}" name="{{ $name }}" rows="{{ $rows }}" {{ $attributes->except('id')->class(['scali-textarea', 'is-invalid' => $error]) }}>{{ $slot }}</textarea>
    @if($error)<span class="scali-error">{{ $error }}</span>@elseif($help)<span class="scali-help">{{ $help }}</span>@endif
</div>
