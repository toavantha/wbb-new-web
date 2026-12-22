<?php

namespace Tests\Feature;

use App\Models\LegalPage;
use App\Models\User;
use App\Services\GlobalSearch;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LegalPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_legal_pages_show_sample_content_and_footer_links(): void
    {
        $home = $this->get(route('home'))->assertOk();
        $home->assertSee(route('legal.privacy'), false);
        $home->assertSee(route('legal.copyright'), false);
        $home->assertSee(route('legal.disclaimer'), false);
        $home->assertSee(__('site.footer.privacy_policy'));
        $home->assertSee(__('site.footer.copyright_notice'));
        $home->assertSee(__('site.footer.disclaimer'));
        $this->assertSame(2, substr_count($home->getContent(), route('legal.privacy')));

        $this->get(route('legal.privacy'))
            ->assertOk()
            ->assertSee('Privacy Policy')
            ->assertSee('Cloudflare Turnstile')
            ->assertSee('info@iwms.wbb.gov.lk');

        $this->get(route('legal.copyright'))
            ->assertOk()
            ->assertSee('Copyright Notice')
            ->assertSee('written permission from the Board');

        $this->get(route('legal.disclaimer'))
            ->assertOk()
            ->assertSee('Disclaimer')
            ->assertSee('not legal advice');
    }

    public function test_legal_pages_are_available_in_sinhala_and_tamil(): void
    {
        $this->withSession(['locale' => 'si'])
            ->get(route('legal.disclaimer'))
            ->assertOk()
            ->assertSee('වියාචනය')
            ->assertSee('නීති උපදෙස් නොවේ');

        $this->withSession(['locale' => 'ta'])
            ->get(route('legal.privacy'))
            ->assertOk()
            ->assertSee('தனியுரிமைக் கொள்கை')
            ->assertSee('Cloudflare Turnstile');
    }

    public function test_cms_user_can_update_a_legal_page(): void
    {
        $editor = User::factory()->create();
        $page = LegalPage::query()->where('slug', 'privacy-policy')->firstOrFail();

        $this->actingAs($editor)
            ->put(route('admin.legal.update', 'privacy-policy'), [
                'title' => 'Updated Privacy Policy',
                'title_si' => $page->title_si,
                'title_ta' => $page->title_ta,
                'body' => 'Visitors are told exactly how inquiry records are kept.',
                'body_si' => $page->body_si,
                'body_ta' => $page->body_ta,
            ])
            ->assertRedirect(route('admin.legal.edit', 'privacy-policy'));

        $this->assertDatabaseHas('cms_activity_logs', [
            'action' => 'updated',
            'subject_type' => 'legal_page',
            'subject_id' => $page->id,
        ]);

        $this->get(route('legal.privacy'))
            ->assertOk()
            ->assertSee('Updated Privacy Policy')
            ->assertSee('Visitors are told exactly how inquiry records are kept.')
            ->assertDontSee('Cloudflare Turnstile');
    }

    public function test_legal_menu_stays_collapsed_until_a_legal_page_is_open(): void
    {
        $editor = User::factory()->create();

        $this->actingAs($editor)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Legal & Trust Factors', false)
            ->assertSee('<details id="admin-legal-menu" class="group">', false)
            ->assertSee(route('admin.legal.edit', 'disclaimer'), false);

        $this->actingAs($editor)
            ->get(route('admin.legal.edit', 'disclaimer'))
            ->assertOk()
            ->assertSee('<details id="admin-legal-menu" class="group" open>', false)
            ->assertSee('Disclaimer');
    }

    public function test_guests_cannot_edit_legal_pages(): void
    {
        $this->get(route('admin.legal.edit', 'privacy-policy'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_search_finds_legal_page_content(): void
    {
        $results = app(GlobalSearch::class)->search('Cloudflare Turnstile');

        $this->assertTrue(collect($results)->contains(
            fn (array $result): bool => $result['url'] === route('legal.privacy')
        ));
    }
}
