<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\GuestController;
use App\Http\Controllers\Admin\LoveStoryController;
use App\Http\Controllers\Admin\RsvpController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\WishController as AdminWishController;
use App\Http\Controllers\InvitationController;
use App\Http\Controllers\RsvpController as PublicRsvpController;
use App\Http\Controllers\WishController as PublicWishController;
use Illuminate\Support\Facades\Route;

// Public Invitation Routes
Route::get('/', [InvitationController::class, 'show'])->name('home');
Route::get('/events/{event:slug}/calendar.ics', [InvitationController::class, 'downloadIcs'])->name('events.ics');
Route::post('/rsvp', [PublicRsvpController::class, 'store'])
    ->middleware('throttle:rsvp')
    ->name('rsvp.store');
Route::get('/wishes', [PublicWishController::class, 'index'])->name('wishes.index');
Route::post('/wishes', [PublicWishController::class, 'store'])
    ->middleware('throttle:wishes')
    ->name('wishes.store');

// Admin Panel Routes
Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::middleware('guest')->group(function (): void {
        Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AuthController::class, 'login'])
            ->middleware('throttle:login')
            ->name('login.attempt');
    });

    Route::middleware(['auth', 'admin'])->group(function (): void {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('/settings', [SettingController::class, 'edit'])->name('settings.edit');
        Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');

        Route::resource('events', EventController::class)->except(['show']);
        Route::resource('stories', LoveStoryController::class)->except(['show']);

        Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery.index');
        Route::post('/gallery', [GalleryController::class, 'store'])->name('gallery.store');
        Route::put('/gallery/{gallery}', [GalleryController::class, 'update'])->name('gallery.update');
        Route::delete('/gallery/{gallery}', [GalleryController::class, 'destroy'])->name('gallery.destroy');

        Route::get('/guests/export', [GuestController::class, 'exportCsv'])->name('guests.export');
        Route::post('/guests/{guest}/mark-sent', [GuestController::class, 'markSent'])->name('guests.mark-sent');
        Route::resource('guests', GuestController::class)->except(['show']);

        Route::get('/rsvps/export', [RsvpController::class, 'exportCsv'])->name('rsvps.export');
        Route::get('/rsvps', [RsvpController::class, 'index'])->name('rsvps.index');
        Route::delete('/rsvps/{rsvp}', [RsvpController::class, 'destroy'])->name('rsvps.destroy');

        Route::get('/wishes', [AdminWishController::class, 'index'])->name('wishes.index');
        Route::patch('/wishes/{wish}/toggle', [AdminWishController::class, 'toggleApproval'])->name('wishes.toggle');
        Route::delete('/wishes/{wish}', [AdminWishController::class, 'destroy'])->name('wishes.destroy');
    });
});
