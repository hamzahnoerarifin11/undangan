<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wedding_settings', function (Blueprint $table): void {
            $table->id();
            $table->string('site_title', 160);
            $table->string('monogram_initials', 16)->default('S & B');
            $table->string('couple_display_order', 20)->default('bride_first');
            $table->string('cover_subtitle', 120)->default('The Wedding of');

            // Mempelai Wanita
            $table->string('bride_nickname', 60);
            $table->string('bride_full_name', 150);
            $table->string('bride_title', 80)->nullable();
            $table->string('bride_child_order', 80)->nullable();
            $table->string('bride_father', 150);
            $table->string('bride_mother', 150);
            $table->string('bride_instagram', 120)->nullable();
            $table->text('bride_bio')->nullable();
            $table->string('bride_photo_path', 255)->nullable();

            // Mempelai Pria
            $table->string('groom_nickname', 60);
            $table->string('groom_full_name', 150);
            $table->string('groom_title', 80)->nullable();
            $table->string('groom_child_order', 80)->nullable();
            $table->string('groom_father', 150);
            $table->string('groom_mother', 150);
            $table->string('groom_instagram', 120)->nullable();
            $table->text('groom_bio')->nullable();
            $table->string('groom_photo_path', 255)->nullable();

            // Cover, Hero & SEO
            $table->string('hero_photo_path', 255)->nullable();
            $table->string('og_image_path', 255)->nullable();
            $table->string('meta_description', 300)->nullable();
            $table->dateTime('primary_event_datetime');
            $table->string('timezone', 40)->default('Asia/Jakarta');
            $table->boolean('show_javanese_pasaran')->default(true);

            // Salam & Kutipan
            $table->string('opening_greeting', 160)->nullable();
            $table->string('opening_subgreeting', 160)->nullable();
            $table->text('opening_message')->nullable();
            $table->text('quote_text')->nullable();
            $table->string('quote_source', 160)->nullable();

            // Penutup
            $table->string('closing_greeting', 120)->nullable();
            $table->text('closing_message')->nullable();
            $table->text('closing_families_note')->nullable();

            // Media & Musik
            $table->string('music_path', 255)->nullable();
            $table->string('music_url', 500)->nullable();
            $table->string('music_title', 160)->nullable();
            $table->string('video_youtube_url', 500)->nullable();

            // Dress Code & Panduan Kehadiran
            $table->string('dresscode_title', 120)->nullable();
            $table->text('dresscode_description')->nullable();
            $table->json('dresscode_swatches')->nullable();
            $table->json('guest_notes')->nullable();
            $table->text('parking_info')->nullable();
            $table->text('venue_access_info')->nullable();

            // RSVP & Section Toggles
            $table->boolean('rsvp_enabled')->default(true);
            $table->unsignedTinyInteger('rsvp_max_pax')->default(5);
            $table->string('rsvp_deadline_note', 180)->nullable();
            $table->boolean('show_love_story')->default(true);
            $table->boolean('show_gallery')->default(true);
            $table->boolean('show_video')->default(false);
            $table->boolean('show_dress_code')->default(true);
            $table->boolean('show_wishes_attendance_badge')->default(true);

            // Template pesan undangan WhatsApp
            $table->text('wa_template')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wedding_settings');
    }
};
