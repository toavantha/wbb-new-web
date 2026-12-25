<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request as ClientRequest;
use Illuminate\Routing\Middleware\ThrottleRequests;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class WbbPortalTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_loads_successfully(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('WELFARE BENEFITS BOARD');
        $response->assertSee('Aswesuma');
        $response->assertSee('data-hero-slideshow', false);
        $response->assertSee('images/hero-bg.jpg', false);
        $response->assertSee('images/hero/sliderimgone.jpg', false);
        $response->assertSee('images/hero/sliderimgseven.jpg', false);
        $response->assertSee('role="region" aria-roledescription="carousel"', false);
        $response->assertSee('data-conferbot-widget="6ae1a94e05846cdebc02a07a"', false);
    }

    public function test_side_language_switcher_renders_all_three_languages(): void
    {
        $response = $this->get('/en');

        $response->assertOk()
            ->assertSee('id="side-language-switcher"', false)
            ->assertSee('>En</a>', false)
            ->assertSee('>Si</a>', false)
            ->assertSee('>Ta</a>', false)
            ->assertSee('aria-label="English"', false)
            ->assertSee('aria-label="සිංහල"', false)
            ->assertSee('aria-label="தமிழ்"', false)
            ->assertSee('lang="en"', false)
            ->assertSee('lang="si"', false)
            ->assertSee('lang="ta"', false)
            ->assertSee('right-0', false)
            ->assertSee('id="top-government-bar"', false)
            ->assertSee('aria-hidden="true"', false)
            ->assertSee('inert', false)
            ->assertSee('side-language-switcher', false)
            ->assertSeeInOrder([
                'id="top-government-bar"',
                '<header class="relative z-50 sticky top-0">',
                'id="side-language-switcher"',
            ], false)
            ->assertDontSee('fixed left-0 top-1/2', false)
            ->assertDontSee('aria-label="Sinhala"', false)
            ->assertDontSee('aria-label="Tamil"', false)
            ->assertSee('aria-current="true"', false);
    }

    public function test_home_hero_displays_localized_heading_and_subheading_without_cta_buttons(): void
    {
        $this->rewritePublicLanguageUrls = false;

        $this->get('/en')
            ->assertOk()
            ->assertSee('WELFARE BENEFITS BOARD')
            ->assertSee('Empowering Sri Lankan Families Through Transparent Social Welfare')
            ->assertSee('hero-slideshow__overlay', false)
            ->assertSee('hero-slideshow__content', false)
            ->assertDontSee('hero-slideshow__actions', false);

        $this->get('/si')
            ->assertOk()
            ->assertSee('සුභසාධක ප්‍රතිලාභ මණ්ඩලය')
            ->assertSee('විනිවිදභාවයෙන් යුතු සමාජ සුබසාධනය තුළින් ශ්‍රී ලාංකික පවුල් සවිබල ගැන්වීම')
            ->assertDontSee('hero-slideshow__actions', false);

        $this->get('/ta')
            ->assertOk()
            ->assertSee('நலன்புரி நன்மைகள் சபை')
            ->assertSee('வெளிப்படையான சமூக நலத்திட்டங்கள் மூலம் இலங்கை குடும்பங்களை வலுப்படுத்துதல்')
            ->assertDontSee('hero-slideshow__actions', false);
    }

    public function test_home_page_displays_each_disbursement_bank_logo(): void
    {
        $response = $this->get('/');

        $response->assertOk();

        foreach ([
            'images/bank-of-ceylon.jpg',
            'images/peoples-bank.jpg',
            'images/national-savings-bank.png',
            'images/regional-development-bank.jpg',
        ] as $logoPath) {
            $response->assertSee($logoPath, false);
        }

        $this->assertSame(4, substr_count($response->getContent(), 'home-bank-card__accent'));
    }

    public function test_social_media_links_appear_in_the_top_bar_and_footer(): void
    {
        $response = $this->get('/');
        $response->assertOk();

        $html = $response->getContent();

        foreach ([
            'facebook' => 'https://www.facebook.com/p/Welfare-Benefits-Board-100086129425425/',
            'youtube' => 'https://www.youtube.com/@welfarebenefitboardlk8935',
        ] as $icon => $url) {
            $this->assertSame(2, substr_count($html, 'href="'.$url.'"'));
            $this->assertSame(2, substr_count($html, 'data-lucide="'.$icon.'"'));
        }
    }

    public function test_cms_login_link_is_only_in_the_footer(): void
    {
        $response = $this->get('/');
        $response->assertOk();

        $html = $response->getContent();
        $loginHref = 'href="'.route('admin.login').'"';
        $footerPosition = strpos($html, '<footer');
        $loginLinkPosition = strpos($html, $loginHref);

        $this->assertNotFalse($footerPosition);
        $this->assertNotFalse($loginLinkPosition);
        $this->assertSame(1, substr_count($html, $loginHref));
        $this->assertGreaterThan($footerPosition, $loginLinkPosition);
    }

    public function test_mobile_menu_button_has_an_accessible_name(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('id="mobile-menu-btn" aria-label="'.__('site.nav.open_menu').'"', false);
    }

    public function test_homepage_displays_key_documents_before_upcoming_events(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSeeInOrder([
                __('site.home.repository'),
                __('site.home.official_docs'),
                __('site.home.upcoming_events'),
            ]);
    }

    public function test_citizen_services_menu_lists_portals_faq_and_downloads(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee(__('site.nav.citizen_services'));
        $response->assertSee(__('site.nav.go_to_social_registry'));
        $response->assertSee(__('site.nav.social_registry'));
        $response->assertSee(__('site.nav.faq'));
        $response->assertSee(__('site.nav.complaints'));
        $response->assertSee(__('site.nav.appeals_objections'));
        $response->assertSee(__('site.nav.beneficiary_data'));
        $response->assertSee(route('social-registry'), false);
        $response->assertSee(__('site.nav.social_protection'));
        $response->assertSee(__('site.nav.what_is_social_registry'));
        $response->assertSee(__('site.nav.scope_and_coverage'));
        $response->assertSee(__('site.nav.inclusion_criteria'));
        $desktopLinkPosition = strpos($response->getContent(), 'href="https://eservices.wbb.gov.lk/aswesuma/2025"');
        $desktopAppealsPosition = strpos($response->getContent(), 'href="https://eservices.wbb.gov.lk/"');
        $this->assertNotFalse($desktopLinkPosition);
        $this->assertNotFalse($desktopAppealsPosition);
        $this->assertLessThan($desktopAppealsPosition, $desktopLinkPosition);

        $pageContent = $response->getContent();
        $mainStart = strpos($pageContent, '<main');
        $mainEnd = strpos($pageContent, '</main>', $mainStart);
        $this->assertNotFalse($mainStart);
        $this->assertNotFalse($mainEnd);
        $mainContent = substr($pageContent, $mainStart, $mainEnd - $mainStart);
        $tileHrefPosition = strpos($mainContent, 'href="https://eservices.wbb.gov.lk/aswesuma/2025"');
        $this->assertNotFalse($tileHrefPosition);
        $tileStart = strrpos(substr($mainContent, 0, $tileHrefPosition), '<a ');
        $this->assertNotFalse($tileStart);
        $tileEnd = strpos($mainContent, '</a>', $tileHrefPosition);
        $this->assertNotFalse($tileEnd);
        $tileMarkup = substr($mainContent, $tileStart, $tileEnd - $tileStart);
        $this->assertStringContainsString('target="_blank"', $tileMarkup);
        $this->assertStringContainsString('rel="noopener noreferrer"', $tileMarkup);
        $this->assertStringContainsString(__('site.nav.social_registry'), $tileMarkup);
        $this->assertStringContainsString('data-lucide="eye"', $tileMarkup);
        $this->assertStringContainsString('data-lucide="external-link"', $tileMarkup);

        $inclusionCriteriaLink = route('social-registry').'#inclusion-criteria';
        $mobileMenuStart = strpos($response->getContent(), 'id="mobile-menu"');
        $this->assertNotFalse($mobileMenuStart);
        $mobileMenu = substr($response->getContent(), $mobileMenuStart);
        $mobileLinkPosition = strpos($mobileMenu, 'href="https://eservices.wbb.gov.lk/aswesuma/2025"');
        $mobileAppealsPosition = strpos($mobileMenu, 'href="https://eservices.wbb.gov.lk/"');
        $this->assertNotFalse($mobileLinkPosition);
        $this->assertNotFalse($mobileAppealsPosition);
        $this->assertLessThan($mobileAppealsPosition, $mobileLinkPosition);

        $inclusionCriteriaPosition = strpos($mobileMenu, 'href="'.$inclusionCriteriaLink.'"');
        $this->assertNotFalse($inclusionCriteriaPosition);
        $inclusionCriteriaTagEnd = strpos($mobileMenu, '>', $inclusionCriteriaPosition);
        $this->assertNotFalse($inclusionCriteriaTagEnd);
        $this->assertStringContainsString(
            'pl-10',
            substr($mobileMenu, $inclusionCriteriaPosition, $inclusionCriteriaTagEnd - $inclusionCriteriaPosition)
        );
        $response->assertSee('https://eservices.wbb.gov.lk/aswesuma/2025', false);
        $response->assertSee('https://eservices.wbb.gov.lk/"', false);
        $response->assertSee('https://iwms.wbb.gov.lk/household/search', false);
        $response->assertSee(route('faq'), false);
        $response->assertDontSee('/downloads', false);
        $response->assertDontSee(__('site.nav.downloads'));

        $this->get(route('faq'))
            ->assertOk()
            ->assertSee(__('site.faq.heading'));

        $this->get(route('social-registry'))
            ->assertOk()
            ->assertSee(__('site.social_registry_page.framework_title'))
            ->assertSee(__('site.social_registry_page.framework_heading'))
            ->assertSee(__('site.social_registry_page.framework_intro'))
            ->assertSee('Housing Characteristics')
            ->assertSee('Economic & Livelihood')
            ->assertSee('Health & Chronic Illness')
            ->assertSee('Disability & Special Needs')
            ->assertSee('Demographics & Education')
            ->assertSee('Utilities & Assets')
            ->assertSee('Roofing')
            ->assertSee('Communication assets')
            ->assertSee(__('site.social_registry_page.go_to_registry'))
            ->assertSee('https://eservices.wbb.gov.lk/aswesuma/2025', false);
    }

    public function test_social_registry_page_uses_smooth_scrolling_for_section_navigation(): void
    {
        $this->get(route('social-registry'))
            ->assertOk()
            ->assertSee('motion-safe:scroll-smooth', false)
            ->assertSee('href="#social-protection"', false)
            ->assertSee('href="#what-is-a-social-registry"', false);
    }

    public function test_media_menu_lists_categories_without_a_parent_link(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee(__('site.nav.latest_news'));
        $response->assertSee(__('site.nav.archived_news'));
        $response->assertSee(__('site.nav.press_release'));
        $response->assertSee(__('site.nav.notice'));
        $response->assertSee(__('site.nav.workshop'));
        $response->assertSee(route('media', ['category' => 'Latest News']), false);
        $response->assertSee(route('media', ['status' => 'archived']), false);
        $response->assertSee(route('media', ['category' => 'Press Release']), false);
        $response->assertSee(route('media', ['category' => 'Notice']), false);
        $response->assertSee(route('media', ['category' => 'Workshop']), false);
    }

    public function test_conferbot_is_configured_on_every_public_page(): void
    {
        foreach ([
            route('home'),
            route('about.vision'),
            route('about.history'),
            route('about.team'),
            route('publications'),
            route('social-registry'),
            route('media'),
            route('rti.act'),
            route('rti.regulations'),
            route('rti.application-form'),
            route('rti.information-officer'),
            route('careers'),
            route('procurements'),
            route('contact.index'),
            route('search'),
            route('legal.privacy'),
            route('legal.copyright'),
            route('legal.disclaimer'),
        ] as $url) {
            $this->get($url)
                ->assertOk()
                ->assertSee('data-conferbot-widget="'.config('services.conferbot.widget_id').'"', false)
                ->assertSee('data-conferbot-src="'.asset(config('services.conferbot.script')).'"', false)
                ->assertSee('data-conferbot-integrity="'.config('services.conferbot.integrity').'"', false)
                ->assertDontSee('unpkg.com', false)
                ->assertDontSee('cdn.conferbot.com', false);
        }
    }

    public function test_about_page_loads_successfully(): void
    {
        $response = $this->get('/about/vision');
        $response->assertStatus(200);
        $response->assertSee('Vision, Mission & Objectives');
        $response->assertSee('data-background-video', false);
        $response->assertSee('data-video-src="'.asset('images/'.rawurlencode('WBB LOGO FINAL.mp4')).'"', false);
        $response->assertSee('opacity-50', false);
        $response->assertSee('preload="none"', false);
        $this->assertIsString($response->getContent());
        $this->assertSame(1, preg_match('/<video\b[^>]*>/', $response->getContent(), $videoTag));
        $this->assertDoesNotMatchRegularExpression('/\ssrc=/', $videoTag[0]);
        $this->assertStringContainsString('loop', $videoTag[0]);

        $this->get('/about')->assertRedirect('/en/about/vision');
        $this->get('/employees')->assertRedirect('/en/about/team');
    }

    public function test_publications_page_loads_successfully(): void
    {
        $response = $this->get('/publications');
        $response->assertStatus(200);
    }

    public function test_downloads_page_is_not_available(): void
    {
        $this->get('/downloads')->assertNotFound();
        $this->get('/en/downloads')->assertNotFound();
    }

    public function test_media_page_loads_successfully(): void
    {
        $response = $this->get('/media');
        $response->assertStatus(200);
    }

    public function test_careers_page_loads_successfully(): void
    {
        $response = $this->get('/careers');
        $response->assertStatus(200);
    }

    public function test_contact_page_loads_and_form_submits(): void
    {
        $this->fakeSuccessfulTurnstile();

        $response = $this->get('/contact');
        $response->assertStatus(200)
            ->assertSee('inputmode="numeric"', false)
            ->assertSee('pattern="0[0-9]{9}"', false)
            ->assertSee('class="cf-turnstile"', false)
            ->assertSee('data-theme="light"', false)
            ->assertSee('data-sitekey="test-site-key"', false)
            ->assertSee('https://challenges.cloudflare.com/turnstile/v0/api.js');

        $submitResponse = $this->post('/contact/submit', [
            'name' => 'John Perera',
            'email' => 'john.perera@example.com',
            'phone' => '0712345678',
            'subject' => 'General Inquiry',
            'message' => 'This is an official inquiry regarding Aswesuma publication release dates.',
            'cf-turnstile-response' => 'valid-turnstile-token',
        ]);

        $submitResponse->assertRedirect();
        $this->assertDatabaseHas('contact_messages', [
            'email' => 'john.perera@example.com',
        ]);

        Http::assertSent(fn (ClientRequest $request): bool => $request->url() === 'https://challenges.cloudflare.com/turnstile/v0/siteverify'
            && $request['secret'] === 'test-secret-key'
            && $request['response'] === 'valid-turnstile-token'
            && ! array_key_exists('remoteip', $request->data()));
    }

    public function test_contact_form_rejects_phone_numbers_that_do_not_start_with_zero_or_have_ten_digits(): void
    {
        $this->withoutMiddleware(
            ThrottleRequests::class
        );
        $this->fakeSuccessfulTurnstile();

        foreach (['071234567', '07123456789', '1712345678', '07123abc89'] as $phone) {
            $response = $this->from('/contact')->post('/contact/submit', [
                'name' => 'John Perera',
                'email' => 'john.perera@example.com',
                'phone' => $phone,
                'subject' => 'General Inquiry',
                'message' => 'This is an official inquiry regarding Aswesuma publication release dates.',
                'cf-turnstile-response' => 'valid-turnstile-token',
            ]);

            $response->assertRedirect('/contact')
                ->assertSessionHasErrors([
                    'phone' => __('site.contact.phone_format_error'),
                ]);
        }

        $this->assertDatabaseCount('contact_messages', 0);
    }

    public function test_contact_form_rejects_missing_or_invalid_turnstile_tokens(): void
    {
        config([
            'services.turnstile.site_key' => 'test-site-key',
            'services.turnstile.secret_key' => 'test-secret-key',
        ]);
        Http::preventStrayRequests();
        Http::fake([
            'https://challenges.cloudflare.com/turnstile/v0/siteverify' => Http::response([
                'success' => false,
                'error-codes' => ['invalid-input-response'],
            ]),
        ]);
        $submission = [
            'name' => 'John Perera',
            'email' => 'john.perera@example.com',
            'phone' => '0712345678',
            'subject' => 'General Inquiry',
            'message' => 'This is an official inquiry regarding Aswesuma publication release dates.',
        ];

        $this->from('/contact')
            ->post(route('contact.submit'), $submission)
            ->assertRedirect('/contact')
            ->assertSessionHasErrors('cf-turnstile-response');

        $this->from('/contact')
            ->post(route('contact.submit'), [...$submission, 'cf-turnstile-response' => 'invalid-token'])
            ->assertRedirect('/contact')
            ->assertSessionHasErrors('cf-turnstile-response');

        $this->assertDatabaseCount('contact_messages', 0);
        Http::assertSentCount(1);
    }

    public function test_contact_form_fails_closed_when_turnstile_is_not_configured(): void
    {
        config([
            'services.turnstile.site_key' => 'public-test-site-key',
            'services.turnstile.secret_key' => null,
        ]);
        Http::fake();

        $this->get(route('contact.index'))
            ->assertOk()
            ->assertSee(__('site.contact.captcha_unavailable'))
            ->assertDontSee('https://challenges.cloudflare.com/turnstile/v0/api.js');

        $this->post(route('contact.submit'), [
            'name' => 'John Perera',
            'email' => 'john.perera@example.com',
            'phone' => '0712345678',
            'subject' => 'General Inquiry',
            'message' => 'This is an official inquiry regarding Aswesuma publication release dates.',
            'cf-turnstile-response' => 'valid-looking-token',
        ])
            ->assertRedirect(route('contact.index'))
            ->assertSessionHasErrors('cf-turnstile-response');

        $this->assertDatabaseCount('contact_messages', 0);
        Http::assertNothingSent();
    }

    public function test_contact_form_rejects_more_than_three_submissions_per_minute(): void
    {
        $this->fakeSuccessfulTurnstile();
        $submission = [
            'name' => 'John Perera',
            'email' => 'john.perera@example.com',
            'phone' => '0712345678',
            'subject' => 'General Inquiry',
            'message' => 'This is an official inquiry regarding Aswesuma publication release dates.',
            'cf-turnstile-response' => 'valid-turnstile-token',
        ];

        for ($attempt = 0; $attempt < 3; $attempt++) {
            $this->withServerVariables(['REMOTE_ADDR' => '192.0.2.10'])
                ->post(route('contact.submit'), $submission)
                ->assertRedirect();
        }

        $this->withServerVariables(['REMOTE_ADDR' => '192.0.2.10'])
            ->post(route('contact.submit'), $submission)
            ->assertTooManyRequests();

        $this->assertDatabaseCount('contact_messages', 3);
    }

    private function fakeSuccessfulTurnstile(): void
    {
        config([
            'services.turnstile.site_key' => 'test-site-key',
            'services.turnstile.secret_key' => 'test-secret-key',
        ]);
        Http::preventStrayRequests();
        Http::fake([
            'https://challenges.cloudflare.com/turnstile/v0/siteverify' => Http::response([
                'success' => true,
            ]),
        ]);
    }

    public function test_public_pages_show_accessibility_tools_in_each_language(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee(__('site.accessibility.title'))
            ->assertSee(__('site.accessibility.increase_text'))
            ->assertSee('id="accessibility-tools"', false);

        $this->withSession(['locale' => 'si'])->get('/')
            ->assertOk()
            ->assertSee('ප්‍රවේශ්‍යතා මෙවලම්')
            ->assertSee('අකුරු විශාල කරන්න');

        $this->withSession(['locale' => 'ta'])->get('/')
            ->assertOk()
            ->assertSee('அணுகல் கருவிகள்')
            ->assertSee('எழுத்தைப் பெரிதாக்கு');

        $this->get('/admin/login')
            ->assertOk()
            ->assertDontSee('id="accessibility-tools"', false);
    }

    public function test_frontend_accessibility_bootstrap_is_not_rendered_inline(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertDontSee('var saved = JSON.parse(localStorage.getItem', false);
    }

    public function test_admin_login_and_dashboard_access(): void
    {
        $user = User::factory()->create([
            'email' => 'testadmin@wbb.gov.lk',
            'password' => bcrypt('password123'),
            'role' => 'admin',
        ]);

        $loginResponse = $this->post('/admin/login', [
            'email' => 'testadmin@wbb.gov.lk',
            'password' => 'password123',
        ]);

        $loginResponse->assertRedirect('/admin/dashboard');

        $this->actingAs($user);
        $dashboardResponse = $this->get('/admin/dashboard');
        $dashboardResponse->assertStatus(200);
        $dashboardResponse->assertSee('CMS Dashboard');
    }
}
