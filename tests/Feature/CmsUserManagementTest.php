<?php

namespace Tests\Feature;

use App\Models\User;
use App\Notifications\CmsRegistrationAwaitingApproval;
use App\Notifications\WbbVerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class CmsUserManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_edit_and_update_a_cms_user_account(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create([
            'name' => 'CMS Editor',
            'email' => 'editor@example.com',
            'role' => 'editor',
            'is_approved' => true,
        ]);
        $this->actingAs($admin);

        $this->get(route('admin.users.edit', $user))
            ->assertOk()
            ->assertSee('CMS Editor')
            ->assertSee('editor@example.com');

        $response = $this->put(route('admin.users.update', $user), [
            'name' => 'Updated CMS Editor',
            'email' => 'updated.editor@example.com',
            'role' => 'admin',
            'is_approved' => '0',
        ]);

        $response->assertRedirect(route('admin.users.current'));
        $response->assertSessionHas('success', 'CMS user details updated. A verification message was sent to the new email address. They cannot sign in until it is confirmed.');
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Updated CMS Editor',
            'email' => 'updated.editor@example.com',
            'role' => 'admin',
            'is_approved' => false,
        ]);
    }

    public function test_privileged_account_fields_are_not_mass_assignable(): void
    {
        $user = User::factory()->create([
            'role' => 'editor',
            'is_approved' => false,
            'must_change_password' => false,
        ]);

        $user->fill([
            'role' => 'admin',
            'is_approved' => true,
            'must_change_password' => true,
        ])->save();

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'role' => 'editor',
            'is_approved' => false,
            'must_change_password' => false,
        ]);
    }

    public function test_changing_a_cms_email_requires_the_new_address_to_be_confirmed(): void
    {
        Notification::fake();
        $admin = User::factory()->create(['role' => 'admin', 'is_approved' => true]);
        $user = User::factory()->create([
            'email' => 'editor@example.com',
            'password' => 'strong-password-123',
            'role' => 'editor',
            'is_approved' => true,
        ]);
        $this->actingAs($user);

        $this->actingAs($admin)->put(route('admin.users.update', $user), [
            'name' => $user->name,
            'email' => 'updated.editor@example.com',
            'role' => 'editor',
            'is_approved' => '1',
        ])->assertRedirect(route('admin.users.current'));

        $user->refresh();
        $this->assertSame('updated.editor@example.com', $user->email);
        $this->assertNull($user->email_verified_at);
        Notification::assertSentTo($user, WbbVerifyEmail::class);
        Notification::assertNotSentTo($admin, CmsRegistrationAwaitingApproval::class);

        $this->actingAs($user)
            ->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.login'))
            ->assertSessionHas('success', 'Confirm your email address before signing in.');
        $this->assertGuest();

        $this->post(route('admin.login.submit'), [
            'email' => 'updated.editor@example.com',
            'password' => 'strong-password-123',
        ])->assertSessionHasErrors('email');
        $this->assertGuest();

        $verificationUrl = URL::temporarySignedRoute('verification.verify', now()->addMinutes(30), [
            'id' => $user->id,
            'hash' => sha1($user->getEmailForVerification()),
        ]);

        $this->get($verificationUrl)
            ->assertRedirect(route('admin.login'))
            ->assertSessionHas('success', 'Your email has been verified. You can sign in.');
        $this->assertNotNull($user->fresh()->email_verified_at);
        Notification::assertNotSentTo($admin, CmsRegistrationAwaitingApproval::class);

        $this->post(route('admin.login.submit'), [
            'email' => 'updated.editor@example.com',
            'password' => 'strong-password-123',
        ])->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_admin_cannot_approve_an_unverified_user_from_the_edit_form(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_approved' => true]);
        $user = User::factory()->unverified()->create([
            'role' => 'editor',
            'is_approved' => false,
        ]);
        $this->actingAs($admin);

        $this->get(route('admin.users.edit', $user))
            ->assertOk()
            ->assertSee('value="1" disabled', false)
            ->assertSee('Approved (email verification required)');

        $this->put(route('admin.users.update', $user), [
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role,
            'is_approved' => '1',
        ])->assertForbidden();

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'is_approved' => false,
            'email_verified_at' => null,
        ]);
    }

    public function test_saving_the_same_cms_email_keeps_the_account_verified(): void
    {
        Notification::fake();
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create([
            'email' => 'editor@example.com',
            'role' => 'editor',
            'is_approved' => true,
        ]);

        $this->actingAs($admin)->put(route('admin.users.update', $user), [
            'name' => 'Renamed Editor',
            'email' => 'editor@example.com',
            'role' => 'editor',
            'is_approved' => '1',
        ])->assertSessionHas('success', 'CMS user details updated.');

        $this->assertNotNull($user->fresh()->email_verified_at);
        Notification::assertNothingSent();
    }

    public function test_admin_can_delete_another_user_account(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']));
        $user = User::factory()->create(['role' => 'editor']);

        $response = $this->delete(route('admin.users.destroy', $user));

        $response->assertRedirect(route('admin.users.current'));
        $response->assertSessionHas('success', 'CMS user deleted.');
        $this->assertDatabaseMissing('users', ['id' => $user->id]);
    }

    public function test_admin_can_set_a_temporary_password_that_must_be_changed(): void
    {
        $this->fakeUncompromisedPasswordLookup();
        $this->actingAs(User::factory()->create(['role' => 'admin']));
        $user = User::factory()->create([
            'password' => 'old-password-123',
            'must_change_password' => false,
        ]);

        $response = $this->post(route('admin.users.temporary-password', $user), [
            'temporary_password' => 'Temporary-Password-456!',
            'temporary_password_confirmation' => 'Temporary-Password-456!',
        ]);

        $response->assertRedirect(route('admin.users.edit', $user));
        $response->assertSessionHas('success');
        $this->assertTrue(Hash::check('Temporary-Password-456!', $user->fresh()->password));
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'must_change_password' => true,
        ]);
    }

    public function test_temporary_password_form_rejects_unconfirmed_or_short_passwords(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']));
        $user = User::factory()->create(['password' => 'old-password-123']);

        $response = $this->from(route('admin.users.edit', $user))->post(route('admin.users.temporary-password', $user), [
            'temporary_password' => 'short',
            'temporary_password_confirmation' => 'different',
        ]);

        $response->assertRedirect(route('admin.users.edit', $user));
        $response->assertSessionHasErrors('temporary_password');
        $this->assertTrue(Hash::check('old-password-123', $user->fresh()->password));
        $this->assertFalse($user->fresh()->must_change_password);
    }

    public function test_admin_cannot_delete_their_own_account(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);

        $this->delete(route('admin.users.destroy', $admin))->assertForbidden();

        $this->assertModelExists($admin);
    }

    public function test_admin_cannot_edit_or_change_their_own_account(): void
    {
        $admin = User::factory()->create([
            'name' => 'CMS Administrator',
            'email' => 'admin@example.com',
            'password' => 'existing-password-123',
            'role' => 'admin',
            'is_approved' => true,
        ]);
        $this->actingAs($admin);

        $this->get(route('admin.users.current'))
            ->assertOk()
            ->assertSee('Current account')
            ->assertDontSee('href="'.route('admin.users.edit', $admin).'"', false);
        $this->get(route('admin.users.edit', $admin))->assertForbidden();
        $this->put(route('admin.users.update', $admin), [
            'name' => 'Changed Administrator',
            'email' => 'changed@example.com',
            'role' => 'editor',
            'is_approved' => '0',
        ])->assertForbidden();
        $this->post(route('admin.users.temporary-password', $admin))->assertForbidden();

        $this->assertDatabaseHas('users', [
            'id' => $admin->id,
            'name' => 'CMS Administrator',
            'email' => 'admin@example.com',
            'role' => 'admin',
            'is_approved' => true,
        ]);
        $this->assertTrue(Hash::check('existing-password-123', $admin->fresh()->password));
    }

    public function test_admin_cannot_remove_the_last_approved_administrators_access(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'is_approved' => true,
        ]);
        $editor = User::factory()->create([
            'role' => 'editor',
            'is_approved' => true,
        ]);
        $this->actingAs($admin);

        $this->put(route('admin.users.update', $admin), [
            'name' => $admin->name,
            'email' => $admin->email,
            'role' => 'editor',
            'is_approved' => '1',
        ])->assertForbidden();

        $this->delete(route('admin.users.destroy', $admin))->assertForbidden();

        $this->assertDatabaseHas('users', [
            'id' => $admin->id,
            'role' => 'admin',
            'is_approved' => true,
        ]);
        $this->assertModelExists($editor);
    }

    public function test_admin_cannot_assign_an_email_already_used_by_another_account(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']));
        $user = User::factory()->create(['email' => 'editor@example.com']);
        User::factory()->create(['email' => 'existing@example.com']);

        $response = $this->from(route('admin.users.edit', $user))->put(route('admin.users.update', $user), [
            'name' => $user->name,
            'email' => 'existing@example.com',
            'role' => 'editor',
            'is_approved' => '1',
        ]);

        $response->assertRedirect(route('admin.users.edit', $user));
        $response->assertSessionHasErrors('email');
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'email' => 'editor@example.com',
        ]);
    }

    public function test_non_admin_cannot_manage_cms_user_accounts(): void
    {
        $user = User::factory()->create(['role' => 'editor']);
        $target = User::factory()->create(['role' => 'editor']);
        $this->actingAs($user);

        $this->get(route('admin.users.edit', $target))->assertForbidden();
        $this->put(route('admin.users.update', $target), [
            'name' => 'Changed Name',
            'email' => $target->email,
            'role' => 'editor',
            'is_approved' => '1',
        ])->assertForbidden();
        $this->delete(route('admin.users.destroy', $target))->assertForbidden();

        $this->assertDatabaseHas('users', [
            'id' => $target->id,
            'name' => $target->name,
        ]);
    }

    public function test_user_without_approval_is_logged_out_on_their_next_cms_request(): void
    {
        $user = User::factory()->create([
            'role' => 'editor',
            'is_approved' => false,
        ]);
        $this->actingAs($user);

        $response = $this->get(route('admin.dashboard'));

        $response->assertRedirect(route('admin.login'));
        $response->assertSessionHas('success', 'Your CMS account is no longer approved. Please contact an administrator.');
        $this->assertGuest();
    }
}
