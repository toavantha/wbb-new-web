<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LocaleControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_language_switch_persists_and_renders_the_selected_language(): void
    {
        $switchResponse = $this->from('/')->get('/locale/si');

        $switchResponse->assertRedirect('/si');
        $switchResponse->assertSessionHas('locale', 'si');

        $pageResponse = $this->get('/');

        $pageResponse->assertOk();
        $pageResponse->assertSee('භාෂාව');
        $pageResponse->assertSee('සුබසාධක ප්‍රතිලාභ මණ්ඩලය');

        $englishSwitchResponse = $this->from('/')->get('/locale/en');

        $englishSwitchResponse->assertRedirect('/en');
        $englishSwitchResponse->assertSessionHas('locale', 'en');

        $englishPageResponse = $this->get('/');

        $englishPageResponse->assertOk();
        $englishPageResponse->assertSee('lang="en"', false);
        $englishPageResponse->assertSee('Language:');
    }

    public function test_tamil_language_is_applied_to_public_pages(): void
    {
        $response = $this->withSession(['locale' => 'ta'])->get('/about/vision');

        $response->assertOk();
        $response->assertSee('மொழி');
        $response->assertSee('நலன்புரி நன்மைகள் சபை');
    }

    public function test_language_switch_keeps_a_same_origin_page(): void
    {
        $response = $this->withHeader('referer', url('/en/publications').'?category=Gazettes')
            ->get('/locale/si');

        $response->assertRedirect('/si/publications?category=Gazettes');
        $this->assertSame('/si/publications?category=Gazettes', $response->headers->get('Location'));
    }

    public function test_language_switch_sends_an_external_referer_home(): void
    {
        $response = $this->withHeader('referer', 'https://evil.example/en/contact')
            ->get('/locale/si');

        $response->assertRedirect('/si');
        $this->assertSame('/si', $response->headers->get('Location'));
    }

    public function test_language_switch_without_a_previous_url_goes_home(): void
    {
        $response = $this->get('/locale/ta');

        $response->assertRedirect('/ta');
        $this->assertSame('/ta', $response->headers->get('Location'));
    }

    public function test_unsupported_language_cannot_be_selected(): void
    {
        $response = $this->get('/locale/fr');

        $response->assertNotFound();
    }

    public function test_sinhala_and_tamil_localize_every_public_page_template(): void
    {
        $paths = [
            '/',
            '/about/vision',
            '/about/history',
            '/about/team',
            '/schemes',
            '/publications',
            '/about/team',
            '/media',
            '/careers',
            '/contact',
        ];

        foreach (['si', 'ta'] as $locale) {
            foreach ($paths as $path) {
                $response = $this->withSession(['locale' => $locale])->get($path);

                $response->assertOk();
                $response->assertSee('lang="'.$locale.'"', false);
                $response->assertDontSee('site.');
            }
        }
    }

    public function test_each_language_has_its_own_address_and_canonical_link(): void
    {
        $english = $this->get('/about/vision');

        $english->assertOk();
        $english->assertSee('<link rel="canonical" href="'.route('about.vision', ['language' => 'en']).'">', false);
        $english->assertSee('<link rel="alternate" hreflang="si" href="'.route('about.vision', ['language' => 'si']).'">', false);
        $english->assertSee('<link rel="alternate" hreflang="ta" href="'.route('about.vision', ['language' => 'ta']).'">', false);
        $english->assertSee('<link rel="alternate" hreflang="x-default" href="'.route('about.vision', ['language' => 'en']).'">', false);
        $english->assertSee('lang="en"', false);

        $sinhala = $this->withSession(['locale' => 'si'])->get('/about/vision');

        $sinhala->assertOk();
        $sinhala->assertSee('lang="si"', false);
        $sinhala->assertSee('<link rel="canonical" href="'.route('about.vision', ['language' => 'si']).'">', false);
        $sinhala->assertDontSee('<link rel="canonical" href="'.route('about.vision', ['language' => 'en']).'">', false);
    }

    public function test_old_public_addresses_redirect_to_the_english_address(): void
    {
        $this->rewritePublicLanguageUrls = false;

        $this->get('/')->assertRedirect('/en');
        $this->get('/about/vision')->assertMovedPermanently()->assertRedirect('/en/about/vision');
        $this->get('/en/not-a-real-page')->assertNotFound();
        $this->withSession(['locale' => 'si'])->get('/')->assertRedirect('/si');
    }
}
