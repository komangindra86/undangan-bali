{{-- One design in the catalogue. Needs: $template, $ceremony (its name), $page (name used when counting clicks). --}}
@php
    use App\Support\SiteLinks;

    $image = 'images/katalog/'.$template->slug.'.webp';
    $orderUrl = SiteLinks::whatsapp(SiteLinks::orderMessage($ceremony, $template->name));
    $previewUrl = route('templates.preview', ['template' => $template->slug]);
@endphp
<article class="design">
    <a class="design-image" href="{{ $previewUrl }}" data-klik="contoh" data-template="{{ $template->slug }}" target="_blank" rel="noopener" aria-label="Lihat contoh {{ $template->name }}">
        @if (is_file(public_path($image)))
            <img src="{{ asset($image) }}" width="440" height="730" loading="lazy" alt="Contoh undangan {{ mb_strtolower($ceremony) }} digital desain {{ $template->name }}">
        @else
            <span class="design-blank">{{ $template->name }}</span>
        @endif
    </a>
    <div class="design-body">
        @if ($template->is_premium)
            <span class="design-badge is-paid">Premium</span>
        @else
            <span class="design-badge">Gratis di Android</span>
        @endif
        <h3>{{ $template->name }}</h3>
        @if ($template->is_premium)
            <p>Mulai {{ SiteLinks::priceFrom($template->slug) }}, kami yang mengerjakan</p>
        @else
            <p class="{{ $orderUrl ? 'not-apple' : '' }}">Rp0, buat sendiri di aplikasi</p>
            @if ($orderUrl)
                <p class="only-apple">Dari iPhone: kami buatkan, mulai {{ SiteLinks::priceFrom() }}</p>
            @endif
        @endif
        <div class="design-actions">
            <a class="mini" href="{{ $previewUrl }}" data-klik="contoh" data-template="{{ $template->slug }}" target="_blank" rel="noopener">Lihat contoh</a>
            @if ($template->is_premium)
                @if ($orderUrl)
                    <a class="mini mini-order" href="{{ $orderUrl }}" data-klik="whatsapp" data-template="{{ $template->slug }}" target="_blank" rel="noopener noreferrer">Pesan via WhatsApp</a>
                @endif
            @else
                <a class="mini mini-free not-apple" href="{{ SiteLinks::play($page) }}" data-klik="aplikasi" data-template="{{ $template->slug }}" target="_blank" rel="noopener noreferrer">Pakai gratis</a>
                @if ($orderUrl)
                    <a class="mini mini-order only-apple" href="{{ $orderUrl }}" data-klik="whatsapp" data-template="{{ $template->slug }}" target="_blank" rel="noopener noreferrer">Pesan via WhatsApp</a>
                @endif
            @endif
        </div>
    </div>
</article>
