@props(['eyebrow' => null, 'title', 'description' => null])
<header {{ $attributes->class(['saasify-page-intro']) }}>
    <div>
        @if ($eyebrow)<p class="saasify-eyebrow">{{ $eyebrow }}</p>@endif
        <h2>{{ $title }}</h2>
        @if ($description)<p class="saasify-description">{{ $description }}</p>@endif
    </div>
    @isset($actions)<div class="saasify-intro-actions">{{ $actions }}</div>@endisset
</header>
