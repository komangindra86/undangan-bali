<?php

namespace App\Support;

use App\Models\Invitation;

/**
 * The couple shown in a wedding design's sample invitation. The photos are put on the sample itself, so every design
 * shows them the way it would show a real couple's. Never save them on an invitation: archived invitations have their
 * photo files deleted, and a real invitation must never show the sample couple.
 */
class WeddingSamplePhotos
{
    public const FOLDER = 'templates/pasangan-bali/';

    /** The rest of the gallery, in this order, after the design's own first photo. */
    private const GALLERY = ['terasering', 'taman-teratai', 'penjor', 'adat-sederhana', 'payas-agung'];

    /** The photo that suits each design; it opens the invitation and leads the gallery. */
    private const LEAD = [
        'taman-tirta' => 'taman-teratai',
        'pura-sunset' => 'taman-teratai',
        'jepun-kirana' => 'taman-teratai',
        'carik-asri' => 'terasering',
        'ubud-garden' => 'terasering',
        'lamak-prada' => 'taman-teratai',
    ];

    public static function addTo(Invitation $invitation, string $design): void
    {
        $lead = self::LEAD[$design] ?? 'payas-agung';

        $invitation->fill([
            'groom_photo' => self::FOLDER.'mempelai-pria.webp',
            'bride_photo' => self::FOLDER.'mempelai-wanita.webp',
            'gallery_photos' => collect([$lead, ...self::GALLERY])->unique()
                ->map(fn (string $photo) => self::FOLDER.'pasangan-'.$photo.'.webp')->values()->all(),
        ]);
    }
}
