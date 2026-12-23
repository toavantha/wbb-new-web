<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Video;
use App\Services\GlobalSearch;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VideoGalleryTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_gallery_lists_active_videos_and_opens_a_player(): void
    {
        $visible = Video::factory()->create([
            'title' => 'English briefing',
            'description' => 'How the board selects households.',
            'uploaded_at' => '2026-11-02',
            'video_url' => 'https://www.youtube.com/watch?v=aqz-KE-bpKQ',
        ]);
        Video::factory()->create([
            'title' => 'Hidden briefing',
            'is_active' => false,
        ]);

        $this->get(route('videos'))
            ->assertOk()
            ->assertSee('English briefing')
            ->assertSee('How the board selects households.')
            ->assertSee('02/11/2026')
            ->assertSee('aqz-KE-bpKQ')
            ->assertSee(__('site.videos.player.play'))
            ->assertSee(__('site.videos.player.pause'), false)
            ->assertSee(__('site.videos.player.rewind'))
            ->assertSee(__('site.videos.player.previous'))
            ->assertSee(__('site.videos.player.next'))
            ->assertSee(__('site.videos.player.mute'))
            ->assertSee(__('site.videos.player.volume'))
            ->assertSee('id="video-player"', false)
            ->assertSee('data-playlist=', false)
            ->assertDontSee('<script type="application/json" id="video-gallery-data">', false)
            ->assertDontSee('Hidden briefing');

        $this->get(route('home'))
            ->assertOk()
            ->assertSee(route('videos'), false)
            ->assertSee(__('site.nav.video_gallery'));

        $results = collect(app(GlobalSearch::class)->search('English briefing'));
        $videoResult = $results->firstWhere('type', 'video');

        $this->assertNotNull($videoResult);
        $this->assertSame(route('videos').'#video-'.$visible->id, $videoResult['url']);
    }

    public function test_gallery_uses_english_when_a_translation_is_missing(): void
    {
        Video::factory()->create([
            'title' => 'English only briefing',
            'title_si' => null,
            'title_ta' => null,
            'description' => 'English only description',
            'description_si' => null,
            'description_ta' => '',
            'video_url' => 'https://cdn.example.com/briefing.mp4',
        ]);

        $this->withSession(['locale' => 'si'])
            ->get(route('videos'))
            ->assertOk()
            ->assertSee('English only briefing')
            ->assertSee('English only description');

        $this->withSession(['locale' => 'ta'])
            ->get(route('videos'))
            ->assertOk()
            ->assertSee('English only briefing');
    }

    public function test_video_create_form_defaults_upload_date_to_today(): void
    {
        $this->travelTo('2026-11-30 12:00:00');
        $this->actingAs(User::factory()->create());

        $this->get(route('admin.videos.create'))
            ->assertOk()
            ->assertSee("type=\"date\"\n    value=\"2026-11-30\"\n    name=\"uploaded_at\" id=\"uploaded_at\"", false);
    }

    public function test_video_management_requires_authentication_and_a_supported_link(): void
    {
        $this->get(route('admin.videos.index'))
            ->assertRedirect(route('admin.login'));

        $this->actingAs(User::factory()->create());

        $this->from(route('admin.videos.create'))
            ->post(route('admin.videos.store'), $this->videoInput([
                'video_url' => 'https://example.com/not-a-video',
            ]))
            ->assertRedirect(route('admin.videos.create'))
            ->assertSessionHasErrors('video_url');

        $this->assertDatabaseCount('videos', 0);

        $this->post(route('admin.videos.store'), $this->videoInput([
            'title_si' => '',
            'title_ta' => '',
            'description_si' => '',
            'description_ta' => '',
            'video_url' => 'https://vimeo.com/123456789',
        ]))->assertRedirect(route('admin.videos.index'));

        $this->assertDatabaseHas('videos', [
            'title' => 'Citizen briefing',
            'video_url' => 'https://vimeo.com/123456789',
        ]);

        $video = Video::query()->firstOrFail();

        $this->put(route('admin.videos.update', $video), $this->videoInput([
            'title' => 'Updated briefing',
            'video_url' => 'https://dai.ly/x7tgad0',
        ]))->assertRedirect(route('admin.videos.index'));

        $this->assertSame('https://dai.ly/x7tgad0', $video->refresh()->video_url);

        $this->delete(route('admin.videos.destroy', $video))
            ->assertRedirect(route('admin.videos.index'));

        $this->assertDatabaseMissing('videos', ['id' => $video->id]);
    }

    public function test_a_video_can_be_published_without_an_english_description(): void
    {
        $this->actingAs(User::factory()->create());

        $this->post(route('admin.videos.store'), $this->videoInput([
            'title' => 'Briefing without a description',
            'description' => '   ',
            'description_si' => '',
            'description_ta' => '',
        ]))->assertRedirect(route('admin.videos.index'));

        $this->assertDatabaseHas('videos', [
            'title' => 'Briefing without a description',
            'description' => null,
        ]);

        $this->get(route('videos'))
            ->assertOk()
            ->assertSee('Briefing without a description');
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function videoInput(array $overrides = []): array
    {
        return array_merge([
            'title' => 'Citizen briefing',
            'title_si' => 'පුරවැසි වීඩියෝව',
            'title_ta' => 'குடிமக்கள் காணொளி',
            'description' => 'A short English description.',
            'description_si' => 'සිංහල විස්තරය',
            'description_ta' => 'தமிழ் விளக்கம்',
            'uploaded_at' => '2026-11-30',
            'video_url' => 'https://www.youtube.com/watch?v=aqz-KE-bpKQ',
            'is_active' => '1',
        ], $overrides);
    }
}
