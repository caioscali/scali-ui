@props(['icon' => 'info', 'title', 'description' => null])
<div {{ $attributes->class('scali-empty') }}>
    <div class="scali-empty-icon"><x-scali::icon :name="$icon" size="lg" /></div>
    <h3 class="scali-card-title">{{ $title }}</h3>
    @if($description)<p class="text-muted">{{ $description }}</p>@endif
    {{ $slot }}
</div>
