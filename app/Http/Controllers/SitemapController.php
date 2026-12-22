<?php

namespace App\Http\Controllers;

use App\Models\NewsItem;
use App\Models\WelfareScheme;
use App\Support\LocalizedUrl;
use DOMDocument;
use DOMElement;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;

class SitemapController extends Controller
{
    /**
     * Named public pages that are the same for every language.
     *
     * @var list<string>
     */
    private const PAGES = [
        'home',
        'about.vision',
        'about.history',
        'about.team',
        'schemes',
        'publications',
        'faq',
        'social-registry',
        'rti.act',
        'rti.regulations',
        'rti.application-form',
        'rti.information-officer',
        'media',
        'events',
        'newsletters',
        'videos',
        'careers',
        'procurements',
        'contact.index',
        'legal.privacy',
        'legal.copyright',
        'legal.disclaimer',
    ];

    public function sitemap(): Response
    {
        return response($this->document($this->entries()), 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
        ]);
    }

    public function robots(): Response
    {
        $lines = [
            'User-agent: *',
            'Disallow:',
            '',
            'Sitemap: '.url('/sitemap.xml'),
            '',
        ];

        return response(implode("\n", $lines), 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
        ]);
    }

    /**
     * @return list<array{route: string, parameters: array<string, mixed>, lastmod: ?string}>
     */
    private function entries(): array
    {
        $entries = [];

        foreach (self::PAGES as $page) {
            $entries[] = [
                'parameters' => [],
                'route' => $page,
                'lastmod' => null,
            ];
        }

        $schemes = WelfareScheme::query()
            ->where('is_active', true)
            ->whereNull('parent_id')
            ->whereNotNull('slug')
            ->where('slug', '!=', '')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        foreach ($schemes as $scheme) {
            $entries[] = [
                'route' => 'schemes.show',
                'parameters' => ['welfareScheme' => $scheme->slug],
                'lastmod' => $this->lastModified($scheme->updated_at),
            ];
        }

        $articles = NewsItem::query()
            ->where('is_published', true)
            ->whereNotNull('slug')
            ->where('slug', '!=', '')
            ->orderByDesc('published_date')
            ->orderByDesc('id')
            ->get();

        foreach ($articles as $article) {
            $entries[] = [
                'route' => 'media.detail',
                'parameters' => ['slug' => $article->slug],
                'lastmod' => $this->lastModified($article->updated_at),
            ];
        }

        return $entries;
    }

    /**
     * @param  list<array{route: string, parameters: array<string, mixed>, lastmod: ?string}>  $entries
     */
    private function document(array $entries): string
    {
        $document = new DOMDocument('1.0', 'UTF-8');
        $document->formatOutput = true;
        $urlset = $document->createElementNS('http://www.sitemaps.org/schemas/sitemap/0.9', 'urlset');
        $urlset->setAttributeNS('http://www.w3.org/2000/xmlns/', 'xmlns:xhtml', 'http://www.w3.org/1999/xhtml');
        $document->appendChild($urlset);

        foreach ($entries as $entry) {
            $alternates = [];

            foreach (LocalizedUrl::languages() as $language) {
                $alternates[$language] = route($entry['route'], ['language' => $language] + $entry['parameters']);
            }

            foreach (LocalizedUrl::languages() as $language) {
                $url = $document->createElement('url');
                $url->appendChild($this->textElement($document, 'loc', $alternates[$language]));

                if ($entry['lastmod'] !== null) {
                    $url->appendChild($this->textElement($document, 'lastmod', $entry['lastmod']));
                }

                foreach ($alternates as $alternateLanguage => $href) {
                    $link = $document->createElement('xhtml:link');
                    $link->setAttribute('rel', 'alternate');
                    $link->setAttribute('hreflang', $alternateLanguage);
                    $link->setAttribute('href', $href);
                    $url->appendChild($link);
                }

                $default = $document->createElement('xhtml:link');
                $default->setAttribute('rel', 'alternate');
                $default->setAttribute('hreflang', 'x-default');
                $default->setAttribute('href', $alternates['en']);
                $url->appendChild($default);
                $urlset->appendChild($url);
            }
        }

        return (string) $document->saveXML();
    }

    private function textElement(DOMDocument $document, string $name, string $value): DOMElement
    {
        $element = $document->createElement($name);
        $element->appendChild($document->createTextNode($value));

        return $element;
    }

    private function lastModified(mixed $timestamp): ?string
    {
        if (! $timestamp instanceof Carbon) {
            return null;
        }

        return $timestamp->toDateString();
    }
}
