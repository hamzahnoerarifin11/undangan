<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Event;
use App\Models\Guest;
use App\Models\Rsvp;
use App\Models\User;
use App\Models\WeddingSetting;
use App\Models\Wish;
use App\Support\JavaneseDate;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class InvitationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_public_invitation_renders_with_og_tags_and_no_gift_features(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Sekar');
        $response->assertSee('Bima');
        $response->assertSee('Tamu Undangan');
        $response->assertSee('property="og:title"', false);
        $response->assertSee('property="og:image"', false);
        $response->assertSee('Akad Nikah');
        $response->assertSee('Resepsi Pernikahan');

        // Strict zero-gift verification on rendered public HTML (word-boundary safe so Dananjaya != dana)
        $html = strtolower($response->getContent());
        $forbiddenPatterns = [
            '/\bgift\b/i',
            '/\bamplop\b/i',
            '/\brekening\b/i',
            '/\bqris\b/i',
            '/\btransfer\b/i',
            '/\bhadiah\b/i',
            '/\bkado\b/i',
            '/\bdana\b/i',
            '/\bovo\b/i',
            '/\bgopay\b/i',
            '/\bshopeepay\b/i',
            '/\btanda kasih\b/i',
            '/\bbca\b/i',
            '/\bmandiri\b/i',
            '/\bbri\b/i',
            '/\bbni\b/i',
            '/\bsalin nomor\b/i',
            '/\bbank\b/i',
        ];

        foreach ($forbiddenPatterns as $pattern) {
            $this->assertDoesNotMatchRegularExpression(
                $pattern,
                $html,
                "Ditemukan kata terlarang terkait gift/amplop ({$pattern}) pada halaman publik!"
            );
        }
    }

    public function test_guest_query_personalization_and_xss_protection(): void
    {
        $ok = $this->get('/?to=Budi+Santoso');
        $ok->assertOk();
        $ok->assertSee('Budi Santoso');

        $xss = $this->get('/?to=' . urlencode('<script>alert("xss")</script>Siti\'s'));
        $xss->assertOk();
        $xss->assertDontSee('<script>alert("xss")</script>', false);
        $xss->assertDontSee('alert("xss")', false);
    }

    public function test_dynamic_ics_calendar_download(): void
    {
        $event = Event::query()->firstOrFail();

        $response = $this->get(route('events.ics', $event->slug));

        $response->assertOk();
        $response->assertHeader('Content-Type', 'text/calendar; charset=utf-8');
        $body = $response->getContent();
        $this->assertStringContainsString('BEGIN:VCALENDAR', $body);
        $this->assertStringContainsString('BEGIN:VEVENT', $body);
        $this->assertStringContainsString($event->title, $body);
        $this->assertStringContainsString('END:VCALENDAR', $body);
    }

    public function test_rsvp_submission_valid_invalid_and_honeypot(): void
    {
        $setting = WeddingSetting::current();

        // Valid hadir RSVP with message also creates visible wish
        $res = $this->postJson(route('rsvp.store'), [
            'name' => 'Rina Kusuma',
            'phone' => '081299998888',
            'attendance_status' => 'hadir',
            'guest_count' => 2,
            'message' => 'Selamat berbahagia untuk Sekar dan Bima!',
        ]);

        $res->assertCreated()
            ->assertJsonPath('rsvp.name', 'Rina Kusuma')
            ->assertJsonPath('rsvp.guest_count', 2)
            ->assertJsonPath('wish.name', 'Rina Kusuma');

        $this->assertDatabaseHas('rsvps', ['name' => 'Rina Kusuma', 'attendance_status' => 'hadir', 'guest_count' => 2]);
        $this->assertDatabaseHas('wishes', ['name' => 'Rina Kusuma', 'is_approved' => true]);

        // Tidak hadir forces guest_count = 0
        $absent = $this->postJson(route('rsvp.store'), [
            'name' => 'Tono Wijaya',
            'attendance_status' => 'tidak_hadir',
            'guest_count' => 3,
        ]);
        $absent->assertCreated()->assertJsonPath('rsvp.guest_count', 0);

        // Invalid guest_count exceeding max_pax
        $invalid = $this->postJson(route('rsvp.store'), [
            'name' => 'Test Overflow',
            'attendance_status' => 'hadir',
            'guest_count' => $setting->rsvp_max_pax + 5,
        ]);
        $invalid->assertUnprocessable()->assertJsonValidationErrors(['guest_count']);

        // Honeypot silently drops spam
        $countBefore = Rsvp::query()->count();
        $spam = $this->postJson(route('rsvp.store'), [
            'website' => 'https://spam.example.com',
            'name' => 'Spam Bot',
            'attendance_status' => 'hadir',
            'guest_count' => 1,
        ]);
        $spam->assertOk();
        $this->assertSame($countBefore, Rsvp::query()->count());
    }

    public function test_standalone_wish_submission_and_pagination(): void
    {
        $res = $this->postJson(route('wishes.store'), [
            'name' => 'Sari Dewanti',
            'attendance_status' => 'hadir',
            'message' => 'Semoga sakinah mawaddah warahmah.',
        ]);
        $res->assertCreated()->assertJsonPath('wish.name', 'Sari Dewanti');

        $list = $this->getJson(route('wishes.index', ['page' => 1]));
        $list->assertOk()->assertJsonStructure(['items', 'current_page', 'has_more', 'total']);
    }

    public function test_admin_auth_protection_and_login_flow(): void
    {
        // Guest redirected to login
        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.settings.edit'))->assertRedirect(route('admin.login'));

        // Non-admin user blocked
        $nonAdmin = User::query()->create([
            'name' => 'Bukan Admin',
            'email' => 'guest@undangan.test',
            'password' => Hash::make('SecretPass123!'),
            'is_admin' => false,
        ]);

        $this->post(route('admin.login.attempt'), [
            'email' => $nonAdmin->email,
            'password' => 'SecretPass123!',
        ])->assertSessionHasErrors(['email']);

        // Valid admin logs in
        $admin = User::query()->where('is_admin', true)->firstOrFail();
        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Dashboard Undangan');
    }

    public function test_admin_crud_wish_moderation_and_csv_formula_injection_protection(): void
    {
        $admin = User::query()->where('is_admin', true)->firstOrFail();

        // Create event
        $this->actingAs($admin)->post(route('admin.events.store'), [
            'title' => 'Ngunduh Mantu',
            'event_date' => now()->addDays(40)->format('Y-m-d'),
            'start_time' => '11:00',
            'end_time' => '14:00',
            'venue_name' => 'Pendopo Solo',
            'address' => 'Jl. Slamet Riyadi No. 10, Surakarta',
            'sort_order' => 4,
            'is_active' => 1,
        ])->assertRedirect(route('admin.events.index'));

        $this->assertDatabaseHas('events', ['title' => 'Ngunduh Mantu']);

        // Wish moderation hides wish from public page
        $wish = Wish::query()->create([
            'name' => 'Tamu Uji Moderasi',
            'message' => 'Ucapan yang akan disembunyikan.',
            'is_approved' => true,
        ]);

        $this->actingAs($admin)->patch(route('admin.wishes.toggle', $wish));
        $this->assertFalse($wish->fresh()->is_approved);
        $this->get('/')->assertDontSee('Ucapan yang akan disembunyikan.');

        // Guest + RSVP CSV formula injection neutralization
        Rsvp::query()->create([
            'name' => '=CMD|\' /C calc\'!A0',
            'attendance_status' => 'hadir',
            'guest_count' => 1,
            'message' => '+1+1',
            'submitted_at' => now(),
        ]);

        $csvRes = $this->actingAs($admin)->get(route('admin.rsvps.export'));
        $csvRes->assertOk();
        $csvContent = $csvRes->streamedContent();
        $this->assertStringContainsString("'=CMD|", $csvContent);
        $this->assertStringContainsString("'+1+1", $csvContent);

        // Guest creation & link check
        $this->actingAs($admin)->post(route('admin.guests.store'), [
            'name' => 'Bapak Hendra',
            'category' => 'Kantor',
            'phone' => '081234500000',
            'max_pax' => 2,
        ])->assertRedirect(route('admin.guests.index'));

        $guest = Guest::query()->where('name', 'Bapak Hendra')->firstOrFail();
        $setting = WeddingSetting::current();
        $waUrl = $guest->whatsappUrl($setting);
        $this->assertNotNull($waUrl);
        $this->assertStringContainsString('https://wa.me/6281234500000', $waUrl);
        $this->assertStringNotContainsString('rekening', strtolower(urldecode($waUrl)));
        $this->assertStringNotContainsString('amplop', strtolower(urldecode($waUrl)));
        $this->assertStringNotContainsString('gift', strtolower(urldecode($waUrl)));
    }

    public function test_javanese_pasaran_accuracy(): void
    {
        $this->assertSame('Kamis Wage, 1 Januari 1970', JavaneseDate::formatFull(Carbon::create(1970, 1, 1)));
        $this->assertSame('Senin Pahing, 1 Januari 2024', JavaneseDate::formatFull(Carbon::create(2024, 1, 1)));
    }
}
