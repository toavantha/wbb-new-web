<?php

namespace Tests\Feature;

use App\Models\AboutPage;
use App\Models\User;
use App\Services\GlobalSearch;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AboutPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_show_seeded_content_in_each_language(): void
    {
        $this->get(route('about.vision'))
            ->assertOk()
            ->assertSee('Uplifting the Disadvantaged')
            ->assertSee('Transparent Digital Governance')
            ->assertSee('A fair social registry')
            ->assertSee('data-background-video', false);

        $this->withSession(['locale' => 'si'])
            ->get(route('about.vision'))
            ->assertOk()
            ->assertSee('අපගේ දැක්ම')
            ->assertSee('සාධාරණ සමාජ ලේඛනයක්');

        $this->withSession(['locale' => 'en'])
            ->get(route('about.history'))
            ->assertOk()
            ->assertSee('Mandate');

        $this->withSession(['locale' => 'si'])
            ->get(route('about.history'))
            ->assertOk()
            ->assertSee('වරම');

        $this->withSession(['locale' => 'ta'])
            ->get(route('about.history'))
            ->assertOk()
            ->assertSee('சட்டபூர்வ அதிகாரசபை')
            ->assertSee('1952/22')
            ->assertSee('ஆணை');
    }

    public function test_blank_sinhala_text_displays_the_english_text(): void
    {
        $page = AboutPage::query()->where('slug', AboutPage::VISION)->firstOrFail();
        $content = $page->content;
        $content['si']['vision_title'] = '';
        $page->update(['content' => $content]);

        $this->withSession(['locale' => 'si'])
            ->get(route('about.vision'))
            ->assertOk()
            ->assertSee('Uplifting the Disadvantaged');
    }

    public function test_cms_user_can_update_vision_and_history(): void
    {
        $editor = User::factory()->create();
        $vision = AboutPage::query()->where('slug', AboutPage::VISION)->firstOrFail();
        $history = AboutPage::query()->where('slug', AboutPage::HISTORY)->firstOrFail();
        $visionPayload = $vision->content;
        $visionPayload['en']['vision_title'] = 'A renewed vision heading';
        $historyPayload = $history->content;
        $historyPayload['en']['summary'] = 'A revised history introduction';

        $this->actingAs($editor)
            ->put(route('admin.about.update', 'vision'), ['content' => $visionPayload])
            ->assertRedirect(route('admin.about.edit', 'vision'));

        $this->actingAs($editor)
            ->put(route('admin.about.update', 'history'), ['content' => $historyPayload])
            ->assertRedirect(route('admin.about.edit', 'history'));

        $this->get(route('about.vision'))->assertOk()->assertSee('A renewed vision heading');
        $this->get(route('about.history'))->assertOk()->assertSee('A revised history introduction');

        $this->assertDatabaseHas('cms_activity_logs', [
            'action' => 'updated',
            'subject_type' => 'about_page',
            'subject_id' => $vision->id,
        ]);
    }

    public function test_english_about_fields_are_required(): void
    {
        $editor = User::factory()->create();
        $vision = AboutPage::query()->where('slug', AboutPage::VISION)->firstOrFail();
        $payload = $vision->content;
        $payload['en']['vision_text'] = '';

        $this->actingAs($editor)
            ->from(route('admin.about.edit', 'vision'))
            ->put(route('admin.about.update', 'vision'), ['content' => $payload])
            ->assertRedirect(route('admin.about.edit', 'vision'))
            ->assertSessionHasErrors('content.en.vision_text');
    }

    public function test_guest_cannot_open_the_about_editor(): void
    {
        $this->get(route('admin.about.edit', 'history'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_search_finds_about_page_content(): void
    {
        $result = collect(app(GlobalSearch::class)->search('forerunner'))
            ->first(fn (array $result): bool => $result['url'] === route('about.vision'));

        $this->assertNotNull($result);
        $this->assertSame('Uplifting the Disadvantaged', $result['title']);
    }
}
