<?php

namespace Tests\Feature;

use App\Models\TeamMember;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TeamPhotoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        $this->actingAs(User::create([
            'name' => 'Photo administrator',
            'email' => 'photos@example.test',
            'password' => 'test-password',
            'is_admin' => true,
        ]));
    }

    public function test_existing_officer_photo_is_stored_without_a_public_portrait(): void
    {
        $officer = TeamMember::where('position', 'Chief Executive Officer')->firstOrFail();

        $this->from(route('admin.team.index'))->put(route('admin.team.update', $officer), [
            'name' => 'Company executive',
            'position' => 'Chief Executive Officer',
            'photo' => new UploadedFile(base_path('tests/Fixtures/photos/portrait.jpg'), 'private-original-name.jpg', 'image/jpeg', null, true),
            'is_active' => 1,
        ])->assertRedirect(route('admin.team.index'))->assertSessionHasNoErrors();

        $photo = $officer->fresh()->photo;
        $this->assertStringStartsWith('/storage/team/', $photo);
        $this->assertStringNotContainsString('private-original-name', $photo);
        Storage::disk('public')->assertExists(substr($photo, strlen('/storage/')));
        $this->get(route('home'))->assertOk()->assertSee('Company executive')->assertDontSee($photo, false);
    }

    public function test_new_member_can_receive_a_webp_photo(): void
    {
        $this->post(route('admin.team.store'), [
            'name' => 'New executive',
            'position' => 'CFO',
            'photo' => new UploadedFile(base_path('tests/Fixtures/photos/portrait.webp'), 'portrait.webp', 'image/webp', null, true),
            'is_active' => 1,
        ])->assertRedirect()->assertSessionHasNoErrors();

        $photo = TeamMember::where('name', 'New executive')->firstOrFail()->photo;
        $this->assertStringStartsWith('/storage/team/', $photo);
        $this->assertStringEndsWith('.webp', $photo);
        Storage::disk('public')->assertExists(substr($photo, strlen('/storage/')));
    }

    public function test_profile_edits_keep_the_photo_and_replacement_removes_only_the_old_upload(): void
    {
        Storage::disk('public')->put('team/previous.png', 'previous photo');
        Storage::disk('public')->put('team/other.png', 'unrelated photo');
        $officer = TeamMember::where('position', 'Chief Technology Officer')->firstOrFail();
        $officer->update(['photo' => '/storage/team/previous.png']);

        $this->put(route('admin.team.update', $officer), [
            'name' => 'Updated executive',
            'position' => 'Chief Technology Officer',
            'photo' => null,
            'is_active' => 0,
        ])->assertSessionHasNoErrors();

        $this->assertSame('/storage/team/previous.png', $officer->fresh()->photo);
        $this->assertFalse($officer->fresh()->is_active);
        Storage::disk('public')->assertExists('team/previous.png');

        $this->put(route('admin.team.update', $officer), [
            'name' => 'Updated executive',
            'position' => 'Chief Technology Officer',
            'photo' => UploadedFile::fake()->image('replacement.png'),
            'remove_photo' => 1,
            'is_active' => 1,
        ])->assertSessionHasNoErrors();

        $photo = $officer->fresh()->photo;
        $this->assertStringStartsWith('/storage/team/', $photo);
        Storage::disk('public')->assertExists(substr($photo, strlen('/storage/')));
        Storage::disk('public')->assertMissing('team/previous.png');
        Storage::disk('public')->assertExists('team/other.png');
    }

    public function test_photos_can_be_removed_and_deleted_without_touching_unmanaged_files(): void
    {
        $officer = TeamMember::where('position', 'Chief Operating Officer')->firstOrFail();
        Storage::disk('public')->put('team/remove.png', 'managed photo');
        $officer->update(['photo' => '/storage/team/remove.png']);

        $this->put(route('admin.team.update', $officer), [
            'name' => $officer->name,
            'position' => $officer->position,
            'remove_photo' => 1,
        ])->assertSessionHasNoErrors();

        $this->assertNull($officer->fresh()->photo);
        Storage::disk('public')->assertMissing('team/remove.png');

        Storage::disk('public')->put('team/delete.png', 'managed photo');
        $officer->update(['photo' => '/storage/team/delete.png']);
        $this->delete(route('admin.team.destroy', $officer))->assertRedirect();
        $this->assertDatabaseMissing('team_members', ['id' => $officer->id]);
        Storage::disk('public')->assertMissing('team/delete.png');

        Storage::disk('public')->put('untouched.png', 'outside team directory');
        $another = TeamMember::where('position', 'Chief Financial Officer')->firstOrFail();
        $another->update(['photo' => '/storage/team/../untouched.png']);
        $this->delete(route('admin.team.destroy', $another))->assertRedirect();
        Storage::disk('public')->assertExists('untouched.png');
    }

    public function test_invalid_or_oversized_uploads_leave_the_existing_photo_unchanged(): void
    {
        $officer = TeamMember::where('position', 'Chief Executive Officer')->firstOrFail();
        Storage::disk('public')->put('team/keep.png', 'existing photo');
        $officer->update(['photo' => '/storage/team/keep.png']);

        foreach ([
            UploadedFile::fake()->create('document.txt', 20, 'text/plain'),
            UploadedFile::fake()->image('too-large.png')->size(5121),
            UploadedFile::fake()->image('unsupported.gif'),
        ] as $file) {
            $this->from(route('admin.team.index'))->put(route('admin.team.update', $officer), [
                'name' => $officer->name,
                'position' => $officer->position,
                'photo' => $file,
                'remove_photo' => 1,
            ])->assertSessionHasErrors('photo');

            $this->assertSame('/storage/team/keep.png', $officer->fresh()->photo);
            Storage::disk('public')->assertExists('team/keep.png');
        }
    }
}
