<?php

namespace App\Support;

use App\Models\Invitation;

/**
 * The people shown in a design's sample invitation. The photos are put on the sample itself, so every design shows
 * them the way it would show a real family's. Never save them on an invitation: archived invitations have their
 * photo files deleted, and a real invitation must never show the sample family.
 */
class SamplePhotos
{
    public const WEDDING = 'templates/pasangan-bali/';

    /** One folder per ceremony; abulan pitung dina shares the baby of tigang sasih. */
    public const CEREMONIES = 'templates/contoh/';

    /** The whole photos of each occasion, in gallery order. */
    private const GALLERIES = [
        'wedding' => [self::WEDDING.'pasangan-', ['terasering', 'taman-teratai', 'penjor', 'adat-sederhana', 'payas-agung']],
        'megedong' => [self::CEREMONIES.'megedong/', ['halaman', 'sawah', 'kain-putih', 'bale', 'teratai']],
        'pitung_dina' => [self::CEREMONIES.'tigang-sasih/', ['merah-emas', 'putih-emas', 'hijau', 'merah-muda']],
        'tigang_sasih' => [self::CEREMONIES.'tigang-sasih/', ['merah-emas', 'putih-emas', 'hijau', 'merah-muda']],
        'otonan' => [self::CEREMONIES.'otonan/', ['krem', 'merah-muda', 'hijau', 'songket', 'biru']],
        'birthday' => [self::CEREMONIES.'ulang-tahun/', ['pelangi', 'persik', 'merah-muda', 'kupu-kupu', 'taman']],
        'mepandes' => [self::CEREMONIES.'mepandes/', ['gapura', 'penjor', 'bale', 'teratai', 'sawah']],
    ];

    /** The photo that suits each design; it opens the invitation and leads the gallery. */
    private const LEAD = [
        'taman-tirta' => 'taman-teratai',
        'pura-sunset' => 'taman-teratai',
        'jepun-kirana' => 'taman-teratai',
        'carik-asri' => 'terasering',
        'ubud-garden' => 'terasering',
        'lamak-prada' => 'taman-teratai',
        'sutra-senja' => 'taman-teratai',
        'garbha-kencana' => 'bale',
        'padma-sari' => 'teratai',
        'tirta-hening' => 'sawah',
        'rare-kencana' => 'merah-emas',
        'sekar-jepun' => 'merah-muda',
        'langit-kumara' => 'hijau',
        'nyambutin-kencana' => 'merah-emas',
        'tunjung-petak' => 'hijau',
        'surya-alit' => 'merah-muda',
        'tigang-sasih-rare-kencana' => 'merah-emas',
        'tigang-sasih-sekar-jepun' => 'merah-muda',
        'tigang-sasih-langit-kumara' => 'hijau',
        'oton-kencana' => 'krem',
        'sekar-cempaka' => 'merah-muda',
        'purnama-alit' => 'biru',
        'otonan-nyambutin-kencana' => 'merah-muda',
        'otonan-tunjung-petak' => 'hijau',
        'otonan-surya-alit' => 'krem',
        'otonan-rare-kencana' => 'krem',
        'otonan-sekar-jepun' => 'krem',
        'otonan-langit-kumara' => 'biru',
        'ceria-confetti' => 'pelangi',
        'ruang-putih' => 'taman',
        'bali-pradnyan' => 'persik',
        'bale-gading' => 'teratai',
        'sekar-emas' => 'bale',
        'wastra-songket' => 'penjor',
    ];

    /** Designs that fill the screen with each portrait, so they need the whole photo instead of a close-up. */
    private const WHOLE_PORTRAITS = ['sutra-senja'];

    public static function addTo(Invitation $invitation, string $design, string $type): void
    {
        [$path, $photos] = self::GALLERIES[$type];
        $lead = self::LEAD[$design] ?? ($type === 'wedding' ? 'payas-agung' : $photos[0]);

        $invitation->gallery_photos = collect([$lead, ...$photos])->unique()
            ->map(fn (string $photo) => $path.$photo.'.webp')->values()->all();

        $whole = in_array($design, self::WHOLE_PORTRAITS, true) ? '-utuh' : '';

        // Close-ups for the small portrait frames, where a whole photo would leave the face too small to see.
        match ($type) {
            'wedding' => $invitation->fill([
                'groom_photo' => self::WEDDING.'mempelai-pria'.$whole.'.webp',
                'bride_photo' => self::WEDDING.'mempelai-wanita'.$whole.'.webp',
            ]),
            'megedong' => $invitation->fill([
                'groom_photo' => $path.'calon-ayah.webp',
                'bride_photo' => $path.'calon-ibu.webp',
            ]),
            'mepandes' => $invitation->participants = collect($invitation->participants)
                ->map(fn (array $person, int $index) => $person + ['photo' => $path.'peserta-'.($index + 1).'.webp'])->all(),
            // Shown large, so the whole photo; the gallery then holds the others.
            'birthday' => $invitation->fill([
                'celebrant_photo' => $invitation->gallery_photos[0],
                'gallery_photos' => array_slice($invitation->gallery_photos, 1),
            ]),
            default => $invitation->child_photo = $path.'potret-'.$lead.'.webp',
        };
    }
}
