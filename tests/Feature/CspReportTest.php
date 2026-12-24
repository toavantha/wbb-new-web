<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Log;
use Tests\TestCase;

class CspReportTest extends TestCase
{
    public function test_legacy_csp_report_is_logged_without_queries_or_script_samples(): void
    {
        Log::spy();

        $response = $this->call(
            'POST',
            route('csp-reports'),
            [],
            [],
            [],
            ['CONTENT_TYPE' => 'application/csp-report'],
            json_encode([
                'csp-report' => [
                    'effective-directive' => 'script-src',
                    'blocked-uri' => 'https://user:secret@untrusted.example/script.js?token=secret',
                    'document-uri' => 'https://www.wbb.gov.lk/en/contact?email=private',
                    'source-file' => 'https://www.wbb.gov.lk/build/app.js',
                    'disposition' => 'enforce',
                    'script-sample' => '<script>private content</script>',
                ],
            ], JSON_THROW_ON_ERROR)
        );

        $response->assertNoContent();

        Log::shouldHaveReceived('notice')
            ->once()
            ->withArgs(static function (string $message, array $context): bool {
                return $message === 'CSP violation report received'
                    && $context['directive'] === 'script-src'
                    && $context['blocked_uri'] === 'https://untrusted.example/script.js'
                    && $context['document_uri'] === 'https://www.wbb.gov.lk/en/contact'
                    && $context['source_file'] === 'https://www.wbb.gov.lk/build/app.js'
                    && ! array_key_exists('script_sample', $context);
            });
    }

    public function test_reporting_api_csp_report_is_logged(): void
    {
        Log::spy();

        $response = $this->call(
            'POST',
            route('csp-reports'),
            [],
            [],
            [],
            ['CONTENT_TYPE' => 'application/reports+json'],
            json_encode([
                [
                    'type' => 'csp-violation',
                    'body' => [
                        'effectiveDirective' => 'require-trusted-types-for',
                        'blockedURL' => 'trusted-types-sink',
                        'documentURL' => 'https://www.wbb.gov.lk/en',
                        'disposition' => 'report',
                    ],
                ],
            ], JSON_THROW_ON_ERROR)
        );

        $response->assertNoContent();

        Log::shouldHaveReceived('notice')
            ->once()
            ->withArgs(static function (string $message, array $context): bool {
                return $message === 'CSP violation report received'
                    && $context['directive'] === 'require-trusted-types-for'
                    && $context['blocked_uri'] === 'trusted-types-sink'
                    && $context['document_uri'] === 'https://www.wbb.gov.lk/en';
            });
    }

    public function test_malformed_csp_report_is_rejected(): void
    {
        $response = $this->call(
            'POST',
            route('csp-reports'),
            [],
            [],
            [],
            ['CONTENT_TYPE' => 'application/csp-report'],
            '{invalid json'
        );

        $response->assertBadRequest();
    }

    public function test_unsupported_report_content_type_is_rejected(): void
    {
        $response = $this->call(
            'POST',
            route('csp-reports'),
            [],
            [],
            [],
            ['CONTENT_TYPE' => 'text/plain'],
            '{}'
        );

        $this->assertSame(415, $response->getStatusCode());
    }

    public function test_oversized_csp_report_is_rejected(): void
    {
        $response = $this->call(
            'POST',
            route('csp-reports'),
            [],
            [],
            [],
            ['CONTENT_TYPE' => 'application/csp-report'],
            str_repeat('x', 16385)
        );

        $this->assertSame(413, $response->getStatusCode());
    }
}
