<?php

return [
    'sections' => [
        'hero' => [
            'title' => 'Beranda',
            'anchor' => 'home',
            'fields' => [
                'hero_badge' => ['label' => 'Label bidang usaha', 'default' => 'SOFTWARE HOUSE & KONSULTAN IT', 'multiline' => false],
                'hero_secondary_button' => ['label' => 'Tombol menuju produk', 'default' => 'Jelajahi produk', 'multiline' => false],
                'hero_note' => ['label' => 'Catatan beranda', 'default' => "Teknologi yang tepat.\nUntuk langkah besar berikutnya.", 'multiline' => true],
                'product_strip_title' => ['label' => 'Judul daftar produk', 'default' => "KENALI EKOSISTEM\nPRODUK KAMI", 'multiline' => true],
                'visual_caption' => ['label' => 'Judul ilustrasi', 'default' => 'IDE TERHUBUNG. SOLUSI TERBANGUN.', 'multiline' => false],
                'visual_strategy' => ['label' => 'Label strategi', 'default' => 'Strategi', 'multiline' => false],
                'visual_technology' => ['label' => 'Label teknologi', 'default' => 'Teknologi', 'multiline' => false],
                'visual_solutions' => ['label' => 'Label solusi', 'default' => 'Solusi', 'multiline' => false],
                'visual_note' => ['label' => 'Catatan ilustrasi', 'default' => 'DIRANCANG DENGAN TUJUAN.', 'multiline' => false],
            ],
        ],
        'about' => [
            'title' => 'Tentang Kami',
            'anchor' => 'about',
            'fields' => [
                'about_badge' => ['label' => 'Label bagian', 'default' => 'TENTANG KAMI', 'multiline' => false],
                'about_heading' => ['label' => 'Judul bagian', 'default' => 'Mitra teknologi.', 'multiline' => false],
                'about_accent' => ['label' => 'Baris kedua judul', 'default' => 'Rekan bertumbuh.', 'multiline' => false],
                'about_team_link' => ['label' => 'Tautan menuju organisasi', 'default' => 'Kenali tim di balik solusi', 'multiline' => false],
                'about_value_1_title' => ['label' => 'Judul nilai pertama', 'default' => 'Berangkat dari kebutuhan', 'multiline' => false],
                'about_value_1_description' => ['label' => 'Deskripsi nilai pertama', 'default' => 'Memahami tujuan Anda sebelum menentukan teknologi.', 'multiline' => true],
                'about_value_2_title' => ['label' => 'Judul nilai kedua', 'default' => 'Tumbuh lewat kolaborasi', 'multiline' => false],
                'about_value_2_description' => ['label' => 'Deskripsi nilai kedua', 'default' => 'Komunikasi terbuka dalam setiap tahap pengembangan.', 'multiline' => true],
            ],
        ],
        'services' => [
            'title' => 'Layanan',
            'anchor' => 'services',
            'fields' => [
                'services_badge' => ['label' => 'Label bagian', 'default' => 'LAYANAN KAMI', 'multiline' => false],
                'services_heading' => ['label' => 'Judul bagian', 'default' => "Kebutuhan Anda.\nKeahlian kami.", 'multiline' => true],
                'services_description' => ['label' => 'Pengantar layanan', 'default' => "Dari menyusun strategi hingga membangun sistem.\nKami mendampingi perjalanan digital Anda.", 'multiline' => true],
            ],
        ],
        'products' => [
            'title' => 'Produk',
            'anchor' => 'products',
            'fields' => [
                'products_badge' => ['label' => 'Label bagian', 'default' => 'PRODUK LONTARA', 'multiline' => false],
                'products_heading' => ['label' => 'Judul bagian', 'default' => 'Solusi yang kami bangun.', 'multiline' => false],
                'products_description' => ['label' => 'Pengantar produk', 'default' => "Kenali produk kami dan temukan\nyang sesuai dengan kebutuhan Anda.", 'multiline' => true],
                'products_discuss_label' => ['label' => 'Tombol diskusi produk', 'default' => 'Diskusikan', 'multiline' => false],
                'products_explore_label' => ['label' => 'Tombol tautan produk', 'default' => 'Jelajahi', 'multiline' => false],
                'custom_solution_title' => ['label' => 'Pengantar solusi khusus', 'default' => 'Punya kebutuhan yang lebih spesifik?', 'multiline' => false],
                'custom_solution_button' => ['label' => 'Tombol solusi khusus', 'default' => 'Mari bangun solusi Anda', 'multiline' => false],
            ],
        ],
        'process' => [
            'title' => 'Cara Kami Bekerja',
            'anchor' => 'process-title',
            'fields' => [
                'process_badge' => ['label' => 'Label bagian', 'default' => 'CARA KAMI BEKERJA', 'multiline' => false],
                'process_heading' => ['label' => 'Judul bagian', 'default' => "Langkah jelas.\nTujuan yang sama.", 'multiline' => true],
                'process_description' => ['label' => 'Pengantar proses kerja', 'default' => "Kolaborasi yang terarah,\ndari percakapan pertama hingga implementasi.", 'multiline' => true],
                'process_1_title' => ['label' => 'Langkah pertama', 'default' => 'Memahami', 'multiline' => false],
                'process_1_description' => ['label' => 'Deskripsi langkah pertama', 'default' => 'Mendengarkan ide, memetakan kebutuhan, dan menyepakati tujuan bersama.', 'multiline' => true],
                'process_2_title' => ['label' => 'Langkah kedua', 'default' => 'Merancang', 'multiline' => false],
                'process_2_description' => ['label' => 'Deskripsi langkah kedua', 'default' => 'Menyusun solusi, alur penggunaan, dan rencana pengembangan yang terukur.', 'multiline' => true],
                'process_3_title' => ['label' => 'Langkah ketiga', 'default' => 'Membangun', 'multiline' => false],
                'process_3_description' => ['label' => 'Deskripsi langkah ketiga', 'default' => 'Mengembangkan dan menguji sistem dengan ruang untuk umpan balik Anda.', 'multiline' => true],
                'process_4_title' => ['label' => 'Langkah keempat', 'default' => 'Mendampingi', 'multiline' => false],
                'process_4_description' => ['label' => 'Deskripsi langkah keempat', 'default' => 'Membantu implementasi dan menjaga solusi tetap relevan dengan kebutuhan.', 'multiline' => true],
            ],
        ],
        'organization' => [
            'title' => 'Struktur Organisasi',
            'anchor' => 'organization',
            'fields' => [
                'organization_badge' => ['label' => 'Label bagian', 'default' => 'STRUKTUR ORGANISASI', 'multiline' => false],
                'organization_heading' => ['label' => 'Judul bagian', 'default' => "Satu visi.\nKeahlian yang saling melengkapi.", 'multiline' => true],
                'organization_description' => ['label' => 'Pengantar organisasi', 'default' => "Strategi, teknologi, operasional, dan keuangan.\nEmpat peran yang menggerakkan Lontara.", 'multiline' => true],
            ],
        ],
        'articles' => [
            'title' => 'Artikel',
            'anchor' => 'articles',
            'fields' => [
                'articles_badge' => ['label' => 'Label bagian', 'default' => 'CATATAN TEKNOLOGI', 'multiline' => false],
                'articles_heading' => ['label' => 'Judul bagian', 'default' => 'Ide untuk langkah berikutnya.', 'multiline' => false],
                'articles_button' => ['label' => 'Tautan artikel', 'default' => 'Baca artikel', 'multiline' => false],
            ],
        ],
        'contact' => [
            'title' => 'Kontak',
            'anchor' => 'contact',
            'fields' => [
                'contact_badge' => ['label' => 'Label bagian', 'default' => 'MULAI PERCAKAPAN', 'multiline' => false],
                'contact_heading' => ['label' => 'Judul bagian', 'default' => "Mari wujudkan\nide Anda", 'multiline' => true],
                'contact_description' => ['label' => 'Pengantar kontak', 'default' => 'Dari ide pertama hingga kebutuhan yang sudah terarah, kami siap mendengarkan. Ceritakan tantangan Anda dan kita temukan langkah berikutnya bersama.', 'multiline' => true],
                'contact_signoff' => ['label' => 'Catatan kontak', 'default' => "Great things\nstart with a conversation.", 'multiline' => true],
                'contact_form_heading' => ['label' => 'Judul formulir', 'default' => 'Ceritakan kebutuhan Anda', 'multiline' => false],
                'contact_form_note' => ['label' => 'Catatan pengiriman pesan', 'default' => 'Pesan Anda akan diterima oleh tim Lontara.', 'multiline' => false],
                'contact_button' => ['label' => 'Tombol kirim pesan', 'default' => 'Kirim pesan', 'multiline' => false],
                'contact_success' => ['label' => 'Konfirmasi pesan terkirim', 'default' => 'Terima kasih! Pesan Anda sudah diterima. Tim Lontara akan menindaklanjuti melalui kontak yang Anda cantumkan.', 'multiline' => true],
            ],
        ],
        'footer' => [
            'title' => 'Footer',
            'anchor' => 'navbar',
            'fields' => [
                'footer_topline' => ['label' => 'Label bagian atas footer', 'default' => 'IDE ANDA. LANGKAH KITA BERIKUTNYA.', 'multiline' => false],
                'footer_topline_button' => ['label' => 'Tautan bagian atas footer', 'default' => 'Let’s build something meaningful.', 'multiline' => false],
                'footer_products_title' => ['label' => 'Judul kolom produk', 'default' => 'Produk', 'multiline' => false],
                'footer_note_title' => ['label' => 'Judul ajakan kolaborasi', 'default' => 'Mari berkolaborasi', 'multiline' => false],
                'footer_note_description' => ['label' => 'Deskripsi ajakan kolaborasi', 'default' => 'Punya tantangan atau ide baru? Mulai dengan sebuah percakapan.', 'multiline' => true],
                'footer_note_button' => ['label' => 'Tautan ajakan kolaborasi', 'default' => 'Ceritakan ide Anda', 'multiline' => false],
                'footer_descriptor' => ['label' => 'Bidang usaha di footer', 'default' => 'Software House & Konsultan IT', 'multiline' => false],
            ],
        ],
    ],
];
