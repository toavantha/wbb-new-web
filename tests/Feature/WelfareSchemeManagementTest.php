<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\WelfareScheme;
use App\Services\GlobalSearch;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WelfareSchemeManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_schemes_page_displays_active_schemes_in_display_order_and_selected_language(): void
    {
        $firstScheme = WelfareScheme::factory()->create([
            'content' => $this->schemeContent([
                'en' => ['name' => 'First Scheme'],
                'si' => ['name' => 'පළමු යෝජනා ක්‍රමය'],
                'ta' => ['name' => 'முதல் திட்டம்'],
            ]),
            'sort_order' => 10,
        ]);
        WelfareScheme::factory()->create([
            'content' => $this->schemeContent([
                'en' => ['name' => 'Hidden Scheme'],
                'si' => ['name' => 'සඟවා ඇති යෝජනා ක්‍රමය'],
                'ta' => ['name' => 'மறைக்கப்பட்ட திட்டம்'],
            ]),
            'sort_order' => 11,
            'is_active' => false,
        ]);
        $secondScheme = WelfareScheme::factory()->create([
            'content' => $this->schemeContent([
                'en' => ['name' => 'Second Scheme'],
                'si' => ['name' => 'දෙවන යෝජනා ක්‍රමය'],
                'ta' => ['name' => 'இரண்டாவது திட்டம்'],
            ]),
            'sort_order' => 12,
            'monthly_allowance' => 2500,
        ]);

        $this->withSession(['locale' => 'si']);
        $response = $this->get(route('schemes'));

        $response->assertOk()
            ->assertSee($firstScheme->content['si']['name'])
            ->assertSee($secondScheme->content['si']['name'])
            ->assertSee('Rs. 2,500 / month')
            ->assertDontSee('සඟවා ඇති යෝජනා ක්‍රමය');
        $this->assertLessThan(
            strpos($response->getContent(), $secondScheme->content['si']['name']),
            strpos($response->getContent(), $firstScheme->content['si']['name']),
        );
    }

    public function test_public_schemes_page_keeps_the_five_existing_scheme_cards_and_allowances(): void
    {
        $response = $this->get(route('schemes'));

        $response->assertOk()
            ->assertSee('Aswesuma - Severely Poor')
            ->assertSee('Aswesuma - Poor')
            ->assertSee('Elderly Allowance (Senior Citizens 70+)')
            ->assertSee('Persons with Disabilities Allowance')
            ->assertSee('CKDu (Kidney Disease) Patient Allowance')
            ->assertSee('Rs. 15,000 / month')
            ->assertSee('Rs. 8,500 / month')
            ->assertSee('Rs. 5,000 / month')
            ->assertSee('Rs. 7,500 / month')
            ->assertSee('View scheme')
            ->assertSee('/schemes/aswesuma', false)
            ->assertDontSee('/schemes/aswesuma-severely-poor', false)
            ->assertDontSee('/schemes/aswesuma-poor', false)
            ->assertSee('/schemes/elderly-allowance-senior-citizens-70', false)
            ->assertSee('/schemes/persons-with-disabilities-allowance', false)
            ->assertSee('/schemes/ckdu-kidney-disease-patient-allowance', false);
        $this->assertDatabaseCount('welfare_schemes', 6);
    }

    public function test_scheme_page_displays_localized_cms_details(): void
    {
        $scheme = WelfareScheme::factory()->create([
            'content' => $this->schemeContent([
                'en' => [
                    'name' => 'Localized Scheme',
                    'description' => 'English scheme description.',
                    'indicators' => ['English criterion'],
                ],
                'si' => [
                    'name' => 'පරිවර්තිත යෝජනා ක්‍රමය',
                    'description' => 'සිංහල යෝජනා ක්‍රම විස්තරය.',
                    'indicators' => ['සිංහල නිර්ණායකය'],
                ],
                'ta' => [
                    'name' => 'மொழிபெயர்த்த திட்டம்',
                    'description' => 'தமிழ் திட்ட விவரம்.',
                    'indicators' => ['தமிழ் தகுதி'],
                ],
            ]),
            'monthly_allowance' => 2500,
        ]);

        $this->assertSame('localized-scheme', $scheme->slug);

        $this->withSession(['locale' => 'si'])
            ->get(route('schemes.show', ['welfareScheme' => $scheme->slug]))
            ->assertOk()
            ->assertSee('පරිවර්තිත යෝජනා ක්‍රමය')
            ->assertSee('සිංහල යෝජනා ක්‍රම විස්තරය.')
            ->assertSee('සිංහල නිර්ණායකය')
            ->assertSee('Rs. 2,500 / month')
            ->assertDontSee('English scheme description.');

        $schemeResult = collect(app(GlobalSearch::class)->search('Localized Scheme'))
            ->first(fn (array $result): bool => $result['type'] === 'scheme' && $result['title'] === 'Localized Scheme');

        $this->assertNotNull($schemeResult);
        $this->assertSame(
            route('schemes.show', ['welfareScheme' => $scheme->slug]),
            $schemeResult['url'],
        );
    }

    public function test_navigation_lists_active_scheme_pages_in_the_selected_language(): void
    {
        $visibleScheme = WelfareScheme::factory()->create([
            'content' => $this->schemeContent([
                'en' => ['name' => 'Navigation Scheme'],
                'si' => ['name' => 'නාවික යෝජනා ක්‍රමය'],
            ]),
            'sort_order' => 20,
        ]);
        WelfareScheme::factory()->create([
            'content' => $this->schemeContent([
                'en' => ['name' => 'Hidden Navigation Scheme'],
                'si' => ['name' => 'සැඟවුණු නාවික යෝජනා ක්‍රමය'],
            ]),
            'is_active' => false,
        ]);

        $this->withSession(['locale' => 'si'])
            ->get(route('about.vision'))
            ->assertOk()
            ->assertSee('නාවික යෝජනා ක්‍රමය')
            ->assertSee(route('schemes.show', ['welfareScheme' => $visibleScheme->slug]), false)
            ->assertSee('/schemes/aswesuma"', false)
            ->assertSee('අස්වැසුම')
            ->assertDontSee('/schemes/aswesuma-severely-poor', false)
            ->assertDontSee('/schemes/aswesuma-poor', false)
            ->assertDontSee('අස්වැසුම - අතිශය දිළිඳු')
            ->assertDontSee('අස්වැසුම - දිළිඳු')
            ->assertSee('/schemes/elderly-allowance-senior-citizens-70', false)
            ->assertSee('/schemes/persons-with-disabilities-allowance', false)
            ->assertSee('/schemes/ckdu-kidney-disease-patient-allowance', false)
            ->assertDontSee('සැඟවුණු නාවික යෝජනා ක්‍රමය')
            ->assertDontSee('Hidden Navigation Scheme');
    }

    public function test_aswesuma_tiers_share_one_page_while_a_new_scheme_keeps_its_own(): void
    {
        $newScheme = WelfareScheme::factory()->create([
            'content' => $this->schemeContent([
                'en' => ['name' => 'Fresh Welfare Scheme'],
                'si' => ['name' => 'නව වෙනම යෝජනා ක්‍රමය'],
            ]),
            'sort_order' => 30,
        ]);

        $this->withSession(['locale' => 'si'])
            ->get(route('schemes.show', ['welfareScheme' => 'aswesuma']))
            ->assertOk()
            ->assertSee('අස්වැසුම')
            ->assertSee('අස්වැසුම - අතිශය දිළිඳු')
            ->assertSee('අස්වැසුම - දිළිඳු')
            ->assertSee('Rs. 15,000 / month')
            ->assertSee('Rs. 8,500 / month')
            ->assertDontSee('id="fresh-welfare-scheme"', false);

        $this->get('/schemes/aswesuma-severely-poor')
            ->assertRedirect(route('schemes.show', ['welfareScheme' => 'aswesuma']).'#aswesuma-severely-poor');
        $this->get('/schemes/aswesuma-poor')
            ->assertRedirect(route('schemes.show', ['welfareScheme' => 'aswesuma']).'#aswesuma-poor');

        $this->get(route('schemes.show', ['welfareScheme' => $newScheme->slug]))
            ->assertOk()
            ->assertSee('නව වෙනම යෝජනා ක්‍රමය');

        $this->get(route('about.vision'))
            ->assertOk()
            ->assertSee(route('schemes.show', ['welfareScheme' => $newScheme->slug]), false)
            ->assertSee(route('schemes.show', ['welfareScheme' => 'aswesuma']), false)
            ->assertDontSee('/schemes/aswesuma-severely-poor', false);

        $searchResult = collect(app(GlobalSearch::class)->search('Aswesuma - Severely Poor'))
            ->first(fn (array $result): bool => $result['type'] === 'scheme' && $result['title'] === 'Aswesuma - Severely Poor');

        $this->assertNotNull($searchResult);
        $this->assertSame(route('schemes.show', ['welfareScheme' => 'aswesuma']).'#aswesuma-severely-poor', $searchResult['url']);
    }

    public function test_inactive_or_unknown_scheme_page_returns_not_found(): void
    {
        $scheme = WelfareScheme::factory()->create([
            'content' => $this->schemeContent([
                'en' => ['name' => 'Inactive Public Scheme'],
            ]),
            'is_active' => false,
        ]);

        $this->get(route('schemes.show', ['welfareScheme' => $scheme->slug]))
            ->assertNotFound();
        $this->get('/schemes/missing-welfare-scheme')
            ->assertNotFound();
    }

    public function test_home_page_lists_aswesuma_once_without_monthly_amounts(): void
    {
        $scheme = WelfareScheme::factory()->create([
            'content' => $this->schemeContent([
                'en' => ['name' => 'Previous Homepage Scheme'],
            ]),
            'monthly_allowance' => 4000,
            'sort_order' => 1,
        ]);
        $scheme->update([
            'content' => $this->schemeContent([
                'en' => [
                    'name' => 'Updated Homepage Scheme',
                    'badge' => 'Updated Category',
                    'duration' => 'Updated duration',
                    'description' => 'Current CMS description.',
                ],
            ]),
            'monthly_allowance' => 12345,
        ]);
        WelfareScheme::factory()->create([
            'content' => $this->schemeContent([
                'en' => ['name' => 'Inactive Homepage Scheme'],
            ]),
            'is_active' => false,
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('National Welfare Schemes')
            ->assertSee('Aswesuma')
            ->assertSee('Core Beneficiary')
            ->assertSee('Updated Homepage Scheme')
            ->assertSee('Updated Category')
            ->assertSee('Updated duration')
            ->assertSee('Current CMS description.')
            ->assertSee('/schemes/aswesuma"', false)
            ->assertDontSee('/schemes/aswesuma-severely-poor', false)
            ->assertDontSee('/schemes/aswesuma-poor', false)
            ->assertDontSee('leading-tight sm:text-base">Aswesuma - Severely Poor</h4>', false)
            ->assertDontSee('leading-tight sm:text-base">Aswesuma - Poor</h4>', false)
            ->assertDontSee('Each bar compares')
            ->assertDontSee('Rs. 12,345 / month')
            ->assertDontSee('Rs. 15,000 / month')
            ->assertDontSee('Previous Homepage Scheme')
            ->assertDontSee('Inactive Homepage Scheme');

        $this->withSession(['locale' => 'si'])->get(route('home'))
            ->assertOk()
            ->assertSee('ජාතික සුබසාධන යෝජනා ක්‍රම')
            ->assertSee('අස්වැසුම')
            ->assertSee('ප්‍රධාන ප්‍රතිලාභී')
            ->assertDontSee('අස්වැසුම - අතිශය දිළිඳු')
            ->assertDontSee('leading-tight sm:text-base">අස්වැසුම - අතිශය දිළිඳු</h4>', false)
            ->assertDontSee('leading-tight sm:text-base">අස්වැසුම - දිළිඳු</h4>', false);

        $this->withSession(['locale' => 'ta'])->get(route('home'))
            ->assertOk()
            ->assertSee('தேசிய நலன்புரித் திட்டங்கள்')
            ->assertSee('அஸ்வெசும')
            ->assertSee('முக்கிய பயனாளர்')
            ->assertDontSee('அஸ்வெசும - மிகவும் வறியோர்')
            ->assertDontSee('leading-tight sm:text-base">அஸ்வெசும - மிகவும் வறியோர்</h4>', false)
            ->assertDontSee('leading-tight sm:text-base">அஸ்வெசும - வறியோர்</h4>', false);
    }

    public function test_home_page_shows_nic_requirement_in_each_language(): void
    {
        foreach ([
            'en' => 'A National Identity Card (NIC) is mandatory to receive Aswesuma benefits.',
            'si' => 'අස්වැසුම ප්‍රතිලාභ ලබා ගැනීම සඳහා ජාතික හැඳුනුම්පත (NIC) අනිවාර්ය වේ.',
            'ta' => 'அஸ்வெசும நலன்களைப் பெற தேசிய அடையாள அட்டை (NIC) கட்டாயமாகும்.',
        ] as $locale => $notice) {
            $this->withSession(['locale' => $locale])
                ->get(route('home'))
                ->assertOk()
                ->assertSee($notice);
        }
    }

    public function test_welfare_scheme_management_requires_authentication(): void
    {
        $this->get(route('admin.welfare-schemes.index'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_authenticated_editor_can_create_edit_and_delete_a_welfare_scheme(): void
    {
        $editor = User::factory()->create([
            'role' => 'editor',
            'is_approved' => true,
        ]);
        $this->actingAs($editor);

        $this->get(route('admin.welfare-schemes.index'))
            ->assertOk()
            ->assertSee('Aswesuma - Severely Poor');
        $this->get(route('admin.welfare-schemes.create'))
            ->assertOk()
            ->assertSee('English Content')
            ->assertSee('Sinhala Content')
            ->assertSee('Tamil Content');

        $response = $this->post(route('admin.welfare-schemes.store'), $this->validSchemeInput([
            'content' => $this->schemeContent([
                'en' => ['name' => 'New Welfare Scheme'],
                'si' => ['name' => 'නව සුබසාධන යෝජනා ක්‍රමය'],
                'ta' => ['name' => 'புதிய நலன்புரித் திட்டம்'],
            ]),
            'monthly_allowance' => 6000,
            'sort_order' => 6,
        ]));
        $scheme = WelfareScheme::query()
            ->where('content->en->name', 'New Welfare Scheme')
            ->firstOrFail();

        $response->assertRedirect(route('admin.welfare-schemes.index'));
        $this->assertSame('new-welfare-scheme', $scheme->slug);
        $this->get(route('schemes.show', ['welfareScheme' => $scheme->slug]))
            ->assertOk()
            ->assertSee('New Welfare Scheme')
            ->assertSee('Rs. 6,000 / month');
        $this->assertDatabaseHas('welfare_schemes', [
            'id' => $scheme->id,
            'monthly_allowance' => 6000,
            'sort_order' => 6,
            'is_active' => 1,
        ]);
        $this->assertDatabaseHas('cms_activity_logs', [
            'subject_type' => 'welfare_scheme',
            'subject_id' => $scheme->id,
            'action' => 'created',
        ]);

        $this->get(route('admin.welfare-schemes.edit', $scheme))
            ->assertOk()
            ->assertSee('New Welfare Scheme');

        $this->put(route('admin.welfare-schemes.update', $scheme), $this->validSchemeInput([
            'content' => $this->schemeContent([
                'en' => ['name' => 'Updated Welfare Scheme'],
            ]),
            'monthly_allowance' => 8000,
            'sort_order' => 3,
            'is_active' => '0',
        ]))->assertRedirect(route('admin.welfare-schemes.index'));

        $scheme->refresh();
        $this->assertSame('new-welfare-scheme', $scheme->slug);
        $this->assertSame('Updated Welfare Scheme', $scheme->content['en']['name']);
        $this->assertSame(8000, $scheme->monthly_allowance);
        $this->assertSame(3, $scheme->sort_order);
        $this->assertFalse($scheme->is_active);
        $this->get(route('schemes.show', ['welfareScheme' => 'new-welfare-scheme']))
            ->assertNotFound();
        $this->assertDatabaseHas('cms_activity_logs', [
            'subject_type' => 'welfare_scheme',
            'subject_id' => $scheme->id,
            'action' => 'updated',
        ]);

        $this->delete(route('admin.welfare-schemes.destroy', $scheme))
            ->assertRedirect(route('admin.welfare-schemes.index'));

        $this->assertDatabaseMissing('welfare_schemes', ['id' => $scheme->id]);
        $this->assertDatabaseHas('cms_activity_logs', [
            'subject_type' => 'welfare_scheme',
            'subject_id' => $scheme->id,
            'action' => 'deleted',
        ]);
    }

    public function test_editor_can_add_a_sub_scheme_under_a_main_scheme(): void
    {
        $editor = User::factory()->create([
            'role' => 'editor',
            'is_approved' => true,
        ]);
        $parent = WelfareScheme::query()->where('slug', 'elderly-allowance-senior-citizens-70')->firstOrFail();

        $this->actingAs($editor)
            ->get(route('admin.welfare-schemes.create'))
            ->assertOk()
            ->assertSee('Parent scheme')
            ->assertSee('None — this is a main scheme')
            ->assertSee('Elderly Allowance');

        $this->actingAs($editor)
            ->post(route('admin.welfare-schemes.store'), $this->validSchemeInput([
                'parent_id' => $parent->id,
                'content' => $this->schemeContent([
                    'en' => ['name' => 'Elderly Supplement'],
                    'si' => ['name' => 'වැඩිහිටි අතිරේකය'],
                ]),
                'monthly_allowance' => 2500,
                'sort_order' => 7,
            ]))
            ->assertRedirect(route('admin.welfare-schemes.index'));

        $child = WelfareScheme::query()->where('slug', 'elderly-supplement')->firstOrFail();
        $this->assertSame($parent->id, $child->parent_id);

        $this->get(route('schemes.show', ['welfareScheme' => $parent->slug]))
            ->assertOk()
            ->assertSee('Elderly Supplement')
            ->assertSee('Rs. 2,500 / month')
            ->assertSee('Rs. 5,000 / month');

        $this->get(route('schemes.show', ['welfareScheme' => $child->slug]))
            ->assertRedirect(route('schemes.show', ['welfareScheme' => $parent->slug]).'#elderly-supplement');

        $this->get(route('about.vision'))
            ->assertOk()
            ->assertDontSee('/schemes/elderly-supplement', false);

        $this->actingAs($editor)
            ->delete(route('admin.welfare-schemes.destroy', $parent))
            ->assertRedirect(route('admin.welfare-schemes.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('welfare_schemes', ['id' => $parent->id]);
    }

    public function test_welfare_scheme_uses_english_when_a_translation_is_missing(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'editor']));

        $content = $this->schemeContent();
        foreach (['name', 'badge', 'duration', 'description'] as $field) {
            $content['si'][$field] = '';
            $content['ta'][$field] = '';
        }
        $content['si']['indicators'] = " \n ";
        $content['ta']['indicators'] = '';

        $this->post(route('admin.welfare-schemes.store'), $this->validSchemeInput(['content' => $content]))
            ->assertRedirect(route('admin.welfare-schemes.index'));

        $scheme = WelfareScheme::query()->latest('id')->firstOrFail();

        $this->withSession(['locale' => 'si'])
            ->get(route('schemes.show', $scheme))
            ->assertOk()
            ->assertSee('Welfare Scheme')
            ->assertSee('Household income');

        $this->withSession(['locale' => 'ta'])
            ->get(route('schemes.show', $scheme))
            ->assertOk()
            ->assertSee('Support for eligible households.');

        $englishContent = $this->schemeContent();
        $englishContent['en']['indicators'] = ' ';
        $this->from(route('admin.welfare-schemes.create'))
            ->post(route('admin.welfare-schemes.store'), $this->validSchemeInput(['content' => $englishContent]))
            ->assertRedirect(route('admin.welfare-schemes.create'))
            ->assertSessionHasErrors('content.en.indicators');
    }

    private function validSchemeInput(array $overrides = []): array
    {
        $input = array_merge([
            'content' => $this->schemeContent(),
            'monthly_allowance' => 4000,
            'sort_order' => 1,
            'is_active' => '1',
        ], $overrides);

        foreach (['en', 'si', 'ta'] as $locale) {
            if (is_array($input['content'][$locale]['indicators'])) {
                $input['content'][$locale]['indicators'] = implode("\n", $input['content'][$locale]['indicators']);
            }
        }

        return $input;
    }

    /**
     * @param  array<string, array<string, mixed>>  $overrides
     * @return array<string, array<string, mixed>>
     */
    private function schemeContent(array $overrides = []): array
    {
        $content = [
            'en' => [
                'name' => 'Welfare Scheme',
                'badge' => 'General Support',
                'duration' => 'Continuous',
                'description' => 'Support for eligible households.',
                'indicators' => ['Household income', 'Eligibility verification'],
            ],
            'si' => [
                'name' => 'සුබසාධන යෝජනා ක්‍රමය',
                'badge' => 'සාමාන්‍ය සහාය',
                'duration' => 'අඛණ්ඩව',
                'description' => 'සුදුසුකම් ලත් පවුල් සඳහා සහාය.',
                'indicators' => ['ගෘහස්ථ ආදායම', 'සුදුසුකම් තහවුරු කිරීම'],
            ],
            'ta' => [
                'name' => 'நலன்புரித் திட்டம்',
                'badge' => 'பொது ஆதரவு',
                'duration' => 'தொடர்ச்சியாக',
                'description' => 'தகுதியுள்ள குடும்பங்களுக்கான ஆதரவு.',
                'indicators' => ['குடும்ப வருமானம்', 'தகுதி உறுதிப்படுத்தல்'],
            ],
        ];

        foreach ($overrides as $locale => $fields) {
            $content[$locale] = array_merge($content[$locale], $fields);
        }

        return $content;
    }
}
