@props([
    'label' => false,
])

@php
    $isRtl = __('filament-panels::layout.direction') === 'rtl';
@endphp

<button
    type="button"
    {{ $attributes->class([
        'saasify-sidebar-footer-toggle',
        'saasify-sidebar-toggle-labeled' => $label,
    ]) }}
    x-bind:class="{ 'saasify-toggle-collapsed': ! $store.sidebar.isOpen }"
    x-on:click="$store.sidebar.isOpen ? $store.sidebar.close() : $store.sidebar.open()"
    x-bind:aria-expanded="$store.sidebar.isOpen.toString()"
    x-bind:aria-label="$store.sidebar.isOpen
        ? @js(__('filament-panels::layout.actions.sidebar.collapse.label'))
        : @js(__('filament-panels::layout.actions.sidebar.expand.label'))"
>
    <span class="saasify-sidebar-rail-icon" x-show="$store.sidebar.isOpen">
        <x-filament::icon :icon="$isRtl ? 'heroicon-o-chevron-double-right' : 'heroicon-o-chevron-double-left'" />
    </span>

    <span class="saasify-sidebar-rail-icon" x-cloak x-show="! $store.sidebar.isOpen">
        <x-filament::icon :icon="$isRtl ? 'heroicon-o-chevron-double-left' : 'heroicon-o-chevron-double-right'" />
    </span>

    @if ($label)
        <span class="saasify-sidebar-rail-label" x-show="$store.sidebar.isOpen" x-cloak>
            {{ __('saasify::ui.collapse') }}
        </span>
    @endif
</button>
