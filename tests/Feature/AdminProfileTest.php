<?php

namespace Tests\Feature;

use App\Models\AboutSection;
use App\Models\FooterSection;
use App\Models\PortfolioItem;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Models\TeamMember;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminProfileTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): void
    {
        $this->actingAs(User::create(['name' => 'Profile administrator', 'email' => 'profile@example.test', 'password' => 'test-password', 'is_admin' => true]));
    }

    public function test_profile_editor_requires_an_administrator(): void
    {
        $this->get(route('admin.profile.index'))->assertRedirect(route('login'));
        $this->actingAs(User::create(['name' => 'Visitor', 'email' => 'visitor@example.test', 'password' => 'test-password', 'is_admin' => false]));
        $this->post(route('admin.profile.update'), ['content' => ['organization_heading' => 'Changed']])->assertRedirect(route('home'));
        $this->assertDatabaseMissing('site_settings', ['key' => 'profile_organization_heading']);
    }

    public function test_admin_editors_match_the_profile_content(): void
    {
        $this->admin();
        foreach (['profile', 'hero', 'about', 'services', 'portfolio', 'team', 'footer', 'contact-info', 'settings'] as $section) {
            $this->get(route('admin.'.$section.'.index'))->assertOk();
        }
        $this->get(route('admin.team.index'))->assertSee('Andi Muh Fais Farid')->assertSee('Deskripsi tugas')->assertDontSee('name="photo"', false);
        $this->get(route('admin.dashboard'))->assertOk()->assertSee('Teks Halaman Profil')->assertDontSee('Packages');
    }

    public function test_section_text_edits_render_safely_and_preserve_other_sections(): void
    {
        $this->admin();
        $this->post(route('admin.profile.update'), ['content' => [
            'organization_heading' => "Tim kami\nBekerja bersama",
            'process_1_title' => 'Dengarkan kebutuhan',
            'footer_note_title' => '<script>alert(1)</script>',
        ]])->assertSessionHasNoErrors();
        $this->post(route('admin.profile.update'), ['content' => ['contact_heading' => 'Diskusikan ide Anda']])->assertSessionHasNoErrors();

        $this->get(route('home'))->assertOk()
            ->assertSee('Tim kami')->assertSee('Bekerja bersama')->assertSee('Dengarkan kebutuhan')
            ->assertSee('Diskusikan ide Anda')->assertSee('<script>alert(1)</script>')
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertSee('Andi Muh Fais Farid')->assertSee('Memimpin arah perusahaan, strategi bisnis, dan pengembangan kemitraan.');
        $this->assertSame("Tim kami\nBekerja bersama", SiteSetting::get('profile_organization_heading'));
        $this->post(route('admin.profile.update'), ['content' => ['lontara_profile_initialized' => '0']])->assertSessionHasErrors('content');
        $this->assertSame('1', SiteSetting::get('lontara_profile_initialized'));
    }

    public function test_about_editor_updates_the_visible_section_instead_of_inactive_demo_content(): void
    {
        $this->admin();
        $legacy = AboutSection::create(['title' => 'Hidden demo', 'description' => 'Keep demo', 'is_active' => false]);
        $this->post(route('admin.about.update'), ['title' => 'Profil yang diperbarui', 'description' => 'Deskripsi perusahaan dari admin.'])->assertSessionHasNoErrors();
        $this->get(route('home'))->assertSee('Profil yang diperbarui')->assertSee('Deskripsi perusahaan dari admin.');
        $this->assertSame('Keep demo', $legacy->fresh()->description);
    }

    public function test_product_and_service_visibility_and_order_can_be_changed(): void
    {
        $this->admin();
        $product = PortfolioItem::where('title', 'NusaMedika')->firstOrFail();
        $this->put(route('admin.portfolio.update', $product), ['title' => 'Produk dari admin', 'description' => 'Deskripsi produk baru', 'url' => '#contact', 'order' => 0, 'is_active' => 1])->assertSessionHasNoErrors();
        $this->get(route('home'))->assertSee('Produk dari admin')->assertSee('value="Produk dari admin"', false)->assertSee('product-produk-dari-admin', false);
        $this->put(route('admin.portfolio.update', $product), ['title' => 'Produk dari admin', 'is_active' => 0])->assertSessionHasNoErrors();
        $this->get(route('home'))->assertDontSee('Produk dari admin');
        $this->assertFalse($product->fresh()->is_active);

        $service = Service::firstOrFail();
        $this->put(route('admin.services.update', $service), ['title' => 'Dukungan khusus', 'description' => 'Layanan dari admin', 'icon' => 'support', 'order' => 0, 'is_active' => 1])->assertSessionHasNoErrors();
        $this->assertSame('support', $service->fresh()->profileIcon());
        $this->assertSame(0, $service->fresh()->order);
        $this->put(route('admin.services.update', $service), ['title' => 'Dukungan khusus', 'description' => 'Layanan dari admin', 'is_active' => 0])->assertSessionHasNoErrors();
        $this->get(route('home'))->assertDontSee('Dukungan khusus');
    }

    public function test_organization_edits_change_name_role_and_description_without_photos(): void
    {
        $this->admin();
        $member = TeamMember::where('position', 'Chief Executive Officer')->firstOrFail();
        $this->put(route('admin.team.update', $member), ['name' => 'Pemimpin dari admin', 'position' => 'Chief Executive Officer', 'bio' => 'Tanggung jawab dari admin', 'is_active' => 1])->assertSessionHasNoErrors();
        $this->get(route('home'))->assertSee('Pemimpin dari admin')->assertSee('Tanggung jawab dari admin')->assertDontSee('officer-portrait', false);
    }

    public function test_existing_footer_columns_can_be_renamed_and_hidden(): void
    {
        $this->admin();
        $footer = FooterSection::where('title', 'Perusahaan')->firstOrFail();
        $this->put(route('admin.footer.update', $footer), ['title' => 'Tentang perusahaan kami', 'type' => 'links', 'content' => [['label' => 'Tim perusahaan', 'url' => '/#organization']], 'is_active' => 1])->assertSessionHasNoErrors();
        $this->assertSame('Tentang perusahaan kami', $footer->fresh()->title);
        $this->get(route('home'))->assertSee('Tentang perusahaan kami')->assertSee('Tim perusahaan');
        $this->put(route('admin.footer.update', $footer), ['title' => 'Tentang perusahaan kami', 'type' => 'text', 'content' => ['text' => 'Teks footer khusus'], 'is_active' => 0])->assertSessionHasNoErrors();
        $this->get(route('home'))->assertDontSee('Tentang perusahaan kami')->assertDontSee('Teks footer khusus');
    }

    public function test_settings_and_product_images_use_persistent_storage(): void
    {
        $this->admin();
        Storage::fake('public');
        $this->post(route('admin.settings.update'), ['company_name' => 'Perusahaan dari admin', 'primary_color' => '#123456', 'favicon' => UploadedFile::fake()->image('favicon.png'), 'site_logo' => UploadedFile::fake()->image('logo.png'), 'lontara_profile_initialized' => '0'])->assertSessionHasNoErrors();
        $logo = SiteSetting::get('site_logo');
        $this->assertStringStartsWith('/storage/settings/', $logo);
        Storage::disk('public')->assertExists(substr($logo, strlen('/storage/')));
        $this->get(route('home'))->assertSee('Perusahaan dari admin')->assertSee('--accent:#123456', false)->assertSee($logo, false)->assertSee(SiteSetting::get('favicon'), false);
        $this->assertSame('1', SiteSetting::get('lontara_profile_initialized'));

        $product = PortfolioItem::where('title', 'NusaMedika')->firstOrFail();
        $this->put(route('admin.portfolio.update', $product), ['title' => $product->title, 'image' => UploadedFile::fake()->image('product.png')])->assertSessionHasNoErrors();
        $image = $product->fresh()->image;
        $this->assertStringStartsWith('/storage/portfolio/', $image);
        Storage::disk('public')->assertExists(substr($image, strlen('/storage/')));
        $this->get(route('home'))->assertSee($image, false);
        $this->put(route('admin.portfolio.update', $product), ['title' => $product->title, 'remove_image' => 1])->assertSessionHasNoErrors();
        $this->assertNull($product->fresh()->image);
        Storage::disk('public')->assertMissing(substr($image, strlen('/storage/')));
    }
}
