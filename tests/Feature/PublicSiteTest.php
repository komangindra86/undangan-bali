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

    public function test_sutra_senja_has_its_own_price(): void
    {
        foreach (['/template', '/undangan/pernikahan'] as $path) {
            $html = $this->get($path)->assertOk()->getContent();

            $this->assertSame(1, substr_count($html, 'Mulai Rp200.000, kami yang mengerjakan'));
            $this->assertMatchesRegularExpression('#<h3>Sutra Senja</h3>\s*<p>Mulai Rp200\.000#', $html);
            $this->assertMatchesRegularExpression('#<h3>Wiwaha Agung</h3>\s*<p>Mulai Rp150\.000#', $html);
        }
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

        $this->assertCount(2 + count(config('upacara')) + count(config('kata_undangan')), simplexml_load_string($response->getContent())->url);
        $this->assertSame(InvitationTemplate::where('is_active', true)->count(), substr_count($response->getContent(), '<image:loc>https://undangan.test/images/katalog/'));
        $this->assertStringContainsString('Sitemap: ', file_get_contents(public_path('robots.txt')));
    }

    public function test_links_and_pictures_use_the_words_people_search_for(): void
    {
        foreach (['/', '/template', '/undangan/otonan'] as $path) {
            $this->get($path)->assertSee('Undangan Metatah</', false)->assertSee('Undangan 3 Bulanan</', false);
        }

        $this->get('/undangan/mepandes')->assertSee('alt="Contoh undangan metatah digital desain Bale Gading"', false);
        $this->get('/')->assertSee('"@type":"WebSite"', false);
    }

    public function test_example_wording_has_a_page_per_ceremony_linked_from_the_ceremony(): void
    {
        foreach (config('kata_undangan') as $page => $wording) {
            $ceremony = config('upacara')[$wording['ceremony']];
            $response = $this->get('/contoh-undangan/'.$page)->assertOk()
                ->assertSee($wording['heading'])
                ->assertSee('<link rel="canonical" href="https://undangan.test/contoh-undangan/'.$page.'">', false)
                ->assertSee($ceremony['sample'])
                ->assertSee('utm_campaign%3Dkata-'.$page, false)
                ->assertDontSee('noindex', false);
            foreach ($wording['texts'] as $item) {
                $response->assertSee($item['title'])->assertSee($item['text']);
            }
            $this->assertSame(count($wording['texts']) + 1, substr_count($response->getContent(), ' data-salin>'));
            $this->assertLessThanOrEqual(65, mb_strlen($wording['title']));
            $this->assertLessThanOrEqual(160, mb_strlen($wording['description']));

            $this->get('/undangan/'.$wording['ceremony'])->assertSee('Lihat versi WhatsApp')->assertSee('/contoh-undangan/'.$page.'"', false);
            $this->withHeader('User-Agent', self::PHONE)->post('/kunjungan', ['action' => 'lihat', 'page' => 'kata-'.$page])->assertNoContent();
        }

        $this->get('/undangan/ulang-tahun')->assertDontSee('Lihat versi WhatsApp');
        $this->get('/contoh-undangan/tidak-ada')->assertNotFound();
    }

    public function test_the_line_under_an_invitation_leads_guests_to_the_same_ceremony(): void
    {
        foreach (InvitationTemplate::where('is_active', true)->get() as $template) {
            $page = collect(config('upacara'))->search(fn (array $ceremony) => $ceremony['type'] === $template->invitation_type);
            $this->get('/preview/templates/'.$template->slug)->assertOk()
                ->assertSee('/undangan/'.$page.'" target="_blank" rel="noopener"', false)
                ->assertDontSee('dari=undangan', false);
        }

        $invitation = Invitation::create([
            'user_id' => User::factory()->create()->id,
            'template_id' => InvitationTemplate::where('slug', 'jepun-kirana')->value('id'),
            'invitation_type' => 'wedding', 'status' => 'published', 'published_at' => now(), 'slug' => 'uji-kredit',
            'groom_full_name' => 'I Made Wira', 'groom_nickname' => 'Wira',
            'bride_full_name' => 'Ni Putu Ayu', 'bride_nickname' => 'Ayu',
            'event_type' => 'Pawiwahan', 'event_date' => now()->addMonth()->toDateString(), 'start_time' => '10:00',
            'venue_name' => 'Bale Banjar Ubud', 'venue_address' => 'Ubud, Gianyar',
        ]);
        $this->get('/u/'.$invitation->slug)->assertOk()->assertSee('/undangan/pernikahan?dari=undangan"', false);

        $this->withHeader('User-Agent', self::PHONE)->post('/kunjungan', ['action' => 'tamu', 'page' => 'pernikahan'])->assertNoContent();
        $this->assertDatabaseHas('site_events', ['action' => 'tamu', 'page' => 'pernikahan', 'total' => 1]);
    }

    public function test_visits_from_the_wariga_app_are_counted_apart(): void
    {
        foreach (['/template' => 'template', '/undangan/pernikahan' => 'pernikahan', '/undangan/mepandes' => 'mepandes'] as $path => $page) {
            $this->get($path.'?dari=wariga')->assertOk()->assertSee("wariga: 'wariga'", false);
            $this->withHeader('User-Agent', self::PHONE)->post('/kunjungan', ['action' => 'wariga', 'page' => $page])->assertNoContent();
            $this->assertDatabaseHas('site_events', ['action' => 'wariga', 'page' => $page, 'total' => 1]);
        }

        $this->actingAs(User::factory()->create(['role' => 'admin']), 'web')->get('/admin')->assertOk()->assertSee('Dari Wariga');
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
