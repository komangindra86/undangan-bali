@extends('site.layout')

@php
    use App\Support\SiteLinks;

    $playStoreUrl = SiteLinks::play('beranda');
    $customWhatsAppUrl = SiteLinks::whatsapp('Halo Undangan Bali Santih, saya ingin berkonsultasi mengenai desain undangan custom. Mohon informasi proses pengerjaannya.');
    $structured = [
        '@context' => 'https://schema.org',
        '@graph' => [
            ['@type' => 'WebSite', 'name' => 'Undangan Bali Santih', 'alternateName' => 'Undangan Bali', 'url' => SiteLinks::canonical()],
            ['@type' => 'Organization', '@id' => SiteLinks::canonical('#organisasi'), 'name' => 'Undangan Bali Santih', 'url' => SiteLinks::canonical()],
            [
                '@type' => 'MobileApplication', 'name' => 'Undangan Bali', 'operatingSystem' => 'Android', 'applicationCategory' => 'LifestyleApplication',
                'installUrl' => SiteLinks::play(), 'publisher' => ['@id' => SiteLinks::canonical('#organisasi')],
                'offers' => ['@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'IDR'],
            ],
        ],
    ];
@endphp

@section('title', 'Undangan Digital Bali Gratis: Pernikahan, Metatah, Otonan')
@section('description', 'Buat undangan digital Bali gratis untuk pernikahan, metatah, otonan, tiga bulanan, dan ulang tahun. Desain khusus mulai '.SiteLinks::priceFrom().'.')
@section('path', '')
@section('page', 'beranda')

@section('head')
    <script type="application/ld+json">{!! json_encode($structured, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endsection

@section('content')
    <section class="hero" id="beranda">
        <div class="hero-grid shell">
            <div class="hero-copy reveal">
                <p class="eyebrow">Bali Santih</p>
                <h1 class="display">Undangan digital Bali, <em>gratis dibuat sendiri.</em></h1>
                <p class="hero-lead">Undangan untuk pernikahan, metatah, otonan, tiga bulanan, sampai ulang tahun. Buat sendiri gratis di aplikasi, atau minta kami yang mengerjakan.</p>
                <div class="hero-actions">
                    <a class="button button-primary not-apple" href="{{ $playStoreUrl }}" data-klik="aplikasi" target="_blank" rel="noopener noreferrer">Download di Google Play <span aria-hidden="true">→</span></a>
                    @if ($customWhatsAppUrl)
                        <a class="button button-primary only-apple" href="{{ $customWhatsAppUrl }}" data-klik="whatsapp" target="_blank" rel="noopener noreferrer">Pesan via WhatsApp</a>
                    @endif
                    <a class="button button-secondary" href="{{ route('site.catalogue') }}">Lihat pilihan template</a>
                </div>
                <div class="hero-note">
                    <span>Coba tanpa login</span>
                    <span>Preview sebelum publish</span>
                    <span>Mudah dibagikan</span>
                </div>
                <a class="hero-custom-link" href="#undangan-custom">Punya konsep khusus? Kenali layanan undangan custom <span aria-hidden="true">↓</span></a>
            </div>

            <div class="phone-stage reveal" aria-label="Contoh tampilan undangan di ponsel">
                <div class="halo" aria-hidden="true"></div>
                <div class="phone">
                    <div class="phone-screen">
                        <div class="phone-notch" aria-hidden="true"></div>
                        <img src="{{ asset('storage/templates/bali-preview/hero-couple.jpg') }}" alt="Pasangan mengenakan busana pernikahan Bali">
                        <div class="phone-content">
                            <small>Pawiwahan</small>
                            <h2 class="display">Wira &amp; Ayu</h2>
                            <p>Merayakan hari bahagia dalam hangatnya tradisi Bali.</p>
                        </div>
                    </div>
                </div>
                <div class="float-card float-one">
                    <span class="float-icon" aria-hidden="true">✓</span>
                    <strong>Langsung mencoba</strong>
                    <span>Login baru diminta saat undangan akan dipublish.</span>
                </div>
                <div class="float-card float-two">
                    <span class="float-icon" aria-hidden="true">Rp</span>
                    <strong>Wedding Gift</strong>
                    <span>Pembayaran tamu tetap aman melalui halaman web.</span>
                </div>
            </div>
        </div>
    </section>

    <div class="signal shell reveal" aria-label="Keunggulan utama">
        <div class="signal-grid">
            <div class="signal-item"><strong>Tanpa hambatan</strong><span>Mulai membuat tanpa wajib login</span></div>
            <div class="signal-item"><strong>Nuansa Bali</strong><span>Template dengan karakter yang berbeda</span></div>
            <div class="signal-item"><strong>Siap dibagikan</strong><span>Link publik untuk WhatsApp dan browser</span></div>
            <div class="signal-item"><strong>Lebih personal</strong><span>Foto, galeri, musik, dan cerita kalian</span></div>
        </div>
    </div>

    <section class="section section-cream" id="upacara">
        <div class="shell">
            <div class="section-heading">
                <div>
                    <p class="eyebrow">Pilihan tema</p>
                    <h2 class="display">Undangan untuk setiap upacara.</h2>
                </div>
                <p>Pilih upacaranya, lihat contoh desainnya, lalu buat gratis di aplikasi atau pesan lewat WhatsApp.</p>
            </div>
            <div class="ceremony-grid">
                @foreach (['pernikahan' => 'jepun-kirana', 'mepandes' => 'sekar-emas', 'otonan' => 'oton-kencana', 'tigang-sasih' => 'tunjung-petak', 'abulan-pitung-dina' => 'langit-kumara', 'megedong-gedongan' => 'padma-sari', 'ulang-tahun' => 'ceria-confetti'] as $slug => $sample)
                    <a class="ceremony-card" href="{{ route('site.ceremony', $slug) }}">
                        <img src="{{ asset('images/katalog/'.$sample.'.webp') }}" width="440" height="730" loading="lazy" alt="Contoh undangan {{ mb_strtolower($ceremonies[$slug]['name']) }} digital">
                        <strong>Undangan {{ $ceremonies[$slug]['name'] }}</strong>
                    </a>
                @endforeach
            </div>
            <a class="button button-primary section-more" href="{{ route('site.catalogue') }}">Lihat semua template</a>
        </div>
    </section>

    <section class="custom-invitation" id="undangan-custom">
        <div class="shell">
            <div class="custom-panel reveal">
                <div class="custom-copy">
                    <p class="eyebrow">Gratis untuk memulai</p>
                    <h2 class="display">Mulai sendiri secara gratis. Pilih custom saat kalian membutuhkannya.</h2>
                    <p>Undangan Bali Santih tetap dapat digunakan gratis melalui aplikasi. Pilih template, masukkan cerita kalian, lihat hasilnya, lalu bagikan saat sudah siap.</p>
                    <p>Jika kalian memiliki konsep khusus atau belum menemukan tampilan yang terasa tepat, penyedia kami siap mendengarkan dan membantu mewujudkannya melalui konsultasi pribadi.</p>
                    <div class="custom-actions">
                        <a class="button button-primary not-apple" href="{{ $playStoreUrl }}" data-klik="aplikasi" target="_blank" rel="noopener noreferrer">Buat Undangan Gratis <span aria-hidden="true">→</span></a>
                        @if ($customWhatsAppUrl)
                            <a class="button button-whatsapp" href="{{ $customWhatsAppUrl }}" data-klik="whatsapp" target="_blank" rel="noopener noreferrer">Konsultasi Custom via WhatsApp <span aria-hidden="true">↗</span></a>
                        @else
                            <span class="button button-whatsapp button-disabled" title="Nomor WhatsApp penyedia belum dikonfigurasi">Konsultasi Custom via WhatsApp</span>
                        @endif
                    </div>
                    <p class="custom-note">Undangan yang kami kerjakan mulai {{ SiteLinks::priceFrom() }}, untuk semua jenis upacara. Harga akhir disepakati sebelum pengerjaan dimulai.</p>
                </div>
                <div class="custom-aside" aria-label="Alur layanan undangan custom">
                    <span class="custom-kicker">Layanan personal</span>
                    <ol class="custom-flow">
                        <li><span>01</span><div><strong>Ceritakan konsep</strong><small>Bagikan suasana, warna, atau referensi yang kalian sukai.</small></div></li>
                        <li><span>02</span><div><strong>Konsultasikan kebutuhan</strong><small>Diskusikan rancangan dan ruang lingkup langsung melalui WhatsApp.</small></div></li>
                        <li><span>03</span><div><strong>Wujudkan bersama</strong><small>Desain dikerjakan setelah kebutuhan dan kesepakatan sama-sama jelas.</small></div></li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="section" id="fitur">
        <div class="shell">
            <div class="section-heading reveal">
                <div>
                    <p class="eyebrow">Dibuat untuk kisah kalian</p>
                    <h2 class="display">Bukan sekadar link undangan.</h2>
                </div>
                <p>Semua bagian penting disusun agar mudah digunakan pasangan dan tetap nyaman dibuka tamu dari ponsel.</p>
            </div>
            <div class="feature-grid">
                <article class="feature-card reveal"><span class="feature-number">01</span><h3>Foto &amp; galeri pribadi</h3><p>Gunakan foto mempelai dan galeri milik kalian sendiri agar undangan terasa autentik.</p></article>
                <article class="feature-card reveal"><span class="feature-number">02</span><h3>Musik pilihan</h3><p>Dengarkan musik bawaan lebih dulu atau unggah musik sendiri untuk membangun suasana.</p></article>
                <article class="feature-card reveal"><span class="feature-number">03</span><h3>Lokasi yang jelas</h3><p>Simpan lokasi dan tautan Google Maps agar tamu lebih mudah menemukan tempat acara.</p></article>
                <article class="feature-card reveal"><span class="feature-number">04</span><h3>Moment perjalanan</h3><p>Bagikan foto perjalanan menuju hari bahagia dan berinteraksi melalui feed Moment.</p></article>
            </div>
        </div>
    </section>

    <section class="section section-cream" id="cara-kerja">
        <div class="shell">
            <div class="section-heading reveal">
                <div><p class="eyebrow">Cara kerja</p><h2 class="display">Dari ide menjadi undangan dalam langkah sederhana.</h2></div>
            </div>
            <div class="steps">
                <article class="step reveal"><h3>Pilih template</h3><p>Preview dulu, lalu gunakan tema yang paling mewakili suasana kalian.</p></article>
                <article class="step reveal"><h3>Lengkapi cerita</h3><p>Isi data mempelai, acara, lokasi, galeri, musik, dan pengaturan gift.</p></article>
                <article class="step reveal"><h3>Periksa hasil</h3><p>Lihat rangkuman data dan preview sebelum menyimpan undangan secara online.</p></article>
                <article class="step reveal"><h3>Publish &amp; bagikan</h3><p>Login saat siap publish, lalu bagikan link undangan kepada orang terdekat.</p></article>
            </div>
        </div>
    </section>

    <section class="section" id="wedding-gift">
        <div class="shell">
            <div class="gift-panel reveal">
                <div class="gift-copy">
                    <p class="eyebrow">Wedding Gift</p>
                    <h2 class="display">Hadiah digital dengan alur yang transparan.</h2>
                    <p>Pasangan mengatur dan memantau gift dari aplikasi. Tamu melakukan pembayaran melalui halaman undangan di browser, bukan melalui checkout di aplikasi.</p>
                    <div class="gift-list">
                        <span>Tamu membayar sesuai nominal gift tanpa biaya layanan tambahan.</span>
                        <span>{{ \App\Support\GiftFee::description() }}</span>
                        <span>Status pembayaran diverifikasi oleh backend melalui penyedia pembayaran.</span>
                    </div>
                </div>
                <div class="receipt-wrap">
                    <div class="receipt">
                        <span class="receipt-label">Contoh rincian</span>
                        <h3>Wedding Gift</h3>
                        <div class="receipt-row"><span>Nominal gift</span><strong>Rp100.000</strong></div>
                        <div class="receipt-row"><span>Biaya untuk tamu</span><strong>Rp0</strong></div>
                        <div class="receipt-row total"><span>Total bayar tamu</span><strong>Rp100.000</strong></div>
                        @php
                            $examplePercent = \App\Support\GiftFee::currentPercent();
                            $exampleFee = (int) ceil(100000 * $examplePercent / 100);
                        @endphp
                        <div class="receipt-row"><span>Fee pencairan {{ \App\Support\GiftFee::format($examplePercent) }}</span><strong>Rp{{ number_format($exampleFee, 0, ',', '.') }}</strong></div>
                        <div class="receipt-row"><span>Diterima pasangan</span><strong>Rp{{ number_format(100000 - $exampleFee, 0, ',', '.') }}</strong></div>
                        <p class="receipt-note">Fee platform baru dipotong ketika pasangan mengajukan pencairan.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="download">
        <div class="shell reveal">
            <p class="eyebrow">Mulai dari ponselmu</p>
            <h2 class="display">Buat undangan yang terasa seperti kalian.</h2>
            <p>Coba pilih template dan isi draft tanpa login. Akun baru dibutuhkan ketika kalian siap publish dan membagikan undangan.</p>
            <a class="play-badge not-apple" href="{{ $playStoreUrl }}" data-klik="aplikasi" target="_blank" rel="noopener noreferrer" aria-label="Download Undangan Bali Santih di Google Play">
                <span class="play-icon" aria-hidden="true">▶</span>
                <span><small>Download di</small><strong>Google Play</strong></span>
            </a>
            @if ($customWhatsAppUrl)
                <a class="button button-primary only-apple" href="{{ $customWhatsAppUrl }}" data-klik="whatsapp" target="_blank" rel="noopener noreferrer">Pesan via WhatsApp</a>
            @endif
        </div>
    </section>
@endsection
