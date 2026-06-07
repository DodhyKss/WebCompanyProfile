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
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Admin User
        User::updateOrCreate(
            ['email' => 'admin@admin.com'],
            ['name' => 'Administrator', 'password' => Hash::make('password'), 'is_admin' => true]
        );

        // 2. Site Settings (Bright Travel Theme)
        $defaultSettings = [
            ['group' => 'general', 'key' => 'company_name', 'value' => 'Wanderlust Travels'],
            ['group' => 'general', 'key' => 'whatsapp_number', 'value' => '6281234567890'],
            ['group' => 'general', 'key' => 'footer_description', 'value' => 'Discover the world with us. We curate unforgettable journeys and experiences that turn your dream vacations into reality.'],
            ['group' => 'appearance', 'key' => 'primary_color', 'value' => '#0ea5e9'], // Sky Blue
            ['group' => 'appearance', 'key' => 'secondary_color', 'value' => '#f59e0b'], // Amber/Sunshine
            ['group' => 'appearance', 'key' => 'font_family', 'value' => 'Outfit'],
            ['group' => 'appearance', 'key' => 'navbar_color', 'value' => 'rgba(255, 255, 255, 0.85)'],
            ['group' => 'appearance', 'key' => 'navbar_text_color', 'value' => '#0f172a'],
            ['group' => 'appearance', 'key' => 'card_color', 'value' => '#ffffff'],
            ['group' => 'appearance', 'key' => 'card_text_color', 'value' => '#1e293b'],
            ['group' => 'appearance', 'key' => 'footer_color', 'value' => '#0f172a'],
            ['group' => 'appearance', 'key' => 'footer_text_color', 'value' => '#f8fafc'],
            ['group' => 'appearance', 'key' => 'nav_cta_text', 'value' => 'Book Now'],
            ['group' => 'appearance', 'key' => 'nav_cta_url', 'value' => '#contact'],
            ['group' => 'seo', 'key' => 'meta_title', 'value' => 'Wanderlust Travels - Your Journey Begins Here'],
        ];
        foreach ($defaultSettings as $setting) {
            SiteSetting::updateOrCreate(['group' => $setting['group'], 'key' => $setting['key']], ['value' => $setting['value']]);
        }

        // 3. Navbar
        $navs = [
            ['label' => 'Home', 'url' => '#home', 'is_active' => true, 'order' => 1],
            ['label' => 'Destinations', 'url' => '#services', 'is_active' => true, 'order' => 2],
            ['label' => 'Tours', 'url' => '#portfolio', 'is_active' => true, 'order' => 3],
            ['label' => 'Gallery', 'url' => '#gallery', 'is_active' => true, 'order' => 4],
            ['label' => 'Videos', 'url' => '#videos', 'is_active' => true, 'order' => 5],
            ['label' => 'About', 'url' => '#about', 'is_active' => true, 'order' => 6],
            ['label' => 'Contact', 'url' => '#contact', 'is_active' => true, 'order' => 7],
        ];
        foreach($navs as $nav) NavbarItem::create($nav);

        // 4. Hero Slide
        HeroSlide::create([
            'title' => 'Explore the Beauty of the World',
            'subtitle' => 'Unforgettable adventures, pristine beaches, and breathtaking mountains are waiting for you.',
            'button_text' => 'Start Your Journey',
            'button_url' => '#services',
            'background_image' => 'https://picsum.photos/seed/hero1/1920/1080',
            'overlay_opacity' => 40,
            'is_active' => true,
            'order' => 1
        ]);
        HeroSlide::create([
            'title' => 'Discover Hidden Paradises',
            'subtitle' => 'Experience cultures and landscapes you never knew existed with our expert local guides.',
            'button_text' => 'View Tours',
            'button_url' => '#portfolio',
            'background_image' => 'https://picsum.photos/seed/hero2/1920/1080',
            'overlay_opacity' => 40,
            'is_active' => true,
            'order' => 2
        ]);

        // 5. About Section
        AboutSection::create([
            'subtitle' => 'Why Travel With Us',
            'title' => 'We Make Every Trip a Masterpiece',
            'description' => "Since 2010, Wanderlust Travels has been dedicated to crafting bespoke travel experiences. We believe that traveling is more than just visiting a place—it's about immersing yourself in the culture, tasting the local flavors, and creating memories that last a lifetime.\n\nOur passionate travel experts meticulously plan every detail, so all you have to do is pack your bags and enjoy the ride.",
            'image' => 'https://picsum.photos/seed/about/800/600',
            'stats' => [
                ['value' => '15+', 'label' => 'Years Experience'],
                ['value' => '50+', 'label' => 'Countries Explored'],
                ['value' => '10k+', 'label' => 'Happy Travelers']
            ]
        ]);

        // 6. Services (Destinations)
        $services = [
            ['title' => 'Tropical Escapes', 'description' => 'Relax on pristine white-sand beaches with crystal clear waters and luxurious resorts.', 'icon' => 'fas fa-umbrella-beach', 'is_active' => true],
            ['title' => 'Mountain Expeditions', 'description' => 'Thrilling hikes, breathtaking summits, and cozy cabins for the adventurous soul.', 'icon' => 'fas fa-mountain', 'is_active' => true],
            ['title' => 'Cultural Tours', 'description' => 'Dive deep into the history and heritage of ancient cities and vibrant local traditions.', 'icon' => 'fas fa-globe-asia', 'is_active' => true],
        ];
        foreach($services as $svc) Service::create($svc);

        // 7. Portfolio (Popular Tours)
        $portfolios = [
            ['title' => 'Bali Retreat 7-Days', 'category' => 'Tropical', 'description' => 'A magical week exploring temples, beaches, and rice terraces in Bali.', 'image' => 'https://picsum.photos/seed/tour1/800/600', 'url' => '#', 'is_active' => true],
            ['title' => 'Swiss Alps Adventure', 'category' => 'Mountains', 'description' => 'Skiing, hiking, and enjoying the magnificent views of the Swiss Alps.', 'image' => 'https://picsum.photos/seed/tour2/800/600', 'url' => '#', 'is_active' => true],
            ['title' => 'Kyoto Cultural Walk', 'category' => 'Culture', 'description' => 'Experience the rich history, tea ceremonies, and shrines of ancient Kyoto.', 'image' => 'https://picsum.photos/seed/tour3/800/600', 'url' => '#', 'is_active' => true],
        ];
        foreach($portfolios as $port) PortfolioItem::create($port);

        // 8. Team (Tour Guides)
        $team = [
            ['name' => 'Alex Rivera', 'position' => 'Lead Expedition Guide', 'photo' => 'https://randomuser.me/api/portraits/men/32.jpg', 'is_active' => true],
            ['name' => 'Sophia Lee', 'position' => 'Cultural Expert', 'photo' => 'https://randomuser.me/api/portraits/women/68.jpg', 'is_active' => true],
            ['name' => 'Jack Thompson', 'position' => 'Adventure Specialist', 'photo' => 'https://randomuser.me/api/portraits/men/46.jpg', 'is_active' => true],
        ];
        foreach($team as $member) TeamMember::create($member);

        // 9. Testimonials
        $testimonials = [
            ['name' => 'Emily Watson', 'position' => 'Avid Traveler', 'company' => '', 'content' => 'The trip to Santorini organized by Wanderlust was absolutely flawless. Everything from the hotels to the tours was perfect!', 'rating' => 5, 'avatar' => 'https://randomuser.me/api/portraits/women/17.jpg', 'is_active' => true],
            ['name' => 'Mark & Sarah', 'position' => 'Honeymooners', 'company' => '', 'content' => 'We could not have asked for a better honeymoon. The attention to detail and personalized surprises made it so special.', 'rating' => 5, 'avatar' => 'https://randomuser.me/api/portraits/men/22.jpg', 'is_active' => true],
        ];
        foreach($testimonials as $test) Testimonial::create($test);

        // 10. Gallery
        $galleries = [
            ['title' => 'Maldives Sunset', 'image' => 'https://picsum.photos/seed/gal1/800/600', 'is_active' => true],
            ['title' => 'Paris Eiffel', 'image' => 'https://picsum.photos/seed/gal2/800/600', 'is_active' => true],
            ['title' => 'Tokyo Streets', 'image' => 'https://picsum.photos/seed/gal3/800/600', 'is_active' => true],
            ['title' => 'Northern Lights', 'image' => 'https://picsum.photos/seed/gal4/800/600', 'is_active' => true],
        ];
        foreach($galleries as $gal) Gallery::create($gal);

        // 11. Videos
        $videos = [
            ['title' => 'Cinematic Travel Video - Bali', 'youtube_url' => 'https://www.youtube.com/watch?v=L2G2eZ8t2bE', 'is_active' => true],
            ['title' => 'Explore the Swiss Alps', 'youtube_url' => 'https://www.youtube.com/watch?v=FqM5gG7lS2U', 'is_active' => true],
        ];
        foreach($videos as $vid) Video::create($vid);

        // 12. Articles
        $articles = [
            ['title' => 'Top 10 Destinations for 2026', 'slug' => 'top-10-destinations-2026', 'category' => 'Travel Guide', 'excerpt' => 'Start planning your next getaway with our curated list of must-visit places.', 'content' => '<p>Travel is back and better than ever...</p>', 'image' => 'https://picsum.photos/seed/blog1/800/600', 'is_published' => true],
            ['title' => 'How to Pack Like a Pro', 'slug' => 'pack-like-a-pro', 'category' => 'Tips', 'excerpt' => 'Maximize your luggage space and never forget essentials again.', 'content' => '<p>Packing can be stressful...</p>', 'image' => 'https://picsum.photos/seed/blog2/800/600', 'is_published' => true],
        ];
        foreach($articles as $art) Article::create($art);

        // 13. Contact Info
        $contactInfo = [
            ['key' => 'address', 'value' => '88 Paradise Lane, Wanderlust City, WL 12345'],
            ['key' => 'email', 'value' => 'hello@wanderlusttravels.com'],
            ['key' => 'phone', 'value' => '+1 (800) FLY-AWAY'],
            ['key' => 'google_maps_embed', 'value' => '<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3168.63929062107!2d-122.08624618469247!3d37.421999879825205!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x808fba02425def45%3A0x83f6285873487bd9!2sGoogleplex!5e0!3m2!1sen!2sus!4v1684520448135!5m2!1sen!2sus" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>']
        ];
        foreach($contactInfo as $info) ContactInfo::updateOrCreate(['key' => $info['key']], ['value' => $info['value']]);

        // 14. Social Links
        $socials = [
            ['platform' => 'Facebook', 'url' => 'https://facebook.com', 'icon' => 'fab fa-facebook-f', 'is_active' => true],
            ['platform' => 'Instagram', 'url' => 'https://instagram.com', 'icon' => 'fab fa-instagram', 'is_active' => true],
            ['platform' => 'YouTube', 'url' => 'https://youtube.com', 'icon' => 'fab fa-youtube', 'is_active' => true],
        ];
        foreach($socials as $soc) SocialLink::create($soc);

        // 15. Footer
        FooterSection::create([
            'title' => 'Explore',
            'type' => 'links',
            'content' => [
                ['label' => 'Destinations', 'url' => '#services'],
                ['label' => 'Popular Tours', 'url' => '#portfolio'],
                ['label' => 'Travel Gallery', 'url' => '#gallery'],
            ],
            'is_active' => true,
            'order' => 1
        ]);
        FooterSection::create([
            'title' => 'Contact Us',
            'type' => 'contact',
            'content' => ['auto' => 'true'],
            'is_active' => true,
            'order' => 2
        ]);
        // Create Packages
        \App\Models\Package::create([
            'title' => 'Bali Paradise Tour 4D3N',
            'category' => 'Wisata',
            'price' => 'Rp 3.500.000 / pax',
            'description' => 'Explore the beauty of Bali including Ubud, Kuta, and Nusa Penida. Includes hotel and breakfast.',
            'image' => 'https://picsum.photos/seed/bali/800/600',
            'order' => 1
        ]);
        
        \App\Models\Package::create([
            'title' => 'Yogyakarta Culture 3D2N',
            'category' => 'Wisata',
            'price' => 'Rp 2.100.000 / pax',
            'description' => 'Visit Borobudur, Prambanan, and Malioboro. Experience the rich culture of Java.',
            'image' => 'https://picsum.photos/seed/yogya/800/600',
            'order' => 2
        ]);
        
        \App\Models\Package::create([
            'title' => 'Jakarta - Singapore (Return)',
            'category' => 'Pesawat',
            'price' => 'Rp 1.800.000',
            'description' => 'Direct flights from CGK to SIN with premium airlines. Includes 20kg baggage allowance.',
            'image' => 'https://picsum.photos/seed/plane1/800/600',
            'order' => 3
        ]);

        \App\Models\Package::create([
            'title' => 'Luxury Stay at Ritz-Carlton',
            'category' => 'Hotels',
            'price' => 'Rp 2.500.000 / night',
            'description' => '5-star accommodation in the heart of the city with complimentary spa access.',
            'image' => 'https://picsum.photos/seed/hotel1/800/600',
            'order' => 4
        ]);

        \App\Models\Package::create([
            'title' => 'Toyota Innova Reborn',
            'category' => 'Sewa Mobil',
            'price' => 'Rp 600.000 / day',
            'description' => 'Comfortable 7-seater MPV, perfect for family trips. Price includes driver and fuel.',
            'image' => 'https://picsum.photos/seed/car1/800/600',
            'order' => 5
        ]);

        // Create Partners
        $partners = ['Garuda Indonesia', 'Traveloka', 'Agoda', 'Tiket.com', 'AirAsia', 'Marriott'];
        foreach($partners as $index => $partner) {
            \App\Models\Partner::create([
                'name' => $partner,
                'logo' => 'https://picsum.photos/seed/partner'.$index.'/300/150',
                'url' => '#',
                'order' => $index + 1
            ]);
        }
    }
}
