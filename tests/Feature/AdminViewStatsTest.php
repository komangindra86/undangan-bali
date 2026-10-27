<?php

namespace Tests\Feature;

use App\Models\Invitation;
use App\Models\InvitationTemplate;
use App\Models\InvitationView;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminViewStatsTest extends TestCase
{
    use RefreshDatabase;

    private const PHONE = 'Mozilla/5.0 (Linux; Android 14) AppleWebKit/537.36 Chrome/129.0 Mobile Safari/537.36';

    public function test_only_guests_are_recorded(): void
    {
        $invitation = $this->invitation('wira-ayu');
        $admin = User::factory()->create(['role' => 'admin']);

        $this->withHeader('User-Agent', self::PHONE)->get('/u/wira-ayu')->assertOk();
        foreach (['WhatsApp/2.24.1 A', 'facebookexternalhit/1.1', 'TelegramBot (like TwitterBot)', 'curl/8.4.0', ''] as $agent) {
            $this->withHeader('User-Agent', $agent)->get('/u/wira-ayu')->assertOk();
        }
        $this->actingAs($admin, 'web')->withHeader('User-Agent', self::PHONE)->get('/u/wira-ayu')->assertOk();

        $this->assertSame(1, $invitation->views()->count());
    }

    public function test_admin_sees_visitors_and_sorts_by_them(): void
    {
        $quiet = $this->invitation('sepi', now()->subDays(20));
        $busy = $this->invitation('ramai', now()->subDays(10));
        $fresh = $this->invitation('baru', now());
        // Five loads from one guest on one day: one visitor, one visit.
        $this->views($quiet, array_fill(0, 5, ['10.0.0.1', now()->subDays(3)]));
        $this->views($busy, [['10.0.0.1', now()->subDays(2)], ['10.0.0.2', now()->subDays(2)], ['10.0.0.3', now()->subDay()], ['10.0.0.3', now()]]);
        $this->views($fresh, [['10.0.0.4', now()], ['10.0.0.5', now()]]);
        // Link previews recorded before they were skipped do not count either.
        InvitationView::create(['invitation_id' => $quiet->id, 'ip_address' => '10.9.9.9', 'user_agent' => 'WhatsApp/2.23', 'viewed_at' => now()]);
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin, 'web')->get('/admin/invitations?urut=pengunjung')
            ->assertOk()
            ->assertSeeInOrder(['ramai', 'baru', 'sepi'])
            ->assertSee('Pengunjung terbanyak');
        $this->actingAs($admin, 'web')->get('/admin/invitations?urut=kunjungan')->assertSeeInOrder(['ramai', 'baru', 'sepi']);
        // Two visitors on its first day beat three spread over ten days.
        $this->actingAs($admin, 'web')->get('/admin/invitations?urut=tercepat')->assertSeeInOrder(['baru', 'ramai', 'sepi']);
        $this->actingAs($admin, 'web')->get('/admin/invitations?urut=pengunjung&q=sepi')
            ->assertSee('<span class="text-amber-200 font-semibold">1</span> pengunjung', false)
            ->assertSee('1 kunjungan');
        $this->actingAs($admin, 'web')->get('/admin/invitations?urut=apa-saja')->assertOk()->assertSeeInOrder(['baru', 'ramai', 'sepi']);

        $this->actingAs($admin, 'web')->get('/admin')
            ->assertOk()
            ->assertSee('Kunjungan per template')
            ->assertSee('pengunjung dari 3 undangan');
    }

    private function invitation(string $slug, $publishedAt = null): Invitation
    {
        $owner = User::factory()->create(['role' => 'user']);
        $template = InvitationTemplate::firstOrCreate(['slug' => 'bali-classic'], [
            'name' => 'Bali Classic',
            'blade_view' => 'invitations.templates.bali-classic',
        ]);
        $invitation = Invitation::create([
            'user_id' => $owner->id,
            'template_id' => $template->id,
            'slug' => $slug,
            'status' => 'published',
            'groom_full_name' => 'I Made Wira Adnyana',
            'groom_nickname' => 'Wira',
            'bride_full_name' => 'Ni Putu Ayu Lestari',
            'bride_nickname' => 'Ayu',
            'event_type' => 'Pawiwahan',
            'event_date' => now()->addMonth()->toDateString(),
            'start_time' => '10:00',
            'venue_name' => 'Bale Banjar Ubud',
            'venue_address' => 'Ubud, Bali',
            'published_at' => $publishedAt ?? now(),
        ]);
        $invitation->forceFill(['created_at' => $publishedAt ?? now()])->save();

        return $invitation;
    }

    private function views(Invitation $invitation, array $rows): void
    {
        foreach ($rows as [$ip, $at]) {
            InvitationView::create(['invitation_id' => $invitation->id, 'ip_address' => $ip, 'user_agent' => self::PHONE, 'viewed_at' => $at]);
        }
    }
}
