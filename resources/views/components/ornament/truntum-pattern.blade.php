@props(['id' => 'truntum-pattern', 'opacity' => '0.055', 'color' => '#E7CE7B'])

<svg class="pointer-events-none absolute inset-0 h-full w-full" style="opacity: {{ $opacity }};" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
    <defs>
        <pattern id="{{ $id }}" width="56" height="56" patternUnits="userSpaceOnUse">
            <g fill="none" stroke="{{ $color }}" stroke-width="0.9">
                {{-- Batik Truntum star-blossom motif --}}
                <circle cx="28" cy="28" r="2.5" fill="{{ $color }}"/>
                <path d="M28 16L30.5 23.5L38 26L30.5 28.5L28 36L25.5 28.5L18 26L25.5 23.5Z" transform="translate(0 2)"/>
                <circle cx="0" cy="0" r="1.8" fill="{{ $color }}"/>
                <circle cx="56" cy="0" r="1.8" fill="{{ $color }}"/>
                <circle cx="0" cy="56" r="1.8" fill="{{ $color }}"/>
                <circle cx="56" cy="56" r="1.8" fill="{{ $color }}"/>
                <circle cx="28" cy="0" r="1.2" fill="{{ $color }}"/>
                <circle cx="28" cy="56" r="1.2" fill="{{ $color }}"/>
                <circle cx="0" cy="28" r="1.2" fill="{{ $color }}"/>
                <circle cx="56" cy="28" r="1.2" fill="{{ $color }}"/>
            </g>
        </pattern>
    </defs>
    <rect width="100%" height="100%" fill="url(#{{ $id }})"/>
</svg>
