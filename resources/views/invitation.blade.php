@extends('layouts.invitation')

@section('content')
@php
    $initialWishes = collect($wishes->items())->map(fn ($w) => [
        'id' => $w->id,
        'name' => $w->name,
        'attendance_status' => $w->attendance_status,
        'status_label' => $w->status_label,
        'message' => $w->message,
        'relative_time' => $w->relative_time,
    ])->values()->all();

    $appConfig = [
        'countdownIso' => $setting->countdown_iso,
        'initialGuestName' => $guestName,
        'maxPax' => (int) $setting->rsvp_max_pax,
        'rsvpUrl' => route('rsvp.store'),
        'wishesUrl' => route('wishes.index'),
        'csrfToken' => csrf_token(),
        'showAttendanceBadge' => (bool) $setting->show_wishes_attendance_badge,
        'gallery' => $galleryPayload,
        'initialWishes' => $initialWishes,
        'wishesPage' => $wishes->currentPage(),
        'wishesHasMore' => $wishes->hasMorePages(),
        'wishesTotal' => $wishes->total(),
    ];
@endphp

<div x-data='weddingApp({!! json_encode($appConfig, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE) !!})' class="relative min-h-screen bg-ivory text-espresso">
    {{-- 1. Fullscreen Opening Gate --}}
    @include('invitation.cover')

    {{-- Main Invitation Content --}}
    <main>
        {{-- 2. Hero Section --}}
        @include('invitation.hero')

        {{-- 3. Salam Pembuka, Kutipan, Profil Mempelai & Hitung Mundur --}}
        @include('invitation.greeting-and-couple')

        {{-- 4. Kisah Cinta & Rangkaian Acara --}}
        @include('invitation.story-and-events')

        {{-- 5. Galeri Foto, Lightbox, Video Opsional & Panduan Kehadiran --}}
        @include('invitation.gallery-and-guide')

        {{-- 6. Formulir RSVP & Buku Tamu / Ucapan --}}
        @include('invitation.rsvp-and-wishes')
    </main>

    {{-- 7. Penutup, Footer, Sticky Nav & Audio Player --}}
    @include('invitation.footer-and-nav')
</div>
@endsection
