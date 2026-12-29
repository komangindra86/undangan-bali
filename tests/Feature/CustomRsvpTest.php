<?php

namespace Tests\Feature;

use App\Models\Invitation;
use App\Models\InvitationRsvp;
use App\Models\InvitationTemplate;
use App\Models\User;
use Database\Seeders\InvitationTemplateSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomRsvpTest extends TestCase
{
    use RefreshDatabase;

    private const TOKEN = 'tokentokentokentokentokentokentokentoken';

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(InvitationTemplateSeeder::class);
    }

    public function test_every_wedding_design_takes_answers_only_when_the_order_has_it_on(): void
    {
        foreach (InvitationTemplate::where('invitation_type', 'wedding')->get() as $template) {
            $invitation = $this->order(['slug' => 'uji-'.$template->slug, 'template_id' => $template->id, 'monitor_token' => null]);
            $this->assertSame(1, substr_count($this->get('/u/'.$invitation->slug)->assertOk()->getContent(), 'data-rsvp-form'), $template->slug);

            $invitation->forceFill(['rsvp_enabled' => false])->save();
            $this->get('/u/'.$invitation->slug)->assertOk()->assertDontSee('data-rsvp', false);

            // The free designs' samples must not promise something only custom orders have.
            $sample = $this->get('/preview/templates/'.$template->slug)->assertOk();
            $template->is_premium
                ? $sample->assertSee('data-rsvp-form', false)->assertSee('Contoh ucapan')->assertDontSee('/api/public/invitations/preview-'.$template->slug.'/rsvp', false)
                : $sample->assertDontSee('data-rsvp', false);
        }
    }

    public function test_a_guest_answers_changes_the_answer_and_the_wish_shows_at_once(): void
    {
        $invitation = $this->order();

        $this->postJson('/api/public/invitations/uji/rsvp', $this->answer(['party_size' => 3, 'message' => 'Semoga langgeng.']))
            ->assertOk()->assertJsonPath('total', 1)
            ->assertExactJsonStructure(['data' => [['name', 'coming', 'message', 'when']], 'total', 'page', 'more'])
            ->assertJsonPath('data.0.name', 'Gede Arya')->assertJsonPath('data.0.coming', true);

        $this->postJson('/api/public/invitations/uji/rsvp', $this->answer(['attendance' => 'tidak', 'party_size' => 3, 'message' => 'Maaf berhalangan.']))
            ->assertOk()->assertJsonPath('total', 1)->assertJsonPath('data.0.coming', false);
        $answer = $invitation->rsvps()->sole();
        $this->assertSame(['tidak', 0, 'Maaf berhalangan.'], [$answer->attendance, $answer->party_size, $answer->message]);

        // Someone who leaves no wish counts for the couple but is not listed for the other guests.
        $this->postJson('/api/public/invitations/uji/rsvp', $this->answer(['guest_key' => str_repeat('b', 32), 'guest_name' => 'Komang Diam']))->assertOk()->assertJsonPath('total', 1);
        $this->get('/u/uji')->assertOk()->assertSee('Maaf berhalangan.')->assertDontSee('Komang Diam');
    }

    public function test_wishes_come_ten_at_a_time_and_what_guests_write_cannot_break_the_page(): void
    {
        $invitation = $this->order();
        foreach (range(1, 12) as $number) {
            $invitation->rsvps()->create(['guest_key' => str_pad((string) $number, 20, 'x'), 'guest_name' => 'Tamu '.$number, 'attendance' => 'hadir', 'party_size' => 1, 'message' => $number === 12 ? '</script><script>alert(1)</script>' : 'Doa '.$number]);
        }

        $this->getJson('/api/public/invitations/uji/rsvp')->assertJsonCount(10, 'data')->assertJsonPath('more', true)->assertJsonPath('data.0.name', 'Tamu 12');
        $this->getJson('/api/public/invitations/uji/rsvp?page=2')->assertJsonCount(2, 'data')->assertJsonPath('more', false);
        $this->get('/u/uji')->assertOk()->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_bad_answers_links_and_scripts_are_refused(): void
    {
        $invitation = $this->order();
        $bad = [
            [['attendance' => 'mungkin'], 'attendance'],
            [['party_size' => null], 'party_size'],
            [['party_size' => 11], 'party_size'],
            [['guest_name' => ' '], 'guest_name'],
            [['message' => 'Pinjaman cepat di https://dana.example'], 'message'],
            [['message' => 'cek promo-hebat.com sekarang'], 'message'],
            [['guest_name' => '<b>Gede</b>'], 'guest_name'],
            [['guest_key' => 'pendek'], 'guest_key'],
        ];
        foreach ($bad as [$change, $field]) {
            $this->postJson('/api/public/invitations/uji/rsvp', $this->answer($change))->assertUnprocessable()->assertJsonValidationErrors($field);
        }
        // Ordinary sentences with a missing space after the full stop are not links.
        $this->postJson('/api/public/invitations/uji/rsvp', $this->answer(['message' => 'Selamat ya.Semoga bahagia...sampai tua.']))->assertOk();
        $this->assertSame(1, $invitation->rsvps()->count());

        $this->postJson('/api/public/invitations/uji/rsvp', $this->answer(['guest_key' => str_repeat('c', 32), 'website' => 'spam']))->assertOk();
        $this->assertSame(1, $invitation->rsvps()->count());
    }

    public function test_answers_close_after_the_day_and_stay_shut_where_rsvp_is_not_offered(): void
    {
        $invitation = $this->order();
        // The day ends at midnight in Bali, whatever clock the server keeps.
        $this->travelTo($invitation->event_date->copy()->shiftTimezone('Asia/Makassar')->addDay()->setTime(0, 30));
        $this->postJson('/api/public/invitations/uji/rsvp', $this->answer())->assertUnprocessable();
        $this->get('/u/uji')->assertOk()->assertSee('Acara sudah berlangsung')->assertDontSee('data-rsvp-form', false);
        $this->travelTo($invitation->event_date->copy()->shiftTimezone('Asia/Makassar')->setTime(23, 30));
        $this->postJson('/api/public/invitations/uji/rsvp', $this->answer())->assertOk();

        $invitation->takeDown('Uji');
        $this->postJson('/api/public/invitations/uji/rsvp', $this->answer())->assertNotFound();
        $this->order(['slug' => 'tanpa', 'monitor_token' => null, 'rsvp_enabled' => false]);
        $this->postJson('/api/public/invitations/tanpa/rsvp', $this->answer())->assertNotFound();
        $this->getJson('/api/public/invitations/tanpa/rsvp')->assertNotFound();
    }

    public function test_the_customer_sees_totals_hides_deletes_and_downloads_with_the_private_link_only(): void
    {
        $invitation = $this->order();
        $make = fn (string $key, array $values) => $invitation->rsvps()->create(['guest_key' => str_repeat($key, 20)] + $values);
        $kind = $make('a', ['guest_name' => 'Gede Arya', 'attendance' => 'hadir', 'party_size' => 4, 'message' => 'Rahajeng.']);
        $make('b', ['guest_name' => '=HYPERLINK("x")', 'attendance' => 'hadir', 'party_size' => 2]);
        $rude = $make('c', ['guest_name' => 'Orang Iseng', 'attendance' => 'tidak', 'party_size' => 0, 'message' => 'Kata kasar.']);

        $this->get('/pantau/'.self::TOKEN)->assertOk()->assertSee('6 orang')->assertSee('dari 2 tamu')->assertSee('Orang Iseng')->assertDontSee('Transfer ke rekening Anda');

        $this->put('/pantau/'.self::TOKEN.'/tamu/'.$rude->id)->assertRedirect();
        $this->get('/u/uji')->assertSee('Rahajeng.')->assertDontSee('Kata kasar.');
        $this->get('/pantau/'.self::TOKEN)->assertSee('Kata kasar.')->assertSee('Tampilkan ucapan');
        // Writing again does not bring a hidden wish back.
        $this->postJson('/api/public/invitations/uji/rsvp', $this->answer(['guest_key' => str_repeat('c', 20), 'message' => 'Kasar lagi.']))->assertOk()->assertJsonPath('total', 1);

        $file = $this->get('/pantau/'.self::TOKEN.'/tamu/unduh')->assertOk()->streamedContent();
        $this->assertStringContainsString('"Gede Arya";Hadir;4;Rahajeng.', $file);
        $this->assertStringContainsString("'=HYPERLINK", $file);

        // Another order's link reaches neither these answers nor their file.
        $this->order(['slug' => 'lain', 'monitor_token' => str_repeat('z', 40)]);
        $this->delete('/pantau/'.str_repeat('z', 40).'/tamu/'.$kind->id)->assertNotFound();
        $this->get('/pantau/'.str_repeat('q', 40).'/tamu/unduh')->assertNotFound();
        $this->delete('/pantau/'.self::TOKEN.'/tamu/'.$kind->id)->assertRedirect();
        $this->assertNull(InvitationRsvp::find($kind->id));

        $invitation->deleteWithMedia();
        $this->assertSame(0, InvitationRsvp::count());
    }

    public function test_a_crowd_on_one_connection_can_answer_and_floods_are_stopped(): void
    {
        $this->order();
        foreach (range(1, 40) as $number) {
            $this->getJson('/api/public/invitations/uji/rsvp')->assertOk();
            $this->postJson('/api/public/invitations/uji/rsvp', $this->answer(['guest_key' => str_pad((string) $number, 20, 'x')]))->assertOk();
        }
        $this->postJson('/api/public/invitations/uji/rsvp', $this->answer())->assertTooManyRequests();
        // Reporting an invitation has a small limit of its own, which answers must not use up.
        $this->get('/u/uji/lapor')->assertOk();
        $this->post('/u/uji/lapor', ['reason' => 'fake', 'note' => 'Acara ini tidak pernah ada.'])->assertRedirect();
    }

    public function test_the_admin_turns_it_on_in_the_order_form(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin, 'web')->get('/admin/custom/create')->assertOk()->assertSee('Konfirmasi kehadiran (RSVP)');
        $order = [
            'intent' => 'publish', 'template_id' => InvitationTemplate::firstWhere('slug', 'sutra-senja')->id,
            'groom_full_name' => 'I Made Wira', 'groom_nickname' => 'Wira', 'bride_full_name' => 'Ni Putu Ayu', 'bride_nickname' => 'Ayu',
            'event_type' => 'Pawiwahan', 'event_date' => now()->addMonth()->toDateString(), 'start_time' => '10:00',
            'venue_name' => 'Bale Banjar', 'venue_address' => 'Ubud',
        ];
        $this->post('/admin/custom', $order + ['rsvp_enabled' => '1'])->assertRedirect()->assertSessionHasNoErrors();
        $invitation = Invitation::sole();
        $this->assertTrue($invitation->rsvp_enabled);
        $this->assertArrayNotHasKey('rsvp_enabled', $invitation->toArray());

        $this->put('/admin/custom/'.$invitation->id, $order + ['rsvp_enabled' => '0'])->assertRedirect();
        $this->assertFalse($invitation->fresh()->rsvp_enabled);
    }

    private function answer(array $change = []): array
    {
        return $change + ['guest_key' => str_repeat('a', 32), 'guest_name' => 'Gede Arya', 'attendance' => 'hadir', 'party_size' => 2, 'message' => null];
    }

    private function order(array $change = []): Invitation
    {
        $invitation = new Invitation;
        $invitation->forceFill($change + [
            'user_id' => User::factory()->create(['role' => 'admin'])->id,
            'template_id' => InvitationTemplate::firstWhere('slug', 'sutra-senja')->id,
            'invitation_type' => 'wedding', 'status' => 'published', 'published_at' => now(), 'slug' => 'uji',
            'monitor_token' => self::TOKEN, 'rsvp_enabled' => true, 'is_hidden_from_feed' => true,
            'groom_full_name' => 'I Made Wira', 'groom_nickname' => 'Wira', 'bride_full_name' => 'Ni Putu Ayu', 'bride_nickname' => 'Ayu',
            'event_type' => 'Pawiwahan', 'event_date' => now()->addMonth()->toDateString(), 'start_time' => '10:00',
            'venue_name' => 'Bale Banjar Ubud', 'venue_address' => 'Ubud, Gianyar',
        ])->save();

        return $invitation;
    }
}
