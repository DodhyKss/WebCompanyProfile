<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\SiteSetting;
use App\Models\NavbarItem;
use App\Models\HeroSlide;
use App\Models\AboutSection;
use App\Models\Service;
use App\Models\PortfolioItem;
use App\Models\TeamMember;
use App\Models\Testimonial;
use App\Models\Article;
use App\Models\ContactInfo;
use App\Models\SocialLink;
use App\Models\FooterSection;
use App\Models\Gallery;
use App\Models\Video;
use App\Models\Package;
use App\Models\Partner;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 0. Reset konten agar idempotent (User admin & ContactSubmission dipertahankan)
        foreach ([NavbarItem::class, HeroSlide::class, AboutSection::class, Service::class, PortfolioItem::class, TeamMember::class, Testimonial::class, Article::class, Gallery::class, Video::class, Package::class, Partner::class, SocialLink::class, FooterSection::class] as $model) {
            $model::query()->delete();
        }

        // 1. Admin User
        User::updateOrCreate(
            ['email' => 'admin@admin.com'],
            ['name' => 'Administrator', 'password' => Hash::make('password'), 'is_admin' => true]
        );

        // 2. Site Settings (Pengadaan Server + RME NusaMedika Theme)
        $defaultSettings = [
            ['group' => 'general', 'key' => 'company_name', 'value' => 'MediTech'],
            ['group' => 'general', 'key' => 'whatsapp_number', 'value' => '6281234567890'],
            ['group' => 'general', 'key' => 'footer_description', 'value' => 'MediTech adalah perusahaan yang bergerak di bidang pengadaan server RME/SIMRS, pengembangan RME open source (NusaMedika), analisa data rumah sakit berbasis AI, dan maintenance SIMRS. Kami menghadirkan infrastruktur server yang andal dan ekosistem Rekam Medis Elektronik untuk masa depan layanan kesehatan digital.'],
            ['group' => 'appearance', 'key' => 'primary_color', 'value' => '#0d9488'], // Teal
            ['group' => 'appearance', 'key' => 'secondary_color', 'value' => '#059669'], // Emerald
            ['group' => 'appearance', 'key' => 'font_family', 'value' => 'Poppins'],
            ['group' => 'appearance', 'key' => 'navbar_color', 'value' => 'rgba(255, 255, 255, 0.85)'],
            ['group' => 'appearance', 'key' => 'navbar_text_color', 'value' => '#134e4a'],
            ['group' => 'appearance', 'key' => 'card_color', 'value' => '#ffffff'],
            ['group' => 'appearance', 'key' => 'card_text_color', 'value' => '#1f2937'],
            ['group' => 'appearance', 'key' => 'footer_color', 'value' => '#042f2e'],
            ['group' => 'appearance', 'key' => 'footer_text_color', 'value' => '#f0fdfa'],
            ['group' => 'appearance', 'key' => 'nav_cta_text', 'value' => 'Dapatkan Demo'],
            ['group' => 'appearance', 'key' => 'nav_cta_url', 'value' => '#contact'],
            ['group' => 'seo', 'key' => 'meta_title', 'value' => 'MediTech - Pengadaan Server RME/SIMRS & RME Open Source NusaMedika'],
            ['group' => 'seo', 'key' => 'meta_description', 'value' => 'MediTech menyediakan pengadaan server RME/SIMRS, RME open source NusaMedika, AI analisa data rumah sakit, dan maintenance SIMRS.'],
        ];
        foreach ($defaultSettings as $setting) {
            SiteSetting::updateOrCreate(['group' => $setting['group'], 'key' => $setting['key']], ['value' => $setting['value']]);
        }

        // 3. Navbar
        $navs = [
            ['label' => 'Beranda', 'url' => '#home', 'is_active' => true, 'order' => 1],
            ['label' => 'Layanan', 'url' => '#services', 'is_active' => true, 'order' => 2],
            ['label' => 'NusaMedika', 'url' => '#nusamedika', 'is_active' => true, 'order' => 3],
            ['label' => 'Solusi', 'url' => '#packages', 'is_active' => true, 'order' => 4],
            ['label' => 'Proyek', 'url' => '#portfolio', 'is_active' => true, 'order' => 5],
            ['label' => 'Tentang', 'url' => '#about', 'is_active' => true, 'order' => 6],
            ['label' => 'Dokumentasi', 'url' => '/docs', 'is_active' => true, 'order' => 7],
            ['label' => 'Kontak', 'url' => '#contact', 'is_active' => true, 'order' => 8],
        ];
        foreach ($navs as $nav) {
            NavbarItem::create($nav);
        }

        // 4. Hero Slides (Server + RME + AI)
        HeroSlide::create([
            'title' => 'Pengadaan Server RME/SIMRS yang Andal & Terkelola',
            'subtitle' => 'Kami merancang, mengadakan, dan mengelola infrastruktur server fisik & virtualisasi untuk menjalankan RME NusaMedika dan SIMRS — cepat, aman, dan mendukung operasional rumah sakit digital.',
            'button_text' => 'Layanan Server',
            'button_url' => '#services',
            'background_image' => 'https://images.unsplash.com/photo-1558494949-ef010cbdcc31?w=1920&q=80',
            'overlay_opacity' => 55,
            'is_active' => true,
            'order' => 1
        ]);
        HeroSlide::create([
            'title' => 'NusaMedika — RME Open Source untuk SIMRS',
            'subtitle' => 'Rekam Medis Elektronik open source berbasis komunitas, dikembangkan oleh MediTech. Gratis digunakan, mudah diintegrasikan, dan didukung penuh untuk maintenance SIMRS.',
            'button_text' => 'Pelajari NusaMedika',
            'button_url' => '#nusamedika',
            'background_image' => 'https://images.unsplash.com/photo-1586773860418-d37222d8fce3?w=1920&q=80',
            'overlay_opacity' => 55,
            'is_active' => true,
            'order' => 2
        ]);
        HeroSlide::create([
            'title' => 'AI untuk Analisa Data Rumah Sakit',
            'subtitle' => 'Ubah data rekam medis dan operasional rumah sakit menjadi wawasan strategis dengan kecerdasan buatan — deteksi dini, prediksi kapasitas, dan optimasi layanan.',
            'button_text' => 'Lihat Solusi AI',
            'button_url' => '#services',
            'background_image' => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=1920&q=80',
            'overlay_opacity' => 55,
            'is_active' => true,
            'order' => 3
        ]);

        // 5. About Section
        AboutSection::create([
            'subtitle' => 'Tentang MediTech',
            'title' => 'Pengadaan Server RME/SIMRS, RME Open Source, dan AI untuk Rumah Sakit',
            'description' => "MediTech adalah perusahaan teknologi yang bergerak di bidang pengadaan server RME/SIMRS dan maintenance SIMRS. Kami mengembangkan NusaMedika, RME (Rekam Medis Elektronik) open source yang menjadi fondasi ekosistem SIMRS modern.\n\nPerpaduan infrastruktur server yang kuat, RME open source yang transparan, dan analisa data berbasis AI memungkinkan rumah sakit beroperasi lebih efisien, aman, dan berbasis data. Lebih dari 120 fasilitas kesehatan di Indonesia telah menggunakan layanan pengadaan server dan implementasi NusaMedika kami.",
            'image' => 'https://images.unsplash.com/photo-1558494949-ef010cbdcc31?w=900&q=80',
            'stats' => [
                ['value' => '120+', 'label' => 'Rumah Sakit & Klinik'],
                ['value' => '2.500+', 'label' => 'Server & Storage Terpasang'],
                ['value' => '300+', 'label' => 'Proyek Instalasi Server'],
                ['value' => '8+', 'label' => 'Tahun Pengalaman']
            ]
        ]);

        // 6. Services (Server, RME, AI, SaaS, Maintenance)
        $services = [
            ['title' => 'Layanan Pengadaan Server RME/SIMRS', 'description' => 'Pengadaan dan instalasi server fisik, virtualisasi, storage/SAN, rack & server room, backup/recovery, serta keamanan data — dikhususkan untuk menjalankan RME NusaMedika dan SIMRS dengan standar enterprise.', 'icon' => 'fas fa-server', 'is_active' => true, 'order' => 1],
            ['title' => 'RME NusaMedika (Open Source)', 'description' => 'Rekam Medis Elektronik open source untuk SIMRS: pendaftaran pasien, rekam medis, resep, farmasi, antrian, billing, dan laporan — gratis digunakan.', 'icon' => 'fas fa-file-medical', 'is_active' => true, 'order' => 2],
            ['title' => 'AI Analisa Data Rumah Sakit', 'description' => 'Dashboard analitik dan model kecerdasan buatan untuk deteksi dini, prediksi okupansi, pengendalian stok, dan pengambilan keputusan berbasis data.', 'icon' => 'fas fa-brain', 'is_active' => true, 'order' => 3],
            ['title' => 'Maintenance SIMRS', 'description' => 'Layanan perawatan dan dukungan berkelanjutan untuk SIMRS berbasis NusaMedika: pembaruan, backup, keamanan data, dan helpdesk 24/7.', 'icon' => 'fas fa-headset', 'is_active' => true, 'order' => 4],
            ['title' => 'Platform SaaS', 'description' => 'Modul cloud berlangganan di luar inti open source: telemedicine, integrasi BPJS, pelaporan pilar, dan modul AI — tanpa beban infrastruktur.', 'icon' => 'fas fa-cloud', 'is_active' => true, 'order' => 5],
            ['title' => 'Pelatihan & Konsultasi', 'description' => 'Training penggunaan NusaMedika untuk dokter, perawat, dan admin; konsultasi arsitektur server dan strategi digitalisasi rumah sakit.', 'icon' => 'fas fa-graduation-cap', 'is_active' => true, 'order' => 6],
        ];
        foreach ($services as $svc) {
            Service::create($svc);
        }

        // 7. Portfolio (Proyek Server, RME, AI, SaaS)
        $portfolios = [
            ['title' => 'Instalasi Server & Data Center RS Citra Husada', 'category' => 'Server', 'description' => 'Pengadaan cluster server, storage SAN, dan rack server room untuk 12 lantai rumah sakit dengan redundansi penuh dan SLA 99,9%.', 'image' => 'https://images.unsplash.com/photo-1558494949-ef010cbdcc31?w=900&q=80', 'url' => '#', 'is_active' => true, 'order' => 1],
            ['title' => 'NusaMedika RME Open Source', 'category' => 'RME / SIMRS', 'description' => 'Aplikasi SIMRS berbasis web dengan manajemen pasien, pendaftaran rawat jalan/inap/IGD, EMR dinamis, dan master data. Tersedia di GitHub.', 'image' => 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?w=900&q=80', 'url' => 'https://github.com/DodhyKss/NusaMedika', 'is_active' => true, 'order' => 2],
            ['title' => 'NusaAnalytics — Dashboard AI RS', 'category' => 'AI & Data', 'description' => 'Platform analisa data rumah sakit berbasis AI: prediksi okupansi, deteksi dini penyakit, dan laporan pilar terintegrasi.', 'image' => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=900&q=80', 'url' => '#', 'is_active' => true, 'order' => 3],
            ['title' => 'Server Virtualisasi RSUD Harapan Bangsa', 'category' => 'Server', 'description' => 'Implementasi platform virtualisasi & high availability antar gedung untuk keandalan 99,9% data dan aplikasi rumah sakit.', 'image' => 'https://images.unsplash.com/photo-1531297484001-80022131f5a1?w=900&q=80', 'url' => '#', 'is_active' => true, 'order' => 4],
            ['title' => 'Implementasi NusaMedika — RS Pelita Sehat', 'category' => 'RME / SIMRS', 'description' => 'Implementasi dan migrasi data SIMRS ke NusaMedika di 45 poliklinik dengan training untuk 200 tenaga medis.', 'image' => 'https://images.unsplash.com/photo-1586773860418-d37222d8fce3?w=900&q=80', 'url' => '#', 'is_active' => true, 'order' => 5],
            ['title' => 'MediCloud SaaS — 3 Provinsi', 'category' => 'SaaS', 'description' => 'Layanan cloud SaaS untuk 28 puskesmas dan klinik: integrasi BPJS, SISRUTE, dan pelaporan otomatis ke Dinas Kesehatan.', 'image' => 'https://images.unsplash.com/photo-1451187580459-43490279c0fa?w=900&q=80', 'url' => '#', 'is_active' => true, 'order' => 6],
        ];
        foreach ($portfolios as $port) {
            PortfolioItem::create($port);
        }

        // 8. Team
        $team = [
            ['name' => 'Rizky Firmansyah, ST', 'position' => 'Chief Executive Officer', 'bio' => 'Pendiri MediTech dengan 15 tahun pengalaman di infrastruktur server dan digitalisasi kesehatan.', 'photo' => 'https://randomuser.me/api/portraits/men/32.jpg', 'social_links' => ['linkedin' => '#', 'twitter' => '#'], 'is_active' => true, 'order' => 1],
            ['name' => 'dr. Andi Pratama, M.Kes', 'position' => 'Chief Medical Informatics Officer', 'bio' => 'Dokter dan pakar informatika kesehatan, memimpin desain klinis RME NusaMedika dan kepatuhan regulasi.', 'photo' => 'https://randomuser.me/api/portraits/men/45.jpg', 'social_links' => ['linkedin' => '#'], 'is_active' => true, 'order' => 2],
            ['name' => 'Sarah Wijaya, S.T., M.Sc.', 'position' => 'Chief Technology Officer', 'bio' => 'Lead engineer dan maintainer utama NusaMedika. Fokus pada arsitektur, keamanan data, dan open source community.', 'photo' => 'https://randomuser.me/api/portraits/women/44.jpg', 'social_links' => ['linkedin' => '#', 'github' => '#'], 'is_active' => true, 'order' => 3],
            ['name' => 'Yoga Mahendra', 'position' => 'Head of Server & Data Center', 'bio' => 'Ahli infrastruktur server bersertifikasi RHCE/VCP, memimpin proyek pengadaan dan instalasi server RME/SIMRS rumah sakit.', 'photo' => 'https://randomuser.me/api/portraits/men/52.jpg', 'social_links' => ['linkedin' => '#'], 'is_active' => true, 'order' => 4],
            ['name' => 'Karina Maharani', 'position' => 'Lead Data Scientist', 'bio' => 'Spesialis machine learning untuk modul AI analisa data rumah sakit dan prediksi kapasitas layanan.', 'photo' => 'https://randomuser.me/api/portraits/women/33.jpg', 'social_links' => ['github' => '#', 'linkedin' => '#'], 'is_active' => true, 'order' => 5],
            ['name' => 'Dewi Anggraini, SKM', 'position' => 'Head of Implementation & Support', 'bio' => 'Memimpin tim implementasi SIMRS dan maintenance layanan harian untuk klien rumah sakit di seluruh Indonesia.', 'photo' => 'https://randomuser.me/api/portraits/women/68.jpg', 'social_links' => ['linkedin' => '#', 'twitter' => '#'], 'is_active' => true, 'order' => 6],
        ];
        foreach ($team as $member) {
            TeamMember::create($member);
        }

        // 9. Testimonials
        $testimonials = [
            ['name' => 'dr. Hendra Gunawan', 'position' => 'Direktur', 'company' => 'RS Citra Husada', 'content' => 'Proyek pengadaan server bersama MediTech luar biasa. Infrastruktur kami kini stabil untuk mendukung SIMRS 24 jam, downtime hampir nol. Tim mereka sangat profesional.', 'rating' => 5, 'avatar' => 'https://randomuser.me/api/portraits/men/22.jpg', 'is_active' => true, 'order' => 1],
            ['name' => 'Rina Kusuma', 'position' => 'Kepala Instalasi SIMRS', 'company' => 'RS Pelita Sehat', 'content' => 'NusaMedika mengubah cara kami bekerja. Sebagai open source, kami bebas mengkustomisasi tanpa vendor lock-in, dan tim Maintenance MediTech selalu siap membantu.', 'rating' => 5, 'avatar' => 'https://randomuser.me/api/portraits/women/26.jpg', 'is_active' => true, 'order' => 2],
            ['name' => 'Budi Santoso', 'position' => 'Manager IT', 'company' => 'RSUD Harapan Bangsa', 'content' => 'Dashboard AI NusaAnalytics memberikan insight yang belum pernah kami miliki — prediksi okupansi dan deteksi dini sangat membantu pengambilan keputusan.', 'rating' => 5, 'avatar' => 'https://randomuser.me/api/portraits/men/41.jpg', 'is_active' => true, 'order' => 3],
        ];
        foreach ($testimonials as $test) {
            Testimonial::create($test);
        }

        // 10. Gallery
        $galleries = [
            ['title' => 'Server Room dan Data Center RS', 'image' => 'https://images.unsplash.com/photo-1558494949-ef010cbdcc31?w=900&q=80', 'is_active' => true, 'order' => 1],
            ['title' => 'Instalasi Rack & Server', 'image' => 'https://images.unsplash.com/photo-1531297484001-80022131f5a1?w=900&q=80', 'is_active' => true, 'order' => 2],
            ['title' => 'Pelatihan NusaMedika untuk Tenaga Medis', 'image' => 'https://images.unsplash.com/photo-1550831107-1553da8c8464?w=900&q=80', 'is_active' => true, 'order' => 3],
            ['title' => 'Rekam Medis Elektronik di Poliklinik', 'image' => 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?w=900&q=80', 'is_active' => true, 'order' => 4],
            ['title' => 'Dashboard AI NusaAnalytics', 'image' => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=900&q=80', 'is_active' => true, 'order' => 5],
            ['title' => 'Tim Engineering MediTech', 'image' => 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?w=900&q=80', 'is_active' => true, 'order' => 6],
            ['title' => 'Server Room dengan Standar Enterprise', 'image' => 'https://images.unsplash.com/photo-1504384308090-c894fdcc538d?w=900&q=80', 'is_active' => true, 'order' => 7],
            ['title' => 'Implementasi SIMRS', 'image' => 'https://images.unsplash.com/photo-1586773860418-d37222d8fce3?w=900&q=80', 'is_active' => true, 'order' => 8],
        ];
        foreach ($galleries as $gal) {
            Gallery::create($gal);
        }

        // 11. Videos
        $videos = [
            ['title' => 'Demo Penggunaan NusaMedika RME', 'youtube_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ', 'is_active' => true, 'order' => 1],
            ['title' => 'Infrastruktur Server RME/SIMRS', 'youtube_url' => 'https://www.youtube.com/watch?v=jNQXAC9IVRw', 'is_active' => true, 'order' => 2],
        ];
        foreach ($videos as $vid) {
            Video::create($vid);
        }

        // 12. Articles
        $articles = [
            [
                'title' => 'Mengenal NusaMedika: RME Open Source untuk SIMRS Indonesia',
                'slug' => 'mengenal-nusamedika-rme-open-source',
                'category' => 'RME & SIMRS',
                'excerpt' => 'Kenali Rekam Medis Elektronik open source dari MediTech — fitur, arsitektur, dan mengapa open source penting untuk rumah sakit Indonesia.',
                'content' => '<p>NusaMedika adalah Rekam Medis Elektronik (RME) open source yang dikembangkan oleh MediTech untuk memenuhi kebutuhan SIMRS rumah sakit di Indonesia.</p><h3>Mengapa Open Source?</h3><p>Dengan lisensi open source, rumah sakit bebas menggunakan, mempelajari, dan mengkustomisasi NusaMedika tanpa ketergantungan vendor. Biaya lisensi dapat dialokasikan ulang untuk layanan dan maintenance.</p><h3>Modul Utama</h3><p>NusaMedika mencakup pendaftaran pasien, rekam medis, farmasi, laboratorium, radiologi, antrian, billing, dan pelaporan — parameterisasi sesuai regulasi Kemenkes.</p>',
                'image' => 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?w=900&q=80',
                'author' => 'dr. Andi Pratama',
                'is_published' => true,
                'published_at' => '2026-08-25 09:00:00'
            ],
            [
                'title' => '7 Standar Pengadaan Server RME/SIMRS yang Wajib Anda Ketahui',
                'slug' => 'standar-pengadaan-server-rme-simrs',
                'category' => 'Server',
                'excerpt' => 'Ketersediaan 99,9%, keamanan data pasien, dan dukungan SIMRS — inilah standar infrastruktur server fasilitas kesehatan.', 'content' => '<p>Pengadaan server RME/SIMRS bukan sekadar membeli mesin tercepat. Ada standar khusus yang harus dipenuhi agar data pasien aman dan SIMRS berjalan andal.</p><h3>Redundansi & Ketersediaan</h3><p>Cluster server dengan failover, storage berbasis RAID, serta UPS/Genset dan backup daya memastikan layanan tetap berjalan saat gangguan.</p><h3>Backup & Keamanan Data</h3><p>Strategi backup 3-2-1, enkripsi data pasien, serta kontrol akses untuk melindungi data kesehatan sesuai regulasi.</p><h3>Monitoring</h3><p>Server monitoring 24/7 dengan alert dini agar masalah terdeteksi sebelum mengganggu layanan.</p>',
                'image' => 'https://images.unsplash.com/photo-1558494949-ef010cbdcc31?w=900&q=80',
                'author' => 'Yoga Mahendra',
                'is_published' => true,
                'published_at' => '2026-07-18 10:30:00'
            ],
            [
                'title' => 'Bagaimana AI Membantu Analisa Data Rumah Sakit',
                'slug' => 'ai-analisa-data-rumah-sakit',
                'category' => 'AI & Data',
                'excerpt' => 'Dari prediksi okupansi hingga deteksi dini, begini kecerdasan buatan mengubah pengambilan keputusan di fasilitas kesehatan.', 'content' => '<p>Rumah sakit menghasilkan data dalam jumlah yang sangat besar: rekam medis, laboratorium, radiologi, hingga data operasional. AI mengubah data tersebut menjadi keputusan.</p><h3>Prediksi Kapasitas & Okupansi</h3><p>Model machine learning memprediksi tingkat hunian dan kebutuhan tempat tidur berdasarkan tren historis dan musiman.</p><h3>Deteksi Dini</h3><p>Analisa data laboratorium dan riwayat pasien membantu deteksi dini risiko seperti sepsis dan readmission.</p><h3>Optimasi Stok Farmasi</h3><p>Prediksi kebutuhan stok obat berdasarkan pola konsumsi mengurangi kadaluarsa dan kekurangan stok.</p>',
                'image' => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=900&q=80',
                'author' => 'Karina Maharani',
                'is_published' => true,
                'published_at' => '2026-06-30 14:00:00'
            ],
        ];
        foreach ($articles as $art) {
            Article::create($art);
        }

        // 13. Contact Info
        $contactInfo = [
            ['key' => 'address', 'value' => 'Gedung MediTech, Jl. Teknologi Nusantara No. 88, Kelapa Gading, Jakarta Utara 14240'],
            ['key' => 'email', 'value' => 'halo@meditech.id'],
            ['key' => 'phone', 'value' => '+62 21 1234 5678'],
            ['key' => 'google_maps_embed', 'value' => '<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.529004452936!2d106.85719831477197!3d-6.213012695490989!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f4fbe54247d3%3A0xd3ba1d46e13a4aa3!2sJakarta!5e0!3m2!1sen!2sid!4v1680000000000!5m2!1sen!2sid" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>']
        ];
        foreach ($contactInfo as $info) {
            ContactInfo::updateOrCreate(['key' => $info['key']], ['value' => $info['value']]);
        }

        // 14. Social Links
        $socials = [
            ['platform' => 'Facebook', 'url' => 'https://facebook.com', 'icon' => 'fab fa-facebook-f', 'is_active' => true, 'order' => 1],
            ['platform' => 'Instagram', 'url' => 'https://instagram.com', 'icon' => 'fab fa-instagram', 'is_active' => true, 'order' => 2],
            ['platform' => 'LinkedIn', 'url' => 'https://linkedin.com', 'icon' => 'fab fa-linkedin-in', 'is_active' => true, 'order' => 3],
            ['platform' => 'GitHub', 'url' => 'https://github.com/DodhyKss/NusaMedika', 'icon' => 'fab fa-github', 'is_active' => true, 'order' => 4],
            ['platform' => 'YouTube', 'url' => 'https://youtube.com', 'icon' => 'fab fa-youtube', 'is_active' => true, 'order' => 5],
        ];
        foreach ($socials as $soc) {
            SocialLink::create($soc);
        }

        // 15. Footer Sections
        FooterSection::create([
            'title' => 'Layanan',
            'type' => 'links',
            'content' => [
                ['label' => 'Pengadaan Server RME/SIMRS', 'url' => '#services'],
                ['label' => 'RME NusaMedika', 'url' => '#nusamedika'],
                ['label' => 'AI Analisa Data', 'url' => '#services'],
                ['label' => 'Maintenance SIMRS', 'url' => '#services'],
            ],
            'is_active' => true,
            'order' => 1
        ]);
        FooterSection::create([
            'title' => 'Perusahaan',
            'type' => 'links',
            'content' => [
                ['label' => 'Tentang Kami', 'url' => '#about'],
                ['label' => 'Proyek Kami', 'url' => '#portfolio'],
                ['label' => 'Dokumentasi NusaMedika', 'url' => '/docs'],
                ['label' => 'Artikel', 'url' => '#articles'],
            ],
            'is_active' => true,
            'order' => 2
        ]);
        FooterSection::create([
            'title' => 'Kontak Kami',
            'type' => 'contact',
            'content' => ['auto' => 'true'],
            'is_active' => true,
            'order' => 3
        ]);

        // 16. Packages (Open Source + Implementasi + SaaS + AI + Enterprise)
        $packages = [
            ['title' => 'NusaMedika Community Edition', 'category' => 'Open Source', 'price' => 'Gratis (Open Source)', 'description' => 'RME NusaMedika versi open source yang dapat diunduh, digunakan, dan dikustomisasi bebas. Termasuk dokumentasi dan komunitas GitHub.', 'image' => 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?w=900&q=80', 'order' => 1, 'is_active' => true],
            ['title' => 'Implementasi + Migrasi NusaMedika', 'category' => 'Implementasi', 'price' => 'Rp 15.000.000 / sekali', 'description' => 'Instalasi server, migrasi data SIMRS lama, konfigurasi modul, dan training untuk tenaga medis & admin.', 'image' => 'https://images.unsplash.com/photo-1586773860418-d37222d8fce3?w=900&q=80', 'order' => 2, 'is_active' => true],
            ['title' => 'Managed Server Service', 'category' => 'Implementasi', 'price' => 'Rp 2.500.000 / bulan', 'description' => 'Pengadaan + monitoring server RME/SIMRS 24/7, maintenance hosting, backup, dan laporan SLA berkala.', 'image' => 'https://images.unsplash.com/photo-1558494949-ef010cbdcc31?w=900&q=80', 'order' => 3, 'is_active' => true],
            ['title' => 'NusaMedika Cloud SaaS', 'category' => 'SaaS', 'price' => 'Rp 1.900.000 / bulan', 'description' => 'RME NusaMedika sebagai layanan cloud managed: server, backup, keamanan, dan pembaruan otomatis.', 'image' => 'https://images.unsplash.com/photo-1451187580459-43490279c0fa?w=900&q=80', 'order' => 4, 'is_active' => true],
            ['title' => 'NusaAnalytics AI Module', 'category' => 'AI & Analitik', 'price' => 'Rp 3.500.000 / bulan', 'description' => 'Modul AI analisa data rumah sakit: prediksi okupansi, deteksi dini, optimasi stok, dan laporan pilar otomatis.', 'image' => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=900&q=80', 'order' => 5, 'is_active' => true],
            ['title' => 'NusaMedika Enterprise Suite', 'category' => 'Enterprise', 'price' => 'Custom', 'description' => 'Solusi komprehensif: pengadaan server, RME, AI, integrasi BPJS/SISRUTE, SLA prioritas, dan dedicated support 24/7 multi-rumah sakit.', 'image' => 'https://images.unsplash.com/photo-1504384308090-c894fdcc538d?w=900&q=80', 'order' => 6, 'is_active' => true],
        ];
        foreach ($packages as $pkg) {
            Package::create($pkg);
        }

        // 17. Partners
        $partners = [
            'Cisco', 'MikroTik', 'Ubiquiti', 'Huawei', 'Kemenkes RI', 'BPJS Kesehatan', 'PERSI', 'RS Cipto',
        ];
        foreach ($partners as $index => $partner) {
            Partner::create([
                'name' => $partner,
                'logo' => 'https://via.placeholder.com/200x100/0d9488/ffffff?text=' . urlencode($partner),
                'url' => '#',
                'order' => $index + 1,
                'is_active' => true,
            ]);
        }
    }
}