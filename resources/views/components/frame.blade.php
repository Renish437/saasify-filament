@props(['title' => null, 'description' => null])
<section {{ $attributes->class(['saasify-frame']) }}>
    @if ($title)
        <header class="saasify-frame-header">
            <div><h3>{{ $title }}</h3>@if ($description)<p>{{ $description }}</p>@endif</div>
            @isset($actions)<div>{{ $actions }}</div>@endisset
        </header>
    @endif
    <div class="saasify-frame-content">{{ $slot }}</div>
    @isset($footer)<footer class="saasify-frame-footer">{{ $footer }}</footer>@endisset
</section>
