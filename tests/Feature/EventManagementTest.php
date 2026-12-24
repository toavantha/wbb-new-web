<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\User;
use App\Services\GlobalSearch;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class EventManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_events_page_shows_each_event_in_the_active_language(): void
    {
        $this->travelTo('2026-12-01 12:00:00');
        Storage::fake('public');
        $laterEvent = Event::factory()->create([
            'event_date' => '2026-12-02',
            'name' => 'District Awareness Camp',
            'name_si' => 'දිස්ත්‍රික් දැනුවත් කිරීම',
            'name_ta' => 'மாவட்ட விழிப்புணர்வு',
            'venue' => 'Kandy District Secretariat',
            'venue_si' => 'මහනුවර දිස්ත්‍රික් ලේකම් කාර්යාලය',
            'venue_ta' => 'கண்டி மாவட்ட செயலகம்',
            'description' => 'English description of the awareness camp.',
            'description_si' => 'සිංහල විස්තරය',
            'description_ta' => 'தமிழ் விளக்கம்',
            'image_path' => 'events/english-camp.jpg',
            'image_path_si' => 'events/sinhala-camp.jpg',
            'image_path_ta' => 'events/tamil-camp.jpg',
        ]);
        $pastEvent = Event::factory()->create([
            'event_date' => '2026-06-01',
            'name' => 'Earlier Board Meeting',
        ]);

        $this->get(route('events', ['tab' => 'current']))
            ->assertOk()
            ->assertSee('District Awareness Camp')
            ->assertDontSee('Earlier Board Meeting')
            ->assertSee('Date of Event')
            ->assertSee('Kandy District Secretariat')
            ->assertSee('English description of the awareness camp.')
            ->assertSee('events/english-camp.jpg', false)
            ->assertDontSee('දිස්ත්‍රික් දැනුවත් කිරීම');

        $this->get(route('events', ['tab' => 'past']))
            ->assertOk()
            ->assertSee('Earlier Board Meeting')
            ->assertDontSee('District Awareness Camp');

        $this->withSession(['locale' => 'si'])
            ->get(route('events', ['tab' => 'current']))
            ->assertOk()
            ->assertSee('සිදුවීමේ දිනය')
            ->assertSee('දිස්ත්‍රික් දැනුවත් කිරීම')
            ->assertSee('මහනුවර දිස්ත්‍රික් ලේකම් කාර්යාලය')
            ->assertSee('සිංහල විස්තරය')
            ->assertSee('events/sinhala-camp.jpg', false)
            ->assertDontSee('District Awareness Camp');

        $this->withSession(['locale' => 'ta'])
            ->get(route('events', ['tab' => 'current']))
            ->assertOk()
            ->assertSee('நிகழ்வுத் தேதி')
            ->assertSee('மாவட்ட விழிப்புணர்வு')
            ->assertSee('கண்டி மாவட்ட செயலகம்')
            ->assertSee('தமிழ் விளக்கம்')
            ->assertSee('events/tamil-camp.jpg', false);

        $result = collect(app(GlobalSearch::class)->search('දිස්ත්‍රික්'))
            ->firstWhere('type', 'event');

        $this->assertNotNull($result);
        $this->assertSame('දිස්ත්‍රික් දැනුවත් කිරීම', $result['title']);
        $this->assertSame('si', $result['locale']);
        $this->assertSame(route('events', ['tab' => 'current']).'#event-'.$laterEvent->id, $result['url']);

        $pastResult = collect(app(GlobalSearch::class)->search('Earlier Board Meeting'))
            ->firstWhere('type', 'event');

        $this->assertNotNull($pastResult);
        $this->assertSame(route('events', ['tab' => 'past']).'#event-'.$pastEvent->id, $pastResult['url']);
    }

    public function test_events_page_separates_current_and_past_events_by_date(): void
    {
        $this->travelTo('2026-12-22 12:00:00');

        Event::factory()->create([
            'event_date' => '2026-12-22',
            'name' => 'Today Community Forum',
        ]);
        Event::factory()->create([
            'event_date' => '2026-12-23',
            'name' => 'Tomorrow Awareness Session',
        ]);
        Event::factory()->create([
            'event_date' => '2026-12-21',
            'name' => 'Past Outreach Event',
        ]);

        $this->get(route('events', ['tab' => 'current']))
            ->assertOk()
            ->assertSee('Current Events')
            ->assertSeeInOrder(['Today Community Forum', 'Tomorrow Awareness Session'])
            ->assertDontSee('Past Outreach Event')
            ->assertSee('href="'.route('events', ['tab' => 'past']).'"', false);

        $this->get(route('events', ['tab' => 'past']))
            ->assertOk()
            ->assertSee('Past Events')
            ->assertSee('Past Outreach Event')
            ->assertDontSee('Today Community Forum')
            ->assertDontSee('Tomorrow Awareness Session')
            ->assertSee('href="'.route('events', ['tab' => 'current']).'"', false);
    }

    public function test_homepage_shows_only_the_three_nearest_events_from_today_onward(): void
    {
        $this->travelTo('2026-12-22 12:00:00');

        Event::factory()->create([
            'event_date' => '2026-12-22',
            'name' => 'Today Community Forum',
        ]);
        Event::factory()->create([
            'event_date' => '2026-12-23',
            'name' => 'Tomorrow Awareness Session',
        ]);
        Event::factory()->create([
            'event_date' => '2026-12-24',
            'name' => 'Upcoming Board Workshop',
        ]);
        Event::factory()->create([
            'event_date' => '2026-12-25',
            'name' => 'Later Community Meeting',
        ]);
        Event::factory()->create([
            'event_date' => '2026-12-21',
            'name' => 'Past Outreach Event',
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSeeInOrder([
                'Today Community Forum',
                'Tomorrow Awareness Session',
                'Upcoming Board Workshop',
            ])
            ->assertDontSee('Later Community Meeting')
            ->assertDontSee('Past Outreach Event');
    }

    public function test_homepage_event_tile_links_to_its_entry_on_the_events_page(): void
    {
        $event = Event::factory()->create([
            'event_date' => today()->addDay(),
            'name' => 'Community Support Workshop',
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('href="'.route('events').'#event-'.$event->id.'"', false);

        $this->get(route('events'))
            ->assertOk()
            ->assertSee('id="event-'.$event->id.'"', false)
            ->assertSee('Community Support Workshop');
    }

    public function test_events_page_uses_the_english_image_when_a_translation_has_none(): void
    {
        Event::factory()->create([
            'event_date' => today()->addDay(),
            'name_si' => 'පමණක් සිංහල නම',
            'image_path' => 'events/shared-photo.jpg',
            'image_path_si' => null,
        ]);

        $this->withSession(['locale' => 'si'])
            ->get(route('events'))
            ->assertOk()
            ->assertSee('පමණක් සිංහල නම')
            ->assertSee('events/shared-photo.jpg', false);
    }

    public function test_event_management_requires_authentication(): void
    {
        $this->get(route('admin.events.index'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_editor_can_publish_update_and_remove_a_trilingual_event(): void
    {
        $this->travelTo('2026-12-01 12:00:00');
        Storage::fake('public');
        $this->actingAs(User::factory()->create(['role' => 'editor']));

        $this->get(route('admin.events.create'))
            ->assertOk()
            ->assertSee('Name of Event')
            ->assertSee('Sinhala')
            ->assertSee('Tamil');

        $payload = $this->eventPayload();
        $payload['image'] = UploadedFile::fake()->image('english-event.jpg');
        $payload['image_si'] = UploadedFile::fake()->image('sinhala-event.jpg');
        $payload['image_ta'] = UploadedFile::fake()->image('tamil-event.jpg');

        $this->post(route('admin.events.store'), $payload)
            ->assertRedirect(route('admin.events.index'));

        $event = Event::query()->where('name', 'Citizen Clinic')->firstOrFail();
        Storage::disk('public')->assertExists($event->image_path);
        Storage::disk('public')->assertExists($event->image_path_si);
        Storage::disk('public')->assertExists($event->image_path_ta);
        $this->assertDatabaseHas('cms_activity_logs', [
            'subject_type' => 'event',
            'subject_id' => $event->id,
            'action' => 'created',
        ]);

        $this->get(route('events'))
            ->assertOk()
            ->assertSee('Citizen Clinic')
            ->assertSee('Colombo Head Office');

        $previousImage = $event->image_path;
        $update = $this->eventPayload([
            'name' => 'Updated Citizen Clinic',
            'name_si' => 'යාවත්කාලීන සායනය',
            'venue_ta' => 'புதுப்பிக்கப்பட்ட இடம்',
        ]);
        $update['image'] = UploadedFile::fake()->image('replacement.jpg');

        $this->put(route('admin.events.update', $event), $update)
            ->assertRedirect(route('admin.events.index'));

        $event->refresh();
        $this->assertSame('Updated Citizen Clinic', $event->name);
        $this->assertSame('යාවත්කාලීන සායනය', $event->name_si);
        $this->assertSame('புதுப்பிக்கப்பட்ட இடம்', $event->venue_ta);
        $this->assertNotSame($previousImage, $event->image_path);
        Storage::disk('public')->assertMissing($previousImage);
        Storage::disk('public')->assertExists($event->image_path);

        $removedImage = $event->image_path;
        $this->delete(route('admin.events.destroy', $event))
            ->assertRedirect(route('admin.events.index'));

        $this->assertDatabaseMissing('events', ['id' => $event->id]);
        Storage::disk('public')->assertMissing($removedImage);
    }

    public function test_event_without_translations_is_shown_in_english(): void
    {
        $this->travelTo('2026-12-01 12:00:00');
        Storage::fake('public');
        $this->actingAs(User::factory()->create(['role' => 'editor']));

        $this->post(route('admin.events.store'), [
            'event_date' => '2026-12-02',
            'name' => 'English only clinic',
            'venue' => 'Colombo',
            'description' => 'English description',
            'image' => UploadedFile::fake()->image('clinic.jpg'),
        ])->assertRedirect(route('admin.events.index'));

        $this->assertDatabaseCount('events', 1);

        $this->withSession(['locale' => 'si'])
            ->get(route('events'))
            ->assertOk()
            ->assertSee('English only clinic')
            ->assertSee('Colombo')
            ->assertSee('English description');

        $this->withSession(['locale' => 'ta'])
            ->get(route('events'))
            ->assertOk()
            ->assertSee('English only clinic');
    }

    public function test_event_can_be_created_without_an_image_using_the_wbb_default(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'editor']));
        $this->get(route('admin.events.create'))
            ->assertOk()
            ->assertSee('Image (optional)')
            ->assertSee('If you do not upload an image, the WBB default event image will be used.')
            ->assertDontSee('id="image" accept="image/jpeg,image/png,image/webp" required', false);

        $this->post(route('admin.events.store'), $this->eventPayload([
            'event_date' => today()->addDay()->toDateString(),
        ]))->assertRedirect(route('admin.events.index'));

        $event = Event::query()->where('name', 'Citizen Clinic')->firstOrFail();
        $this->assertSame('images/wbb-default-event.jpg', $event->image_path);
        $this->assertSame(asset('images/wbb-default-event.jpg'), $event->imageUrl());
        $this->assertFileExists(public_path('images/wbb-default-event.jpg'));
    }

    /**
     * @param  array<string, string>  $overrides
     * @return array<string, string>
     */
    private function eventPayload(array $overrides = []): array
    {
        return array_merge([
            'event_date' => '2026-12-02',
            'name' => 'Citizen Clinic',
            'name_si' => 'පුරවැසි සායනය',
            'name_ta' => 'குடிமக்கள் மருத்துவ முகாம்',
            'venue' => 'Colombo Head Office',
            'venue_si' => 'කොළඹ ප්‍රධාන කාර්යාලය',
            'venue_ta' => 'கொழும்பு தலைமை அலுவலகம்',
            'description' => 'A clinic for household registration questions.',
            'description_si' => 'ගෘහස්ථ ලියාපදිංචිය පිළිබඳ සායනයකි.',
            'description_ta' => 'குடும்பப் பதிவு தொடர்பான கேள்விகளுக்கான முகாம்.',
        ], $overrides);
    }
}
