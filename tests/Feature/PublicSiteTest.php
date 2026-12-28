<?php

namespace Tests\Feature;

use App\Models\Invitation;
use App\Models\InvitationTemplate;
use App\Models\SiteEvent;
use App\Models\User;
use Database\Seeders\InvitationTemplateSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicSiteTest extends TestCase
{
    use RefreshDatabase;

    private const PHONE = 'Mozilla/5.0 (Linux; Android 14) AppleWebKit/537.36 Chrome/129.0 Mobile Safari/537.36';

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(InvitationTemplateSeeder::class);
        config()->set('services.custom_invitation.whatsapp_number', '6281234567890');
        config()->set('app.url', 'https://undangan.test');
    }

    public function test_every_invitation_type_has_a_page_with_only_its_own_designs(): void
    {
        $this->assertEqualsCanonicalizing(Invitation::TYPES, array_column(config('upacara'), 'type'));

        foreach (config('upacara') as $page => $ceremony) {
            $response = $this->get('/undangan/'.$page)->assertOk()
                ->assertSee($ceremony['heading'])
                ->assertSee('<link rel="canonical" href="https://undangan.test/undangan/'.$page.'">', false)
                ->assertSee('<meta property="og:image" content="https://undangan.test/images/og/'.$page.'.jpg">', false);
            $this->assertFileExists(public_path('images/og/'.$page.'.jpg'));

            foreach (InvitationTemplate::all() as $template) {
                $link = 'preview/templates/'.$template->slug.'"';
                $template->invitation_type === $ceremony['type'] ? $response->assertSee($link, false) : $response->assertDontSee($link, false);
            }
        }

        $this->get('/undangan/tidak-ada')->assertNotFound();
    }

    public function test_every_catalogue_design_has_its_own_picture(): void
    {
        foreach (InvitationTemplate::where('is_active', true)->pluck('slug') as $slug) {
            $this->assertFileExists(public_path('images/katalog/'.$slug.'.webp'));
        }
    }

    public function test_free_designs_lead_to_the_app_and_paid_ones_to_whatsapp(): void
    {
        InvitationTemplate::where('slug', '!=', 'jepun-kirana')->where('slug', '!=', 'wiwaha-agung')->update(['is_active' => false]);

        $this->get('/template')->assertOk()
            ->assertSee('Gratis di Android')
            ->assertSee('Mulai Rp150.000')
            ->assertSee('referrer=utm_source%3Dwebsite%26utm_medium%3Dweb%26utm_campaign%3Dtemplate" data-klik="aplikasi" data-template="jepun-kirana"', false)
            ->assertDontSee('data-klik="aplikasi" data-template="wiwaha-agung"', false)
            ->assertSee(rawurlencode('Pernikahan dengan desain Wiwaha Agung'), false)
            ->assertSee('data-klik="whatsapp" data-template="wiwaha-agung"', false);
    }

    public function test_paid_buttons_disappear_without_a_whatsapp_number(): void
    {
        config()->set('services.custom_invitation.whatsapp_number', null);

        foreach (['/', '/template', '/undangan/otonan'] as $path) {
            $this->get($path)->assertOk()->assertDontSee('wa.me', false)->assertDontSee('data-klik="whatsapp"', false);
        }
    }

    public function test_sitemap_lists_the_public_pages(): void
    {
        $response = $this->get('/sitemap.xml')->assertOk()->assertHeader('Content-Type', 'application/xml')
            ->assertSee('<loc>https://undangan.test/</loc>', false)
            ->assertSee('<loc>https://undangan.test/template</loc>', false)
            ->assertSee('<loc>https://undangan.test/undangan/otonan</loc>', false);

        $this->assertCount(2 + count(config('upacara')), simplexml_load_string($response->getContent())->url);
        $this->assertStringContainsString('Sitemap: ', file_get_contents(public_path('robots.txt')));
    }

    public function test_visits_and_clicks_are_counted_per_day_and_shown_to_the_admin(): void
    {
        $send = fn (array $data, string $agent = self::PHONE) => $this->withHeader('User-Agent', $agent)->post('/kunjungan', $data);

        $send(['action' => 'lihat', 'page' => 'otonan'])->assertNoContent();
        $send(['action' => 'lihat', 'page' => 'otonan'])->assertNoContent();
        $send(['action' => 'aplikasi', 'page' => 'otonan', 'template' => 'oton-kencana'])->assertNoContent();
        $send(['action' => 'lihat', 'page' => 'otonan'], 'Googlebot/2.1')->assertNoContent();
        $send(['action' => 'hapus', 'page' => 'otonan'])->assertSessionHasErrors('action');
        $send(['action' => 'lihat', 'page' => 'entah'])->assertSessionHasErrors('page');

        $this->assertDatabaseCount('site_events', 2);
        $this->assertDatabaseHas('site_events', ['action' => 'lihat', 'page' => 'otonan', 'template' => '', 'total' => 2]);
        SiteEvent::query()->create(['date' => today()->subDays(40), 'action' => 'lihat', 'page' => 'mepandes', 'template' => '', 'total' => 9]);

        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin, 'web')->withHeader('User-Agent', self::PHONE)->post('/kunjungan', ['action' => 'lihat', 'page' => 'otonan'])->assertNoContent();
        $this->assertSame(['lihat' => 2, 'aplikasi' => 1], SiteEvent::perPage(today()->subDays(29))->get('otonan')->sortDesc()->all());
        $this->get('/admin')->assertOk()->assertSee('Website 30 hari terakhir')->assertSeeInOrder(['Halaman', 'Otonan', '2', '1']);
        $this->assertFalse(SiteEvent::perPage(today()->subDays(29))->has('mepandes'));
    }
}
