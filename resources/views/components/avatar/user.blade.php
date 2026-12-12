@props(['user' => filament()->auth()->user()])

@php
    $src = filament()->getUserAvatarUrl($user);
    $alt = __('filament-panels::layout.avatar.alt', ['name' => filament()->getUserName($user)]);
    $hasAvatar = filled($user?->getAttributeValue('avatar_url') ?? null) || ($user instanceof \Filament\Models\Contracts\HasAvatar && filled($user->getFilamentAvatarUrl()));
    $name = filament()->getUserName($user);
    $initials = collect(explode(' ', $name))
        ->filter()
        ->map(fn ($segment) => mb_substr(preg_replace('/^[^\\p{L}\\p{N}]+/u', '', $segment), 0, 1))
        ->take(2)
        ->implode('');
@endphp

@if ($hasAvatar)
    <x-filament::avatar :src="$src" :alt="$alt" {{ $attributes->merge(['class' => 'fi-user-avatar']) }} />
@else
    <span {{ $attributes->merge(['class' => 'fi-avatar fi-user-avatar fi-size-md']) }} aria-label="{{ $alt }}" role="img">
        {{ $initials }}
    </span>
@endif
