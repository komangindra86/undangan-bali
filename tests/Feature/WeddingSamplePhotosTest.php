<?php

namespace Tests\Feature;

use App\Models\Invitation;
use App\Models\InvitationTemplate;
use App\Models\User;
use App\Support\WeddingSamplePhotos;
use Database\Seeders\InvitationTemplateSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WeddingSamplePhotosTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(InvitationTemplateSeeder::class);
    }

    public function test_every_wedding_sample_shows_the_couple_and_the_photos_are_light(): void
    {
        foreach (InvitationTemplate::where('invitation_type', 'wedding')->get() as $template) {
            $html = $this->get('/preview/templates/'.$template->slug)->assertOk()->getContent();
            preg_match_all('#/storage/('.WeddingSamplePhotos::FOLDER.'[\w-]+\.webp)#', $html, $found);
            $photos = array_unique($found[1]);

            $this->assertCount(7, $photos, $template->slug);
            foreach ($photos as $photo) {
                $this->assertFileExists(storage_path('app/public/'.$photo));
                $this->assertLessThan(300 * 1024, filesize(storage_path('app/public/'.$photo)), $photo);
            }
        }
    }

    public function test_a_real_invitation_without_photos_never_shows_the_sample_couple(): void
    {
        foreach (InvitationTemplate::where('invitation_type', 'wedding')->get() as $template) {
            $invitation = Invitation::create([
                'user_id' => User::factory()->create()->id,
                'template_id' => $template->id,
                'invitation_type' => 'wedding',
                'status' => 'published',
                'published_at' => now(),
                'slug' => 'uji-'.$template->slug,
                'groom_full_name' => 'I Made Wira', 'groom_nickname' => 'Wira',
                'bride_full_name' => 'Ni Putu Ayu', 'bride_nickname' => 'Ayu',
                'event_type' => 'Pawiwahan', 'event_date' => '2027-02-27', 'start_time' => '10:00',
                'venue_name' => 'Bale Banjar Ubud', 'venue_address' => 'Ubud, Gianyar',
            ]);

            $this->get('/u/'.$invitation->slug)->assertOk()
                ->assertDontSee(WeddingSamplePhotos::FOLDER, false)
                ->assertDontSee('pratinjau/contoh/', false);
        }
    }

    public function test_the_gift_demo_shows_the_couple_without_saving_their_photos(): void
    {
        $path = route('demo.wedding-gift-xendit', absolute: false);
        $this->get($path)->assertOk()->assertSee(WeddingSamplePhotos::FOLDER, false);

        $demo = Invitation::sole();
        $this->assertNull($demo->groom_photo);
        $this->assertNull($demo->gallery_photos);
    }
}
