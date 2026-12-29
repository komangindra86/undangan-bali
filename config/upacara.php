<?php

/*
 * The public pages for each kind of ceremony (/undangan/{key}), in the order they are listed on the site.
 *
 * type      the invitation type whose templates are shown (Invitation::TYPES)
 * name      short name used in cards, tabs, links, picture texts and WhatsApp messages: the everyday word people search for
 * title     <title>, description <meta>, heading <h1>: the words people search for
 * first     optional: designs that open the list, before the rest in catalogue order
 * contents  what the app lets them fill in for this ceremony; keep it true to the app's form
 * sample    example invitation wording, free to copy
 */
return [
    'pernikahan' => [
        'type' => 'wedding',
        'name' => 'Pernikahan',
        'first' => ['jepun-kirana', 'ukir-kencana', 'carik-asri', 'ubud-garden'],
        'title' => 'Undangan Pernikahan Digital Bali Gratis (Pawiwahan)',
        'description' => 'Undangan pernikahan digital adat Bali untuk pawiwahan dan resepsi. Pilih template gratis di aplikasi atau pesan desain khusus mulai Rp150.000.',
        'heading' => 'Undangan pernikahan digital adat Bali',
        'lead' => 'Untuk pawiwahan dan resepsi. Pakai template gratis dari aplikasi, atau minta kami yang mengerjakan dengan desain khusus.',
        'contents' => ['Nama kedua mempelai dan orang tua', 'Foto mempelai dan galeri sampai 6 foto', 'Tanggal, jam, dan lokasi Google Maps', 'Musik latar pilihan sendiri', 'Wedding Gift lewat QRIS', 'Nama tamu di tiap tautan'],
        'sample' => "Om Swastyastu\n\nAtas asung kertha wara nugraha Ida Sang Hyang Widhi Wasa/Tuhan Yang Maha Esa, kami bermaksud mengundang Bapak/Ibu/Saudara/i pada upacara Pawiwahan putra-putri kami:\n\n[Nama mempelai pria]\nPutra dari [Nama ayah] dan [Nama ibu]\n\n[Nama mempelai wanita]\nPutri dari [Nama ayah] dan [Nama ibu]\n\nHari/tanggal: [Hari, tanggal]\nPukul: [Jam] WITA\nTempat: [Alamat]\n\nMerupakan kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir untuk memberikan doa restu.\n\nOm Shanti, Shanti, Shanti Om",
    ],
    'mepandes' => [
        'type' => 'mepandes',
        'name' => 'Metatah',
        'title' => 'Undangan Metatah / Mepandes Digital Gratis (Potong Gigi)',
        'description' => 'Undangan digital metatah, mepandes, atau potong gigi untuk satu atau beberapa peserta. Template bernuansa Bali, gratis lewat aplikasi.',
        'heading' => 'Undangan metatah (mepandes) digital',
        'lead' => 'Undangan potong gigi untuk satu orang, kakak beradik, atau beberapa keluarga sekaligus.',
        'contents' => ['Sampai 10 peserta dalam satu undangan', 'Foto tiap peserta, boleh dikosongkan', 'Satu keluarga atau gabungan beberapa keluarga', 'Tanggal, jam, dan lokasi Google Maps', 'Galeri foto dan musik latar', 'Nama tamu di tiap tautan'],
        'sample' => "Om Swastyastu\n\nAtas asung kertha wara nugraha Ida Sang Hyang Widhi Wasa/Tuhan Yang Maha Esa, kami bermaksud melaksanakan upacara Mepandes (potong gigi) putra-putri kami:\n\n[Nama peserta 1]\n[Nama peserta 2]\n\nHari/tanggal: [Hari, tanggal]\nPukul: [Jam] WITA\nTempat: [Alamat]\n\nMerupakan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir memberikan doa restu.\n\nOm Shanti, Shanti, Shanti Om",
    ],
    'otonan' => [
        'type' => 'otonan',
        'name' => 'Otonan',
        'title' => 'Undangan Otonan Digital Gratis (6 Bulanan Bali)',
        'description' => 'Undangan otonan digital untuk otonan pertama maupun berikutnya. Template lembut bernuansa Bali, gratis dibuat lewat aplikasi.',
        'heading' => 'Undangan otonan digital',
        'lead' => 'Untuk otonan pertama atau otonan keberapa pun, lengkap dengan nama dan foto buah hati.',
        'contents' => ['Nama dan foto buah hati', 'Otonan ke berapa', 'Nama ayah dan ibu', 'Tanggal, jam, dan lokasi Google Maps', 'Galeri foto dan musik latar', 'Nama tamu di tiap tautan'],
        'sample' => "Om Swastyastu\n\nAtas asung kertha wara nugraha Ida Sang Hyang Widhi Wasa/Tuhan Yang Maha Esa, kami bermaksud melaksanakan upacara Otonan [ke berapa] buah hati kami:\n\n[Nama anak]\nPutra/Putri dari [Nama ayah] dan [Nama ibu]\n\nHari/tanggal: [Hari, tanggal]\nPukul: [Jam] WITA\nTempat: [Alamat]\n\nMerupakan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir memberikan doa restu.\n\nOm Shanti, Shanti, Shanti Om",
    ],
    'tigang-sasih' => [
        'type' => 'tigang_sasih',
        'name' => '3 Bulanan',
        'title' => 'Undangan 3 Bulanan Bali Digital Gratis (Tigang Sasih)',
        'description' => 'Undangan digital upacara 3 bulanan (tiga bulanan, tigang sasih) bayi. Isi nama, foto, dan lokasi di aplikasi, lalu bagikan lewat WhatsApp. Gratis.',
        'heading' => 'Undangan 3 bulanan Bali (tigang sasih) digital',
        'lead' => 'Undangan 3 bulanan bayi dengan desain lembut bernuansa Bali, siap dibagikan ke keluarga dan kerabat.',
        'contents' => ['Nama dan foto buah hati', 'Anak ke berapa dan tanggal lahir', 'Nama ayah dan ibu', 'Tanggal, jam, dan lokasi Google Maps', 'Galeri foto dan musik latar', 'Nama tamu di tiap tautan'],
        'sample' => "Om Swastyastu\n\nAtas asung kertha wara nugraha Ida Sang Hyang Widhi Wasa/Tuhan Yang Maha Esa, kami bermaksud melaksanakan upacara Tigang Sasih (tiga bulanan) buah hati kami:\n\n[Nama anak]\nPutra/Putri dari [Nama ayah] dan [Nama ibu]\n\nHari/tanggal: [Hari, tanggal]\nPukul: [Jam] WITA\nTempat: [Alamat]\n\nMerupakan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir memberikan doa restu.\n\nOm Shanti, Shanti, Shanti Om",
    ],
    'abulan-pitung-dina' => [
        'type' => 'pitung_dina',
        'name' => 'Abulan Pitung Dina',
        'title' => 'Undangan Abulan Pitung Dina Digital Gratis (42 Hari)',
        'description' => 'Undangan digital upacara abulan pitung dina atau 42 hari bayi. Template bernuansa Bali, gratis dibuat dan dibagikan lewat aplikasi.',
        'heading' => 'Undangan abulan pitung dina (42 hari) digital',
        'lead' => 'Undangan 42 hari buah hati. Nama bayi boleh dikosongkan bila belum ingin dicantumkan.',
        'contents' => ['Nama ayah dan ibu', 'Nama dan foto bayi, boleh dikosongkan', 'Tanggal, jam, dan lokasi Google Maps', 'Galeri foto sampai 6 foto', 'Musik latar pilihan sendiri', 'Nama tamu di tiap tautan'],
        'sample' => "Om Swastyastu\n\nAtas asung kertha wara nugraha Ida Sang Hyang Widhi Wasa/Tuhan Yang Maha Esa, kami bermaksud melaksanakan upacara Abulan Pitung Dina (42 hari) buah hati kami.\n\nPutra/Putri dari [Nama ayah] dan [Nama ibu]\n\nHari/tanggal: [Hari, tanggal]\nPukul: [Jam] WITA\nTempat: [Alamat]\n\nMerupakan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir memberikan doa restu.\n\nOm Shanti, Shanti, Shanti Om",
    ],
    'megedong-gedongan' => [
        'type' => 'megedong',
        'name' => 'Megedong-gedongan',
        'title' => 'Undangan Megedong-gedongan Digital Gratis | Bali Santih',
        'description' => 'Undangan digital upacara megedong-gedongan untuk calon ibu dan ayah. Pilih template, isi di aplikasi, bagikan lewat WhatsApp. Gratis.',
        'heading' => 'Undangan megedong-gedongan digital',
        'lead' => 'Undangan upacara kehamilan untuk calon ibu dan ayah, dengan pilihan desain gelap maupun terang.',
        'contents' => ['Nama calon ibu dan ayah', 'Usia kandungan dan anak ke berapa', 'Foto, boleh dikosongkan', 'Tanggal, jam, dan lokasi Google Maps', 'Galeri foto dan musik latar', 'Nama tamu di tiap tautan'],
        'sample' => "Om Swastyastu\n\nAtas asung kertha wara nugraha Ida Sang Hyang Widhi Wasa/Tuhan Yang Maha Esa, kami bermaksud melaksanakan upacara Megedong-gedongan.\n\n[Nama calon ibu] dan [Nama calon ayah]\n\nHari/tanggal: [Hari, tanggal]\nPukul: [Jam] WITA\nTempat: [Alamat]\n\nMerupakan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir memberikan doa restu.\n\nOm Shanti, Shanti, Shanti Om",
    ],
    'ulang-tahun' => [
        'type' => 'birthday',
        'name' => 'Ulang Tahun',
        'title' => 'Undangan Ulang Tahun Digital Gratis | Bali Santih',
        'description' => 'Buat undangan ulang tahun digital gratis dengan foto, usia, dress code, dan lokasi acara, lalu bagikan lewat WhatsApp.',
        'heading' => 'Undangan ulang tahun digital',
        'lead' => 'Untuk ulang tahun anak maupun dewasa, dari yang ceria sampai yang sederhana.',
        'contents' => ['Nama, foto, dan usia yang dirayakan', 'Nama pengundang dan dress code', 'Tanggal, jam, dan lokasi Google Maps', 'Galeri foto sampai 6 foto', 'Musik latar pilihan sendiri', 'Nama tamu di tiap tautan'],
        'sample' => "Halo Bapak/Ibu/Saudara/i,\n\nDengan penuh sukacita, kami mengundang Anda untuk merayakan ulang tahun ke-[usia]:\n\n[Nama yang berulang tahun]\n\nHari/tanggal: [Hari, tanggal]\nPukul: [Jam] WITA\nTempat: [Alamat]\nDress code: [Warna atau tema]\n\nKehadiran dan doa baik Anda akan membuat hari ini semakin berarti.\n\nSalam hangat,\n[Nama pengundang]",
    ],
];
