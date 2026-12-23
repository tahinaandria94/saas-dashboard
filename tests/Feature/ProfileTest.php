<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_page_is_displayed(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->get('/profile');

        $response->assertOk()
            ->assertSee('Photo de profil')
            ->assertSee('Choisir une image');
    }

    public function test_guests_cannot_upload_or_remove_a_profile_photo(): void
    {
        $this->post('/profile/photo')
            ->assertRedirect('/login');

        $this->delete('/profile/photo')
            ->assertRedirect('/login');
    }

    public function test_user_can_upload_a_profile_photo(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->post('/profile/photo', [
                'profile_photo' => UploadedFile::fake()->image('avatar.png'),
            ]);

        $response->assertRedirect('/profile')
            ->assertSessionHas('status', 'profile-photo-updated');

        $photoPath = $user->fresh()->profile_photo_path;

        $this->assertNotNull($photoPath);
        Storage::disk('public')->assertExists($photoPath);

        $this->get('/profile')
            ->assertOk()
            ->assertSee(Storage::disk('public')->url($photoPath), false);
    }

    public function test_profile_photo_must_be_a_supported_image_of_at_most_two_megabytes(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $this->actingAs($user)->from('/profile');

        $this->post('/profile/photo', [
            'profile_photo' => UploadedFile::fake()->create('avatar.svg', 100, 'image/svg+xml'),
        ])
            ->assertRedirect('/profile')
            ->assertSessionHasErrorsIn('profilePhoto', 'profile_photo');

        $this->post('/profile/photo', [
            'profile_photo' => UploadedFile::fake()->image('avatar.png')->size(2049),
        ])
            ->assertRedirect('/profile')
            ->assertSessionHasErrorsIn('profilePhoto', 'profile_photo');

        $this->assertNull($user->fresh()->profile_photo_path);
        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    public function test_replacing_a_profile_photo_removes_the_previous_image(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();
        $previousPhotoPath = UploadedFile::fake()->image('previous.png')->store('profile-photos/'.$user->id, 'public');
        $user->forceFill(['profile_photo_path' => $previousPhotoPath])->save();

        $this->actingAs($user)
            ->post('/profile/photo', [
                'profile_photo' => UploadedFile::fake()->image('new.png'),
            ])
            ->assertRedirect('/profile');

        $newPhotoPath = $user->fresh()->profile_photo_path;

        $this->assertNotSame($previousPhotoPath, $newPhotoPath);
        Storage::disk('public')->assertMissing($previousPhotoPath);
        Storage::disk('public')->assertExists($newPhotoPath);
    }

    public function test_user_can_remove_their_profile_photo(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();
        $photoPath = UploadedFile::fake()->image('avatar.jpg')->store('profile-photos/'.$user->id, 'public');
        $user->forceFill(['profile_photo_path' => $photoPath])->save();

        $this->actingAs($user)
            ->delete('/profile/photo')
            ->assertRedirect('/profile')
            ->assertSessionHas('status', 'profile-photo-deleted');

        $this->assertNull($user->fresh()->profile_photo_path);
        Storage::disk('public')->assertMissing($photoPath);
    }

    public function test_profile_information_can_be_updated(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->patch('/profile', [
                'name' => 'Test User',
                'email' => 'test@example.com',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile');

        $user->refresh();

        $this->assertSame('Test User', $user->name);
        $this->assertSame('test@example.com', $user->email);
        $this->assertNull($user->email_verified_at);
    }

    public function test_email_verification_status_is_unchanged_when_the_email_address_is_unchanged(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->patch('/profile', [
                'name' => 'Test User',
                'email' => $user->email,
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile');

        $this->assertNotNull($user->refresh()->email_verified_at);
    }

    public function test_user_can_delete_their_account(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->delete('/profile', [
                'password' => 'password',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/');

        $this->assertGuest();
        $this->assertNull($user->fresh());
    }

    public function test_correct_password_must_be_provided_to_delete_account(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->from('/profile')
            ->delete('/profile', [
                'password' => 'wrong-password',
            ]);

        $response
            ->assertSessionHasErrorsIn('userDeletion', 'password')
            ->assertRedirect('/profile');

        $this->assertNotNull($user->fresh());
    }
}
