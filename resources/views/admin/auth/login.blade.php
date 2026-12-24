<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Masuk Panel Admin — Undangan Jawa Modern</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="relative min-h-screen flex items-center justify-center bg-forest px-5 py-12 text-espresso overflow-hidden">
    <x-ornament.kawung-pattern id="admin-login-kawung" opacity="0.065" color="#E7CE7B" />

    <div class="relative z-10 w-full max-w-md rounded-3xl border border-janur/35 bg-ivory p-8 sm:p-10 shadow-2xl">
        <div class="text-center mb-8">
            <x-ornament.gunungan class="w-11 h-14 text-gold-muted mx-auto mb-3" />
            <h1 class="font-serif text-3xl font-semibold text-espresso">Panel Admin Undangan</h1>
            <p class="text-xs uppercase tracking-[0.22em] text-brown-soft mt-1.5">Tema Jawa Modern</p>
        </div>

        @if(session('status'))
            <div class="mb-5 rounded-xl border border-sage/40 bg-sage/12 px-4 py-3 text-xs font-medium text-forest">
                {{ session('status') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-5 rounded-xl border border-red-300 bg-red-50 px-4 py-3 text-xs text-red-800">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.attempt') }}" class="space-y-4">
            @csrf

            <div>
                <label for="email" class="block text-xs font-semibold uppercase tracking-[0.14em] text-sogan mb-1.5">Email Admin</label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    autocomplete="email"
                    class="w-full min-h-[46px] rounded-xl border border-gold-muted/45 bg-white px-4 py-2.5 text-sm text-espresso focus:border-forest focus:ring-2 focus:ring-forest/15 outline-none"
                >
            </div>

            <div>
                <label for="password" class="block text-xs font-semibold uppercase tracking-[0.14em] text-sogan mb-1.5">Kata Sandi</label>
                <input
                    id="password"
                    type="password"
                    name="password"
                    required
                    autocomplete="current-password"
                    class="w-full min-h-[46px] rounded-xl border border-gold-muted/45 bg-white px-4 py-2.5 text-sm text-espresso focus:border-forest focus:ring-2 focus:ring-forest/15 outline-none"
                >
            </div>

            <label class="inline-flex items-center gap-2 text-xs text-espresso/80 cursor-pointer">
                <input type="checkbox" name="remember" class="rounded border-gold-muted text-forest focus:ring-forest">
                <span>Ingat sesi ini</span>
            </label>

            <button
                type="submit"
                class="inline-flex min-h-[48px] w-full items-center justify-center rounded-full bg-forest px-6 py-3 text-xs font-semibold uppercase tracking-[0.18em] text-ivory transition hover:bg-espresso cursor-pointer"
            >
                Masuk Panel Admin
            </button>
        </form>

        <div class="mt-7 pt-5 border-t border-gold-muted/25 text-center">
            <a href="{{ route('home') }}" class="text-xs font-medium text-sogan hover:text-forest transition">
                ← Kembali ke Halaman Undangan
            </a>
        </div>
    </div>
</body>
</html>
