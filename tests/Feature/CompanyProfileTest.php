<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\ContactInfo;
use App\Models\ContactSubmission;
use App\Models\PortfolioItem;
use App\Models\SiteSetting;
use App\Models\TeamMember;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\LontaraProfileSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CompanyProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_repeated_seeding_preserves_cms_edits_accounts_and_inquiries(): void
    {
        $customProduct = PortfolioItem::create(['title' => 'Custom application', 'description' => 'Existing project', 'is_active' => true]);
        $nusaMedika = PortfolioItem::where('title', 'NusaMedika')->firstOrFail();
        $nusaMedika->update(['title' => 'Renamed NusaMedika', 'description' => 'Edited in the CMS']);
        PortfolioItem::where('title', 'INFORA')->delete();
        TeamMember::where('position', 'Chief Executive Officer')->update(['name' => 'Existing executive']);
        SiteSetting::set('footer_description', 'Custom footer');
        $admin = User::create(['name' => 'Existing admin', 'email' => 'admin@admin.com', 'password' => Hash::make('existing-password'), 'is_admin' => true]);
        $password = $admin->password;
        $inquiry = ContactSubmission::create(['name' => 'Existing inquiry', 'email' => 'existing@example.test', 'message' => 'Preserve this inquiry']);
        $productCount = PortfolioItem::count();

        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $this->assertSame($productCount, PortfolioItem::count());
        $this->assertSame('Existing project', $customProduct->fresh()->description);
        $this->assertSame('Renamed NusaMedika', $nusaMedika->fresh()->title);
        $this->assertSame('Edited in the CMS', $nusaMedika->fresh()->description);
        $this->assertDatabaseMissing('portfolio_items', ['title' => 'NusaMedika']);
        $this->assertDatabaseMissing('portfolio_items', ['title' => 'INFORA']);
        $this->assertSame('Existing executive', TeamMember::where('position', 'Chief Executive Officer')->value('name'));
        $this->assertSame('Custom footer', SiteSetting::get('footer_description'));
        $this->assertSame($password, $admin->fresh()->password);
        $this->assertSame('Preserve this inquiry', $inquiry->fresh()->message);
    }

    public function test_legacy_upgrade_retires_demo_content_without_removing_custom_data(): void
    {
        $legacy = PortfolioItem::create(['title' => 'NusaMedika RME Open Source', 'description' => 'Old content retained', 'is_active' => true]);
        $custom = PortfolioItem::create(['title' => 'Custom project', 'is_active' => true]);
        $legacyArticle = Article::create(['title' => 'Legacy article', 'slug' => 'mengenal-nusamedika-rme-open-source', 'content' => 'Retained article content', 'author' => 'dr. Andi Pratama', 'is_published' => true]);
        $customArticle = Article::create(['title' => 'Custom insight', 'slug' => 'custom-insight', 'content' => 'Original content', 'author' => 'Company author', 'is_published' => true]);
        ContactInfo::set('email', 'hello@meditech.id');
        ContactInfo::set('phone', '+62 899 0000 1122');
        SiteSetting::set('company_name', 'MediTech');

        (new LontaraProfileSeeder)->retireDemoContent();

        $this->assertFalse($legacy->fresh()->is_active);
        $this->assertSame('Old content retained', $legacy->fresh()->description);
        $this->assertTrue($custom->fresh()->is_active);
        $this->assertFalse($legacyArticle->fresh()->is_published);
        $this->assertSame('Retained article content', $legacyArticle->fresh()->content);
        $this->assertTrue($customArticle->fresh()->is_published);
        $this->assertSame('', ContactInfo::get('email'));
        $this->assertSame('+62 899 0000 1122', ContactInfo::get('phone'));
        $this->assertSame(config('company.name'), SiteSetting::get('company_name'));
    }

    public function test_contact_form_stores_a_product_inquiry_and_shows_confirmation(): void
    {
        $this->post(route('contact.submit'), [
            'name' => 'Prospective client',
            'email' => 'client@example.test',
            'subject' => 'INFORA',
            'message' => 'Saya ingin berdiskusi mengenai INFORA.',
        ])->assertRedirect(route('home').'#contact')->assertSessionHas('success');

        $this->assertDatabaseHas('contact_submissions', [
            'email' => 'client@example.test',
            'subject' => 'INFORA',
            'is_read' => false,
        ]);
    }

    public function test_contact_form_rejects_invalid_data_and_retains_entered_values(): void
    {
        $this->from(route('home'))->post(route('contact.submit'), [
            'name' => 'Prospective client',
            'email' => 'invalid-email',
            'subject' => 'KasMedis',
            'message' => '',
        ])->assertRedirect(route('home'))
            ->assertSessionHasErrors(['email', 'message'])
            ->assertSessionHasInput('name', 'Prospective client')
            ->assertSessionHasInput('subject', 'KasMedis');

        $this->assertDatabaseCount('contact_submissions', 0);
    }
}
