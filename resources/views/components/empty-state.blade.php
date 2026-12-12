@props(['title', 'description' => null, 'icon' => 'heroicon-o-inbox'])
<div {{ $attributes->class(['saasify-empty']) }}>
    <x-filament::icon :icon="$icon" class="saasify-empty-icon" />
    <h3>{{ $title }}</h3>
    @if ($description)<p>{{ $description }}</p>@endif
    {{ $slot }}
</div>
