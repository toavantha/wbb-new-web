<?php

namespace Tests\Feature;

use App\Models\NewsItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NewsArchiveTest extends TestCase
{
    use RefreshDatabase;

    public function test_latest_and_archived_tabs_separate_published_news(): void
    {
        $current = $this->newsItem('Current Latest News Article', 'current-latest-news-article');
        $archived = $this->newsItem('Archived Board Update', 'archived-board-update', [
            'is_archived' => true,
            'excerpt' => 'ArchiveOnlySearchToken',
        ]);
        $this->newsItem('Hidden Archived Draft', 'hidden-archived-draft', [
            'is_archived' => true,
            'is_published' => false,
        ]);

        $this->get(route('media'))
            ->assertOk()
            ->assertSee(__('site.media.categories.latest_news'))
            ->assertSee(__('site.media.categories.archived_news'))
            ->assertSee($current->title)
            ->assertDontSee($archived->title)
            ->assertDontSee('Hidden Archived Draft');

        $this->get(route('media', ['category' => 'Latest News']))
            ->assertOk()
            ->assertSee($current->title)
            ->assertDontSee($archived->title);

        $this->get(route('media', ['category' => 'Announcement']))
            ->assertOk()
            ->assertSee($current->title)
            ->assertDontSee($archived->title);

        $this->get(route('media', ['status' => 'archived']))
            ->assertOk()
            ->assertSee($archived->title)
            ->assertDontSee($current->title)
            ->assertDontSee('Hidden Archived Draft');

        $this->withSession(['locale' => 'si'])
            ->get(route('media'))
            ->assertOk()
            ->assertSee('නවතම පුවත්')
            ->assertSee('සංරක්ෂිත පුවත්');

        $this->get(route('home'))
            ->assertOk()
            ->assertSee($current->title)
            ->assertDontSee($archived->title);

        $this->get(route('search', ['q' => 'ArchiveOnlySearchToken']))
            ->assertOk()
            ->assertDontSee($archived->title);

        $this->get(route('media.detail', $archived->slug))
            ->assertOk()
            ->assertSee($archived->title);
    }

    public function test_cms_user_can_archive_and_restore_a_news_article(): void
    {
        $user = User::factory()->create();
        $article = $this->newsItem('Article Ready To Archive', 'article-ready-to-archive');

        $this->actingAs($user)
            ->get(route('admin.news.index'))
            ->assertOk()
            ->assertSee('Latest News')
            ->assertSee('Archived News')
            ->assertSee($article->title);

        $this->actingAs($user)
            ->patch(route('admin.news.archive', $article))
            ->assertRedirect(route('admin.news.index', ['status' => 'archived']));

        $this->assertTrue($article->fresh()->is_archived);

        $this->actingAs($user)
            ->get(route('admin.news.index', ['status' => 'archived']))
            ->assertOk()
            ->assertSee($article->title);

        $this->actingAs($user)
            ->get(route('admin.news.index', ['status' => 'current']))
            ->assertOk()
            ->assertSee('Latest News (0)')
            ->assertDontSee($article->title);

        $this->get(route('media'))
            ->assertOk()
            ->assertDontSee($article->title);

        $this->get(route('media', ['status' => 'archived']))
            ->assertOk()
            ->assertSee($article->title);

        $this->actingAs($user)
            ->patch(route('admin.news.restore', $article))
            ->assertRedirect(route('admin.news.index', ['status' => 'current']));

        $this->assertFalse($article->fresh()->is_archived);

        $this->actingAs($user)
            ->get(route('admin.news.index'))
            ->assertOk()
            ->assertSee($article->title);
    }

    public function test_news_form_rejects_a_category_outside_the_public_list(): void
    {
        $this->actingAs(User::factory()->create())
            ->from(route('admin.news.create'))
            ->post(route('admin.news.store'), [
                'title' => 'Invalid category article',
                'category' => 'Announcement',
                'content' => 'Article content',
                'published_date' => '2026-10-25',
            ])
            ->assertRedirect(route('admin.news.create'))
            ->assertSessionHasErrors('category');

        $this->assertDatabaseMissing('news_items', ['title' => 'Invalid category article']);
    }

    public function test_media_page_filters_articles_by_name_and_date_range(): void
    {
        $october = $this->newsItem('October Payment Update', 'october-payment-update', [
            'published_date' => '2026-10-25',
            'title_si' => 'ඔක්තෝබර් ගෙවීම',
        ]);
        $november = $this->newsItem('November Payment Update', 'november-payment-update', [
            'published_date' => '2026-11-02',
            'category' => 'Press Release',
        ]);
        $archived = $this->newsItem('Archived Payment Update', 'archived-payment-update', [
            'published_date' => '2026-11-02',
            'is_archived' => true,
        ]);
        $this->newsItem('Unpublished Payment Update', 'unpublished-payment-update', [
            'published_date' => '2026-11-02',
            'is_published' => false,
        ]);

        $this->get(route('media'))
            ->assertOk()
            ->assertSee(__('site.media.search_name'))
            ->assertSee(__('site.media.date_from'))
            ->assertSee(__('site.media.date_to'))
            ->assertSee("type=\"date\"\n    value=\"\"\n    id=\"news-date-from\" name=\"date_from\"", false)
            ->assertSee("type=\"date\"\n    value=\"\"\n    id=\"news-date-to\" name=\"date_to\"", false);

        $this->get(route('media', ['name' => 'October']))
            ->assertOk()
            ->assertSee($october->title)
            ->assertDontSee($november->title)
            ->assertDontSee($archived->title);

        $this->get(route('media', ['name' => 'ඔක්තෝබර්']))
            ->assertOk()
            ->assertSee($october->title)
            ->assertDontSee($november->title);

        $this->get(route('media', ['name' => '%']))
            ->assertOk()
            ->assertDontSee($october->title)
            ->assertDontSee($november->title);

        $this->get(route('media', [
            'date_from' => '01/11/2026',
            'date_to' => '30/11/2026',
        ]))
            ->assertOk()
            ->assertSee($november->title)
            ->assertDontSee($october->title)
            ->assertDontSee($archived->title)
            ->assertDontSee('Unpublished Payment Update');

        $this->get(route('media', [
            'name' => 'Payment',
            'date_from' => '2026-11-01',
            'category' => 'Press Release',
        ]))
            ->assertOk()
            ->assertSee($november->title)
            ->assertDontSee($october->title);

        $this->get(route('media', [
            'name' => 'Payment',
            'status' => 'archived',
        ]))
            ->assertOk()
            ->assertSee($archived->title)
            ->assertDontSee($october->title)
            ->assertDontSee($november->title);

        $this->get(route('media', [
            'name' => 'Payment',
            'date_from' => '2026-12-01',
            'date_to' => '2026-12-31',
        ]))
            ->assertOk()
            ->assertSee(__('site.media.empty_search'))
            ->assertDontSee($october->title)
            ->assertDontSee($november->title);

        $this->followingRedirects()
            ->get(route('media', [
                'date_from' => '2026-12-01',
                'date_to' => '2026-01-01',
            ]))
            ->assertOk()
            ->assertSee(__('site.media.date_range_invalid'))
            ->assertSee($october->title)
            ->assertSee($november->title);

        $this->followingRedirects()
            ->get(route('media', ['date_from' => 'not-a-date']))
            ->assertOk()
            ->assertSee(__('site.media.date_invalid'));
    }

    public function test_guest_cannot_archive_a_news_article(): void
    {
        $article = $this->newsItem('Protected News Article', 'protected-news-article');

        $this->patch(route('admin.news.archive', $article))
            ->assertRedirect(route('admin.login'));

        $this->assertFalse($article->fresh()->is_archived);
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    private function newsItem(string $title, string $slug, array $overrides = []): NewsItem
    {
        return NewsItem::create([
            'title' => $title,
            'category' => 'Latest News',
            'excerpt' => 'Public summary',
            'content' => 'Public article content',
            'slug' => $slug,
            'published_date' => '2026-10-25',
            'is_published' => true,
            ...$overrides,
        ]);
    }
}
