<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CitizenInquiryAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_sent_to_the_cms_login_before_inquiries(): void
    {
        $message = $this->inquiry();

        $this->get(route('admin.contacts.index'))
            ->assertRedirect(route('admin.login'));
        $this->get(route('admin.contacts.show', $message))
            ->assertRedirect(route('admin.login'));
    }

    public function test_approved_editor_cannot_read_or_delete_citizen_inquiries(): void
    {
        $message = $this->inquiry();
        $this->actingAs(User::factory()->create([
            'role' => 'editor',
            'is_approved' => true,
        ]));

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertDontSee('Citizen Inquiries')
            ->assertDontSee('Kamala Perera')
            ->assertDontSee('kamala.inquiry@example.com');

        $this->get(route('admin.contacts.index'))->assertForbidden();
        $this->get(route('admin.contacts.show', $message))->assertForbidden();
        $this->put(route('admin.contacts.update', $message), [
            'status' => 'Responded',
            'admin_notes' => 'Handled by an editor.',
        ])->assertForbidden();
        $this->delete(route('admin.contacts.destroy', $message))->assertForbidden();

        $this->assertDatabaseHas('contact_messages', [
            'id' => $message->id,
            'status' => 'New',
            'admin_notes' => null,
        ]);
    }

    public function test_admin_can_read_and_delete_a_citizen_inquiry(): void
    {
        $message = $this->inquiry();
        $this->actingAs(User::factory()->create([
            'role' => 'admin',
            'is_approved' => true,
        ]));

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Citizen Inquiries')
            ->assertSee('Kamala Perera')
            ->assertSee('kamala.inquiry@example.com');

        $this->get(route('admin.contacts.index'))
            ->assertOk()
            ->assertSee('Kamala Perera')
            ->assertSee('Household payment question');

        $this->get(route('admin.contacts.show', $message))
            ->assertOk()
            ->assertSee('Please explain the missing payment.');

        $this->delete(route('admin.contacts.destroy', $message))
            ->assertRedirect(route('admin.contacts.index'));

        $this->assertDatabaseMissing('contact_messages', ['id' => $message->id]);
    }

    public function test_reply_email_link_opens_gmail_with_encoded_recipient_and_subject(): void
    {
        $message = $this->inquiry();
        $message->update(['subject' => 'Payment & eligibility #2']);
        $this->actingAs(User::factory()->create([
            'role' => 'admin',
            'is_approved' => true,
        ]));

        $this->get(route('admin.contacts.show', $message))
            ->assertOk()
            ->assertSee(
                'href="https://mail.google.com/mail/?view=cm&amp;fs=1&amp;to=kamala.inquiry%40example.com&amp;su=RE%3A%20Payment%20%26%20eligibility%20%232"',
                false
            )
            ->assertSee('Reply in Gmail')
            ->assertSee('target="_blank" rel="noopener noreferrer"', false);
    }

    private function inquiry(): ContactMessage
    {
        return ContactMessage::create([
            'name' => 'Kamala Perera',
            'email' => 'kamala.inquiry@example.com',
            'phone' => '0112345678',
            'subject' => 'Household payment question',
            'message' => 'Please explain the missing payment.',
            'status' => 'New',
        ]);
    }
}
