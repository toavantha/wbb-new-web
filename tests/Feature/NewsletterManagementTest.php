<?php

namespace Tests\Feature;

use App\Models\Newsletter;
use App\Models\User;
use App\Services\GlobalSearch;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class NewsletterManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_newsletter_page_shows_each_issue_in_the_active_language(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('newsletters/english.pdf', 'english-pdf');
        Storage::disk('public')->put('newsletters/sinhala.pdf', 'sinhala-pdf');
        Storage::disk('public')->put('newsletters/tamil.pdf', 'tamil-pdf');

        $latest = Newsletter::factory()->create([
            'published_date' => '2026-11-01',
            'title' => 'November Citizen Brief',
            'title_si' => 'නොවැම්බර් පුරවැසි සංක්ෂිප්තය',
            'title_ta' => 'நவம்பர் குடிமக்கள் சுருக்கம்',
            'description' => 'English summary of the November newsletter.',
            'description_si' => 'නොවැම්බර් පුවත් පත්‍රිකාවේ සිංහල සාරාංශය.',
            'description_ta' => 'நவம்பர் செய்திமடலின் தமிழ் சுருக்கம்.',
            'file_path' => 'newsletters/english.pdf',
            'file_path_si' => 'newsletters/sinhala.pdf',
            'file_path_ta' => 'newsletters/tamil.pdf',
        ]);
        Newsletter::factory()->create([
            'published_date' => '2026-06-01',
            'title' => 'June Citizen Brief',
            'file_path' => 'newsletters/english.pdf',
        ]);

        $this->get(route('newsletters'))
            ->assertOk()
            ->assertSeeInOrder(['November Citizen Brief', 'June Citizen Brief'])
            ->assertSee('Issue date')
            ->assertSee('English summary of the November newsletter.')
            ->assertSee(route('newsletters.download', ['newsletter' => $latest, 'locale' => 'en']), false)
            ->assertDontSee('නොවැම්බර් පුරවැසි සංක්ෂිප්තය');

        $this->withSession(['locale' => 'si'])
            ->get(route('newsletters'))
            ->assertOk()
            ->assertSee('නිකුත් කළ දිනය')
            ->assertSee('නොවැම්බර් පුරවැසි සංක්ෂිප්තය')
            ->assertSee('නොවැම්බර් පුවත් පත්‍රිකාවේ සිංහල සාරාංශය.')
            ->assertDontSee('November Citizen Brief');

        $this->get(route('newsletters.download', ['newsletter' => $latest, 'locale' => 'si']))
            ->assertOk()
            ->assertDownload();

        $result = collect(app(GlobalSearch::class)->search('නොවැම්බර්'))
            ->firstWhere('type', 'newsletter');

        $this->assertNotNull($result);
        $this->assertSame('නොවැම්බර් පුරවැසි සංක්ෂිප්තය', $result['title']);
        $this->assertSame('si', $result['locale']);
        $this->assertSame(route('newsletters').'#newsletter-'.$latest->id, $result['url']);
    }

    public function test_sinhala_download_uses_the_english_pdf_when_no_sinhala_file_exists(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('newsletters/shared.pdf', 'shared-pdf');
        $newsletter = Newsletter::factory()->create([
            'title_si' => 'පොදු පුවත් පත්‍රිකාව',
            'file_path' => 'newsletters/shared.pdf',
            'file_path_si' => null,
        ]);

        $this->get(route('newsletters.download', ['newsletter' => $newsletter, 'locale' => 'si']))
            ->assertOk()
            ->assertDownload();
    }

    public function test_newsletter_management_requires_authentication(): void
    {
        $this->get(route('admin.newsletters.index'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_editor_can_publish_update_and_remove_a_trilingual_newsletter(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->create(['role' => 'editor']));

        $this->get(route('admin.newsletters.create'))
            ->assertOk()
            ->assertSee('Newsletter PDF')
            ->assertSee('Sinhala')
            ->assertSee('Tamil');

        $payload = $this->newsletterPayload();
        $payload['file'] = UploadedFile::fake()->create('english-newsletter.pdf', 20, 'application/pdf');
        $payload['file_si'] = UploadedFile::fake()->create('sinhala-newsletter.pdf', 20, 'application/pdf');
        $payload['file_ta'] = UploadedFile::fake()->create('tamil-newsletter.pdf', 20, 'application/pdf');

        $this->post(route('admin.newsletters.store'), $payload)
            ->assertRedirect(route('admin.newsletters.index'));

        $newsletter = Newsletter::query()->where('title', 'Citizen Brief')->firstOrFail();
        Storage::disk('public')->assertExists($newsletter->file_path);
        Storage::disk('public')->assertExists($newsletter->file_path_si);
        Storage::disk('public')->assertExists($newsletter->file_path_ta);

        $previousFile = $newsletter->file_path;
        $update = $this->newsletterPayload([
            'title' => 'Updated Citizen Brief',
            'title_si' => 'යාවත්කාලීන පුවත් පත්‍රිකාව',
            'description_ta' => 'புதுப்பிக்கப்பட்ட விளக்கம்',
        ]);
        $update['file'] = UploadedFile::fake()->create('replacement.pdf', 20, 'application/pdf');

        $this->put(route('admin.newsletters.update', $newsletter), $update)
            ->assertRedirect(route('admin.newsletters.index'));

        $newsletter->refresh();
        $this->assertSame('Updated Citizen Brief', $newsletter->title);
        $this->assertSame('යාවත්කාලීන පුවත් පත්‍රිකාව', $newsletter->title_si);
        $this->assertSame('புதுப்பிக்கப்பட்ட விளக்கம்', $newsletter->description_ta);
        $this->assertNotSame($previousFile, $newsletter->file_path);
        Storage::disk('public')->assertMissing($previousFile);
        Storage::disk('public')->assertExists($newsletter->file_path);

        $removedFile = $newsletter->file_path;
        $this->delete(route('admin.newsletters.destroy', $newsletter))
            ->assertRedirect(route('admin.newsletters.index'));

        $this->assertDatabaseMissing('newsletters', ['id' => $newsletter->id]);
        Storage::disk('public')->assertMissing($removedFile);
    }

    public function test_newsletter_without_translations_is_shown_in_english_and_still_requires_a_pdf(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->create(['role' => 'editor']));

        $this->post(route('admin.newsletters.store'), [
            'published_date' => '2026-11-01',
            'title' => 'English only brief',
            'description' => 'English description',
            'file' => UploadedFile::fake()->create('brief.pdf', 20, 'application/pdf'),
        ])->assertRedirect(route('admin.newsletters.index'));

        $this->post(route('admin.newsletters.store'), $this->newsletterPayload())
            ->assertSessionHasErrors('file');

        $this->assertDatabaseCount('newsletters', 1);

        $this->withSession(['locale' => 'si'])
            ->get(route('newsletters'))
            ->assertOk()
            ->assertSee('English only brief')
            ->assertSee('English description');

        $this->withSession(['locale' => 'ta'])
            ->get(route('newsletters'))
            ->assertOk()
            ->assertSee('English only brief');
    }

    /**
     * @param  array<string, string>  $overrides
     * @return array<string, string>
     */
    private function newsletterPayload(array $overrides = []): array
    {
        return array_merge([
            'published_date' => '2026-11-01',
            'title' => 'Citizen Brief',
            'title_si' => 'පුරවැසි සංක්ෂිප්තය',
            'title_ta' => 'குடிமக்கள் சுருக்கம்',
            'description' => 'A monthly brief for households.',
            'description_si' => 'ගෘහස්ථ සඳහා මාසික සංක්ෂිප්තයකි.',
            'description_ta' => 'குடும்பங்களுக்கான மாதாந்த சுருக்கம்.',
        ], $overrides);
    }
}
