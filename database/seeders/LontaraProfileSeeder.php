<?php

namespace Database\Seeders;

use App\Models\AboutSection;
use App\Models\FooterSection;
use App\Models\HeroSlide;
use App\Models\NavbarItem;
use App\Models\PortfolioItem;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Models\TeamMember;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LontaraProfileSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            // Defaults are a one-time installation, so later CMS renames/deletions stay intact.
            if (SiteSetting::get('lontara_profile_initialized') === '1') {
                return;
            }

            foreach (config('company.settings') as $group => $settings) {
                foreach ($settings as $key => $value) {
                    SiteSetting::firstOrCreate(['key' => $key], ['group' => $group, 'value' => $value]);
                }
            }

            foreach (config('company.navigation') as $index => $item) {
                NavbarItem::firstOrCreate(['url' => $item['url'], 'parent_id' => null], $item + ['order' => $index + 1, 'is_active' => true]);
            }

            HeroSlide::firstOrCreate(['title' => config('company.hero.title')], config('company.hero'));
            AboutSection::firstOrCreate(['title' => config('company.about.title')], config('company.about'));

            foreach (config('company.services') as $index => $service) {
                Service::firstOrCreate(['title' => $service['title']], $service + ['order' => $index + 1, 'is_active' => true]);
            }

            foreach (config('company.products') as $index => $product) {
                PortfolioItem::firstOrCreate(['title' => $product['title']], $product + ['order' => $index + 1, 'is_active' => true]);
            }

            foreach (config('company.leadership') as $index => $leader) {
                TeamMember::firstOrCreate(['position' => $leader['position']], $leader + ['order' => $index + 1, 'is_active' => true]);
            }

            FooterSection::firstOrCreate(['title' => 'Perusahaan'], [
                'type' => 'links',
                'content' => [
                    ['label' => 'Tentang Lontara', 'url' => '/#about'],
                    ['label' => 'Layanan', 'url' => '/#services'],
                    ['label' => 'Struktur organisasi', 'url' => '/#organization'],
                    ['label' => 'Hubungi kami', 'url' => '/#contact'],
                ],
                'order' => 1,
                'is_active' => true,
            ]);

            FooterSection::firstOrCreate(['title' => 'Produk'], [
                'type' => 'links',
                'content' => array_map(fn (array $product): array => [
                    'label' => $product['title'],
                    'url' => '/#product-'.strtolower($product['title']),
                ], config('company.products')),
                'order' => 2,
                'is_active' => true,
            ]);

            SiteSetting::updateOrCreate(['key' => 'lontara_profile_initialized'], [
                'group' => 'system',
                'value' => '1',
            ]);
        });
    }

    public function retireDemoContent(): void
    {
        // Keep previous records available in the CMS; only hide recognized demo entries.
        $demoRecords = [
            'hero_slides' => ['title', [
                'Dokumentasi Aplikasi Kesehatan Open Source',
                'SIMRS NusaMedika — Rekam Medis Elektronik Open Source',
                'Berkontribusi untuk Kesehatan Digital Indonesia',
            ]],
            'about_sections' => ['title', ['Membangun Ekosistem Kesehatan Digital Open Source']],
            'services' => ['title', [
                'SIMRS NusaMedika', 'Dokumentasi Lengkap', 'Komunitas Open Source',
                'Integrasi BPJS & SISRUTE', 'API & Ekstensi', 'Kontribusi & Pengembangan',
            ]],
            'portfolio_items' => ['title', ['NusaMedika RME Open Source', 'Dokumentasi NusaMedika', 'Integrasi BPJS & SISRUTE']],
            'team_members' => ['name', ['Rizky Firmansyah, ST', 'dr. Andi Pratama, M.Kes', 'Sarah Wijaya, S.T., M.Sc.', 'Dewi Anggraini, SKm']],
            'footer_sections' => ['title', ['Aplikasi', 'Dokumentasi']],
        ];

        foreach ($demoRecords as $table => [$column, $values]) {
            DB::table($table)->whereIn($column, $values)->where('is_active', true)->update(['is_active' => false, 'updated_at' => now()]);
        }

        DB::table('articles')->whereIn('slug', [
            'mengenal-nusamedika-rme-open-source',
            'berkontribusi-proyek-open-source-kesehatan',
            'panduan-instalasi-nusamedika-docker',
        ])->whereIn('author', ['dr. Andi Pratama', 'Sarah Wijaya'])
            ->update(['is_published' => false, 'updated_at' => now()]);

        foreach ([['Aplikasi', '#apps'], ['NusaMedika', '#nusamedika'], ['Dokumentasi', '/docs']] as [$label, $url]) {
            NavbarItem::where('label', $label)->where('url', $url)->update(['is_active' => false]);
        }
        NavbarItem::where('label', 'Tentang')->where('url', '#about')->where('order', 4)->update(['order' => 2]);

        $legacySettings = [
            'company_name' => 'MediTech',
            'footer_description' => 'MediTech adalah organisasi yang bergerak di bidang pengembangan aplikasi kesehatan open source. Kami menyediakan dokumentasi lengkap untuk aplikasi-aplikasi kesehatan open source yang kami kembangkan, termasuk SIMRS NusaMedika. Bergabunglah dengan komunitas kami untuk membangun ekosistem kesehatan digital yang lebih baik.',
            'whatsapp_number' => '6281234567890',
            'primary_color' => '#0d9488',
            'secondary_color' => '#059669',
            'font_family' => 'Poppins',
            'navbar_color' => 'rgba(255, 255, 255, 0.85)',
            'navbar_text_color' => '#134e4a',
            'card_text_color' => '#1f2937',
            'footer_color' => '#042f2e',
            'footer_text_color' => '#f0fdfa',
            'nav_cta_text' => 'Coba Demo',
            'nav_cta_url' => 'https://firebrick-dunlin-257182.hostingersite.com/',
            'meta_title' => 'MediTech - Dokumentasi Aplikasi Kesehatan Open Source',
            'meta_description' => 'MediTech menyediakan dokumentasi lengkap untuk aplikasi kesehatan open source termasuk SIMRS NusaMedika. Pelajari, gunakan, dan kontribusi.',
        ];

        $newSettings = array_merge(...array_values(config('company.settings')));
        foreach ($legacySettings as $key => $oldValue) {
            SiteSetting::where('key', $key)->where('value', $oldValue)->update(['value' => $newSettings[$key]]);
        }

        foreach (['address' => 'MediTech Open Source Community', 'email' => 'hello@meditech.id', 'phone' => '+62 812 3456 7890'] as $key => $value) {
            DB::table('contact_info')->where('key', $key)->where('value', $value)->update(['value' => '', 'updated_at' => now()]);
        }

        DB::table('social_links')->whereIn('url', ['https://instagram.com', 'https://linkedin.com', 'https://youtube.com'])
            ->update(['is_active' => false, 'updated_at' => now()]);
    }
}
