<?php

namespace Tests\Feature;

use App\Models\CmsActivityLog;
use App\Models\InformationOfficer;
use App\Models\RtiDocument;
use App\Models\RtiRegulationDocument;
use App\Models\User;
use App\Services\GlobalSearch;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RtiManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_rti_menu_lists_the_four_sections(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee(__('site.nav.rti'))
            ->assertSee(__('site.nav.rti_act'))
            ->assertSee(__('site.nav.rti_regulations'))
            ->assertSee(__('site.nav.rti_application_form'))
            ->assertSee(__('site.nav.rti_information_officer'))
            ->assertSee(route('rti.act'), false)
            ->assertSee(route('rti.regulations'), false)
            ->assertSee(route('rti.application-form'), false)
            ->assertSee(route('rti.information-officer'), false);
    }

    public function test_unpublished_rti_pages_show_an_empty_state(): void
    {
        $this->get(route('rti.act'))
            ->assertOk()
            ->assertSee(__('site.nav.rti_act'))
            ->assertSee(__('site.rti.document_empty'))
            ->assertDontSee('<iframe', false);

        $this->get(route('rti.information-officer'))
            ->assertOk()
            ->assertSee(__('site.rti.officer_empty'))
            ->assertSee(__('site.hotline'));
    }

    public function test_editor_can_publish_an_rti_pdf_for_each_language(): void
    {
        Storage::fake('public');
        $editor = User::factory()->create();

        $this->actingAs($editor)
            ->put(route('admin.rti.documents.update', 'act'), [
                'file' => UploadedFile::fake()->create('act-en.pdf', 20, 'application/pdf'),
                'file_si' => UploadedFile::fake()->create('act-si.pdf', 20, 'application/pdf'),
            ])
            ->assertRedirect(route('admin.rti.documents.edit', 'act'));

        $document = RtiDocument::query()->where('section', 'act')->firstOrFail();

        $this->assertNotSame($document->file_path, $document->file_path_si);
        Storage::disk('public')->assertExists($document->file_path);
        Storage::disk('public')->assertExists((string) $document->file_path_si);
        $this->assertDatabaseHas('cms_activity_logs', [
            'subject_type' => 'rti_document',
            'subject_id' => $document->id,
            'action' => 'created',
        ]);

        $this->get(route('rti.act'))
            ->assertOk()
            ->assertSee('<iframe', false)
            ->assertSee(route('rti.file', ['section' => 'act', 'locale' => 'en']), false)
            ->assertSee(route('rti.download', ['section' => 'act', 'locale' => 'en']), false);

        $this->get(route('rti.file', ['section' => 'act', 'locale' => 'en']))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf')
            ->assertHeader('content-disposition', 'inline; filename="rti-act.pdf"');

        $this->withSession(['locale' => 'si'])
            ->get(route('rti.file', ['section' => 'act', 'locale' => 'si']))
            ->assertOk()
            ->assertHeader('content-disposition', 'inline; filename="rti-act.pdf"');

        $this->assertSame($document->file_path_si, $document->fresh()->filePath('si'));
    }

    public function test_sinhala_viewer_uses_the_english_pdf_when_no_sinhala_file_exists(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('rti-documents/shared.pdf', 'shared-pdf');
        $document = RtiRegulationDocument::factory()->create([
            'locale' => 'en',
            'title' => 'Gazetted regulations',
            'file_path' => 'rti-documents/shared.pdf',
        ]);

        $this->withSession(['locale' => 'si'])
            ->get(route('rti.regulations'))
            ->assertOk()
            ->assertSee('Gazetted regulations')
            ->assertSee(__('site.rti.english_fallback'))
            ->assertSee(route('rti.regulations.file', $document), false);

        $this->withSession(['locale' => 'si'])
            ->get(route('rti.regulations.file', $document))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }

    public function test_editor_can_publish_several_regulation_documents_in_each_language(): void
    {
        Storage::fake('public');
        $editor = User::factory()->create();

        $this->actingAs($editor)
            ->post(route('admin.rti.regulations.store'), [
                'locale' => 'en',
                'title' => 'Gazette 2024',
                'file' => UploadedFile::fake()->create('gazette-2024.pdf', 20, 'application/pdf'),
            ])
            ->assertRedirect(route('admin.rti.documents.edit', 'regulations'));

        $this->actingAs($editor)
            ->post(route('admin.rti.regulations.store'), [
                'locale' => 'en',
                'title' => 'Gazette 2025',
                'file' => UploadedFile::fake()->create('gazette-2025.pdf', 20, 'application/pdf'),
            ])
            ->assertRedirect(route('admin.rti.documents.edit', 'regulations'));

        $this->actingAs($editor)
            ->post(route('admin.rti.regulations.store'), [
                'locale' => 'si',
                'title' => 'රෙගුලාසි 2025',
                'file' => UploadedFile::fake()->create('regulations-si.pdf', 20, 'application/pdf'),
            ])
            ->assertRedirect(route('admin.rti.documents.edit', 'regulations'));

        $english = RtiRegulationDocument::query()->where('locale', 'en')->orderBy('id')->get();
        $sinhala = RtiRegulationDocument::query()->where('locale', 'si')->firstOrFail();

        $this->assertCount(2, $english);
        Storage::disk('public')->assertExists($english[0]->file_path);
        Storage::disk('public')->assertExists($english[1]->file_path);
        Storage::disk('public')->assertExists($sinhala->file_path);
        $this->assertDatabaseHas('cms_activity_logs', [
            'subject_type' => 'rti_regulation_document',
            'subject_id' => $english[0]->id,
            'action' => 'uploaded',
        ]);

        $this->actingAs($editor)
            ->get(route('admin.rti.documents.edit', 'regulations'))
            ->assertOk()
            ->assertSee('Gazette 2024')
            ->assertSee('Gazette 2025')
            ->assertSee('රෙගුලාසි 2025')
            ->assertSee('Add Document');

        $this->get(route('rti.regulations'))
            ->assertOk()
            ->assertSee('Gazette 2024')
            ->assertSee('Gazette 2025')
            ->assertDontSee('රෙගුලාසි 2025')
            ->assertSee(route('rti.regulations.file', $english[0]), false);

        $this->get(route('rti.regulations', ['document' => $english[1]->id]))
            ->assertOk()
            ->assertSee(route('rti.regulations.file', $english[1]), false);

        $this->withSession(['locale' => 'si'])
            ->get(route('rti.regulations'))
            ->assertOk()
            ->assertSee('රෙගුලාසි 2025')
            ->assertDontSee('Gazette 2024')
            ->assertDontSee(__('site.rti.english_fallback'));

        $this->get(route('rti.regulations.download', $sinhala))
            ->assertOk()
            ->assertHeader('content-disposition', 'attachment; filename=rti-regulations-'.$sinhala->id.'.pdf');
    }

    public function test_removing_a_regulation_document_deletes_its_file(): void
    {
        Storage::fake('public');
        $editor = User::factory()->create();

        $this->actingAs($editor)
            ->post(route('admin.rti.regulations.store'), [
                'locale' => 'ta',
                'title' => 'தமிழ் வழிகாட்டி 2025',
                'file' => UploadedFile::fake()->create('regulations-ta.pdf', 20, 'application/pdf'),
            ])
            ->assertRedirect();

        $document = RtiRegulationDocument::query()->firstOrFail();

        $this->actingAs($editor)
            ->delete(route('admin.rti.regulations.destroy', $document))
            ->assertRedirect(route('admin.rti.documents.edit', 'regulations'));

        Storage::disk('public')->assertMissing($document->file_path);
        $this->assertDatabaseMissing('rti_regulation_documents', ['id' => $document->id]);

        $this->withSession(['locale' => 'ta'])
            ->get(route('rti.regulations'))
            ->assertOk()
            ->assertSee(__('site.rti.document_empty'))
            ->assertDontSee('தமிழ் வழிகாட்டி 2025');
    }

    public function test_guest_and_invalid_regulation_uploads_are_rejected(): void
    {
        $this->post(route('admin.rti.regulations.store'), [
            'locale' => 'en',
            'title' => 'Gazette',
            'file' => UploadedFile::fake()->create('gazette.pdf', 20, 'application/pdf'),
        ])->assertRedirect(route('admin.login'));

        $this->actingAs(User::factory()->create())
            ->post(route('admin.rti.regulations.store'), [
                'locale' => 'en',
                'title' => '',
                'file' => UploadedFile::fake()->create('notes.txt', 10, 'text/plain'),
            ])
            ->assertSessionHasErrors(['title', 'file']);

        $this->assertDatabaseCount('rti_regulation_documents', 0);
    }

    public function test_replacing_an_rti_pdf_removes_the_previous_file(): void
    {
        Storage::fake('public');
        $editor = User::factory()->create();

        $this->actingAs($editor)->put(route('admin.rti.documents.update', 'application-form'), [
            'file' => UploadedFile::fake()->create('form-v1.pdf', 20, 'application/pdf'),
        ])->assertRedirect();

        $originalPath = RtiDocument::query()->where('section', 'application-form')->firstOrFail()->file_path;

        $this->actingAs($editor)->put(route('admin.rti.documents.update', 'application-form'), [
            'file' => UploadedFile::fake()->create('form-v2.pdf', 20, 'application/pdf'),
        ])->assertRedirect();

        $replacement = RtiDocument::query()->where('section', 'application-form')->firstOrFail();

        Storage::disk('public')->assertMissing($originalPath);
        Storage::disk('public')->assertExists($replacement->file_path);
        $this->assertNotSame($originalPath, $replacement->file_path);
        $this->assertTrue(
            CmsActivityLog::query()
                ->where('subject_type', 'rti_document_file')
                ->where('action', 'removed')
                ->exists()
        );
    }

    public function test_guest_and_invalid_rti_uploads_are_rejected(): void
    {
        $this->get(route('admin.rti.documents.edit', 'act'))
            ->assertRedirect(route('admin.login'));

        $this->actingAs(User::factory()->create())
            ->put(route('admin.rti.documents.update', 'act'), [
                'file' => UploadedFile::fake()->create('notes.txt', 10, 'text/plain'),
            ])
            ->assertSessionHasErrors('file');

        $this->assertDatabaseCount('rti_documents', 0);
    }

    public function test_editor_can_publish_the_information_officer_in_three_languages(): void
    {
        Storage::fake('public');
        $editor = User::factory()->create();

        $this->actingAs($editor)
            ->put(route('admin.rti.information-officer.update'), [
                'name' => 'Nimal Perera',
                'name_si' => 'නිමල් පෙරේරා',
                'name_ta' => 'நிமல் பெரேரா',
                'telephone' => '0112672252',
                'mobile' => '0771234567',
                'email' => 'rti@wbb.gov.lk',
                'photo' => UploadedFile::fake()->image('officer.jpg'),
            ])
            ->assertRedirect(route('admin.rti.information-officer.edit'));

        $officer = InformationOfficer::query()->firstOrFail();
        Storage::disk('public')->assertExists($officer->photo_path);

        $this->get(route('rti.information-officer'))
            ->assertOk()
            ->assertSee('Nimal Perera')
            ->assertSee('0112672252')
            ->assertSee('0771234567')
            ->assertSee('rti@wbb.gov.lk')
            ->assertSee($officer->photoUrl(), false)
            ->assertDontSee('නිමල් පෙරේරා');

        $this->withSession(['locale' => 'si'])
            ->get(route('rti.information-officer'))
            ->assertOk()
            ->assertSee('නිමල් පෙරේරා')
            ->assertSee('දුරකථන අංකය')
            ->assertDontSee('Nimal Perera');

        $result = collect(app(GlobalSearch::class)->search('නිමල්'))
            ->firstWhere('type', 'information_officer');

        $this->assertNotNull($result);
        $this->assertSame('නිමල් පෙරේරා', $result['title']);
        $this->assertSame(route('rti.information-officer'), $result['url']);
    }

    public function test_information_officer_phone_numbers_must_be_ten_digits_starting_with_zero(): void
    {
        Storage::fake('public');
        $editor = User::factory()->create();
        $payload = [
            'name' => 'Nimal Perera',
            'telephone' => '0112672252',
            'mobile' => '0771234567',
            'email' => 'rti@wbb.gov.lk',
            'photo' => UploadedFile::fake()->image('officer.jpg'),
        ];

        foreach (['011267225', '01126722521', '1126722522', '01126722a2'] as $telephone) {
            $this->actingAs($editor)
                ->from(route('admin.rti.information-officer.edit'))
                ->put(route('admin.rti.information-officer.update'), [
                    ...$payload,
                    'telephone' => $telephone,
                    'photo' => UploadedFile::fake()->image('officer.jpg'),
                ])
                ->assertRedirect(route('admin.rti.information-officer.edit'))
                ->assertSessionHasErrors([
                    'telephone' => __('site.contact.phone_format_error'),
                ]);
        }

        $this->actingAs($editor)
            ->from(route('admin.rti.information-officer.edit'))
            ->put(route('admin.rti.information-officer.update'), [
                ...$payload,
                'mobile' => '7712345678',
                'photo' => UploadedFile::fake()->image('officer.jpg'),
            ])
            ->assertRedirect(route('admin.rti.information-officer.edit'))
            ->assertSessionHasErrors([
                'mobile' => __('site.contact.phone_format_error'),
            ]);

        $this->assertDatabaseCount('information_officers', 0);
    }

    public function test_information_officer_form_requires_a_photo_and_falls_back_to_english(): void
    {
        Storage::fake('public');

        $this->actingAs(User::factory()->create())
            ->put(route('admin.rti.information-officer.update'), [
                'name' => 'Nimal Perera',
                'name_ta' => 'நிமல் பெரேரா',
                'telephone' => '0112672252',
                'mobile' => '0771234567',
                'email' => 'rti@wbb.gov.lk',
            ])
            ->assertSessionHasErrors('photo');

        $this->actingAs(User::factory()->create())
            ->put(route('admin.rti.information-officer.update'), [
                'name' => 'Nimal Perera',
                'telephone' => '0112672252',
                'mobile' => '0771234567',
                'email' => 'rti@wbb.gov.lk',
                'photo' => UploadedFile::fake()->image('officer.jpg'),
            ])
            ->assertRedirect(route('admin.rti.information-officer.edit'));

        $this->withSession(['locale' => 'si'])
            ->get(route('rti.information-officer'))
            ->assertOk()
            ->assertSee('Nimal Perera');

        $this->withSession(['locale' => 'ta'])
            ->get(route('rti.information-officer'))
            ->assertOk()
            ->assertSee('Nimal Perera');
    }

    public function test_cms_rti_submenu_stays_collapsed_until_an_rti_page_is_open(): void
    {
        $editor = User::factory()->create();

        $this->actingAs($editor)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('<details id="admin-rti-menu" class="group">', false)
            ->assertSee('RTI Act')
            ->assertSee('Information Officer');

        $this->actingAs($editor)
            ->get(route('admin.rti.documents.edit', 'act'))
            ->assertOk()
            ->assertSee('<details id="admin-rti-menu" class="group" open>', false);
    }
}
