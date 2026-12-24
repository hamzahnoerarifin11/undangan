@props(['id' => 'kawung-pattern', 'opacity' => '0.06', 'color' => '#C4A453'])

<svg class="pointer-events-none absolute inset-0 h-full w-full" style="opacity: {{ $opacity }};" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
    <defs>
        <pattern id="{{ $id }}" width="64" height="64" patternUnits="userSpaceOnUse">
            {{-- Authentic minimalist Batik Kawung four-petal geometry --}}
            <g fill="none" stroke="{{ $color }}" stroke-width="1">
                <ellipse cx="16" cy="16" rx="14" ry="8" transform="rotate(45 16 16)"/>
                <ellipse cx="48" cy="16" rx="14" ry="8" transform="rotate(-45 48 16)"/>
                <ellipse cx="16" cy="48" rx="14" ry="8" transform="rotate(-45 16 48)"/>
                <ellipse cx="48" cy="48" rx="14" ry="8" transform="rotate(45 48 48)"/>
                <circle cx="32" cy="32" r="2.2" fill="{{ $color }}"/>
                <circle cx="0" cy="0" r="1.4" fill="{{ $color }}"/>
                <circle cx="64" cy="0" r="1.4" fill="{{ $color }}"/>
                <circle cx="0" cy="64" r="1.4" fill="{{ $color }}"/>
                <circle cx="64" cy="64" r="1.4" fill="{{ $color }}"/>
            </g>
        </pattern>
    </defs>
    <rect width="100%" height="100%" fill="url(#{{ $id }})"/>
</svg>
