<?php

namespace App\Http\Controllers;

use App\Models\Invitation;
use App\Models\InvitationTemplate;
use App\Models\InvitationView;
use App\Models\WeddingGiftSetting;
use App\Services\GiftPayoutService;
use App\Support\GiftFee;
use App\Support\SamplePhotos;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class PublicInvitationController extends Controller
{
    private const PAYMENT_DEMO_SLUG = 'demo-wedding-gift-xendit';

    public function show(Request $request, string $slug): View|Response
    {
        $invitation = Invitation::with(['template', 'music', 'giftSetting'])
            ->where('slug', $slug)
            ->whereIn('status', ['published', 'archived'])
            ->firstOrFail();

        if ($invitation->isTakenDown()) {
            // A signed-in admin still sees the page, to review what was reported or decide on restoring it.
            if (! $request->user('web')?->isAdmin()) {
                return response()->view('invitations.unavailable', status: 410);
            }
        } elseif (! $request->user('web')?->isAdmin() && ! InvitationView::looksAutomated($request->userAgent())) {
            // Only guests count: an admin checking the page, link previews and crawlers are left out.
            $invitation->views()->create([
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'viewed_at' => now(),
            ]);
        }

        $view = $invitation->template->blade_view ?: 'invitations.templates.bali-classic';

        if ($invitation->media_deleted_at && ! $invitation->isRetentionExempt()) {
            $view = 'invitations.archived';
        }

        return view($view, ['invitation' => $invitation]);
    }

    /**
     * A page for whoever hosts the event to write guest names and send personal links, without the app:
     * invitations made to order are handed over as a link.
     */
    public function share(string $slug): View
    {
        $invitation = Invitation::where('slug', $slug)->where('status', 'published')->firstOrFail();
        abort_if($invitation->isTakenDown() || $invitation->isRetentionExempt(), 404);

        return view('invitations.share', ['invitation' => $invitation]);
    }

    /**
     * Where the customer of a made-to-order invitation watches the guests' answers and the gifts coming in. They have
     * no account, so the page is reached by a private link that only the admin hands over.
     */
    public function giftMonitor(string $token): View
    {
        $invitation = Invitation::where('monitor_token', $token)->firstOrFail();
        $gifts = $invitation->weddingGifts()->where('transaction_status', 'paid')->latest('paid_at')->get();

        return view('gifts.monitor', [
            'invitation' => $invitation,
            'answers' => $invitation->rsvps()->latest()->latest('id')->get(),
            'showsGifts' => $gifts->isNotEmpty() || (bool) $invitation->giftSetting?->is_active,
            'gifts' => $gifts,
            'total' => (int) $gifts->sum('gift_amount'),
            'summary' => app(GiftPayoutService::class)->summary($invitation),
            'transfers' => $invitation->payoutRequests()->where('status', 'paid')->latest('paid_at')->get(),
        ]);
    }

    public function gift(string $slug): View
    {
        $invitation = Invitation::with('giftSetting')
            ->where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();

        abort_unless($invitation->giftSetting?->is_active && $invitation->canReceiveGiftPayments(), 404);

        return view('gifts.public', ['invitation' => $invitation]);
    }

    public function preview(InvitationTemplate $template): View
    {
        abort_unless($template->is_active, 404);

        $invitation = new Invitation([
            'groom_full_name' => 'I Made Wira Adnyana',
            'groom_nickname' => 'Wira',
            'groom_father_name' => 'I Ketut Darma',
            'groom_mother_name' => 'Ni Luh Sari',
            'bride_full_name' => 'Ni Putu Ayu Lestari',
            'bride_nickname' => 'Ayu',
            'bride_father_name' => 'I Wayan Sudarta',
            'bride_mother_name' => 'Ni Made Rini',
            'opening_quote' => 'Dalam restu keluarga dan kehangatan Bali, kami mengikat janji untuk berjalan bersama.',
            'event_type' => 'Pawiwahan',
            'event_date' => now()->addMonths(2)->startOfDay(),
            'start_time' => '10:00',
            'end_time' => '13:00',
            'venue_name' => 'Bale Banjar Ubud',
            'venue_address' => 'Jalan Raya Ubud, Gianyar, Bali',
            'google_maps_url' => 'https://maps.google.com/?q=-8.5069,115.2625',
            'music_type' => 'none',
            'slug' => 'preview-'.$template->slug,
        ]);
        if ($template->invitation_type === 'birthday') {
            $invitation->fill([
                'invitation_type' => 'birthday',
                'celebrant_full_name' => 'Ni Putu Kirana',
                'celebrant_nickname' => 'Kirana',
                'celebrant_age' => 1,
                'host_name' => 'Papa & Mama',
                'event_title' => 'Hari Bahagia Kirana',
                'dress_code' => 'Warna pastel',
                'opening_quote' => 'Dengan penuh sukacita, kami mengundang Anda untuk merayakan hari ulang tahun Kirana. Kehadiran dan doa baik Anda akan membuat momen ini semakin berarti.',
                'event_type' => 'Ulang Tahun',
                'event_date' => now()->addMonth()->startOfDay(),
            ]);
        }
        if ($template->invitation_type === 'megedong') {
            $invitation->fill([
                'invitation_type' => 'megedong',
                'pregnancy_age' => '7 bulan',
                'child_order' => 'Anak pertama',
                'opening_quote' => 'Atas asung kertha wara nugraha Ida Sang Hyang Widhi Wasa, kami bermaksud melaksanakan upacara Megedong-gedongan. Merupakan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir memberikan doa restu.',
                'event_type' => 'Megedong-gedongan',
                'event_date' => now()->addMonth()->startOfDay(),
                'venue_name' => 'Kediaman Keluarga I Made Wira',
                'venue_address' => 'Banjar Tegal, Ubud, Gianyar, Bali',
            ]);
        }
        if (isset(Invitation::CHILD_CEREMONIES[$template->invitation_type])) {
            $ceremony = Invitation::CHILD_CEREMONIES[$template->invitation_type];
            $invitation->fill([
                'invitation_type' => $template->invitation_type,
                'child_full_name' => 'Ni Putu Kirana Dewi',
                'child_nickname' => 'Kirana',
                'child_gender' => 'putri',
                'child_order' => 'Anak pertama',
                // The sample ceremony is 12 days away, on the day the child reaches the ceremony's age.
                'child_birth_date' => now()->addDays(12 - $ceremony['age_days'])->startOfDay(),
                'ceremony_number' => $ceremony['numbered'] ? 1 : null,
                'opening_quote' => 'Atas asung kertha wara nugraha Ida Sang Hyang Widhi Wasa, kami bermaksud melaksanakan upacara '.$ceremony['title'].($ceremony['note'] ? ' ('.mb_strtolower($ceremony['note']).')' : '').' bagi buah hati kami. Merupakan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir memberikan doa restu.',
                'event_type' => Invitation::EVENT_TYPES[$template->invitation_type][0],
                'event_date' => now()->addDays(12)->startOfDay(),
                'venue_name' => 'Kediaman Keluarga I Made Wira',
                'venue_address' => 'Banjar Tegal, Ubud, Gianyar, Bali',
            ]);
        }
        if ($template->invitation_type === 'mepandes') {
            $invitation->fill([
                'invitation_type' => 'mepandes',
                'family_mode' => 'single',
                'participants' => [
                    ['full_name' => 'Ni Luh Kirana Dewi', 'nickname' => 'Kirana', 'gender' => 'putri', 'age' => 19],
                    ['full_name' => 'Ni Komang Dewi Lestari', 'nickname' => 'Dewi', 'gender' => 'putri', 'age' => 17],
                ],
                'opening_quote' => 'Atas asung kertha wara nugraha Ida Sang Hyang Widhi Wasa, kami bermaksud melaksanakan upacara Mepandes (potong gigi) kedua putri kami. Merupakan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir memberikan doa restu.',
                'event_type' => 'Mepandes',
                'event_date' => now()->addMonth()->startOfDay(),
                'venue_name' => 'Kediaman Keluarga I Made Wira',
                'venue_address' => 'Banjar Tegal, Ubud, Gianyar, Bali',
            ]);
        }
        SamplePhotos::addTo($invitation, $template->slug, $template->invitation_type);
        $invitation->setRelation('template', $template);
        $invitation->setRelation('giftSetting', new WeddingGiftSetting([
            'is_active' => true,
            'receiver_name' => $invitation->display_name,
            'receiver_note' => $invitation->gift_label.' bersifat opsional. Tanda kasih diproses melalui QRIS.',
            'fee_type' => 'percent',
            'fee_value' => GiftFee::currentPercent(),
            'minimum_amount' => config('wedding_gift.minimum_amount'),
            'show_amount_public' => false,
            'allow_message' => true,
        ]));

        return view($template->blade_view ?: 'invitations.templates.bali-experience', [
            'invitation' => $invitation,
            'isPreview' => true,
        ]);
    }

    public function paymentDemo(): View
    {
        $isLiveEnvironment = app()->environment('production');
        $template = InvitationTemplate::where('slug', 'bali-classic')->first()
            ?: InvitationTemplate::where('is_active', true)->orderBy('id')->firstOrFail();

        $invitation = Invitation::updateOrCreate(
            ['slug' => self::PAYMENT_DEMO_SLUG],
            [
                'template_id' => $template->id,
                'status' => 'published',
                'groom_full_name' => 'I Made Wira Adnyana',
                'groom_nickname' => 'Wira',
                'groom_father_name' => 'I Ketut Darma',
                'groom_mother_name' => 'Ni Luh Sari',
                'bride_full_name' => 'Ni Putu Ayu Lestari',
                'bride_nickname' => 'Ayu',
                'bride_father_name' => 'I Wayan Sudarta',
                'bride_mother_name' => 'Ni Made Rini',
                'opening_quote' => $isLiveEnvironment
                    ? 'Demo undangan Bali untuk melihat tampilan Wedding Gift.'
                    : 'Demo undangan Bali untuk mencoba alur Wedding Gift Xendit mode tes.',
                'event_type' => 'Pawiwahan',
                'event_date' => Carbon::parse('2026-08-18'),
                'start_time' => '10:00',
                'end_time' => '13:00',
                'venue_name' => 'Bale Banjar Ubud',
                'venue_address' => 'Jalan Raya Ubud, Gianyar, Bali',
                'google_maps_url' => 'https://maps.google.com/?q=-8.5069,115.2625',
                'music_type' => 'none',
                'published_at' => now(),
            ]
        );

        $invitation->giftSetting()->updateOrCreate([], [
            'is_active' => true,
            'receiver_name' => 'Wira & Ayu',
            'receiver_note' => $isLiveEnvironment
                ? 'Demo tampilan Wedding Gift. Pembayaran asli hanya tersedia pada undangan pelanggan.'
                : 'Demo pembayaran mode tes. Tidak ada uang asli yang masuk.',
            'fee_type' => 'percent',
            'fee_value' => GiftFee::currentPercent(),
            'minimum_amount' => config('wedding_gift.minimum_amount'),
            'show_amount_public' => false,
            'allow_message' => true,
        ]);

        $invitation->load(['template', 'music', 'giftSetting']);
        // For this page only, never saved.
        SamplePhotos::addTo($invitation, $template->slug, 'wedding');

        return view($template->blade_view ?: 'invitations.templates.bali-experience', [
            'invitation' => $invitation,
            'isPaymentDemo' => ! $isLiveEnvironment,
            'isPreview' => $isLiveEnvironment,
        ]);
    }
}
