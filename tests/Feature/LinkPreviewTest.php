<?php

namespace Tests\Feature;

use App\Models\Invitation;
use App\Models\InvitationTemplate;
use App\Models\User;
use Database\Seeders\InvitationTemplateSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LinkPreviewTest extends TestCase
{
    use RefreshDatabase;

    private const WHATSAPP = 'WhatsApp/2.24.20.89 A';

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(InvitationTemplateSeeder::class);
        config()->set('app.url', 'https://undangan.test');
        app()->setLocale('id');
    }

    public function test_every_design_shows_a_title_and_its_own_picture_when_shared(): void
    {
        foreach (InvitationTemplate::where('is_active', true)->get() as $template) {
            // A design's sample has a picture of its own, with the sample family on it; birthdays have none yet.
            $sample = ($template->invitation_type !== 'birthday' ? 'contoh/' : '').$template->slug.'.jpg';
            foreach ([$template->slug.'.jpg', $sample] as $file) {
                $picture = public_path('images/pratinjau/'.$file);
                $this->assertFileExists($picture);
                $this->assertSame([1200, 630], array_slice(getimagesize($picture), 0, 2), $file);
                // WhatsApp leaves out pictures that are too heavy.
                $this->assertLessThan(300 * 1024, filesize($picture), $file);
            }

            $invitation = $this->publish($template);
            $page = $this->withHeader('User-Agent', self::WHATSAPP)->get('/u/'.$invitation->slug.'?to=Bapak%20Sudarta')->assertOk();
            $image = '<meta property="og:image" content="https://undangan.test/images/pratinjau/'.$template->slug.'.jpg">';
            $page->assertSee($image, false)
                ->assertSee('<meta property="og:title" content="'.e($invitation->share_title).'">', false)
                ->assertSee('<meta property="og:description" content="Sabtu, 27 Februari 2027 di Bale Banjar Ubud. Kami', false)
                ->assertDontSee('og:url', false);
            $this->assertSame(1, substr_count($page->getContent(), 'property="og:title"'), $template->slug);
            $this->assertSame(0, $invitation->views()->count());

            $this->get('/preview/templates/'.$template->slug)->assertOk()
                ->assertSee('<meta property="og:image" content="https://undangan.test/images/pratinjau/'.$sample.'">', false)
                ->assertSee('content="Contoh Undangan ', false);
        }
    }

    public function test_search_engines_are_asked_to_leave_every_invitation_out(): void
    {
        $robots = '<meta name="robots" content="noindex, nofollow">';
        foreach (InvitationTemplate::where('is_active', true)->get() as $template) {
            $invitation = $this->publish($template);
            foreach (['/u/'.$invitation->slug, '/preview/templates/'.$template->slug] as $address) {
                $this->assertSame(1, substr_count($this->get($address)->assertOk()->getContent(), $robots), $address);
            }
        }

        // Once its photos are cleaned up, a finished invitation shows a short page that still names the family.
        $invitation->update(['status' => 'archived']);
        $invitation->forceFill(['media_deleted_at' => now()])->save();
        $this->get('/u/'.$invitation->slug)->assertOk()->assertSee('Undangan Diarsipkan')->assertSee($robots, false);
    }

    public function test_the_title_names_the_occasion_and_the_people(): void
    {
        $titles = [
            'jepun-kirana' => 'Undangan Pernikahan Wira & Ayu',
            'ceria-confetti' => 'Undangan Ulang Tahun Kirana',
            'garbha-kencana' => 'Undangan Megedong-gedongan Ayu & Wira',
            'oton-kencana' => 'Undangan Otonan Bagus',
            'nyambutin-kencana' => 'Undangan Tigang Sasih Bagus',
            'rare-kencana' => 'Undangan Abulan Pitung Dina Putra Wira & Ayu',
        ];

        foreach ($titles as $slug => $title) {
            $this->assertSame($title, $this->publish(InvitationTemplate::firstWhere('slug', $slug))->share_title);
        }
    }

    public function test_names_cannot_break_out_of_the_tags(): void
    {
        $invitation = $this->publish(InvitationTemplate::firstWhere('slug', 'jepun-kirana'));
        $invitation->update(['groom_nickname' => '"><script>alert(1)</script>']);

        $this->get('/u/'.$invitation->slug)->assertOk()->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_an_invitation_taken_down_shows_nothing_of_itself(): void
    {
        $invitation = $this->publish(InvitationTemplate::firstWhere('slug', 'jepun-kirana'));
        $invitation->takeDown('Undangan palsu');

        $this->get('/u/'.$invitation->slug)->assertStatus(410)->assertDontSee('og:title', false)->assertDontSee('Wira');
    }

    private function publish(InvitationTemplate $template): Invitation
    {
        return Invitation::create([
            'user_id' => User::factory()->create()->id,
            'template_id' => $template->id,
            'invitation_type' => $template->invitation_type,
            'status' => 'published',
            'published_at' => now(),
            'slug' => 'uji-'.$template->slug,
            'groom_full_name' => 'I Made Wira', 'groom_nickname' => 'Wira',
            'bride_full_name' => 'Ni Putu Ayu', 'bride_nickname' => 'Ayu',
            'child_full_name' => 'I Putu Bagus', 'child_nickname' => 'Bagus', 'child_gender' => 'putra',
            'celebrant_full_name' => 'Ni Putu Kirana', 'celebrant_nickname' => 'Kirana',
            'event_type' => 'Acara', 'event_date' => '2027-02-27', 'start_time' => '10:00',
            'venue_name' => 'Bale Banjar Ubud', 'venue_address' => 'Ubud, Gianyar',
        ]);
    }
}
