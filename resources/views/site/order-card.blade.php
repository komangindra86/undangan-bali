{{-- Closes a list of designs: a paid order made by us. Needs: $ceremony (its name). --}}
@php
    use App\Support\SiteLinks;

    $orderUrl = SiteLinks::whatsapp(SiteLinks::orderMessage($ceremony, 'custom'));
@endphp
@if ($orderUrl)
    <article class="design design-order">
        <span class="design-badge is-paid">Custom</span>
        <h3>Mau kami yang buatkan?</h3>
        <p>Kirim data dan fotonya lewat WhatsApp. Kami susun undangan {{ mb_strtolower($ceremony) }} sesuai keinginanmu, dan kamu menerima tautan yang siap dibagikan.</p>
        <strong>Mulai {{ SiteLinks::priceFrom() }}</strong>
        <a class="mini mini-order" href="{{ $orderUrl }}" data-klik="whatsapp" target="_blank" rel="noopener noreferrer">Pesan via WhatsApp</a>
    </article>
@endif
