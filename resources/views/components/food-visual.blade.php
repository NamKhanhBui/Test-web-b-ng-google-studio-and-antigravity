@props(['food', 'class' => 'h-48 w-full'])

@php
    $isRemote = $food->image && (str_starts_with($food->image, 'http://') || str_starts_with($food->image, 'https://'));
    $hasRealImage = $isRemote || ($food->image && file_exists(public_path($food->image)));
    $slug = $food->category?->slug ?? 'default';

    $themes = [
        'com' => ['bg' => 'from-amber-100 via-orange-100 to-amber-200', 'emoji' => '🍚', 'accent' => 'text-amber-700'],
        'pho' => ['bg' => 'from-orange-100 via-red-100 to-amber-100', 'emoji' => '🍜', 'accent' => 'text-chili-700'],
        'bun' => ['bg' => 'from-red-100 via-orange-100 to-yellow-100', 'emoji' => '🥢', 'accent' => 'text-spice-700'],
        'do-an-nhanh' => ['bg' => 'from-yellow-100 via-orange-100 to-red-100', 'emoji' => '🥖', 'accent' => 'text-orange-700'],
        'do-uong' => ['bg' => 'from-rose-100 via-orange-100 to-amber-100', 'emoji' => '🧋', 'accent' => 'text-rose-700'],
        'default' => ['bg' => 'from-orange-100 to-amber-100', 'emoji' => '🍽️', 'accent' => 'text-spice-700'],
    ];

    $theme = $themes[$slug] ?? $themes['default'];
@endphp

@if($hasRealImage)
    <img src="{{ $isRemote ? $food->image : asset($food->image) }}" alt="{{ $food->name }}" {{ $attributes->merge(['class' => $class . ' object-cover']) }}>
@else
    <div {{ $attributes->merge(['class' => $class . ' bg-gradient-to-br ' . $theme['bg'] . ' flex flex-col items-center justify-center relative overflow-hidden select-none p-4']) }}>
        <div class="absolute -right-6 -top-6 w-24 h-24 rounded-full bg-white/40 blur-sm"></div>
        <div class="absolute -left-6 -bottom-6 w-28 h-28 rounded-full bg-orange-300/20"></div>
        <span class="text-5xl sm:text-6xl drop-shadow-sm relative z-10">{{ $theme['emoji'] }}</span>
        <span class="mt-2 px-3 py-1 rounded-full bg-white/80 backdrop-blur text-[11px] font-bold {{ $theme['accent'] }} relative z-10 shadow-sm">
            {{ $food->category?->name ?? 'Món Việt' }}
        </span>
    </div>
@endif
