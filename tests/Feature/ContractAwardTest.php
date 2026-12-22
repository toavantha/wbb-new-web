<?php

namespace Tests\Feature;

use App\Models\ContractAward;
use App\Models\User;
use App\Services\GlobalSearch;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ContractAwardTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_contract_awards_tab_shows_the_title_and_published_date(): void
    {
        ContractAward::factory()->create([
            'title' => 'Office Equipment Contract Award',
            'title_si' => null,
            'title_ta' => null,
            'published_date' => '2026-03-15',
            'is_active' => true,
        ]);

        ContractAward::factory()->create([
            'title' => 'Hidden Contract Award',
            'published_date' => '2026-01-01',
            'is_active' => false,
        ]);

        $this->get(route('procurements', ['status' => 'awards']))
            ->assertOk()
            ->assertSee('Publication of Contract Awards')
            ->assertSee('Office Equipment Contract Award')
            ->assertSee('15/03/2026')
            ->assertDontSee('Hidden Contract Award');

        $this->get(route('procurements'))
            ->assertOk()
            ->assertDontSee('Office Equipment Contract Award');

        $this->withSession(['locale' => 'si'])
            ->get(route('procurements', ['status' => 'awards']))
            ->assertOk()
            ->assertSee('කොන්ත්‍රාත් ප්‍රදාන ප්‍රකාශනය')
            ->assertSee('Office Equipment Contract Award');
    }

    public function test_cms_user_can_upload_update_and_delete_a_contract_award(): void
    {
        Storage::fake('public');
        Storage::fake('local');
        $this->actingAs(User::factory()->create());

        $response = $this->post(route('admin.contract-awards.store'), [
            'title' => 'Vehicle Supply Contract Award',
            'title_si' => '   ',
            'title_ta' => 'வாகன வழங்கல் ஒப்பந்தம்',
            'published_date' => '15/03/2026',
            'document' => UploadedFile::fake()->create('award.pdf', 180, 'application/pdf'),
            'is_active' => '1',
        ]);

        $response->assertRedirect(route('admin.contract-awards.index'))
            ->assertSessionHasNoErrors();

        $award = ContractAward::query()->firstOrFail();
        $this->assertSame('Vehicle Supply Contract Award', $award->title);
        $this->assertNull($award->title_si);
        $this->assertSame('வாகன வழங்கல் ஒப்பந்தம்', $award->title_ta);
        $this->assertSame('2026-03-15', $award->published_date->format('Y-m-d'));
        $this->assertTrue($award->is_active);
        Storage::disk('local')->assertExists($award->file_path);
        Storage::disk('public')->assertMissing($award->file_path);

        $this->assertDatabaseHas('cms_activity_logs', [
            'subject_type' => 'contract_award',
            'subject_id' => $award->id,
            'action' => 'created',
        ]);

        $this->get(route('contract-awards.download', $award))
            ->assertOk();

        $this->put(route('admin.contract-awards.update', $award), [
            'title' => 'Updated Vehicle Contract Award',
            'published_date' => '20/03/2026',
            'is_active' => '1',
        ])->assertRedirect(route('admin.contract-awards.index'));

        $award->refresh();
        $this->assertSame('Updated Vehicle Contract Award', $award->title);
        $this->assertSame('2026-03-20', $award->published_date->format('Y-m-d'));

        $results = app(GlobalSearch::class)->search('Updated Vehicle Contract Award');
        $this->assertTrue(collect($results)->contains(
            fn (array $result): bool => $result['type'] === 'contract_award' && $result['title'] === 'Updated Vehicle Contract Award'
        ));

        $storedPath = $award->file_path;
        $this->delete(route('admin.contract-awards.destroy', $award))
            ->assertRedirect(route('admin.contract-awards.index'));

        $this->assertDatabaseMissing('contract_awards', ['id' => $award->id]);
        Storage::disk('local')->assertMissing($storedPath);
        Storage::disk('public')->assertMissing($storedPath);
    }

    public function test_contract_award_upload_requires_a_title_date_and_document(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->create());

        $this->post(route('admin.contract-awards.store'), [])
            ->assertSessionHasErrors(['title', 'published_date', 'document']);

        $this->assertDatabaseCount('contract_awards', 0);
    }

    public function test_guest_cannot_manage_contract_awards_or_download_a_hidden_document(): void
    {
        $award = ContractAward::factory()->create([
            'title' => 'Unpublished Award',
            'is_active' => false,
        ]);

        $this->get(route('admin.contract-awards.index'))
            ->assertRedirect(route('admin.login'));

        $this->get(route('contract-awards.download', $award))
            ->assertNotFound();
    }
}
