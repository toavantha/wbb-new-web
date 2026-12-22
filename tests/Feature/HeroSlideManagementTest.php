<?php

namespace Tests\Feature;

use App\Models\HeroSlide;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class HeroSlideManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_shows_the_existing_hero_photographs_with_ken_burns_motion(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk()
            ->assertSee('data-hero-slideshow', false)
            ->assertSee('images/hero-bg.jpg', false)
            ->assertSee('images/hero/sliderimgone.jpg', false)
            ->assertSee('images/hero/sliderimgseven.jpg', false)
            ->assertSee('data-kenburns="zoom-in"', false)
            ->assertSee('data-kenburns="pan-right"', false)
            ->assertSee('data-kenburns="zoom-out"', false)
            ->assertSee('data-kenburns="pan-up"', false);
        $this->assertDatabaseCount('hero_slides', 8);
    }

    public function test_homepage_shows_active_hero_photographs_in_display_order(): void
    {
        HeroSlide::query()->update(['is_active' => false]);
        HeroSlide::factory()->create([
            'image_path' => 'images/hero/second-slide.jpg',
            'motion' => 'zoom-out',
            'sort_order' => 2,
        ]);
        HeroSlide::factory()->create([
            'image_path' => 'images/hero/hidden-slide.jpg',
            'motion' => 'pan-up',
            'sort_order' => 0,
            'is_active' => false,
        ]);
        HeroSlide::factory()->create([
            'image_path' => 'images/hero/first-slide.jpg',
            'motion' => 'pan-right',
            'sort_order' => 1,
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSeeInOrder([
                'images/hero/first-slide.jpg',
                'images/hero/second-slide.jpg',
            ])
            ->assertDontSee('images/hero/hidden-slide.jpg', false)
            ->assertDontSee('images/hero-bg.jpg', false);
    }

    public function test_homepage_omits_the_slideshow_when_every_photograph_is_hidden(): void
    {
        HeroSlide::query()->update(['is_active' => false]);

        $this->get(route('home'))
            ->assertOk()
            ->assertDontSee('data-hero-slideshow', false);
    }

    public function test_hero_slide_management_requires_authentication(): void
    {
        $this->get(route('admin.hero-slides.index'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_editor_can_add_replace_and_remove_a_homepage_photograph(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->create(['role' => 'editor']));

        $slideshow = $this->get(route('admin.hero-slides.index'))
            ->assertOk()
            ->assertSee('Home Page')
            ->assertSee('Homepage Slideshow')
            ->assertSee('Important Information')
            ->assertSee('Media')
            ->assertSee('News & Press Releases', false)
            ->assertSee('Newsletters')
            ->assertSee('Video Gallery')
            ->assertSee('Events')
            ->assertSee('Add Photograph')
            ->assertSee('hero-bg.jpg')
            ->assertDontSee('Citizen Inquiries')
            ->assertDontSee('Government Affiliation')
            ->assertDontSee('CMS Modules');

        $this->assertMatchesRegularExpression(
            '/id="admin-home-menu".*Homepage Slideshow.*Important Information/s',
            $slideshow->getContent(),
        );
        $this->assertMatchesRegularExpression(
            '/id="admin-media-menu".*News & Press Releases.*Newsletters.*Video Gallery.*Events/s',
            $slideshow->getContent(),
        );
        $this->assertMatchesRegularExpression(
            '/Content Modules.*id="admin-home-menu".*id="admin-about-menu".*Employee Directory.*Welfare Schemes.*id="admin-documents-menu".*FAQs.*id="admin-media-menu".*id="admin-rti-menu".*Procurements & Tenders.*Vacancies & Careers.*id="admin-legal-menu"/s',
            $slideshow->getContent(),
        );
        $this->get(route('admin.hero-slides.create'))
            ->assertOk()
            ->assertSee('Ken Burns effect');

        $response = $this->post(route('admin.hero-slides.store'), [
            'image' => UploadedFile::fake()->image('ceremony.jpg'),
            'motion' => 'pan-up',
            'sort_order' => 9,
            'is_active' => '1',
        ]);
        $slide = HeroSlide::query()->where('motion', 'pan-up')->where('sort_order', 9)->firstOrFail();

        $response->assertRedirect(route('admin.hero-slides.index'));
        $this->assertTrue($slide->is_active);
        Storage::disk('public')->assertExists($slide->image_path);
        $this->assertDatabaseHas('cms_activity_logs', [
            'subject_type' => 'hero_slide',
            'subject_id' => $slide->id,
            'action' => 'created',
        ]);
        $this->assertDatabaseHas('cms_activity_logs', [
            'subject_type' => 'hero_slide_photo',
            'subject_id' => $slide->id,
            'action' => 'uploaded',
        ]);
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('data-kenburns="pan-up"', false)
            ->assertSee($slide->image_path, false);

        $this->get(route('admin.hero-slides.edit', $slide))
            ->assertOk()
            ->assertSee('Pan up');

        $previousImagePath = $slide->image_path;
        $this->put(route('admin.hero-slides.update', $slide), [
            'image' => UploadedFile::fake()->image('replacement.jpg'),
            'motion' => 'zoom-in',
            'sort_order' => 3,
            'is_active' => '0',
        ])->assertRedirect(route('admin.hero-slides.index'));

        $slide->refresh();
        $this->assertSame('zoom-in', $slide->motion);
        $this->assertSame(3, $slide->sort_order);
        $this->assertFalse($slide->is_active);
        $this->assertNotSame($previousImagePath, $slide->image_path);
        Storage::disk('public')->assertMissing($previousImagePath);
        Storage::disk('public')->assertExists($slide->image_path);
        $this->get(route('home'))->assertDontSee($slide->image_path, false);
        $this->assertDatabaseHas('cms_activity_logs', [
            'subject_type' => 'hero_slide',
            'subject_id' => $slide->id,
            'action' => 'updated',
        ]);
        $this->assertDatabaseHas('cms_activity_logs', [
            'subject_type' => 'hero_slide_photo',
            'subject_id' => $slide->id,
            'action' => 'removed',
        ]);

        $removedImagePath = $slide->image_path;
        $this->delete(route('admin.hero-slides.destroy', $slide))
            ->assertRedirect(route('admin.hero-slides.index'));

        $this->assertDatabaseMissing('hero_slides', ['id' => $slide->id]);
        Storage::disk('public')->assertMissing($removedImagePath);
        $this->assertDatabaseHas('cms_activity_logs', [
            'subject_type' => 'hero_slide',
            'subject_id' => $slide->id,
            'action' => 'deleted',
        ]);
    }

    public function test_removing_a_bundled_homepage_photograph_keeps_the_original_file(): void
    {
        $slide = HeroSlide::query()->where('image_path', 'images/hero-bg.jpg')->firstOrFail();
        $this->actingAs(User::factory()->create(['role' => 'editor']));

        $this->delete(route('admin.hero-slides.destroy', $slide))
            ->assertRedirect(route('admin.hero-slides.index'));

        $this->assertDatabaseMissing('hero_slides', ['id' => $slide->id]);
        $this->assertFileExists(public_path('images/hero-bg.jpg'));
    }

    public function test_homepage_photograph_must_be_an_image(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->create(['role' => 'editor']));

        $response = $this->from(route('admin.hero-slides.create'))
            ->post(route('admin.hero-slides.store'), [
                'image' => UploadedFile::fake()->create('notes.txt', 10, 'text/plain'),
                'motion' => 'zoom-in',
                'sort_order' => 9,
                'is_active' => '1',
            ]);

        $response->assertRedirect(route('admin.hero-slides.create'))
            ->assertSessionHasErrors('image');
        $this->assertDatabaseCount('hero_slides', 8);
        Storage::disk('public')->assertDirectoryEmpty('hero-slides');
    }

    public function test_homepage_photograph_motion_must_be_a_ken_burns_effect(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->create(['role' => 'editor']));

        $response = $this->from(route('admin.hero-slides.create'))
            ->post(route('admin.hero-slides.store'), [
                'image' => UploadedFile::fake()->image('ceremony.jpg'),
                'motion' => 'spin',
                'sort_order' => 9,
            ]);

        $response->assertRedirect(route('admin.hero-slides.create'))
            ->assertSessionHasErrors('motion');
        $this->assertDatabaseCount('hero_slides', 8);
        Storage::disk('public')->assertDirectoryEmpty('hero-slides');
    }
}
