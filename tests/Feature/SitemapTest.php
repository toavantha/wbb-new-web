<?php

namespace Tests\Feature;

use App\Models\NewsItem;
use App\Models\WelfareScheme;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SitemapTest extends TestCase
{
    use RefreshDatabase;

    public function test_sitemap_lists_public_pages_in_each_language_and_omits_private_pages(): void
    {
        $scheme = WelfareScheme::factory()->create(['slug' => 'published-sitemap-scheme']);
        WelfareScheme::factory()->create([
            'parent_id' => $scheme->id,
            'slug' => 'hidden-sitemap-tier',
        ]);
        WelfareScheme::factory()->create([
            'slug' => 'inactive-sitemap-scheme',
            'is_active' => false,
        ]);
        NewsItem::create([
            'title' => 'Published Sitemap Story',
            'category' => 'Latest News',
            'excerpt' => 'Public summary',
            'content' => 'Public article content',
            'slug' => 'published-sitemap-story',
            'published_date' => '2026-10-25',
            'is_published' => true,
        ]);
        NewsItem::create([
            'title' => 'Hidden Sitemap Story',
            'category' => 'Latest News',
            'excerpt' => 'Hidden summary',
            'content' => 'Hidden article content',
            'slug' => 'hidden-sitemap-story',
            'published_date' => '2026-10-26',
            'is_published' => false,
        ]);

        $response = $this->get(route('sitemap'));

        $response->assertOk();
        $response->assertHeader('Content-Type', 'application/xml; charset=UTF-8');
        $response->assertSee(route('home', ['language' => 'en']), false);
        $response->assertSee(route('home', ['language' => 'si']), false);
        $response->assertSee(route('home', ['language' => 'ta']), false);
        $response->assertSee('hreflang="si"', false);
        $response->assertSee('hreflang="x-default"', false);
        $response->assertSee(route('schemes.show', ['language' => 'en', 'welfareScheme' => $scheme]), false);
        $response->assertDontSee('/en/schemes</loc>', false);
        $response->assertSee(route('media.detail', ['language' => 'ta', 'slug' => 'published-sitemap-story']), false);
        $response->assertDontSee('inactive-sitemap-scheme', false);
        $response->assertDontSee('hidden-sitemap-tier', false);
        $response->assertDontSee('hidden-sitemap-story', false);
        $response->assertDontSee(route('search', ['language' => 'en']), false);
        $response->assertDontSee('/admin', false);
    }

    public function test_robots_file_points_search_engines_to_the_sitemap(): void
    {
        $this->get(route('robots'))
            ->assertOk()
            ->assertHeader('Content-Type', 'text/plain; charset=UTF-8')
            ->assertSee('Sitemap: '.url('/sitemap.xml'), false);
    }
}
