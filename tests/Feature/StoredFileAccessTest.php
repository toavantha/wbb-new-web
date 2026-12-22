<?php

namespace Tests\Feature;

use App\Models\Career;
use App\Models\Employee;
use App\Models\Procurement;
use App\Models\Publication;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class StoredFileAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_editor_cannot_stream_an_inactive_document_or_an_unattached_file(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('publications/inactive.pdf', 'inactive document');
        Storage::disk('local')->put('publications/orphan.pdf', 'orphan document');
        Publication::factory()->create([
            'file_path' => 'publications/inactive.pdf',
            'is_active' => false,
        ]);
        $editor = User::factory()->create([
            'role' => 'editor',
            'is_approved' => true,
        ]);

        $this->actingAs($editor)
            ->get(route('admin.files.show', ['path' => 'publications/inactive.pdf']))
            ->assertNotFound();
        $this->actingAs($editor)
            ->get(route('admin.files.show', ['path' => 'publications/orphan.pdf']))
            ->assertNotFound();
    }

    public function test_admin_can_stream_an_inactive_document_and_editor_can_stream_an_active_one(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('publications/inactive.pdf', 'inactive document');
        Storage::disk('local')->put('publications/active.pdf', 'active document');
        Publication::factory()->create([
            'file_path' => 'publications/inactive.pdf',
            'is_active' => false,
        ]);
        Publication::factory()->create([
            'file_path' => 'publications/active.pdf',
            'is_active' => true,
        ]);
        $admin = User::factory()->create(['role' => 'admin', 'is_approved' => true]);
        $editor = User::factory()->create(['role' => 'editor', 'is_approved' => true]);

        $this->actingAs($admin)
            ->get(route('admin.files.show', ['path' => 'publications/inactive.pdf']))
            ->assertOk();
        $this->actingAs($editor)
            ->get(route('admin.files.show', ['path' => 'publications/active.pdf']))
            ->assertOk();
    }

    public function test_editor_can_stream_an_expired_procurement_file_that_remains_public(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('procurements/en/expired.pdf', 'expired notice');
        Procurement::factory()->create([
            'file_path' => 'procurements/en/expired.pdf',
            'deadline_date' => now()->subDay()->toDateString(),
            'is_active' => true,
        ]);

        $this->actingAs(User::factory()->create(['role' => 'editor', 'is_approved' => true]))
            ->get(route('admin.files.show', ['path' => 'procurements/en/expired.pdf']))
            ->assertOk();
    }

    public function test_editor_can_still_preview_an_inactive_employee_photo(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('employees/hidden.png', 'photo');
        Employee::factory()->create([
            'image_path' => 'employees/hidden.png',
            'is_active' => false,
        ]);

        $this->actingAs(User::factory()->create(['role' => 'editor', 'is_approved' => true]))
            ->get(route('admin.files.show', ['path' => 'employees/hidden.png']))
            ->assertOk();
    }

    public function test_editor_cannot_preview_an_inactive_vacancy_document(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('vacancies/en/tor/terms.pdf', 'terms');
        Career::create([
            'title' => 'Closed vacancy',
            'department' => 'Operations',
            'employment_type' => 'Full-Time',
            'location' => 'Colombo',
            'description' => 'Review benefit applications.',
            'qualifications' => 'Relevant degree and experience.',
            'closing_date' => now()->addMonth()->toDateString(),
            'is_active' => false,
            'tor_file_path' => 'vacancies/en/tor/terms.pdf',
        ]);

        $this->actingAs(User::factory()->create(['role' => 'editor', 'is_approved' => true]))
            ->get(route('admin.files.show', ['path' => 'vacancies/en/tor/terms.pdf']))
            ->assertNotFound();
    }
}
