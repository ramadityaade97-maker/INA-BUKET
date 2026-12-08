<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Identitas Brand
    |--------------------------------------------------------------------------
    | Warna resmi belum dikonfirmasi karena file logo asli belum tersedia di
    | dalam project. Palet di resources/css/app.css bersifat sementara dan
    | mudah diganti setelah logo asli diterima.
    */
    'brand' => [
        'name' => 'INA BUKET',
        'subtitle' => 'Flower Atelier Bali',
        'tagline' => 'Beautiful Bouquets, Made with Love.',
        'description' => 'Ina Buket hadir untuk membantu kamu menyampaikan perasaan melalui rangkaian buket yang dibuat dengan penuh perhatian, kreativitas, dan cinta.',
        'location' => 'Sesetan, Denpasar Selatan, Bali',
        'instagram' => '@inabuketbali',
        'instagram_url' => 'https://www.instagram.com/inabuketbali/',
        'maps_url' => 'https://www.google.com/maps/search/?api=1&query=Sesetan%2C%20Denpasar%20Selatan%2C%20Bali',
    ],

    /*
    |--------------------------------------------------------------------------
    | WhatsApp
    |--------------------------------------------------------------------------
    | Ganti INA_BUKET_WHATSAPP di file .env dengan nomor WhatsApp resmi
    | (format internasional tanpa tanda +, contoh: 6281234567890).
    | Nomor di bawah hanyalah placeholder agar tombol dapat diuji.
    */
    'whatsapp' => env('INA_BUKET_WHATSAPP', '6281234567890'),
    'whatsapp_message' => 'Halo Ina Buket, saya ingin bertanya tentang buket.',

    /*
    |--------------------------------------------------------------------------
    | Form Pemesanan
    |--------------------------------------------------------------------------
    */
    'order_budgets' => [
        'Belum ditentukan',
        'Di bawah Rp 100.000',
        'Rp 100.000 sampai Rp 250.000',
        'Rp 250.000 sampai Rp 500.000',
        'Rp 500.000 sampai Rp 1.000.000',
        'Di atas Rp 1.000.000',
    ],

    /*
    |--------------------------------------------------------------------------
    | Akses Admin Pesanan
    |--------------------------------------------------------------------------
    | Gunakan HTTP Basic Auth. Isi kredensial melalui .env dan wajib diganti
    | sebelum website dipublikasikan.
    */
    'admin' => [
        'user' => env('INA_BUKET_ADMIN_USER', 'admin'),
        'password' => env('INA_BUKET_ADMIN_PASSWORD'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Kategori Produk
    |--------------------------------------------------------------------------
    */
    'categories' => [
        'all' => 'Semua',
        'flower-bouquet' => 'Flower Bouquet',
        'money-bouquet' => 'Money Bouquet',
        'snack-bouquet' => 'Snack Bouquet',
        'graduation-bouquet' => 'Graduation Bouquet',
        'custom-bouquet' => 'Custom Bouquet',
        'gift-bouquet' => 'Gift Bouquet',
    ],

    /*
    |--------------------------------------------------------------------------
    | Katalog Produk
    |--------------------------------------------------------------------------
    | Harga sengaja dikosongkan (null) karena belum ada data harga resmi.
    | Website akan menampilkan "Harga menyesuaikan" sampai harga diisi.
    */
    'products' => [
        [
            'slug' => 'flower-bouquet',
            'name' => 'Flower Bouquet',
            'category' => 'flower-bouquet',
            'category_label' => 'Flower Bouquet',
            'description' => 'Rangkaian bunga segar dengan palet warna lembut, dibungkus elegan untuk momen yang ingin dikenang.',
            'long_description' => 'Buket bunga segar yang dirangkai dengan komposisi warna lembut dan wrapping rapi. Cocok untuk ulang tahun, anniversary, ucapan selamat, atau sekadar mengirim perhatian.',
            'price' => null,
            'image' => 'product-flower.jpg',
            'alt' => 'Buket bunga mawar blush pink dan eustoma putih dengan pita satin',
        ],
        [
            'slug' => 'money-bouquet',
            'name' => 'Money Bouquet',
            'category' => 'money-bouquet',
            'category_label' => 'Money Bouquet',
            'description' => 'Buket uang yang dirangkai rapi dan personal, hadiah praktis dengan kesan yang tetap istimewa.',
            'long_description' => 'Uang dilipat dan disusun menyerupai kelopak bunga, lalu dipadukan dengan bunga dan pita. Desain dapat disesuaikan dengan jumlah, warna, dan momen yang dirayakan.',
            'price' => null,
            'image' => 'product-money.jpg',
            'alt' => 'Money bouquet hijau dengan aksen baby breath dan pita emas',
        ],
        [
            'slug' => 'snack-bouquet',
            'name' => 'Snack Bouquet',
            'category' => 'snack-bouquet',
            'category_label' => 'Snack Bouquet',
            'description' => 'Kombinasi camilan favorit dan sentuhan bunga, pilihan manis untuk kejutan yang menyenangkan.',
            'long_description' => 'Camilan pilihan disusun bersama bunga kering dan pita untuk hadiah yang personal. Cocok untuk sahabat, pasangan, atau rekan kerja yang suka kejutan kecil.',
            'price' => null,
            'image' => 'product-snack.jpg',
            'alt' => 'Snack bouquet berisi cokelat dan kue dengan wrapping blush pink',
        ],
        [
            'slug' => 'graduation-bouquet',
            'name' => 'Graduation Bouquet',
            'category' => 'graduation-bouquet',
            'category_label' => 'Graduation Bouquet',
            'description' => 'Buket wisuda dengan detail bunga, pita, dan aksen personal untuk merayakan kelulusan.',
            'long_description' => 'Dirancang untuk momen wisuda: bunga bernuansa lembut, boneka mini, dan pita yang dapat disesuaikan. Sampaikan selamat atas pencapaian mereka dengan cara yang berkesan.',
            'price' => null,
            'image' => 'product-graduation.jpg',
            'alt' => 'Graduation bouquet dengan boneka beruang kecil bertopi wisuda',
        ],
        [
            'slug' => 'custom-bouquet',
            'name' => 'Custom Bouquet',
            'category' => 'custom-bouquet',
            'category_label' => 'Custom Bouquet',
            'description' => 'Wujudkan ide buketmu sendiri: pilih warna, jenis bunga, dan detail sesuai keinginan.',
            'long_description' => 'Ceritakan konsepmu kepada admin, mulai dari warna favorit, bunga, aksen kupu-kupu, mutiara, hingga pesan personal. Ina Buket akan membantu menerjemahkannya menjadi buket yang unik.',
            'price' => null,
            'image' => 'product-custom.jpg',
            'alt' => 'Custom bouquet bernuansa dusty pink dengan aksen kupu-kupu dan mutiara',
        ],
        [
            'slug' => 'gift-bouquet',
            'name' => 'Gift Bouquet',
            'category' => 'gift-bouquet',
            'category_label' => 'Gift Bouquet',
            'description' => 'Paket hadiah berisi bunga dan item pilihan, siap menyampaikan perhatianmu tanpa perlu repot.',
            'long_description' => 'Perpaduan bunga dan hadiah pilihan dalam satu kemasan elegan. Bisa disesuaikan untuk hadiah ulang tahun, terima kasih, atau momen spesial lainnya.',
            'price' => null,
            'image' => 'product-gift.jpg',
            'alt' => 'Gift bouquet dalam box bulat berisi bunga, lilin, dan cokelat',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Keunggulan
    |--------------------------------------------------------------------------
    */
    'advantages' => [
        [
            'title' => 'Desain kreatif',
            'description' => 'Setiap buket dirancang personal, bukan sekadar mengikuti template.',
        ],
        [
            'title' => 'Pengerjaan rapi',
            'description' => 'Detail wrapping, pita, dan komposisi diperhatikan sampai selesai.',
        ],
        [
            'title' => 'Pelayanan ramah',
            'description' => 'Diskusikan ide dan kebutuhan hadiahmu dengan admin yang komunikatif.',
        ],
        [
            'title' => 'Bisa request desain',
            'description' => 'Pilih warna, bunga, dan sentuhan personal sesuai keinginanmu.',
        ],
        [
            'title' => 'Cocok berbagai momen',
            'description' => 'Dari ulang tahun hingga wisuda, hadiahnya selalu terasa istimewa.',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Langkah Pemesanan
    |--------------------------------------------------------------------------
    */
    'steps' => [
        [
            'title' => 'Pilih produk',
            'description' => 'Jelajahi koleksi dan tentukan jenis buket yang paling cocok.',
        ],
        [
            'title' => 'Tentukan desain',
            'description' => 'Sampaikan warna, bunga, dan permintaan khususmu.',
        ],
        [
            'title' => 'Hubungi admin',
            'description' => 'Isi form pesanan atau hubungi admin melalui WhatsApp dan Instagram.',
        ],
        [
            'title' => 'Konfirmasi pesanan',
            'description' => 'Admin mengonfirmasi ketersediaan, harga, dan jadwal.',
        ],
        [
            'title' => 'Pesanan diproses',
            'description' => 'Buket dirangkai dengan teliti dan disiapkan untuk momenmu.',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Galeri
    |--------------------------------------------------------------------------
    | Ganti file di public/images dengan foto asli Ina Buket. Atribut variant
    | mengatur proporsi foto pada layout masonry: portrait, square, landscape.
    */
    'gallery' => [
        [
            'image' => 'hero-bouquet.jpg',
            'caption' => 'Blush Romance',
            'alt' => 'Buket mawar blush pink dalam vas keramik',
            'variant' => 'portrait',
        ],
        [
            'image' => 'product-money.jpg',
            'caption' => 'Golden Wishes',
            'alt' => 'Money bouquet dengan pita emas',
            'variant' => 'square',
        ],
        [
            'image' => 'product-gift.jpg',
            'caption' => 'Gift Atelier',
            'alt' => 'Gift bouquet dalam box bulat',
            'variant' => 'portrait',
        ],
        [
            'image' => 'product-flower.jpg',
            'caption' => 'Sweet Peony',
            'alt' => 'Buket bunga peach dengan pita satin',
            'variant' => 'square',
        ],
        [
            'image' => 'about-atelier.jpg',
            'caption' => 'Di Balik Rangkaian',
            'alt' => 'Meja kerja florist dengan bunga dan pita',
            'variant' => 'landscape',
        ],
        [
            'image' => 'product-graduation.jpg',
            'caption' => 'Graduation Day',
            'alt' => 'Buket wisuda dengan boneka beruang',
            'variant' => 'portrait',
        ],
        [
            'image' => 'product-custom.jpg',
            'caption' => 'Butterfly Dream',
            'alt' => 'Custom bouquet dengan aksen kupu-kupu',
            'variant' => 'portrait',
        ],
        [
            'image' => 'product-snack.jpg',
            'caption' => 'Sweet Treats',
            'alt' => 'Snack bouquet dengan cokelat dan kue',
            'variant' => 'square',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Testimoni
    |--------------------------------------------------------------------------
    | Sengaja berupa placeholder. Jangan mengganti dengan ulasan fiktif.
    | Isi hanya setelah pelanggan memberikan ulasan dan izin publikasi.
    */
    'testimonials' => [
        [
            'quote' => 'Ulasan asli pelanggan akan tampil di sini setelah dikonfirmasi.',
            'name' => 'Nama Pelanggan',
            'meta' => 'Slot ulasan Ulang Tahun',
            'placeholder' => true,
        ],
        [
            'quote' => 'Ruang ini disiapkan untuk cerita pelanggan tentang buket custom mereka.',
            'name' => 'Nama Pelanggan',
            'meta' => 'Slot ulasan Custom Bouquet',
            'placeholder' => true,
        ],
        [
            'quote' => 'Bagikan pengalamanmu setelah memesan, dan ceritamu bisa tampil di sini.',
            'name' => 'Nama Pelanggan',
            'meta' => 'Slot ulasan Momen Spesial',
            'placeholder' => true,
        ],
    ],
];
