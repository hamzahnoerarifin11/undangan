@props(['class' => 'w-14 h-20 text-gold-muted'])

<svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 120 180" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
    {{-- Minimalist Kayon / Gunungan Silhouette --}}
    <path d="M60 8C48 26 20 62 16 108C14 134 26 154 60 168C94 154 106 134 104 108C100 62 72 26 60 8Z"
          stroke="currentColor" stroke-width="1.35" stroke-linejoin="round"/>
    <path d="M60 20C50.5 36 27.5 68 24 108C22.4 128.5 32.5 144.5 60 156C87.5 144.5 97.6 128.5 96 108C92.5 68 69.5 36 60 20Z"
          stroke="currentColor" stroke-width="0.9" stroke-opacity="0.68"/>
    {{-- Inner life tree spine --}}
    <path d="M60 36V154" stroke="currentColor" stroke-width="0.95" stroke-opacity="0.8"/>
    {{-- Stylized Joglo gate base --}}
    <path d="M41 144V119L60 107L79 119V144" stroke="currentColor" stroke-width="1" stroke-opacity="0.75"/>
    <path d="M49 144V125H71V144" stroke="currentColor" stroke-width="0.85" stroke-opacity="0.6"/>
    {{-- Symmetrical botanical fronds --}}
    <path d="M60 98C49 95 40 87 36 77C46 79 55 85 60 94" stroke="currentColor" stroke-width="0.9" stroke-opacity="0.72"/>
    <path d="M60 98C71 95 80 87 84 77C74 79 65 85 60 94" stroke="currentColor" stroke-width="0.9" stroke-opacity="0.72"/>
    <path d="M60 76C52 72 45 64 43 56C51 59 57 65 60 72" stroke="currentColor" stroke-width="0.9" stroke-opacity="0.7"/>
    <path d="M60 76C68 72 75 64 77 56C69 59 63 65 60 72" stroke="currentColor" stroke-width="0.9" stroke-opacity="0.7"/>
    {{-- Crown lotus dot --}}
    <circle cx="60" cy="48" r="3" stroke="currentColor" stroke-width="0.9"/>
    <circle cx="60" cy="129" r="2" fill="currentColor" fill-opacity="0.75"/>
    {{-- Pedestal line --}}
    <path d="M36 168H84" stroke="currentColor" stroke-width="0.85" stroke-opacity="0.5"/>
    <circle cx="60" cy="173" r="1.8" fill="currentColor" fill-opacity="0.75"/>
</svg>
