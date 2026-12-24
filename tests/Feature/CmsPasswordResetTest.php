<?php

namespace Tests\Feature;

use App\Models\User;
use App\Notifications\CmsPasswordReset;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class CmsPasswordResetTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_links_to_the_password_reset_request(): void
    {
        $this->get(route('admin.login'))
            ->assertOk()
            ->assertSee('src="'.asset('images/wbb-mark.png').'"', false)
            ->assertDontSee('https://wbb.gov.lk/assets/img/gov.png')
            ->assertSee(route('admin.password.request'), false);

        $this->get(route('admin.password.request'))
            ->assertOk()
            ->assertSee('Send password reset link')
            ->assertSee(route('admin.password.email'), false);
    }

    public function test_cms_sidebar_uses_the_wbb_mark(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('src="'.asset('images/wbb-mark.png').'"', false)
            ->assertDontSee('https://wbb.gov.lk/assets/img/gov.png');
    }

    public function test_registered_email_receives_a_reset_link_and_unknown_email_gets_the_same_response(): void
    {
        Notification::fake();
        $user = User::factory()->create([
            'email' => 'officer@example.com',
            'must_change_password' => true,
        ]);

        $registered = $this->from(route('admin.password.request'))
            ->post(route('admin.password.email'), ['email' => $user->email]);

        $registered->assertRedirect(route('admin.password.request'));
        $registered->assertSessionHas('success', 'If that email address is registered, a password reset link has been sent.');
        Notification::assertSentTo($user, CmsPasswordReset::class);
        $this->assertDatabaseHas('password_reset_tokens', ['email' => $user->email]);

        $unknown = $this->from(route('admin.password.request'))
            ->post(route('admin.password.email'), ['email' => 'missing@example.com']);

        $unknown->assertRedirect(route('admin.password.request'));
        $unknown->assertSessionHas('success', 'If that email address is registered, a password reset link has been sent.');
        Notification::assertSentTimes(CmsPasswordReset::class, 1);
        $this->assertDatabaseMissing('password_reset_tokens', ['email' => 'missing@example.com']);
    }

    public function test_reset_link_sets_a_new_password_and_can_be_used_to_sign_in(): void
    {
        $this->fakeUncompromisedPasswordLookup();
        Notification::fake();
        $user = User::factory()->create([
            'email' => 'officer@example.com',
            'password' => 'old-password-123',
            'must_change_password' => true,
        ]);

        $this->post(route('admin.password.email'), ['email' => $user->email]);
        $token = $this->sentResetToken($user);

        $this->get(route('admin.password.reset', ['token' => $token, 'email' => $user->email]))
            ->assertOk()
            ->assertSee('officer@example.com', false);

        $response = $this->post(route('admin.password.reset.submit'), [
            'token' => $token,
            'email' => $user->email,
            'password' => 'New-Password-456!',
            'password_confirmation' => 'New-Password-456!',
        ]);

        $response->assertRedirect(route('admin.login'));
        $response->assertSessionHas('success', 'Your password has been reset. Sign in with your new password.');
        $this->assertGuest();
        $this->assertTrue(Hash::check('New-Password-456!', $user->fresh()->password));
        $this->assertFalse($user->fresh()->must_change_password);
        $this->assertDatabaseMissing('password_reset_tokens', ['email' => $user->email]);

        $this->post(route('admin.login.submit'), [
            'email' => $user->email,
            'password' => 'New-Password-456!',
        ])->assertRedirect(route('admin.dashboard'));
    }

    public function test_invalid_or_expired_reset_link_does_not_change_the_password(): void
    {
        $this->fakeUncompromisedPasswordLookup();
        Notification::fake();
        $user = User::factory()->create([
            'email' => 'officer@example.com',
            'password' => 'old-password-123',
        ]);
        $this->post(route('admin.password.email'), ['email' => $user->email]);

        $invalid = $this->from(route('admin.password.reset', ['token' => 'not-a-real-token', 'email' => $user->email]))
            ->post(route('admin.password.reset.submit'), [
                'token' => 'not-a-real-token',
                'email' => $user->email,
                'password' => 'New-Password-456!',
                'password_confirmation' => 'New-Password-456!',
            ]);

        $invalid->assertRedirect(route('admin.password.reset', ['token' => 'not-a-real-token', 'email' => $user->email]));
        $invalid->assertSessionHasErrors([
            'email' => 'This password reset link is invalid or has expired. Request a new link.',
        ]);
        $this->assertTrue(Hash::check('old-password-123', $user->fresh()->password));

        $this->travel(61)->minutes();

        $expired = $this->from(route('admin.password.reset', [
            'token' => $this->sentResetToken($user),
            'email' => $user->email,
        ]))->post(route('admin.password.reset.submit'), [
            'token' => $this->sentResetToken($user),
            'email' => $user->email,
            'password' => 'New-Password-456!',
            'password_confirmation' => 'New-Password-456!',
        ]);

        $expired->assertSessionHasErrors([
            'email' => 'This password reset link is invalid or has expired. Request a new link.',
        ]);
        $this->assertTrue(Hash::check('old-password-123', $user->fresh()->password));
    }

    public function test_password_reset_rejects_a_missing_email_and_a_short_password(): void
    {
        $user = User::factory()->create();

        $this->from(route('admin.password.request'))
            ->post(route('admin.password.email'), ['email' => ''])
            ->assertRedirect(route('admin.password.request'))
            ->assertSessionHasErrors(['email' => 'The email field is required.']);

        $this->from(route('admin.password.reset', ['token' => 'token']))
            ->post(route('admin.password.reset.submit'), [
                'token' => 'token',
                'email' => $user->email,
                'password' => 'short',
                'password_confirmation' => 'short',
            ])
            ->assertSessionHasErrors(['password' => 'The password field must be at least 12 characters.']);
    }

    public function test_reset_email_contains_the_cms_reset_link(): void
    {
        $user = User::factory()->create(['name' => 'Reset Officer', 'email' => 'officer@example.com']);
        $html = (new CmsPasswordReset('plain-token'))->toMail($user)->render();

        $this->assertStringContainsString('Reset your CMS password', $html);
        $this->assertStringContainsString('Hello Reset Officer', $html);
        $this->assertStringContainsString(
            route('admin.password.reset', ['token' => 'plain-token', 'email' => $user->email]),
            $html,
        );
    }

    public function test_signed_in_user_is_sent_to_the_dashboard_from_the_request_form(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('admin.password.request'))
            ->assertRedirect(route('admin.dashboard'));
    }

    private function sentResetToken(User $user): string
    {
        $token = null;

        Notification::assertSentTo(
            $user,
            CmsPasswordReset::class,
            function (CmsPasswordReset $notification) use (&$token): bool {
                $token = $notification->token;

                return true;
            },
        );

        return $token ?? '';
    }
}
