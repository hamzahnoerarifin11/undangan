<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Panel Admin') — Undangan Jawa Modern</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-ivory text-espresso antialiased min-h-screen" x-data="{ sidebarOpen: false }">
    <div class="flex min-h-screen">
        {{-- Mobile overlay --}}
        <div
            x-cloak
            x-show="sidebarOpen"
            @click="sidebarOpen = false"
            class="fixed inset-0 z-30 bg-espresso/50 lg:hidden"
        ></div>

        {{-- Sidebar --}}
        <aside
            class="fixed inset-y-0 left-0 z-40 w-64 bg-forest text-ivory flex flex-col justify-between transition-transform duration-200 lg:static lg:translate-x-0"
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
        >
            <div>
                <div class="flex items-center justify-between px-6 py-5 border-b border-janur/20">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl border border-janur/50 bg-ivory/10 font-serif text-sm font-semibold text-gold-cream">
                            {{ \App\Models\WeddingSetting::query()->value('monogram_initials') ?? 'S&B' }}
                        </span>
                        <div>
                            <p class="font-serif text-lg leading-none text-gold-cream">Panel Admin</p>
                            <p class="text-[10px] uppercase tracking-[0.2em] text-ivory/65 mt-1">Undangan Digital</p>
                        </div>
                    </a>
                    <button type="button" @click="sidebarOpen = false" class="lg:hidden text-ivory/80 hover:text-ivory p-1" aria-label="Tutup menu">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M6 6l12 12M18 6L6 18"/></svg>
                    </button>
                </div>

                @php
                    $menu = [
                        ['route' => 'admin.dashboard', 'active' => 'admin.dashboard', 'label' => 'Dashboard', 'icon' => 'M3 12l9-9 9 9M5 10v10a1 1 0 001 1h4v-6h4v6h4a1 1 0 001-1V10'],
                        ['route' => 'admin.settings.edit', 'active' => 'admin.settings.*', 'label' => 'Pengaturan Undangan', 'icon' => 'M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4'],
                        ['route' => 'admin.events.index', 'active' => 'admin.events.*', 'label' => 'Rangkaian Acara', 'icon' => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z'],
                        ['route' => 'admin.stories.index', 'active' => 'admin.stories.*', 'label' => 'Kisah Cinta', 'icon' => 'M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z'],
                        ['route' => 'admin.gallery.index', 'active' => 'admin.gallery.*', 'label' => 'Galeri Foto', 'icon' => 'M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z'],
                        ['route' => 'admin.guests.index', 'active' => 'admin.guests.*', 'label' => 'Daftar Tamu & Link', 'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z'],
                        ['route' => 'admin.rsvps.index', 'active' => 'admin.rsvps.*', 'label' => 'Data RSVP', 'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4'],
                        ['route' => 'admin.wishes.index', 'active' => 'admin.wishes.*', 'label' => 'Buku Tamu & Ucapan', 'icon' => 'M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z'],
                    ];
                @endphp

                <nav class="px-3 py-5 space-y-1" aria-label="Menu Admin">
                    @foreach($menu as $item)
                        @php $isActive = request()->routeIs($item['active']); @endphp
                        <a
                            href="{{ route($item['route']) }}"
                            class="flex min-h-[44px] items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-medium transition {{ $isActive ? 'bg-gold-cream text-forest font-semibold shadow-xs' : 'text-ivory/85 hover:bg-ivory/10 hover:text-gold-cream' }}"
                        >
                            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}"/>
                            </svg>
                            <span>{{ $item['label'] }}</span>
                        </a>
                    @endforeach
                </nav>
            </div>

            <div class="p-4 border-t border-janur/20 space-y-2">
                <a
                    href="{{ route('home') }}"
                    target="_blank"
                    rel="noopener"
                    class="flex min-h-[42px] items-center justify-center gap-2 rounded-xl border border-janur/35 bg-ivory/8 px-3 py-2 text-xs font-medium text-gold-cream hover:bg-ivory/15 transition"
                >
                    <span>Lihat Undangan Publik</span>
                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                </a>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="flex min-h-[42px] w-full items-center justify-center gap-2 rounded-xl bg-espresso/60 px-3 py-2 text-xs font-medium text-ivory/90 hover:bg-espresso transition cursor-pointer">
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        {{-- Main Content --}}
        <div class="flex-1 flex flex-col min-w-0">
            <header class="sticky top-0 z-20 flex items-center justify-between gap-4 border-b border-gold-muted/25 bg-white/90 backdrop-blur-md px-5 sm:px-8 py-4">
                <div class="flex items-center gap-3 min-w-0">
                    <button
                        type="button"
                        @click="sidebarOpen = true"
                        class="lg:hidden inline-flex h-10 w-10 items-center justify-center rounded-xl border border-gold-muted/40 bg-ivory text-forest cursor-pointer"
                        aria-label="Buka menu navigasi"
                    >
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                    <h1 class="font-serif text-2xl sm:text-3xl font-semibold text-espresso truncate">
                        @yield('heading', 'Dashboard')
                    </h1>
                </div>

                <div class="hidden sm:flex items-center gap-3 text-xs text-brown-soft">
                    <span class="rounded-full bg-cream border border-gold-muted/35 px-3 py-1.5 font-medium text-espresso">
                        {{ auth()->user()->email }}
                    </span>
                </div>
            </header>

            <main class="flex-1 p-5 sm:p-8 max-w-6xl w-full mx-auto">
                @if(session('status'))
                    <div class="mb-6 rounded-2xl border border-sage/35 bg-sage/12 px-5 py-3.5 text-sm font-medium text-forest">
                        {{ session('status') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-6 rounded-2xl border border-red-300 bg-red-50 px-5 py-4 text-sm text-red-800">
                        <p class="font-semibold mb-1">Mohon periksa kembali beberapa isian berikut:</p>
                        <ul class="list-disc pl-5 space-y-0.5 text-xs">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
