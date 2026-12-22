<?php

namespace Tests\Feature;

use App\Models\Career;
use App\Models\NewsItem;
use App\Models\Procurement;
use App\Models\Publication;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class UnpublishedFileTest extends TestCase
{
    use RefreshDatabase;

    public function test_unpublishing_a_document_takes_the_file_offline_for_guests_and_cms_users(): void
    {
        Storage::fake('public');
        Storage::fake('local');

        $path = UploadedFile::fake()->create('gazette.pdf', 40, 'application/pdf')
            ->store('publications', 'public');
        $publication = Publication::factory()->create([
            'title' => 'Unpublished Gazette',
            'category' => 'Gazettes',
            'file_path' => $path,
            'is_active' => true,
        ]);

        $this->actingAs(User::factory()->create())
            ->put(route('admin.publications.update', $publication), [
                'title' => 'Unpublished Gazette',
                'category' => 'Gazettes',
                'language' => 'English',
                'published_date' => '2026-01-15',
                'is_active' => '0',
            ])
            ->assertRedirect(route('admin.publications.index'));

        Storage::disk('public')->assertMissing($path);
        Storage::disk('local')->assertExists($path);

        $this->get(route('publications.download', $publication))->assertNotFound();
    }

    public function test_expired_procurement_stays_on_the_public_expired_tab_and_can_be_downloaded(): void
    {
        Storage::fake('public');
        Storage::fake('local');

        $path = UploadedFile::fake()->create('expired-tender.pdf', 20, 'application/pdf')
            ->store('procurements/en', 'public');
        $procurement = Procurement::factory()->create([
            'title' => 'Expired Office Supplies Tender',
            'deadline_date' => now()->subDay()->toDateString(),
            'is_active' => true,
            'file_path' => $path,
        ]);

        $this->get(route('procurements', ['status' => 'expired']))
            ->assertOk()
            ->assertSee('Expired Office Supplies Tender')
            ->assertSee(route('procurements.download', [$procurement, 'en']), false);

        $this->get(route('procurements.download', [$procurement, 'en']))
            ->assertOk();

        Storage::disk('public')->assertExists($path);
        Storage::disk('local')->assertMissing($path);
    }

    public function test_expired_vacancy_documents_remain_publicly_downloadable(): void
    {
        Storage::fake('public');
        Storage::fake('local');

        $path = UploadedFile::fake()->create('terms.pdf', 12, 'application/pdf')
            ->store('vacancies/en/tor', 'public');
        $career = Career::create([
            'title' => 'Expired vacancy',
            'department' => 'Operations',
            'employment_type' => 'Full-Time',
            'location' => 'Colombo',
            'description' => 'Review benefit applications.',
            'qualifications' => 'Relevant degree and experience.',
            'closing_date' => now()->subDay()->toDateString(),
            'is_active' => true,
            'tor_file_path' => $path,
        ]);

        $this->get(route('careers', ['status' => 'expired']))
            ->assertOk()
            ->assertSee('Expired vacancy')
            ->assertSee(route('careers.documents.download', [$career, 'tor']), false);

        $this->get(route('careers.documents.download', [$career, 'tor']))
            ->assertOk();

        Storage::disk('public')->assertExists($path);
        Storage::disk('local')->assertMissing($path);
    }

    public function test_unpublishing_a_news_article_takes_its_photos_offline(): void
    {
        Storage::fake('public');
        Storage::fake('local');

        $newsItem = NewsItem::create([
            'title' => 'Draft outreach',
            'slug' => 'draft-outreach',
            'category' => 'Latest News',
            'content' => 'The Board held an outreach programme.',
            'published_date' => '2026-10-23',
            'is_published' => true,
        ]);
        $path = 'news/'.$newsItem->id.'/main/photo.png';
        Storage::disk('public')->put($path, 'photo');
        $newsItem->update(['main_image_path' => $path]);

        $this->actingAs(User::factory()->create())
            ->put(route('admin.news.update', $newsItem), [
                'title' => 'Draft outreach',
                'category' => 'Latest News',
                'content' => 'The Board held an outreach programme.',
                'published_date' => '2026-10-23',
                'is_published' => '0',
            ])
            ->assertRedirect(route('admin.news.index'));

        Storage::disk('public')->assertMissing($path);
        Storage::disk('local')->assertExists($path);
    }
}
