<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use JsonException;
use Symfony\Component\HttpFoundation\Response;

class CspReportController extends Controller
{
    private const MAX_REPORT_BYTES = 16384;

    private const MAX_REPORTS_PER_REQUEST = 10;

    public function __invoke(Request $request): Response
    {
        $contentType = strtolower(trim(explode(';', (string) $request->header('Content-Type', ''), 2)[0]));

        if (! in_array($contentType, ['application/csp-report', 'application/reports+json'], true)) {
            return response('', Response::HTTP_UNSUPPORTED_MEDIA_TYPE);
        }

        $content = $request->getContent();

        if (strlen($content) > self::MAX_REPORT_BYTES) {
            return response('', Response::HTTP_REQUEST_ENTITY_TOO_LARGE);
        }

        try {
            $payload = json_decode($content, true, 16, JSON_THROW_ON_ERROR);
        } catch (JsonException) {
            return response('', Response::HTTP_BAD_REQUEST);
        }

        foreach ($this->extractReports($payload) as $report) {
            $context = $this->normalizeReport($report);

            if ($context !== []) {
                Log::notice('CSP violation report received', $context);
            }
        }

        return response()->noContent();
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function extractReports(mixed $payload): array
    {
        if (is_array($payload) && is_array($payload['csp-report'] ?? null)) {
            return [$payload['csp-report']];
        }

        if (! is_array($payload) || ! array_is_list($payload)) {
            return [];
        }

        $reports = [];

        foreach (array_slice($payload, 0, self::MAX_REPORTS_PER_REQUEST) as $item) {
            if (
                is_array($item)
                && ($item['type'] ?? null) === 'csp-violation'
                && is_array($item['body'] ?? null)
            ) {
                $reports[] = $item['body'];
            }
        }

        return $reports;
    }

    /**
     * @param  array<string, mixed>  $report
     * @return array<string, string>
     */
    private function normalizeReport(array $report): array
    {
        return array_filter([
            'directive' => $this->boundedText(
                $report['effective-directive'] ?? $report['effectiveDirective'] ?? $report['violated-directive'] ?? null,
                128
            ),
            'blocked_uri' => $this->safeUri($report['blocked-uri'] ?? $report['blockedURL'] ?? null),
            'document_uri' => $this->safeUri($report['document-uri'] ?? $report['documentURL'] ?? null),
            'source_file' => $this->safeUri($report['source-file'] ?? $report['sourceFile'] ?? null),
            'disposition' => $this->boundedText($report['disposition'] ?? null, 32),
        ], static fn (?string $value): bool => $value !== null);
    }

    private function safeUri(mixed $value): ?string
    {
        $uri = $this->boundedText($value, 1024);

        if ($uri === null) {
            return null;
        }

        if (in_array($uri, ['inline', 'eval', 'self', 'data', 'wasm-eval'], true)) {
            return $uri;
        }

        $parts = parse_url($uri);

        if ($parts === false) {
            return substr(preg_split('/[?#]/', $uri, 2)[0] ?? '', 0, 512) ?: null;
        }

        if (isset($parts['scheme'])) {
            $scheme = strtolower($parts['scheme']);

            if ($scheme === 'data') {
                return 'data:';
            }

            if (isset($parts['host'])) {
                $host = strtolower($parts['host']);
                $port = isset($parts['port']) ? ':'.$parts['port'] : '';
                $path = $parts['path'] ?? '';

                return substr($scheme.'://'.$host.$port.$path, 0, 512);
            }

            return $scheme.':';
        }

        return substr(preg_split('/[?#]/', $uri, 2)[0] ?? '', 0, 512) ?: null;
    }

    private function boundedText(mixed $value, int $maxLength): ?string
    {
        if (! is_string($value)) {
            return null;
        }

        $value = trim(preg_replace('/[\x00-\x1F\x7F]/', ' ', $value) ?? '');

        return $value === '' ? null : substr($value, 0, $maxLength);
    }
}
