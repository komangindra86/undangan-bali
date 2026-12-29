<?php

namespace Tests\Feature;

use App\Models\Invitation;
use App\Models\InvitationTemplate;
use App\Models\User;
use App\Support\SamplePhotos;
use Database\Seeders\InvitationTemplateSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SamplePhotosTest extends TestCase
{
    use RefreshDatabase;

    /** The photos each sample shows: the whole ones of its gallery plus the close-ups. */
    private const PHOTOS = [
        'wedding' => [SamplePhotos::WEDDING, 7],
        'megedong' => [SamplePhotos::CEREMONIES.'megedong/', 7],
        'pitung_dina' => [SamplePhotos::CEREMONIES.'tigang-sasih/', 5],
        'tigang_sasih' => [SamplePhotos::CEREMONIES.'tigang-sasih/', 5],
        'otonan' => [SamplePhotos::CEREMONIES.'otonan/', 6],
        'birthday' => [SamplePhotos::CEREMONIES.'ulang-tahun/', 5],
        'mepandes' => [SamplePhotos::CEREMONIES.'mepandes/', 7],
    ];

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(InvitationTemplateSeeder::class);
    }

    public function test_every_sample_shows_its_people_and_the_photos_are_light(): void
    {
        foreach (InvitationTemplate::all() as $template) {
            [$folder, $count] = self::PHOTOS[$template->invitation_type];
            $html = $this->get('/preview/templates/'.$template->slug)->assertOk()->getContent();
            preg_match_all('#/storage/(templates/(?:pasangan-bali|contoh)/[\w/-]+\.webp)#', $html, $found);
            $photos = array_unique($found[1]);

            $this->assertCount($count, $photos, $template->slug);
            foreach ($photos as $photo) {
                $this->assertStringStartsWith($folder, $photo, $template->slug);
                $this->assertFileExists(storage_path('app/public/'.$photo));
                $this->assertLessThan(300 * 1024, filesize(storage_path('app/public/'.$photo)), $photo);
            }
        }
    }

    public function test_a_real_invitation_without_photos_never_shows_the_sample_people(): void
    {
        foreach (InvitationTemplate::all() as $template) {
            $invitation = Invitation::create([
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
                'participants' => [['full_name' => 'Ni Luh Sari', 'nickname' => 'Sari', 'gender' => 'putri', 'age' => 17]],
                'event_type' => 'Acara', 'event_date' => '2027-02-27', 'start_time' => '10:00',
                'venue_name' => 'Bale Banjar Ubud', 'venue_address' => 'Ubud, Gianyar',
            ]);

            $page = $this->get('/u/'.$invitation->slug)->assertOk()
                ->assertDontSee(SamplePhotos::WEDDING, false)
                ->assertDontSee(SamplePhotos::CEREMONIES, false)
                ->assertDontSee('pratinjau/contoh/', false);

            if ($invitation->isBirthday()) {
                $page->assertSee('birthday-celebration.svg');
            }
            if ($invitation->isChildCeremony() || $invitation->isMepandes()) {
                // Without a photo the opening cover is the design's own illustration, embedded in the page.
                $page->assertSee('ub-cover-art')->assertSee('data:image/svg+xml;base64,', false);
            }
        }
    }

    public function test_the_gift_demo_shows_the_couple_without_saving_their_photos(): void
    {
        $path = route('demo.wedding-gift-xendit', absolute: false);
        $this->get($path)->assertOk()->assertSee(SamplePhotos::WEDDING, false);

        $demo = Invitation::sole();
        $this->assertNull($demo->groom_photo);
        $this->assertNull($demo->gallery_photos);
    }
}
