<?php

namespace App\Support;

/** Where the public site sends visitors: the free app on Google Play, or a paid order over WhatsApp. */
class SiteLinks
{
    private const PLAY_STORE = 'https://play.google.com/store/apps/details?id=com.balisantih.undanganbali';

    /** The page name reaches Play Console as the campaign, so installs can be traced to the page that sent them. */
    public static function play(?string $page = null): string
    {
        return self::PLAY_STORE.($page
            ? '&referrer='.rawurlencode('utm_source=website&utm_medium=web&utm_campaign='.$page)
            : '');
    }

    /** Null while no WhatsApp number is configured, so pages can leave the paid option out. */
    public static function whatsapp(string $message): ?string
    {
        $number = preg_replace('/\D+/', '', (string) config('services.custom_invitation.whatsapp_number'));

        return $number ? 'https://wa.me/'.$number.'?text='.rawurlencode($message) : null;
    }

    public static function orderMessage(?string $ceremony = null, ?string $template = null): string
    {
        return 'Halo Undangan Bali Santih, saya ingin memesan undangan digital'
            .($ceremony ? ' '.$ceremony : '')
            .($template ? ' dengan desain '.$template : '')
            .'. Mohon informasi harga dan proses pengerjaannya.';
    }

    /** The lowest price for an order made by us, or for one premium design when its slug is given. */
    public static function priceFrom(?string $design = null): string
    {
        $price = config('services.custom_invitation.design_prices')[$design ?? ''] ?? config('services.custom_invitation.price_from');

        return 'Rp'.number_format((int) $price, 0, ',', '.');
    }

    public static function canonical(string $path = ''): string
    {
        return rtrim((string) config('app.url'), '/').'/'.ltrim($path, '/');
    }
}
