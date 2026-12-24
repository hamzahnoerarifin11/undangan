@props(['class' => 'w-8 h-8 text-gold-muted/60'])

<svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
    <path d="M2 38V10C2 5.6 5.6 2 10 2H38" stroke="currentColor" stroke-width="1.1"/>
    <path d="M7 34V12C7 9.2 9.2 7 12 7H34" stroke="currentColor" stroke-width="0.75" stroke-opacity="0.65"/>
    <path d="M12 12L17 17" stroke="currentColor" stroke-width="0.9"/>
    <circle cx="12" cy="12" r="2" fill="currentColor" fill-opacity="0.7"/>
</svg>
