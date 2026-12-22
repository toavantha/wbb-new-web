<?php

namespace Tests\Feature;

use App\Models\Faq;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FaqManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_faq_page_shows_active_questions_in_the_selected_language_and_order(): void
    {
        $laterFaq = Faq::factory()->create([
            'question' => 'Second English question',
            'question_si' => 'දෙවන සිංහල ප්‍රශ්නය',
            'question_ta' => 'இரண்டாவது தமிழ் கேள்வி',
            'answer' => 'Second English answer',
            'answer_si' => 'දෙවන සිංහල පිළිතුර',
            'answer_ta' => 'இரண்டாவது தமிழ் பதில்',
            'sort_order' => 5,
        ]);
        $earlierFaq = Faq::factory()->create([
            'question' => 'First English question',
            'question_si' => 'පළමු සිංහල ප්‍රශ්නය',
            'question_ta' => 'முதல் தமிழ் கேள்வி',
            'answer' => 'First English answer',
            'answer_si' => 'පළමු සිංහල පිළිතුර',
            'answer_ta' => '<script>alert("faq")</script>',
            'sort_order' => 1,
        ]);
        Faq::factory()->create([
            'question' => 'Hidden English question',
            'answer' => 'Hidden English answer',
            'is_active' => false,
            'sort_order' => 0,
        ]);

        foreach ([
            'en' => [$earlierFaq->question, $laterFaq->question, $earlierFaq->answer],
            'si' => [$earlierFaq->question_si, $laterFaq->question_si, $earlierFaq->answer_si],
            'ta' => [$earlierFaq->question_ta, $laterFaq->question_ta, $earlierFaq->answer_ta],
        ] as $locale => [$firstQuestion, $secondQuestion, $firstAnswer]) {
            $response = $this->withSession(['locale' => $locale])->get(route('faq'));
            $html = $response->getContent();

            $response->assertOk()
                ->assertSee($firstQuestion)
                ->assertSee($secondQuestion)
                ->assertSee($firstAnswer)
                ->assertDontSee('Hidden English question');

            $this->assertLessThan(
                strpos($html, $secondQuestion),
                strpos($html, $firstQuestion),
            );
        }

        $this->withSession(['locale' => 'ta'])
            ->get(route('faq'))
            ->assertSee('&lt;script&gt;', false)
            ->assertDontSee('<script>alert("faq")</script>', false);
    }

    public function test_cms_users_can_create_update_and_delete_trilingual_faqs(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']));

        $this->get(route('admin.faqs.create'))
            ->assertOk()
            ->assertSee('name="question"', false)
            ->assertSee('name="question_si"', false)
            ->assertSee('name="question_ta"', false);

        $response = $this->post(
            route('admin.faqs.store'),
            $this->validFaqInput(['question' => 'New English question']),
        );
        $faq = Faq::query()->where('question', 'New English question')->firstOrFail();

        $response->assertRedirect(route('admin.faqs.index'));
        $this->assertDatabaseHas('faqs', [
            'id' => $faq->id,
            'question' => 'New English question',
            'question_si' => 'නව සිංහල ප්‍රශ්නය',
            'question_ta' => 'புதிய தமிழ் கேள்வி',
            'answer' => 'English answer',
            'sort_order' => 3,
            'is_active' => true,
        ]);
        $this->assertDatabaseHas('cms_activity_logs', [
            'subject_type' => 'faq',
            'subject_id' => $faq->id,
            'action' => 'created',
        ]);

        $this->put(
            route('admin.faqs.update', $faq),
            $this->validFaqInput([
                'question' => 'Updated English question',
                'sort_order' => 1,
                'is_active' => '0',
            ]),
        )->assertRedirect(route('admin.faqs.index'));

        $faq->refresh();
        $this->assertSame('Updated English question', $faq->question);
        $this->assertSame(1, $faq->sort_order);
        $this->assertFalse($faq->is_active);
        $this->assertDatabaseHas('cms_activity_logs', [
            'subject_type' => 'faq',
            'subject_id' => $faq->id,
            'action' => 'updated',
        ]);

        $this->delete(route('admin.faqs.destroy', $faq))
            ->assertRedirect(route('admin.faqs.index'));

        $this->assertDatabaseMissing('faqs', ['id' => $faq->id]);
        $this->assertDatabaseHas('cms_activity_logs', [
            'subject_type' => 'faq',
            'subject_id' => $faq->id,
            'action' => 'deleted',
        ]);
    }

    public function test_faq_management_requires_authentication_and_falls_back_to_english(): void
    {
        $this->get(route('admin.faqs.index'))
            ->assertRedirect(route('admin.login'));

        $this->actingAs(User::factory()->create(['role' => 'admin']));

        $this->post(
            route('admin.faqs.store'),
            $this->validFaqInput([
                'question_si' => '',
                'question_ta' => '',
                'answer_si' => '',
                'answer_ta' => '',
            ]),
        )->assertRedirect(route('admin.faqs.index'));

        $this->assertDatabaseCount('faqs', 1);

        $this->withSession(['locale' => 'si'])
            ->get(route('faq'))
            ->assertOk()
            ->assertSee('English question')
            ->assertSee('English answer');

        $this->withSession(['locale' => 'ta'])
            ->get(route('faq'))
            ->assertOk()
            ->assertSee('English question')
            ->assertSee('English answer');
    }

    public function test_empty_faq_page_keeps_the_hotline_message(): void
    {
        $this->get(route('faq'))
            ->assertOk()
            ->assertSee(__('site.faq.empty'))
            ->assertSee('tel:1924', false);
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function validFaqInput(array $overrides = []): array
    {
        return array_merge([
            'question' => 'English question',
            'question_si' => 'නව සිංහල ප්‍රශ්නය',
            'question_ta' => 'புதிய தமிழ் கேள்வி',
            'answer' => 'English answer',
            'answer_si' => 'සිංහල පිළිතුර',
            'answer_ta' => 'தமிழ் பதில்',
            'sort_order' => 3,
            'is_active' => '1',
        ], $overrides);
    }
}
