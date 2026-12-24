@props(['tone' => 'gold'])

@php
    $colorClass = $tone === 'light' ? 'text-janur/80' : 'text-gold-muted';
    $lineClass = $tone === 'light'
        ? 'bg-gradient-to-r from-transparent via-janur/55 to-janur/20'
        : 'bg-gradient-to-r from-transparent via-gold-muted/65 to-gold-muted/25';
    $lineClassRev = $tone === 'light'
        ? 'bg-gradient-to-l from-transparent via-janur/55 to-janur/20'
        : 'bg-gradient-to-l from-transparent via-gold-muted/65 to-gold-muted/25';
@endphp

<div {{ $attributes->merge(['class' => 'flex items-center justify-center gap-3 w-full max-w-xs mx-auto']) }} aria-hidden="true">
    <span class="h-px flex-1 {{ $lineClass }}"></span>
    <svg class="w-12 h-5 shrink-0 {{ $colorClass }}" viewBox="0 0 64 24" fill="none" xmlns="http://www.w3.org/2000/svg">
        {{-- Delicate melati & janur symmetric divider --}}
        <path d="M2 12H16M48 12H62" stroke="currentColor" stroke-width="0.9" stroke-opacity="0.7"/>
        <path d="M18 12C22 7 26 7 29 12C26 17 22 17 18 12Z" stroke="currentColor" stroke-width="0.9"/>
        <path d="M46 12C42 7 38 7 35 12C38 17 42 17 46 12Z" stroke="currentColor" stroke-width="0.9"/>
        <path d="M32 4L35 9L40 12L35 15L32 20L29 15L24 12L29 9L32 4Z" stroke="currentColor" stroke-width="1" fill="currentColor" fill-opacity="0.16"/>
        <circle cx="32" cy="12" r="1.7" fill="currentColor"/>
    </svg>
    <span class="h-px flex-1 {{ $lineClassRev }}"></span>
</div>
