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

        // 2. Site Settings (Open Source Health Apps Documentation Theme)
        $defaultSettings = [
            ['group' => 'general', 'key' => 'company_name', 'value' => 'MediTech'],
            ['group' => 'general', 'key' => 'whatsapp_number', 'value' => '6281234567890'],
            ['group' => 'general', 'key' => 'footer_description', 'value' => 'MediTech adalah organisasi yang bergerak di bidang pengembangan aplikasi kesehatan open source. Kami menyediakan dokumentasi lengkap untuk aplikasi-aplikasi kesehatan open source yang kami kembangkan, termasuk SIMRS NusaMedika. Bergabunglah dengan komunitas kami untuk membangun ekosistem kesehatan digital yang lebih baik.'],
            ['group' => 'appearance', 'key' => 'primary_color', 'value' => '#0d9488'],
            ['group' => 'appearance', 'key' => 'secondary_color', 'value' => '#059669'],
            ['group' => 'appearance', 'key' => 'font_family', 'value' => 'Poppins'],
            ['group' => 'appearance', 'key' => 'navbar_color', 'value' => 'rgba(255, 255, 255, 0.85)'],
            ['group' => 'appearance', 'key' => 'navbar_text_color', 'value' => '#134e4a'],
            ['group' => 'appearance', 'key' => 'card_color', 'value' => '#ffffff'],
            ['group' => 'appearance', 'key' => 'card_text_color', 'value' => '#1f2937'],
            ['group' => 'appearance', 'key' => 'footer_color', 'value' => '#042f2e'],
            ['group' => 'appearance', 'key' => 'footer_text_color', 'value' => '#f0fdfa'],
            ['group' => 'appearance', 'key' => 'nav_cta_text', 'value' => 'Coba Demo'],
            ['group' => 'appearance', 'key' => 'nav_cta_url', 'value' => 'https://firebrick-dunlin-257182.hostingersite.com/'],
            ['group' => 'seo', 'key' => 'meta_title', 'value' => 'MediTech - Dokumentasi Aplikasi Kesehatan Open Source'],
            ['group' => 'seo', 'key' => 'meta_description', 'value' => 'MediTech menyediakan dokumentasi lengkap untuk aplikasi kesehatan open source termasuk SIMRS NusaMedika. Pelajari, gunakan, dan kontribusi.'],
        ];
        foreach ($defaultSettings as $setting) {
            SiteSetting::updateOrCreate(['group' => $setting['group'], 'key' => $setting['key']], ['value' => $setting['value']]);
        }

        // 3. Navbar
        $navs = [
            ['label' => 'Beranda', 'url' => '#home', 'is_active' => true, 'order' => 1],
            ['label' => 'Aplikasi', 'url' => '#apps', 'is_active' => true, 'order' => 2],
            ['label' => 'NusaMedika', 'url' => '#nusamedika', 'is_active' => true, 'order' => 3],
            ['label' => 'Tentang', 'url' => '#about', 'is_active' => true, 'order' => 4],
            ['label' => 'Dokumentasi', 'url' => '/docs', 'is_active' => true, 'order' => 5],
            ['label' => 'Kontak', 'url' => '#contact', 'is_active' => true, 'order' => 6],
        ];
        foreach ($navs as $nav) {
            NavbarItem::create($nav);
        }

        // 4. Hero Slides (Open Source Health Apps Focus)
        HeroSlide::create([
            'title' => 'Dokumentasi Aplikasi Kesehatan Open Source',
            'subtitle' => 'Pelajari, gunakan, dan kontribusi aplikasi kesehatan open source yang kami kembangkan. Dokumentasi lengkap untuk implementasi di fasilitas kesehatan Anda.',
            'button_text' => 'Coba Demo',
            'button_url' => 'https://firebrick-dunlin-257182.hostingersite.com/',
            'background_image' => 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?w=1920&q=80',
            'overlay_opacity' => 55,
            'is_active' => true,
            'order' => 1
        ]);
        HeroSlide::create([
            'title' => 'SIMRS NusaMedika — Rekam Medis Elektronik Open Source',
            'subtitle' => 'Aplikasi SIMRS lengkap berbasis web: pendaftaran pasien, rekam medis, farmasi, billing, dan laporan. Gratis digunakan dan sesuai regulasi Kemenkes.',
            'button_text' => 'Pelajari NusaMedika',
            'button_url' => '#nusamedika',
            'background_image' => 'https://images.unsplash.com/photo-1586773860418-d37222d8fce3?w=1920&q=80',
            'overlay_opacity' => 55,
            'is_active' => true,
            'order' => 2
        ]);
        HeroSlide::create([
            'title' => 'Berkontribusi untuk Kesehatan Digital Indonesia',
            'subtitle' => 'Kami percaya pada kekuatan open source. Bergabunglah dengan komunitas kami untuk mengembangkan aplikasi kesehatan yang lebih baik.',
            'button_text' => 'Mulai Berkontribusi',
            'button_url' => '/docs/kontribusi',
            'background_image' => 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?w=1920&q=80',
            'overlay_opacity' => 55,
            'is_active' => true,
            'order' => 3
        ]);

        // 5. About Section
        AboutSection::create([
            'subtitle' => 'Tentang MediTech',
            'title' => 'Membangun Ekosistem Kesehatan Digital Open Source',
            'description' => "MediTech adalah organisasi teknologi yang berkomitmen mengembangkan aplikasi kesehatan open source untuk rumah sakit dan fasilitas kesehatan di Indonesia.\n\nKami percaya bahwa akses terhadap teknologi kesehatan yang berkualitas tidak boleh dibatasi oleh biaya lisensi yang mahal. Melalui pendekatan open source, kami memastikan setiap rumah sakit dapat menggunakan, mengkustomisasi, dan berkontribusi pada pengembangan aplikasi kesehatan.\n\nSaat ini kami fokus pada pengembangan SIMRS NusaMedika — Rekam Medis Elektronik lengkap yang telah digunakan oleh puluhan rumah sakit di Indonesia.",
            'image' => 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?w=900&q=80',
            'stats' => [
                ['value' => '50+', 'label' => 'RS Menggunakan NusaMedika'],
                ['value' => '100%', 'label' => 'Open Source & Gratis'],
                ['value' => '15+', 'label' => 'Modul Lengkap'],
                ['value' => '100%', 'label' => 'Data Milik RS'],
            ]
        ]);

        // 6. Services (Open Source Health Apps)
        $services = [
            ['title' => 'SIMRS NusaMedika', 'description' => 'Rekam Medis Elektronik open source untuk rumah sakit: pendaftaran pasien, rekam medis, resep, farmasi, antrian, billing, dan laporan — gratis digunakan.', 'icon' => 'fas fa-file-medical', 'is_active' => true, 'order' => 1],
            ['title' => 'Dokumentasi Lengkap', 'description' => 'Panduan instalasi, konfigurasi, penggunaan, dan integrasi untuk setiap aplikasi kesehatan open source yang kami kembangkan.', 'icon' => 'fas fa-book-open', 'is_active' => true, 'order' => 2],
            ['title' => 'Komunitas Open Source', 'description' => 'Bergabung dengan komunitas pengembang dan pengguna untuk berbagi pengalaman, melaporkan bug, dan berkontribusi pada pengembangan.', 'icon' => 'fas fa-users', 'is_active' => true, 'order' => 3],
            ['title' => 'Integrasi BPJS & SISRUTE', 'description' => 'Dokumentasi integrasi dengan sistem BPJS Kesehatan dan SISRUTE untuk rujukan antar fasilitas kesehatan.', 'icon' => 'fas fa-plug', 'is_active' => true, 'order' => 4],
            ['title' => 'API & Ekstensi', 'description' => 'Dokumentasi API untuk integrasi dengan sistem lain, serta panduan pengembangan modul dan plugin tambahan.', 'icon' => 'fas fa-code', 'is_active' => true, 'order' => 5],
            ['title' => 'Kontribusi & Pengembangan', 'description' => 'Panduan untuk berkontribusi pada proyek open source kami: fork, branch, pull request, dan proses review kode.', 'icon' => 'fas fa-code-branch', 'is_active' => true, 'order' => 6],
        ];
        foreach ($services as $svc) {
            Service::create($svc);
        }

        // 7. Portfolio (Hanya Aplikasi Kesehatan Open Source)
        $portfolios = [
            ['title' => 'NusaMedika RME Open Source', 'category' => 'SIMRS', 'description' => 'Aplikasi SIMRS berbasis web dengan manajemen pasien, pendaftaran rawat jalan/inap/IGD, EMR dinamis, dan master data. Tersedia di GitHub.', 'image' => 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?w=900&q=80', 'url' => 'https://github.com/DodhyKss/NusaMedika', 'is_active' => true, 'order' => 1],
            ['title' => 'Dokumentasi NusaMedika', 'category' => 'Dokumentasi', 'description' => 'Panduan lengkap instalasi, konfigurasi, dan penggunaan NusaMedika untuk rumah sakit dan tim implementasi.', 'image' => 'https://images.unsplash.com/photo-1586773860418-d37222d8fce3?w=900&q=80', 'url' => '/docs', 'is_active' => true, 'order' => 2],
            ['title' => 'Integrasi BPJS & SISRUTE', 'category' => 'Integrasi', 'description' => 'Modul integrasi dengan BPJS Kesehatan untuk pembuatan SEP otomatis dan SISRUTE untuk rujukan digital.', 'image' => 'https://images.unsplash.com/photo-1451187580459-43490279c0fa?w=900&q=80', 'url' => '/docs/integrasi-bpjs', 'is_active' => true, 'order' => 3],
        ];
        foreach ($portfolios as $port) {
            PortfolioItem::create($port);
        }

        // 8. Team
        $team = [
            ['name' => 'Rizky Firmansyah, ST', 'position' => 'Founder & Lead Developer', 'bio' => 'Pendiri MediTech dengan pengalaman dalam pengembangan aplikasi kesehatan open source dan digitalisasi rumah sakit.', 'photo' => 'https://randomuser.me/api/portraits/men/32.jpg', 'social_links' => ['linkedin' => '#', 'github' => '#'], 'is_active' => true, 'order' => 1],
            ['name' => 'dr. Andi Pratama, M.Kes', 'position' => 'Medical Informatics Advisor', 'bio' => 'Dokter dan pakar informatika kesehatan, memimpin desain klinis NusaMedika dan kepatuhan regulasi.', 'photo' => 'https://randomuser.me/api/portraits/men/45.jpg', 'social_links' => ['linkedin' => '#'], 'is_active' => true, 'order' => 2],
            ['name' => 'Sarah Wijaya, S.T., M.Sc.', 'position' => 'Lead Engineer & Maintainer', 'bio' => 'Lead engineer dan maintainer utama NusaMedika. Fokus pada arsitektur, keamanan data, dan open source community.', 'photo' => 'https://randomuser.me/api/portraits/women/44.jpg', 'social_links' => ['linkedin' => '#', 'github' => '#'], 'is_active' => true, 'order' => 3],
            ['name' => 'Dewi Anggraini, SKm', 'position' => 'Community Manager', 'bio' => 'Mengelola komunitas open source dan koordinasi kontributor untuk pengembangan aplikasi kesehatan.', 'photo' => 'https://randomuser.me/api/portraits/women/68.jpg', 'social_links' => ['linkedin' => '#', 'twitter' => '#'], 'is_active' => true, 'order' => 4],
        ];
        foreach ($team as $member) {
            TeamMember::create($member);
        }

        // 9. Testimonials
        $testimonials = [
            ['name' => 'dr. Hendra Gunawan', 'position' => 'Direktur', 'company' => 'RS Citra Husada', 'content' => 'NusaMedika membantu kami meng数字化 rekam medis tanpa biaya lisensi yang mahal. Dokumentasi yang lengkap memudahkan tim IT kami dalam implementasi.', 'rating' => 5, 'avatar' => 'https://randomuser.me/api/portraits/men/22.jpg', 'is_active' => true, 'order' => 1],
            ['name' => 'Rina Kusuma', 'position' => 'Kepala Instalasi SIMRS', 'company' => 'RS Pelita Sehat', 'content' => 'Sebagai open source, kami bebas mengkustomisasi NusaMedika sesuai kebutuhan. Komunitas yang aktif sangat membantu ketika kami menghadapi masalah.', 'rating' => 5, 'avatar' => 'https://randomuser.me/api/portraits/women/26.jpg', 'is_active' => true, 'order' => 2],
            ['name' => 'Budi Santoso', 'position' => 'Manager IT', 'company' => 'RSUD Harapan Bangsa', 'content' => 'Dokumentasi NusaMedika sangat lengkap dan mudah diikuti. Tim kami berhasil melakukan implementasi dalam waktu singkat.', 'rating' => 5, 'avatar' => 'https://randomuser.me/api/portraits/men/41.jpg', 'is_active' => true, 'order' => 3],
        ];
        foreach ($testimonials as $test) {
            Testimonial::create($test);
        }

        // 10. Gallery
        $galleries = [
            ['title' => 'NusaMedika — Dashboard Utama', 'image' => 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?w=900&q=80', 'is_active' => true, 'order' => 1],
            ['title' => 'Modul Pendaftaran Pasien', 'image' => 'https://images.unsplash.com/photo-1586773860418-d37222d8fce3?w=900&q=80', 'is_active' => true, 'order' => 2],
            ['title' => 'Rekam Medis Elektronik (SOAP)', 'image' => 'https://images.unsplash.com/photo-1550831107-1553da8c8464?w=900&q=80', 'is_active' => true, 'order' => 3],
            ['title' => 'Modul Farmasi & Resep', 'image' => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=900&q=80', 'is_active' => true, 'order' => 4],
            ['title' => 'Tim Pengembang Open Source', 'image' => 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?w=900&q=80', 'is_active' => true, 'order' => 5],
        ];
        foreach ($galleries as $gal) {
            Gallery::create($gal);
        }

        // 11. Videos
        $videos = [
            ['title' => 'Demo Penggunaan NusaMedika RME', 'youtube_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ', 'is_active' => true, 'order' => 1],
            ['title' => 'Panduan Instalasi NusaMedika', 'youtube_url' => 'https://www.youtube.com/watch?v=jNQXAC9IVRw', 'is_active' => true, 'order' => 2],
        ];
        foreach ($videos as $vid) {
            Video::create($vid);
        }

        // 12. Articles (Fokus Open Source & Kesehatan)
        $articles = [
            [
                'title' => 'Mengenal NusaMedika: RME Open Source untuk SIMRS Indonesia',
                'slug' => 'mengenal-nusamedika-rme-open-source',
                'category' => 'Aplikasi Kesehatan',
                'excerpt' => 'Kenali Rekam Medis Elektronik open source untuk SIMRS — fitur, arsitektur, dan mengapa open source penting untuk rumah sakit Indonesia.',
                'content' => '<p>NusaMedika adalah Rekam Medis Elektronik (RME) open source yang dikembangkan untuk memenuhi kebutuhan SIMRS rumah sakit di Indonesia.</p><h3>Mengapa Open Source?</h3><p>Dengan lisensi open source, rumah sakit bebas menggunakan, mempelajari, dan mengkustomisasi NusaMedika tanpa ketergantungan vendor. Biaya lisensi dapat dialokasikan ulang untuk layanan dan maintenance.</p><h3>Modul Utama</h3><p>NusaMedika mencakup pendaftaran pasien, rekam medis, farmasi, laboratorium, radiologi, antrian, billing, dan pelaporan — parameterisasi sesuai regulasi Kemenkes.</p>',
                'image' => 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?w=900&q=80',
                'author' => 'dr. Andi Pratama',
                'is_published' => true,
                'published_at' => '2026-08-25 09:00:00'
            ],
            [
                'title' => 'Cara Berkontribusi pada Proyek Open Source Kesehatan',
                'slug' => 'berkontribusi-proyek-open-source-kesehatan',
                'category' => 'Komunitas',
                'excerpt' => 'Panduan lengkap untuk mulai berkontribusi pada proyek open source kesehatan: fork, branch, pull request, dan proses review kode.',
                'content' => '<p>Berkontribusi pada proyek open source kesehatan adalah cara yang baik untuk memberikan dampak positif bagi masyarakat.</p><h3>Memulai</h3><p>Fork repository di GitHub, buat branch baru untuk fitur atau perbaikan yang ingin Anda kembangkan.</p><h3>Pull Request</h3><p>Setelah selesai, buat pull request dengan deskripsi yang jelas. Tim reviewer akan mengecek kode Anda.</p><h3>Kode Etik</h3><p>Ikuti kode etik kontribusi yang telah ditetapkan untuk menjaga kualitas dan keamanan kode.</p>',
                'image' => 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?w=900&q=80',
                'author' => 'Sarah Wijaya',
                'is_published' => true,
                'published_at' => '2026-07-18 10:30:00'
            ],
            [
                'title' => 'Panduan Instalasi NusaMedika dengan Docker',
                'slug' => 'panduan-instalasi-nusamedika-docker',
                'category' => 'Tutorial',
                'excerpt' => 'Langkah demi langkah menginstal NusaMedika menggunakan Docker Compose untuk pengembangan dan produksi.',
                'content' => '<p>Docker memudahkan instalasi NusaMedika tanpa perlu mengkonfigurasi server secara manual.</p><h3>Prasyarat</h3><p>Pastikan Docker dan Docker Compose terinstall di sistem Anda.</p><h3>Langkah Instalasi</h3><p>Clone repository, jalankan docker compose, dan lakukan migrasi database. Lihat dokumentasi lengkap untuk detail lebih lanjut.</p>',
                'image' => 'https://images.unsplash.com/photo-1586773860418-d37222d8fce3?w=900&q=80',
                'author' => 'Sarah Wijaya',
                'is_published' => true,
                'published_at' => '2026-06-30 14:00:00'
            ],
        ];
        foreach ($articles as $art) {
            Article::create($art);
        }

        // 13. Contact Info
        $contactInfo = [
            ['key' => 'address', 'value' => 'MediTech Open Source Community'],
            ['key' => 'email', 'value' => 'hello@meditech.id'],
            ['key' => 'phone', 'value' => '+62 812 3456 7890'],
            ['key' => 'google_maps_embed', 'value' => '<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.529004452936!2d106.85719831477197!3d-6.213012695490989!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f4fbe54247d3%3A0xd3ba1d46e13a4aa3!2sJakarta!5e0!3m2!1sen!2sid!4v1680000000000!5m2!1sen!2sid" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>']
        ];
        foreach ($contactInfo as $info) {
            ContactInfo::updateOrCreate(['key' => $info['key']], ['value' => $info['value']]);
        }

        // 14. Social Links
        $socials = [
            ['platform' => 'GitHub', 'url' => 'https://github.com/DodhyKss/NusaMedika', 'icon' => 'fab fa-github', 'is_active' => true, 'order' => 1],
            ['platform' => 'Instagram', 'url' => 'https://instagram.com', 'icon' => 'fab fa-instagram', 'is_active' => true, 'order' => 2],
            ['platform' => 'LinkedIn', 'url' => 'https://linkedin.com', 'icon' => 'fab fa-linkedin-in', 'is_active' => true, 'order' => 3],
            ['platform' => 'YouTube', 'url' => 'https://youtube.com', 'icon' => 'fab fa-youtube', 'is_active' => true, 'order' => 4],
        ];
        foreach ($socials as $soc) {
            SocialLink::create($soc);
        }

        // 15. Footer Sections
        FooterSection::create([
            'title' => 'Aplikasi',
            'type' => 'links',
            'content' => [
                ['label' => 'SIMRS NusaMedika', 'url' => '#nusamedika'],
                ['label' => 'Dokumentasi', 'url' => '/docs'],
                ['label' => 'GitHub', 'url' => 'https://github.com/DodhyKss/NusaMedika'],
                ['label' => 'Kontribusi', 'url' => '/docs/kontribusi'],
            ],
            'is_active' => true,
            'order' => 1
        ]);
        FooterSection::create([
            'title' => 'Dokumentasi',
            'type' => 'links',
            'content' => [
                ['label' => 'Pengenalan', 'url' => '/docs/pengenalan'],
                ['label' => 'Instalasi', 'url' => '/docs/instalasi'],
                ['label' => 'Fitur Utama', 'url' => '/docs/fitur'],
                ['label' => 'Arsitektur', 'url' => '/docs/arsitektur'],
            ],
            'is_active' => true,
            'order' => 2
        ]);
        FooterSection::create([
            'title' => 'Kontak',
            'type' => 'contact',
            'content' => ['auto' => 'true'],
            'is_active' => true,
            'order' => 3
        ]);

        // 16. Packages (Open Source Apps Saja)
        $packages = [
            ['title' => 'NusaMedika Community Edition', 'category' => 'Open Source', 'price' => 'Gratis', 'description' => 'Rekam Medis Elektronik open source yang dapat diunduh, digunakan, dan dikustomisasi bebas. Termasuk dokumentasi lengkap dan komunitas GitHub.', 'image' => 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?w=900&q=80', 'order' => 1, 'is_active' => true],
            ['title' => 'Dokumentasi Lengkap', 'category' => 'Dokumentasi', 'price' => 'Gratis', 'description' => 'Panduan instalasi, konfigurasi, penggunaan, integrasi BPJS, API, dan kontribusi untuk NusaMedika.', 'image' => 'https://images.unsplash.com/photo-1586773860418-d37222d8fce3?w=900&q=80', 'order' => 2, 'is_active' => true],
            ['title' => 'Komunitas & Support', 'category' => 'Komunitas', 'price' => 'Gratis', 'description' => 'Akses ke komunitas open source untuk diskusi, troubleshooting, dan berbagi pengalaman dengan pengguna lain.', 'image' => 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?w=900&q=80', 'order' => 3, 'is_active' => true],
        ];
        foreach ($packages as $pkg) {
            Package::create($pkg);
        }

        // 17. Partners
        $partners = [
            'Kemenkes RI', 'BPJS Kesehatan', 'PERSI', 'GitHub', 'Docker', 'Laravel',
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
