@props(['initials' => 'S & B', 'tone' => 'light', 'size' => 'md'])

@php
    $sizeClasses = match($size) {
        'sm' => 'w-14 h-16 text-base',
        'lg' => 'w-24 h-28 text-2xl',
        default => 'w-20 h-24 text-xl',
    };
    $strokeColor = $tone === 'light' ? 'rgba(231,206,123,0.75)' : 'rgba(196,164,83,0.75)';
    $textColor = $tone === 'light' ? 'text-gold-cream' : 'text-espresso';
@endphp

<div {{ $attributes->merge(['class' => "relative inline-flex items-center justify-center {$sizeClasses}"]) }}>
    <svg class="absolute inset-0 w-full h-full" viewBox="0 0 88 104" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
        <path d="M44 4C22 4 8 20 8 44V88C8 92.4 11.6 96 16 96H72C76.4 96 80 92.4 80 88V44C80 20 66 4 44 4Z" stroke="{{ $strokeColor }}" stroke-width="1.2"/>
        <path d="M44 10C26 10 14 23.5 14 44V86C14 88.2 15.8 90 18 90H70C72.2 90 74 88.2 74 86V44C74 23.5 62 10 44 10Z" stroke="{{ $strokeColor }}" stroke-width="0.7" stroke-opacity="0.65"/>
        <circle cx="44" cy="4" r="2.2" fill="{{ $strokeColor }}"/>
        <circle cx="44" cy="96" r="1.8" fill="{{ $strokeColor }}"/>
    </svg>
    <span class="relative font-serif font-medium tracking-[0.14em] {{ $textColor }} pt-2 select-none">{{ $initials }}</span>
</div>
