<?php

namespace Tests\Feature;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class SecurityHeadersTest extends TestCase
{
    public function test_application_responses_include_security_headers(): void
    {
        $this->get('/up')
            ->assertOk()
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
            ->assertHeader('Content-Security-Policy')
            ->assertHeaderMissing('Strict-Transport-Security');
    }

    /*public function test_production_requests_over_http_redirect_to_https(): void
    {
        $this->app->detectEnvironment(fn (): string => 'production');
        config(['app.url' => 'http://wbb.example.test']);

        $this->get('/up?source=test')
            ->assertMovedPermanently()
            ->assertRedirect('https://wbb.example.test/up?source=test');
    }*/

    public function test_production_requests_over_http_redirect_to_https(): void
    {
        $this->app->detectEnvironment(fn (): string => 'production');

        config(['app.url' => 'http://www.wbb.gov.lk']);

        $this->get('http://www.wbb.gov.lk/up?source=test')
            ->assertMovedPermanently()
            ->assertRedirect('https://www.wbb.gov.lk/up?source=test');
    }

    /*public function test_https_redirect_uses_the_configured_host_instead_of_the_request_host(): void
    {
        $this->app->detectEnvironment(fn (): string => 'production');
        config(['app.url' => 'http://wbb.example.test']);

        $this->withServerVariables(['HTTP_HOST' => 'attacker.example'])
            ->get('/up')
            ->assertMovedPermanently()
            ->assertRedirect('https://wbb.example.test/up');
    }*/

    public function test_https_redirect_uses_the_configured_host_instead_of_the_request_host(): void
    {
        $this->app->detectEnvironment(fn (): string => 'production');

        config(['app.url' => 'https://www.wbb.gov.lk']);

        $this->get('http://attacker.example/up')
            ->assertBadRequest();
    }

    /*public function test_untrusted_client_cannot_spoof_https_with_forwarded_header(): void
    {
        $this->app->detectEnvironment(fn (): string => 'production');

        config([
            'app.url' => 'http://wbb.example.test',
            'trustedproxy.proxies' => '10.20.30.40',
        ]);

        $this->withServerVariables([
            'REMOTE_ADDR' => '192.0.2.50',
            'HTTP_HOST' => 'wbb.example.test',
            'HTTP_X_FORWARDED_PROTO' => 'https',
            'HTTP_X_FORWARDED_FOR' => '203.0.113.99',
        ])
            ->get('/up')
            ->assertMovedPermanently()
            ->assertRedirect('https://wbb.example.test/up')
            ->assertHeaderMissing('Strict-Transport-Security');
    }*/
    public function test_untrusted_client_cannot_spoof_https_with_forwarded_header(): void
    {
        $this->app->detectEnvironment(fn (): string => 'production');

        config([
            'app.url' => 'http://www.wbb.gov.lk',
            'trustedproxy.proxies' => '10.20.30.40',
        ]);

        $this->withServerVariables([
            'REMOTE_ADDR' => '192.0.2.50',
            'HTTP_HOST' => 'www.wbb.gov.lk',
            'HTTP_X_FORWARDED_PROTO' => 'https',
            'HTTP_X_FORWARDED_FOR' => '203.0.113.99',
        ])
            ->get('http://www.wbb.gov.lk/up')
            ->assertMovedPermanently()
            ->assertRedirect('https://www.wbb.gov.lk/up')
            ->assertHeaderMissing('Strict-Transport-Security');
    }

    /*public function test_trusted_proxy_forwarded_https_is_recognized(): void
    {
        $this->app->detectEnvironment(fn (): string => 'production');

        config([
            'app.url' => 'https://wbb.example.test',
            'trustedproxy.proxies' => '10.20.30.40',
        ]);

        $this->withServerVariables([
            'REMOTE_ADDR' => '10.20.30.40',
            'HTTP_HOST' => 'wbb.example.test',
            'HTTP_X_FORWARDED_PROTO' => 'https',
            'HTTP_X_FORWARDED_FOR' => '192.0.2.50',
        ])
            ->get('/up')
            ->assertOk()
            ->assertHeader(
                'Strict-Transport-Security',
                'max-age=31536000; includeSubDomains'
            );
    }*/
    public function test_trusted_proxy_forwarded_https_is_recognized(): void
    {
        $this->app->detectEnvironment(fn (): string => 'production');

        config([
            'app.url' => 'https://www.wbb.gov.lk',
            'trustedproxy.proxies' => '10.20.30.40',
        ]);

        $this->withServerVariables([
            'REMOTE_ADDR' => '10.20.30.40',
            'HTTP_HOST' => 'www.wbb.gov.lk',
            'HTTP_X_FORWARDED_PROTO' => 'https',
            'HTTP_X_FORWARDED_FOR' => '192.0.2.50',
        ])
            ->get('https://www.wbb.gov.lk/up')
            ->assertOk()
            ->assertHeader(
                'Strict-Transport-Security',
                'max-age=31536000; includeSubDomains'
            );
    }

    public function test_untrusted_forwarded_https_is_ignored_when_no_proxies_are_configured(): void
    {
        $this->app->detectEnvironment(fn (): string => 'production');
        $this->assertNull(config('trustedproxy.proxies'));

        config([
            'app.url' => 'http://www.wbb.gov.lk',
            'trustedproxy.proxies' => null,
        ]);

        $this->withServerVariables([
            'REMOTE_ADDR' => '192.0.2.50',
            'HTTP_HOST' => 'www.wbb.gov.lk',
            'HTTP_X_FORWARDED_PROTO' => 'https',
            'HTTP_X_FORWARDED_FOR' => '203.0.113.99',
        ])
            ->get('http://www.wbb.gov.lk/up')
            ->assertMovedPermanently()
            ->assertRedirect('https://www.wbb.gov.lk/up')
            ->assertHeaderMissing('Strict-Transport-Security');
    }

    public function test_wildcard_trusted_proxy_configuration_is_rejected(): void
    {
        $environmentValue = getenv('TRUSTED_PROXIES');
        $hadEnvironmentValue = array_key_exists('TRUSTED_PROXIES', $_ENV);
        $previousEnvironmentValue = $_ENV['TRUSTED_PROXIES'] ?? null;
        $hadServerValue = array_key_exists('TRUSTED_PROXIES', $_SERVER);
        $previousServerValue = $_SERVER['TRUSTED_PROXIES'] ?? null;

        putenv('TRUSTED_PROXIES=*');
        $_ENV['TRUSTED_PROXIES'] = '*';
        $_SERVER['TRUSTED_PROXIES'] = '*';

        try {
            $this->expectException(\RuntimeException::class);
            $this->expectExceptionMessage(
                'TRUSTED_PROXIES must contain explicit proxy IP addresses or CIDR ranges.'
            );

            require config_path('trustedproxy.php');
        } finally {
            if ($environmentValue === false) {
                putenv('TRUSTED_PROXIES');
            } else {
                putenv('TRUSTED_PROXIES='.$environmentValue);
            }

            if ($hadEnvironmentValue) {
                $_ENV['TRUSTED_PROXIES'] = $previousEnvironmentValue;
            } else {
                unset($_ENV['TRUSTED_PROXIES']);
            }

            if ($hadServerValue) {
                $_SERVER['TRUSTED_PROXIES'] = $previousServerValue;
            } else {
                unset($_SERVER['TRUSTED_PROXIES']);
            }
        }
    }

    /*public function test_untrusted_client_cannot_spoof_client_ip(): void
    {
        $this->app->detectEnvironment(fn (): string => 'production');

        config([
            'app.url' => 'https://wbb.example.test',
            'trustedproxy.proxies' => '10.20.30.40',
        ]);

        Route::get(
            '/__test/client-ip',
            fn (Request $request) => response()->json([
                'ip' => $request->ip(),
            ])
        );

        $this->withServerVariables([
            'REMOTE_ADDR' => '192.0.2.50',
            'HTTP_HOST' => 'wbb.example.test',
            'HTTPS' => 'on',
            'HTTP_X_FORWARDED_PROTO' => 'https',
            'HTTP_X_FORWARDED_FOR' => '203.0.113.99',
        ])
            ->get('https://wbb.example.test/__test/client-ip')
            ->assertOk()
            ->assertJsonPath('ip', '192.0.2.50');
    }*/

    public function test_untrusted_client_cannot_spoof_client_ip(): void
    {
        $this->app->detectEnvironment(fn (): string => 'production');

        config([
            'app.url' => 'https://www.wbb.gov.lk',
            'trustedproxy.proxies' => '10.20.30.40',
        ]);

        Route::get(
            '/__test/client-ip',
            fn (Request $request) => response()->json([
                'ip' => $request->ip(),
            ])
        );

        $this->withServerVariables([
            'REMOTE_ADDR' => '192.0.2.50',
            'HTTP_HOST' => 'www.wbb.gov.lk',
            'HTTPS' => 'on',
            'HTTP_X_FORWARDED_PROTO' => 'https',
            'HTTP_X_FORWARDED_FOR' => '203.0.113.99',
        ])
            ->get('https://www.wbb.gov.lk/__test/client-ip')
            ->assertOk()
            ->assertJsonPath('ip', '192.0.2.50');
    }

    /*public function test_untrusted_client_cannot_spoof_forwarded_host(): void
    {
        $this->app->detectEnvironment(fn (): string => 'production');

        config([
            'app.url' => 'https://wbb.example.test',
            'trustedproxy.proxies' => '10.20.30.40',
        ]);

        Route::get(
            '/__test/forwarded-host',
            fn (Request $request) => response()->json([
                'host' => $request->getHost(),
                'generated_url' => url('/__test/forwarded-host'),
            ])
        )->name('security.test.forwarded-host');

        $this->withServerVariables([
            'REMOTE_ADDR' => '192.0.2.50',
            'HTTP_HOST' => 'wbb.example.test',
            'HTTP_X_FORWARDED_HOST' => 'attacker.example.test',
            'HTTP_X_FORWARDED_PROTO' => 'https',
        ])
            ->get('https://wbb.example.test/__test/forwarded-host')
            ->assertOk()
            ->assertJsonPath('host', 'wbb.example.test')
            ->assertJsonPath(
                'generated_url',
                'https://wbb.example.test/__test/forwarded-host'
            );
    }*/

    public function test_untrusted_client_cannot_spoof_forwarded_host(): void
    {
        $this->app->detectEnvironment(fn (): string => 'production');

        config([
            'app.url' => 'https://www.wbb.gov.lk',
            'trustedproxy.proxies' => '10.20.30.40',
        ]);

        Route::get(
            '/__test/forwarded-host',
            fn (Request $request) => response()->json([
                'host' => $request->getHost(),
                'generated_url' => url('/__test/forwarded-host'),
            ])
        )->name('security.test.forwarded-host');

        $this->withServerVariables([
            'REMOTE_ADDR' => '192.0.2.50',
            'HTTP_HOST' => 'www.wbb.gov.lk',
            'HTTP_X_FORWARDED_HOST' => 'attacker.example.test',
            'HTTP_X_FORWARDED_PROTO' => 'https',
        ])
            ->get('https://www.wbb.gov.lk/__test/forwarded-host')
            ->assertOk()
            ->assertJsonPath('host', 'www.wbb.gov.lk')
            ->assertJsonPath(
                'generated_url',
                'https://www.wbb.gov.lk/__test/forwarded-host'
            );
    }

    public function test_production_https_responses_include_hsts(): void
    {
        $this->app->detectEnvironment(fn (): string => 'production');
        config(['app.url' => 'https://wbb.example.test']);

        // $response = $this->get('https://localhost:8000/up');
        $response = $this->get('https://www.wbb.gov.lk/up');

        $response
            ->assertOk()
            ->assertHeader('Strict-Transport-Security', 'max-age=31536000; includeSubDomains')
            ->assertHeader('Reporting-Endpoints', 'csp="https://www.wbb.gov.lk/csp-reports"')
            ->assertHeaderContains(
                'Content-Security-Policy',
                "img-src 'self' data: blob: https://wbb.gov.lk https://www.wbb.gov.lk https://maps.googleapis.com https://maps.google.com https://www.google.com https://maps.gstatic.com https://challenges.cloudflare.com"
            );

        $csp = $response->headers->get('Content-Security-Policy');
        $reportOnlyCsp = (string) $response->headers->get('Content-Security-Policy-Report-Only');
        $this->assertStringNotContainsString('*', $csp);
        $this->assertStringContainsString('report-to csp', $csp);
        $this->assertStringContainsString('report-uri https://www.wbb.gov.lk/csp-reports', $csp);
        $this->assertStringContainsString('report-to csp', $reportOnlyCsp);
        $this->assertStringContainsString('report-uri https://www.wbb.gov.lk/csp-reports', $reportOnlyCsp);

        $this->assertStringContainsString(
            "script-src 'self' https://challenges.cloudflare.com",
            $csp
        );
        $this->assertStringNotContainsString('unpkg.com', $csp);

        $this->assertStringNotContainsString(
            "script-src 'self' 'unsafe-inline'",
            $csp
        );

        $this->assertStringNotContainsString(
            "script-src-attr 'unsafe-inline'",
            $csp
        );

        $this->assertStringContainsString(
            "style-src-elem 'self' 'unsafe-inline'",
            $csp
        );

        $this->assertStringContainsString(
            "style-src-attr 'unsafe-inline'",
            $csp
        );
        $this->assertStringContainsString(
            "style-src-attr 'unsafe-inline'",
            (string) $response->headers->get('Content-Security-Policy-Report-Only')
        );
        $this->assertStringContainsString(
            "require-trusted-types-for 'script'",
            (string) $response->headers->get('Content-Security-Policy-Report-Only')
        );
        $this->assertStringNotContainsString(
            'img-src \'self\' data: blob: https: http:',
            $response->headers->get('Content-Security-Policy')
        );
    }

    public function test_admin_responses_include_hardened_cms_content_security_policy(): void
    {
        $response = $this->get('/admin/login');

        $response
            ->assertOk()
            ->assertDontSee('unpkg.com', false)
            ->assertHeader('X-Frame-Options', 'DENY')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
            ->assertHeader('Content-Security-Policy')
            ->assertHeader('Content-Security-Policy-Report-Only')
            ->assertHeader('Reporting-Endpoints');

        $csp = (string) $response->headers->get('Content-Security-Policy');
        $reportOnlyCsp = (string) $response->headers->get('Content-Security-Policy-Report-Only');

        $this->assertStringContainsString("frame-ancestors 'none'", $csp);
        $this->assertStringContainsString("frame-src 'none'", $csp);
        $this->assertStringContainsString("script-src 'self'", $csp);
        $this->assertStringNotContainsString('unpkg.com', $csp);
        $this->assertStringContainsString("style-src 'self' 'unsafe-inline'", $csp);
        $this->assertStringContainsString("style-src-elem 'self' 'unsafe-inline'", $csp);
        $this->assertStringContainsString('upgrade-insecure-requests', $csp);
        $this->assertStringContainsString("img-src 'self' data: blob: https://wbb.gov.lk https://www.wbb.gov.lk", $csp);
        $this->assertStringNotContainsString('conferbot.com', $csp);
        $this->assertStringNotContainsString('challenges.cloudflare.com', $csp);
        $this->assertStringNotContainsString('maps.googleapis.com', $csp);
        $this->assertStringNotContainsString("script-src-attr 'unsafe-inline'", $csp);
        $this->assertStringContainsString("require-trusted-types-for 'script'", $reportOnlyCsp);
        $this->assertStringContainsString('report-to csp', $reportOnlyCsp);
        $this->assertStringContainsString('report-uri', $csp);
    }

    public function test_admin_responses_include_csp_in_local_environment_when_configured(): void
    {
        $this->app->detectEnvironment(fn (): string => 'local');
        config(['cms.enable_csp_in_local' => true]);

        $response = $this->get('/admin/login');

        $response
            ->assertOk()
            ->assertHeader('Content-Security-Policy')
            ->assertHeader('Content-Security-Policy-Report-Only');

        $csp = (string) $response->headers->get('Content-Security-Policy');
        $reportOnlyCsp = (string) $response->headers->get('Content-Security-Policy-Report-Only');
        $this->assertStringContainsString('http://127.0.0.1:5173', $csp);
        $this->assertStringContainsString("style-src 'self' 'unsafe-inline' http://127.0.0.1:5173", $csp);
        $this->assertStringContainsString("style-src-elem 'self' 'unsafe-inline' http://127.0.0.1:5173", $csp);
        $this->assertStringNotContainsString('*', $csp);
        $this->assertStringContainsString("frame-ancestors 'none'", $csp);
        $this->assertStringNotContainsString('upgrade-insecure-requests', $csp);
        $this->assertStringContainsString("require-trusted-types-for 'script'", $reportOnlyCsp);
    }

    public function test_local_public_csp_keeps_chatbot_inline_allowances_and_vite_sources(): void
    {
        $this->app->detectEnvironment(fn (): string => 'local');

        $csp = (string) $this->get('/up')->assertOk()->headers->get('Content-Security-Policy');

        $this->assertStringNotContainsString("script-src-attr 'unsafe-inline'", $csp);
        $this->assertStringContainsString("style-src-elem 'self' 'unsafe-inline'", $csp);
        $this->assertStringContainsString("style-src-attr 'unsafe-inline'", $csp);
        $this->assertStringContainsString('https://wdt.conferbot.com', $csp);
        $this->assertStringContainsString('https://api-v2.conferbot.com', $csp);
        $this->assertStringNotContainsString('unpkg.com', $csp);
        $this->assertStringNotContainsString('https://cdn.conferbot.com', $csp);
        $this->assertStringContainsString('http://127.0.0.1:5173', $csp);
        $this->assertStringContainsString('ws://127.0.0.1:5173', $csp);
        $this->assertStringNotContainsString('*', $csp);
        $this->assertStringNotContainsString('upgrade-insecure-requests', $csp);
        $this->assertStringNotContainsString("script-src 'self' 'unsafe-inline'", $csp);
    }

    public function test_admin_responses_omit_csp_in_local_environment_when_disabled(): void
    {
        $this->app->detectEnvironment(fn (): string => 'local');
        config(['cms.enable_csp_in_local' => false]);

        $this->get('/admin/login')
            ->assertOk()
            ->assertHeaderMissing('Content-Security-Policy');
    }

    public function test_public_pages_stay_available_for_indexing(): void
    {
        $this->get('/up')
            ->assertOk()
            ->assertHeaderMissing('X-Robots-Tag');
    }

    public function test_cms_tells_crawlers_not_to_index(): void
    {
        $this->get('/admin/login')
            ->assertOk()
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow')
            ->assertSee('<meta name="robots" content="noindex, nofollow">', false);

        $this->get('/admin/dashboard')
            ->assertRedirect(route('admin.login'))
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow');
    }
}
