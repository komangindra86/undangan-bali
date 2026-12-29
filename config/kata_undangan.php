<?php

/*
 * Example invitation wording (/contoh-undangan/{key}): what people look for before they look for a design.
 *
 * ceremony  the key in config/upacara.php this wording belongs to; its designs are shown on the page
 * name      short name used in links and in the admin's visit counts
 * title     <title>, description <meta>, heading <h1>: the words people search for
 * complete  title of the first text, which is the ceremony's own "sample" from config/upacara.php
 * texts     the other texts, free to copy
 * parts     what the invitation has to mention
 * faq       [question => answer]
 */
return [
    'metatah' => [
        'ceremony' => 'mepandes',
        'name' => 'Metatah',
        'title' => 'Contoh Kata-Kata Undangan Metatah: Indonesia dan Bahasa Bali',
        'description' => 'Contoh kata-kata undangan metatah (mepandes, potong gigi) siap salin: versi lengkap, singkat untuk WhatsApp, bahasa Bali, dan surat undangan.',
        'heading' => 'Contoh kata-kata undangan metatah',
        'lead' => 'Siap salin untuk undangan metatah, mepandes, atau potong gigi. Ada versi lengkap, singkat untuk WhatsApp, bahasa Bali, dan surat undangan.',
        'complete' => 'Undangan metatah lengkap',
        'texts' => [
            [
                'title' => 'Undangan metatah singkat untuk WhatsApp',
                'note' => 'Kirim bersama tautan undangan digitalnya.',
                'text' => "Om Swastyastu\n\nKepada Yth. Bapak/Ibu/Saudara/i [Nama tamu],\n\nKami mengundang Anda pada upacara Metatah (potong gigi) [Nama peserta] pada:\n\n[Hari, tanggal], pukul [Jam] WITA\n[Tempat]\n\nInformasi lengkap dan lokasi: [Tautan undangan]\n\nTerima kasih atas kehadiran dan doa restunya.\n\nOm Shanti, Shanti, Shanti Om",
            ],
            [
                'title' => 'Undangan metatah bahasa Bali',
                'note' => 'Memakai basa Bali alus. Sesuaikan sapaan dengan kebiasaan di desa atau griya Anda.',
                'text' => "Om Swastyastu\n\nAntuk asung kertha wara nugraha Ida Sang Hyang Widhi Wasa, titiang sakulawarga pacang ngamargiang upacara Manusa Yadnya Metatah (Mepandes) pianak titiang:\n\n[Nama peserta 1]\n[Nama peserta 2]\n\nRahina: [Hari, tanggal]\nGalah: [Jam] WITA\nGenah: [Alamat]\n\nTitiang nguleman Bapak/Ibu/Semeton sareng sami mangda ledang rauh tur ngicenin pangastuti.\n\nAntuk pangrauh miwah pangastutin Bapak/Ibu/Semeton, titiang ngaturang suksma.\n\nOm Santih, Santih, Santih Om",
            ],
            [
                'title' => 'Surat undangan metatah',
                'note' => 'Untuk undangan cetak atau surat kepada kerabat dan krama banjar.',
                'text' => "[Tempat], [Tanggal surat]\n\nKepada Yth.\nBapak/Ibu/Saudara/i [Nama tamu]\ndi tempat\n\nPerihal: Undangan Upacara Metatah\n\nOm Swastyastu,\n\nDengan hormat, sehubungan dengan akan dilaksanakannya upacara Manusa Yadnya Metatah (Mepandes) putra-putri kami, [Nama peserta], kami mengundang Bapak/Ibu/Saudara/i untuk hadir pada:\n\nHari/tanggal: [Hari, tanggal]\nPukul: [Jam] WITA\nTempat: [Alamat]\n\nAtas kehadiran dan doa restu Bapak/Ibu/Saudara/i, kami ucapkan terima kasih.\n\nOm Shanti, Shanti, Shanti Om\n\nHormat kami,\n[Nama keluarga]",
            ],
            [
                'title' => 'Undangan metatah massal atau gabungan keluarga',
                'note' => 'Untuk beberapa keluarga yang melaksanakan upacara bersama.',
                'text' => "Om Swastyastu\n\nAtas asung kertha wara nugraha Ida Sang Hyang Widhi Wasa/Tuhan Yang Maha Esa, kami keluarga besar [Nama keluarga/dadia] bermaksud melaksanakan upacara Metatah bersama putra-putri kami:\n\n[Nama peserta 1], putra/putri [Nama orang tua]\n[Nama peserta 2], putra/putri [Nama orang tua]\n[Nama peserta 3], putra/putri [Nama orang tua]\n\nHari/tanggal: [Hari, tanggal]\nPukul: [Jam] WITA\nTempat: [Alamat]\n\nMerupakan kebahagiaan bagi kami sekeluarga apabila Bapak/Ibu/Saudara/i berkenan hadir memberikan doa restu.\n\nOm Shanti, Shanti, Shanti Om",
            ],
            [
                'title' => 'Ucapan selamat metatah',
                'note' => 'Untuk membalas undangan atau menulis di buku tamu.',
                'text' => "Selamat metatah, [Nama]. Semoga upacaranya berjalan lancar dan senantiasa diberi kesehatan serta kebijaksanaan.\n\nBahasa Bali:\nRahajeng metatah, [Nama]. Dumogi upacarane mamargi antar, setata kenak miwah rahayu.",
            ],
        ],
        'parts' => ['Nama lengkap tiap peserta, dengan gelar yang benar', 'Nama orang tua atau keluarga besar', 'Hari, tanggal, dan jam dalam WITA', 'Jam khusus undangan bila berbeda dari jam upacara', 'Alamat lengkap dan tautan Google Maps'],
        'faq' => [
            'Apa bedanya metatah, mepandes, dan mesangih?' => 'Ketiganya sebutan untuk upacara potong gigi yang sama. "Metatah" paling sering dipakai sehari-hari, "mepandes" lebih halus sehingga banyak dipakai di undangan.',
            'Apakah metatah boleh digabung dengan pawiwahan?' => 'Banyak keluarga menggabungkannya. Tulis kedua upacara di undangan beserta jam masing-masing. Untuk hari baik dan tata upacaranya, tanyakan kepada sulinggih atau pemangku.',
        ],
    ],
    'otonan' => [
        'ceremony' => 'otonan',
        'name' => 'Otonan',
        'title' => 'Contoh Kata-Kata Undangan Otonan dan Ucapan Otonan Bali',
        'description' => 'Contoh kata-kata undangan otonan siap salin: lengkap, singkat untuk WhatsApp, dan bahasa Bali. Ada juga ucapan selamat otonan untuk anak.',
        'heading' => 'Contoh kata-kata undangan otonan',
        'lead' => 'Undangan otonan pertama sampai ketiga dan seterusnya, dalam bahasa Indonesia dan bahasa Bali, lengkap dengan ucapan selamat otonan.',
        'complete' => 'Undangan otonan lengkap',
        'texts' => [
            [
                'title' => 'Undangan otonan singkat untuk WhatsApp',
                'note' => 'Kirim bersama tautan undangan digitalnya.',
                'text' => "Om Swastyastu\n\nKepada Yth. Bapak/Ibu/Saudara/i [Nama tamu],\n\nKami mengundang Anda pada upacara Otonan [ke berapa] anak kami, [Nama anak], pada:\n\n[Hari, tanggal], pukul [Jam] WITA\n[Tempat]\n\nInformasi lengkap dan lokasi: [Tautan undangan]\n\nTerima kasih atas kehadiran dan doa restunya.\n\nOm Shanti, Shanti, Shanti Om",
            ],
            [
                'title' => 'Undangan otonan bahasa Bali',
                'note' => 'Memakai basa Bali alus. Sesuaikan sapaan dengan kebiasaan di desa atau griya Anda.',
                'text' => "Om Swastyastu\n\nAntuk asung kertha wara nugraha Ida Sang Hyang Widhi Wasa, titiang sakulawarga pacang ngamargiang upacara Otonan pianak titiang:\n\n[Nama anak]\n\nRahina: [Hari, tanggal]\nGalah: [Jam] WITA\nGenah: [Alamat]\n\nTitiang nguleman Bapak/Ibu/Semeton sareng sami mangda ledang rauh tur ngicenin pangastuti.\n\nAntuk pangrauh miwah pangastutin Bapak/Ibu/Semeton, titiang ngaturang suksma.\n\nOm Santih, Santih, Santih Om",
            ],
            [
                'title' => 'Undangan tiga otonan (telung oton)',
                'note' => 'Otonan ketiga sering dirayakan lebih besar dan mengundang lebih banyak kerabat.',
                'text' => "Om Swastyastu\n\nAtas asung kertha wara nugraha Ida Sang Hyang Widhi Wasa/Tuhan Yang Maha Esa, kami bermaksud melaksanakan upacara Tiga Otonan buah hati kami:\n\n[Nama anak]\nAnak [ke berapa] dari [Nama ayah] dan [Nama ibu]\n\nHari/tanggal: [Hari, tanggal]\nPukul: [Jam] WITA\nTempat: [Alamat]\n\nMerupakan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir memberikan doa restu.\n\nOm Shanti, Shanti, Shanti Om",
            ],
            [
                'title' => 'Ucapan selamat otonan untuk anak',
                'note' => 'Untuk membalas undangan, status, atau kartu ucapan.',
                'text' => "Selamat otonan, [Nama anak]. Semoga tumbuh sehat, panjang umur, dan menjadi anak yang berbakti.\n\nBahasa Bali:\nRahajeng otonan, [Nama anak]. Dumogi kenak, dirgayusa, tur dados anak suputra.",
            ],
            [
                'title' => 'Ucapan otonan untuk diri sendiri',
                'note' => 'Untuk status WhatsApp atau Instagram.',
                'text' => "Hari ini otonan saya. Terima kasih atas perlindungan Ida Sang Hyang Widhi Wasa dan doa orang tua sampai hari ini. Semoga selalu eling, sehat, dan rahayu.\n\nBahasa Bali:\nRahajeng otonan ring raga padidi. Dumogi setata eling, kenak, miwah rahayu.",
            ],
        ],
        'parts' => ['Nama anak dan nama kedua orang tua', 'Otonan ke berapa', 'Hari, tanggal, dan jam dalam WITA', 'Alamat lengkap dan tautan Google Maps', 'Foto anak, bila memakai undangan digital'],
        'faq' => [
            'Otonan jatuh setiap berapa hari?' => 'Setiap 210 hari, yaitu enam bulan kalender Bali, saat saptawara, pancawara, dan wuku kembali sama dengan hari lahir. Karena itu tanggalnya selalu bergeser di kalender Masehi.',
            'Apakah otonan sama dengan ulang tahun?' => 'Berbeda. Ulang tahun mengikuti tanggal Masehi sekali setahun, sedangkan otonan mengikuti kalender Bali dan disertai upacara.',
        ],
    ],
    'tiga-bulanan' => [
        'ceremony' => 'tigang-sasih',
        'name' => 'Tiga Bulanan',
        'title' => 'Contoh Kata-Kata Undangan 3 Bulanan Bali (Tigang Sasih)',
        'description' => 'Contoh kata-kata undangan 3 bulanan bayi di Bali siap salin: lengkap, singkat untuk WhatsApp, bahasa Bali, serta tiga bulanan sekaligus otonan.',
        'heading' => 'Contoh kata-kata undangan 3 bulanan Bali',
        'lead' => 'Untuk upacara tiga bulanan (tigang sasih, nelu bulanin) buah hati, dalam bahasa Indonesia dan bahasa Bali.',
        'complete' => 'Undangan 3 bulanan lengkap',
        'texts' => [
            [
                'title' => 'Undangan 3 bulanan singkat untuk WhatsApp',
                'note' => 'Kirim bersama tautan undangan digitalnya.',
                'text' => "Om Swastyastu\n\nKepada Yth. Bapak/Ibu/Saudara/i [Nama tamu],\n\nKami mengundang Anda pada upacara Tiga Bulanan anak kami, [Nama anak], pada:\n\n[Hari, tanggal], pukul [Jam] WITA\n[Tempat]\n\nInformasi lengkap dan lokasi: [Tautan undangan]\n\nTerima kasih atas kehadiran dan doa restunya.\n\nOm Shanti, Shanti, Shanti Om",
            ],
            [
                'title' => 'Undangan 3 bulanan bahasa Bali',
                'note' => 'Memakai basa Bali alus. Sesuaikan sapaan dengan kebiasaan di desa atau griya Anda.',
                'text' => "Om Swastyastu\n\nAntuk asung kertha wara nugraha Ida Sang Hyang Widhi Wasa, titiang sakulawarga pacang ngamargiang upacara Tigang Sasih pianak titiang:\n\n[Nama anak]\n\nRahina: [Hari, tanggal]\nGalah: [Jam] WITA\nGenah: [Alamat]\n\nTitiang nguleman Bapak/Ibu/Semeton sareng sami mangda ledang rauh tur ngicenin pangastuti.\n\nAntuk pangrauh miwah pangastutin Bapak/Ibu/Semeton, titiang ngaturang suksma.\n\nOm Santih, Santih, Santih Om",
            ],
            [
                'title' => 'Undangan 3 bulanan untuk anak kembar',
                'note' => 'Sebutkan kedua nama, lalu nama orang tua sekali saja.',
                'text' => "Om Swastyastu\n\nAtas asung kertha wara nugraha Ida Sang Hyang Widhi Wasa/Tuhan Yang Maha Esa, kami bermaksud melaksanakan upacara Tigang Sasih (tiga bulanan) kedua buah hati kami:\n\n[Nama anak 1]\n[Nama anak 2]\nPutra/Putri dari [Nama ayah] dan [Nama ibu]\n\nHari/tanggal: [Hari, tanggal]\nPukul: [Jam] WITA\nTempat: [Alamat]\n\nMerupakan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir memberikan doa restu.\n\nOm Shanti, Shanti, Shanti Om",
            ],
            [
                'title' => 'Undangan 3 bulanan sekaligus otonan kakak',
                'note' => 'Bila dua upacara dilaksanakan pada hari yang sama.',
                'text' => "Om Swastyastu\n\nAtas asung kertha wara nugraha Ida Sang Hyang Widhi Wasa/Tuhan Yang Maha Esa, kami bermaksud melaksanakan:\n\nUpacara Tiga Bulanan\n[Nama adik]\n\nUpacara Otonan\n[Nama kakak]\n\nPutra-putri dari [Nama ayah] dan [Nama ibu]\n\nHari/tanggal: [Hari, tanggal]\nPukul: [Jam] WITA\nTempat: [Alamat]\n\nMerupakan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir memberikan doa restu.\n\nOm Shanti, Shanti, Shanti Om",
            ],
            [
                'title' => 'Ucapan selamat 3 bulanan',
                'note' => 'Untuk membalas undangan atau menulis di kartu kado.',
                'text' => "Selamat tiga bulanan, [Nama anak]. Semoga tumbuh sehat, cerdas, dan membawa kebahagiaan bagi keluarga.\n\nBahasa Bali:\nRahajeng tigang sasih, [Nama anak]. Dumogi kenak, dirgayusa, tur dados anak suputra.",
            ],
        ],
        'parts' => ['Nama bayi dan nama kedua orang tua', 'Anak ke berapa, bila ingin dicantumkan', 'Hari, tanggal, dan jam dalam WITA', 'Alamat lengkap dan tautan Google Maps', 'Foto bayi, bila memakai undangan digital'],
        'faq' => [
            'Umur berapa hari upacara tiga bulanan dilaksanakan?' => 'Umumnya saat bayi berumur 105 hari, yaitu tiga bulan kalender Bali (tiga kali 35 hari). Pelaksanaannya bisa menyesuaikan keadaan keluarga dan petunjuk sulinggih atau pemangku.',
            'Apa nama lain upacara tiga bulanan?' => 'Tigang sasih, nyambutin, atau nelu bulanin. Sebutannya bisa berbeda di tiap daerah.',
        ],
    ],
    'pernikahan-bali' => [
        'ceremony' => 'pernikahan',
        'name' => 'Pernikahan Bali',
        'title' => 'Contoh Kata-Kata Undangan Pernikahan Bali (Pawiwahan)',
        'description' => 'Contoh kata-kata undangan pernikahan Bali siap salin: pawiwahan, singkat untuk WhatsApp, bahasa Bali, resepsi, serta pawiwahan dan mepandes.',
        'heading' => 'Contoh kata-kata undangan pernikahan Bali',
        'lead' => 'Untuk pawiwahan dan resepsi, dalam bahasa Indonesia dan bahasa Bali. Ada juga versi pawiwahan sekaligus mepandes.',
        'complete' => 'Undangan pawiwahan lengkap',
        'texts' => [
            [
                'title' => 'Undangan pernikahan Bali singkat untuk WhatsApp',
                'note' => 'Kirim bersama tautan undangan digitalnya.',
                'text' => "Om Swastyastu\n\nKepada Yth. Bapak/Ibu/Saudara/i [Nama tamu],\n\nTanpa mengurangi rasa hormat, kami mengundang Anda pada upacara Pawiwahan kami:\n\n[Nama mempelai pria] & [Nama mempelai wanita]\n[Hari, tanggal], pukul [Jam] WITA\n[Tempat]\n\nInformasi lengkap dan lokasi: [Tautan undangan]\n\nTerima kasih atas kehadiran dan doa restunya.\n\nOm Shanti, Shanti, Shanti Om",
            ],
            [
                'title' => 'Undangan pawiwahan bahasa Bali',
                'note' => 'Memakai basa Bali alus. Sesuaikan sapaan dengan kebiasaan di desa atau griya Anda.',
                'text' => "Om Swastyastu\n\nAntuk asung kertha wara nugraha Ida Sang Hyang Widhi Wasa, titiang sakulawarga pacang ngamargiang upacara Pawiwahan pianak titiang:\n\n[Nama mempelai pria]\nsareng\n[Nama mempelai wanita]\n\nRahina: [Hari, tanggal]\nGalah: [Jam] WITA\nGenah: [Alamat]\n\nTitiang nguleman Bapak/Ibu/Semeton sareng sami mangda ledang rauh tur ngicenin pangastuti.\n\nAntuk pangrauh miwah pangastutin Bapak/Ibu/Semeton, titiang ngaturang suksma.\n\nOm Santih, Santih, Santih Om",
            ],
            [
                'title' => 'Undangan pawiwahan dan mepandes',
                'note' => 'Bila pernikahan dilaksanakan bersama upacara potong gigi keluarga.',
                'text' => "Om Swastyastu\n\nAtas asung kertha wara nugraha Ida Sang Hyang Widhi Wasa/Tuhan Yang Maha Esa, kami bermaksud melaksanakan:\n\nUpacara Pawiwahan\n[Nama mempelai pria] dan [Nama mempelai wanita]\n\nUpacara Mepandes (potong gigi)\n[Nama peserta 1]\n[Nama peserta 2]\n\nHari/tanggal: [Hari, tanggal]\nPukul: [Jam] WITA\nTempat: [Alamat]\n\nMerupakan kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir memberikan doa restu.\n\nOm Shanti, Shanti, Shanti Om",
            ],
            [
                'title' => 'Undangan resepsi pernikahan',
                'note' => 'Untuk teman dan rekan kerja yang diundang ke resepsi saja.',
                'text' => "Om Swastyastu\n\nDengan penuh sukacita, kami mengundang Bapak/Ibu/Saudara/i pada resepsi pernikahan kami:\n\n[Nama mempelai pria] & [Nama mempelai wanita]\n\nHari/tanggal: [Hari, tanggal]\nPukul: [Jam] WITA\nTempat: [Alamat]\n\nKehadiran dan doa Anda melengkapi kebahagiaan kami.\n\nOm Shanti, Shanti, Shanti Om",
            ],
            [
                'title' => 'Ucapan selamat menikah bahasa Bali',
                'note' => 'Untuk membalas undangan atau menulis di buku tamu.',
                'text' => "Selamat menikah, [Nama mempelai]. Semoga langgeng, rukun, dan selalu dalam lindungan Ida Sang Hyang Widhi Wasa.\n\nBahasa Bali:\nRahajeng nganten, [Nama mempelai]. Dumogi langgeng ngantos lingsir, kenak miwah rahayu.",
            ],
        ],
        'parts' => ['Nama lengkap kedua mempelai, dengan gelar yang benar', 'Nama orang tua kedua mempelai', 'Hari, tanggal, dan jam dalam WITA', 'Tempat upacara dan tempat resepsi bila berbeda', 'Alamat lengkap dan tautan Google Maps'],
        'faq' => [
            'Apa arti pawiwahan?' => 'Pawiwahan berarti pernikahan atau upacara perkawinan umat Hindu. Di undangan, kata ini sering dipakai untuk upacara adatnya, sedangkan resepsi ditulis terpisah.',
            'Apa pembuka dan penutup undangan pernikahan Bali?' => 'Umumnya dibuka dengan "Om Swastyastu" dan ditutup dengan "Om Shanti, Shanti, Shanti Om". Untuk keluarga beda agama, salam bisa ditulis berdampingan.',
        ],
    ],
];
