<?php

namespace App\Services;

use App\Models\AboutPage;
use App\Models\BoardMember;
use App\Models\Career;
use App\Models\ContactInformation;
use App\Models\ContractAward;
use App\Models\Employee;
use App\Models\Event;
use App\Models\Faq;
use App\Models\GovernmentAffiliation;
use App\Models\InformationOfficer;
use App\Models\LegalPage;
use App\Models\NewsItem;
use App\Models\Newsletter;
use App\Models\Procurement;
use App\Models\Publication;
use App\Models\Video;
use App\Models\WelfareScheme;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;

class GlobalSearch
{
    private const RESULTS_PER_TYPE = 10;

    /**
     * @return array<int, array{type: string, title: string, excerpt: string, url: string, locale: string|null}>
     */
    public function search(string $term): array
    {
        $results = [];
        $escapedTerm = str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $term);
        $pattern = '%'.$escapedTerm.'%';

        $newsItems = NewsItem::query()
            ->current()
            ->where('is_published', true)
            ->where(function (Builder $query) use ($pattern): void {
                $this->whereLikeAny($query, [
                    'title', 'title_si', 'title_ta',
                    'excerpt', 'excerpt_si', 'excerpt_ta',
                    'content', 'content_si', 'content_ta', 'category',
                ], $pattern);
            })
            ->orderByDesc('published_date')
            ->orderByDesc('id')
            ->limit(self::RESULTS_PER_TYPE)
            ->get();

        foreach ($newsItems as $newsItem) {
            $title = $this->matchingValue([
                $newsItem->title,
                $newsItem->title_si,
                $newsItem->title_ta,
            ], $term) ?? $newsItem->localized('title') ?? '';
            $excerpt = $this->matchingValue([
                $newsItem->excerpt,
                $newsItem->excerpt_si,
                $newsItem->excerpt_ta,
                $newsItem->content,
                $newsItem->content_si,
                $newsItem->content_ta,
                $newsItem->category,
            ], $term) ?? '';

            $results[] = $this->result(
                'news',
                $title,
                $excerpt,
                route('media.detail', $newsItem->slug)
            );
        }

        $events = Event::query()
            ->where(function (Builder $query) use ($pattern): void {
                $this->whereLikeAny($query, [
                    'name', 'name_si', 'name_ta',
                    'venue', 'venue_si', 'venue_ta',
                    'description', 'description_si', 'description_ta',
                ], $pattern);
            })
            ->orderByDesc('event_date')
            ->orderByDesc('id')
            ->limit(self::RESULTS_PER_TYPE)
            ->get();

        foreach ($events as $event) {
            $matchedInSinhala = $this->containsTerm([$event->name_si, $event->venue_si, $event->description_si], $term)
                && ! $this->containsTerm([$event->name, $event->venue, $event->description], $term);
            $matchedInTamil = ! $matchedInSinhala
                && $this->containsTerm([$event->name_ta, $event->venue_ta, $event->description_ta], $term)
                && ! $this->containsTerm([$event->name, $event->venue, $event->description], $term);
            $locale = $matchedInSinhala ? 'si' : ($matchedInTamil ? 'ta' : null);
            $tab = $event->event_date->isBefore(today()) ? 'past' : 'current';

            $results[] = $this->result(
                'event',
                $event->localized('name', $locale ?? 'en'),
                $this->matchingValue([
                    $event->venue,
                    $event->venue_si,
                    $event->venue_ta,
                    $event->description,
                    $event->description_si,
                    $event->description_ta,
                    $event->event_date?->format('d/m/Y'),
                ], $term) ?? '',
                route('events', ['tab' => $tab]).'#event-'.$event->id,
                $locale,
            );
        }

        $newsletters = Newsletter::query()
            ->where(function (Builder $query) use ($pattern): void {
                $this->whereLikeAny($query, [
                    'title', 'title_si', 'title_ta',
                    'description', 'description_si', 'description_ta',
                ], $pattern);
            })
            ->orderByDesc('published_date')
            ->orderByDesc('id')
            ->limit(self::RESULTS_PER_TYPE)
            ->get();

        foreach ($newsletters as $newsletter) {
            $matchedInSinhala = $this->containsTerm([$newsletter->title_si, $newsletter->description_si], $term)
                && ! $this->containsTerm([$newsletter->title, $newsletter->description], $term);
            $matchedInTamil = ! $matchedInSinhala
                && $this->containsTerm([$newsletter->title_ta, $newsletter->description_ta], $term)
                && ! $this->containsTerm([$newsletter->title, $newsletter->description], $term);
            $locale = $matchedInSinhala ? 'si' : ($matchedInTamil ? 'ta' : null);

            $results[] = $this->result(
                'newsletter',
                $newsletter->localized('title', $locale ?? 'en'),
                $this->matchingValue([
                    $newsletter->description,
                    $newsletter->description_si,
                    $newsletter->description_ta,
                    $newsletter->published_date?->format('d/m/Y'),
                ], $term) ?? '',
                route('newsletters').'#newsletter-'.$newsletter->id,
                $locale,
            );
        }

        $videos = Video::query()
            ->where('is_active', true)
            ->where(function (Builder $query) use ($pattern): void {
                $this->whereLikeAny($query, [
                    'title', 'title_si', 'title_ta',
                    'description', 'description_si', 'description_ta',
                ], $pattern);
            })
            ->orderByDesc('uploaded_at')
            ->orderByDesc('id')
            ->limit(self::RESULTS_PER_TYPE)
            ->get();

        foreach ($videos as $video) {
            $matchedInSinhala = $this->containsTerm([$video->title_si, $video->description_si], $term)
                && ! $this->containsTerm([$video->title, $video->description], $term);
            $matchedInTamil = ! $matchedInSinhala
                && $this->containsTerm([$video->title_ta, $video->description_ta], $term)
                && ! $this->containsTerm([$video->title, $video->description], $term);
            $locale = $matchedInSinhala ? 'si' : ($matchedInTamil ? 'ta' : null);

            $results[] = $this->result(
                'video',
                $video->localized('title', $locale ?? 'en'),
                $this->matchingValue([
                    $video->description,
                    $video->description_si,
                    $video->description_ta,
                    $video->uploaded_at?->format('d/m/Y'),
                ], $term) ?? '',
                route('videos').'#video-'.$video->id,
                $locale,
            );
        }

        foreach (AboutPage::query()->orderBy('id')->get() as $aboutPage) {
            $english = array_values($aboutPage->content['en'] ?? []);
            $sinhala = array_values($aboutPage->content['si'] ?? []);
            $tamil = array_values($aboutPage->content['ta'] ?? []);
            $matchedInSinhala = $this->containsTerm($sinhala, $term) && ! $this->containsTerm($english, $term);
            $matchedInTamil = ! $matchedInSinhala
                && $this->containsTerm($tamil, $term)
                && ! $this->containsTerm($english, $term);
            $locale = $matchedInSinhala ? 'si' : ($matchedInTamil ? 'ta' : null);
            $excerpt = $this->matchingValue([...$english, ...$sinhala, ...$tamil], $term);

            if ($excerpt === null) {
                continue;
            }

            $titleField = $aboutPage->slug === AboutPage::HISTORY ? 'authority' : 'vision_title';

            $results[] = $this->result(
                'page',
                $aboutPage->text($titleField, $locale ?? 'en'),
                $excerpt,
                $aboutPage->slug === AboutPage::HISTORY ? route('about.history') : route('about.vision'),
                $locale,
            );
        }

        $faqs = Faq::query()
            ->where('is_active', true)
            ->where(function (Builder $query) use ($pattern): void {
                $this->whereLikeAny($query, [
                    'question', 'question_si', 'question_ta',
                    'answer', 'answer_si', 'answer_ta',
                ], $pattern);
            })
            ->orderBy('sort_order')
            ->orderBy('id')
            ->limit(self::RESULTS_PER_TYPE)
            ->get();

        foreach ($faqs as $faq) {
            $matchedInSinhala = $this->containsTerm([$faq->question_si, $faq->answer_si], $term)
                && ! $this->containsTerm([$faq->question, $faq->answer], $term);
            $matchedInTamil = ! $matchedInSinhala
                && $this->containsTerm([$faq->question_ta, $faq->answer_ta], $term)
                && ! $this->containsTerm([$faq->question, $faq->answer], $term);
            $locale = $matchedInSinhala ? 'si' : ($matchedInTamil ? 'ta' : null);

            $results[] = $this->result(
                'faq',
                $faq->localized('question', $locale ?? 'en'),
                $this->matchingValue([
                    $faq->answer,
                    $faq->answer_si,
                    $faq->answer_ta,
                ], $term) ?? '',
                route('faq').'#faq-'.$faq->id,
                $locale,
            );
        }

        $legalPages = LegalPage::query()
            ->where(function (Builder $query) use ($pattern): void {
                $this->whereLikeAny($query, [
                    'title', 'title_si', 'title_ta',
                    'body', 'body_si', 'body_ta',
                ], $pattern);
            })
            ->orderBy('sort_order')
            ->orderBy('id')
            ->limit(self::RESULTS_PER_TYPE)
            ->get();

        foreach ($legalPages as $legalPage) {
            $matchedInSinhala = $this->containsTerm([$legalPage->title_si, $legalPage->body_si], $term)
                && ! $this->containsTerm([$legalPage->title, $legalPage->body], $term);
            $matchedInTamil = ! $matchedInSinhala
                && $this->containsTerm([$legalPage->title_ta, $legalPage->body_ta], $term)
                && ! $this->containsTerm([$legalPage->title, $legalPage->body], $term);
            $locale = $matchedInSinhala ? 'si' : ($matchedInTamil ? 'ta' : null);

            $results[] = $this->result(
                'page',
                $legalPage->localized('title', $locale ?? 'en'),
                $this->matchingValue([
                    $legalPage->body,
                    $legalPage->body_si,
                    $legalPage->body_ta,
                ], $term) ?? '',
                route($legalPage->routeName()),
                $locale,
            );
        }

        $informationOfficers = InformationOfficer::query()
            ->where(function (Builder $query) use ($pattern): void {
                $this->whereLikeAny($query, [
                    'name', 'name_si', 'name_ta',
                    'telephone', 'mobile', 'email',
                ], $pattern);
            })
            ->orderBy('id')
            ->limit(self::RESULTS_PER_TYPE)
            ->get();

        foreach ($informationOfficers as $informationOfficer) {
            $matchedInSinhala = $this->containsTerm([$informationOfficer->name_si], $term)
                && ! $this->containsTerm([$informationOfficer->name], $term);
            $matchedInTamil = ! $matchedInSinhala
                && $this->containsTerm([$informationOfficer->name_ta], $term)
                && ! $this->containsTerm([$informationOfficer->name], $term);
            $locale = $matchedInSinhala ? 'si' : ($matchedInTamil ? 'ta' : null);

            $results[] = $this->result(
                'information_officer',
                $informationOfficer->localizedName($locale ?? 'en'),
                $this->matchingValue([
                    $informationOfficer->telephone,
                    $informationOfficer->mobile,
                    $informationOfficer->email,
                ], $term) ?? $informationOfficer->email,
                route('rti.information-officer'),
                $locale,
            );
        }

        $employees = Employee::query()
            ->where('is_active', true)
            ->where(function (Builder $query) use ($pattern): void {
                $this->whereLikeAny($query, [
                    'name', 'name_si', 'name_ta',
                    'designation', 'designation_si', 'designation_ta', 'mobile', 'email',
                ], $pattern);
            })
            ->orderBy('name')
            ->orderBy('id')
            ->limit(self::RESULTS_PER_TYPE)
            ->get();

        foreach ($employees as $employee) {
            $names = [$employee->name, $employee->name_si, $employee->name_ta];
            $employeeDetails = [
                $employee->designation,
                $employee->designation_si,
                $employee->designation_ta,
                $employee->mobile,
                $employee->email,
            ];

            $results[] = $this->result(
                'employee',
                $this->matchingValue($names, $term) ?? $employee->localizedName(),
                $this->matchingValue($employeeDetails, $term) ?? '',
                route('about.team')
            );
        }

        $schemes = WelfareScheme::query()
            ->with('parent')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->limit(50)
            ->get();

        foreach ($schemes as $scheme) {
            foreach ($scheme->content ?? [] as $locale => $localizedContent) {
                if (! is_array($localizedContent)) {
                    continue;
                }

                $schemeContent = [
                    ...$this->flattenStrings($localizedContent),
                    (string) $scheme->monthly_allowance,
                ];
                $matchedText = $this->matchingValue($schemeContent, $term);

                if ($matchedText === null) {
                    continue;
                }

                $results[] = $this->result(
                    'scheme',
                    $scheme->localizedContent(is_string($locale) ? $locale : 'en')['name'],
                    $matchedText,
                    $scheme->publicUrl(),
                    in_array($locale, ['en', 'si', 'ta'], true) ? $locale : null
                );

                if ($this->countType($results, 'scheme') >= self::RESULTS_PER_TYPE) {
                    break 2;
                }
            }
        }

        $publications = Publication::query()
            ->where('is_active', true)
            ->where(function (Builder $query) use ($pattern): void {
                $this->whereLikeAny($query, [
                    'title', 'category', 'document_number', 'language', 'description',
                ], $pattern);
            })
            ->orderByDesc('published_date')
            ->orderByDesc('id')
            ->limit(self::RESULTS_PER_TYPE)
            ->get();

        foreach ($publications as $publication) {
            $results[] = $this->result(
                'publication',
                $this->matchingValue([$publication->title], $term) ?? $publication->title,
                $this->matchingValue([
                    $publication->description,
                    $publication->document_number,
                    $publication->category,
                    $publication->language,
                    $publication->published_date?->format('d/m/Y'),
                ], $term) ?? '',
                route('publications', ['search' => $term])
            );
        }

        $procurements = Procurement::query()
            ->where('is_active', true)
            ->where(function (Builder $query) use ($pattern): void {
                $this->whereLikeAny($query, [
                    'title', 'title_si', 'title_ta', 'reference_no',
                    'description', 'description_si', 'description_ta', 'category',
                ], $pattern);
            })
            ->orderByDesc('published_date')
            ->orderByDesc('id')
            ->limit(self::RESULTS_PER_TYPE)
            ->get();

        foreach ($procurements as $procurement) {
            $results[] = $this->result(
                'procurement',
                $this->matchingValue([
                    $procurement->title,
                    $procurement->title_si,
                    $procurement->title_ta,
                ], $term) ?? $procurement->localizedTitle(),
                $this->matchingValue([
                    $procurement->description,
                    $procurement->description_si,
                    $procurement->description_ta,
                    $procurement->reference_no,
                    $procurement->category,
                ], $term) ?? '',
                route('procurements', [
                    'status' => $procurement->isExpired() ? 'expired' : 'current',
                    'search' => $term,
                ])
            );
        }

        $contractAwards = ContractAward::query()
            ->published()
            ->where(function (Builder $query) use ($pattern): void {
                $this->whereLikeAny($query, ['title', 'title_si', 'title_ta'], $pattern);
            })
            ->orderByDesc('published_date')
            ->orderByDesc('id')
            ->limit(self::RESULTS_PER_TYPE)
            ->get();

        foreach ($contractAwards as $contractAward) {
            $results[] = $this->result(
                'contract_award',
                $this->matchingValue([
                    $contractAward->title,
                    $contractAward->title_si,
                    $contractAward->title_ta,
                ], $term) ?? $contractAward->localizedTitle(),
                $contractAward->published_date?->format('d/m/Y') ?? '',
                route('procurements', ['status' => 'awards', 'search' => $term])
            );
        }

        $careers = Career::query()
            ->where('is_active', true)
            ->where(function (Builder $query) use ($pattern): void {
                $this->whereLikeAny($query, [
                    'title', 'department', 'employment_type', 'location',
                    'salary_scale', 'description', 'qualifications', 'closing_date',
                ], $pattern);
            })
            ->orderBy('closing_date')
            ->orderBy('id')
            ->limit(self::RESULTS_PER_TYPE)
            ->get();

        foreach ($careers as $career) {
            $results[] = $this->result(
                'career',
                $this->matchingValue([$career->title], $term) ?? $career->title,
                $this->matchingValue([
                    $career->department,
                    $career->employment_type,
                    $career->location,
                    $career->salary_scale,
                    $career->description,
                    $career->qualifications,
                    $career->closing_date?->format('d/m/Y'),
                ], $term) ?? '',
                route('careers', ['status' => $career->isExpired() ? 'expired' : 'current'])
            );
        }

        $boardMembers = BoardMember::query()
            ->where('is_active', true)
            ->where(function (Builder $query) use ($pattern): void {
                $this->whereLikeAny($query, [
                    'name', 'name_si', 'name_ta', 'position', 'email',
                ], $pattern);
            })
            ->orderBy('sort_order')
            ->orderBy('id')
            ->limit(self::RESULTS_PER_TYPE)
            ->get();

        foreach ($boardMembers as $boardMember) {
            $results[] = $this->result(
                'board_member',
                $this->matchingValue([
                    $boardMember->name,
                    $boardMember->name_si,
                    $boardMember->name_ta,
                ], $term) ?? $boardMember->localizedName(),
                $this->matchingValue([$boardMember->position, $boardMember->email], $term) ?? '',
                route('about.team')
            );
        }

        $affiliations = GovernmentAffiliation::query()
            ->where('is_active', true)
            ->where(function (Builder $query) use ($pattern): void {
                $this->whereLikeAny($query, [
                    'name_en', 'name_si', 'name_ta',
                    'title_en', 'title_si', 'title_ta',
                    'ministry_en', 'ministry_si', 'ministry_ta',
                ], $pattern);
            })
            ->orderBy('sort_order')
            ->orderBy('id')
            ->limit(self::RESULTS_PER_TYPE)
            ->get();

        foreach ($affiliations as $affiliation) {
            $results[] = $this->result(
                'affiliation',
                $this->matchingValue([
                    $affiliation->name_en,
                    $affiliation->name_si,
                    $affiliation->name_ta,
                    $affiliation->title_en,
                    $affiliation->title_si,
                    $affiliation->title_ta,
                ], $term) ?? $affiliation->localizedName(),
                $this->matchingValue([
                    $affiliation->ministry_en,
                    $affiliation->ministry_si,
                    $affiliation->ministry_ta,
                ], $term) ?? $affiliation->localizedTitle(),
                route('home')
            );
        }

        $contactInformation = ContactInformation::query()->limit(1)->get();

        foreach ($contactInformation as $contact) {
            $contactFields = [
                $contact->address,
                $contact->hotline,
                $contact->hotline_hours_en,
                $contact->hotline_hours_si,
                $contact->hotline_hours_ta,
                $contact->office_phone,
                $contact->email_primary,
                $contact->email_secondary,
            ];

            if (! $this->containsTerm($contactFields, $term)) {
                continue;
            }

            $results[] = $this->result(
                'contact',
                __('site.search.types.contact'),
                $this->matchingValue($contactFields, $term) ?? '',
                route('contact.index')
            );
        }

        return array_merge($results, $this->searchStaticText($term));
    }

    /**
     * @param  array<int, string|null>  $fields
     */
    private function whereLikeAny(Builder $query, array $fields, string $pattern): void
    {
        foreach ($fields as $index => $field) {
            $condition = $query->getQuery()->getGrammar()->wrap($field)." LIKE ? ESCAPE '!'";

            if ($index === 0) {
                $query->whereRaw($condition, [$pattern]);
            } else {
                $query->orWhereRaw($condition, [$pattern]);
            }
        }
    }

    /**
     * @param  array<int, mixed>  $values
     */
    private function matchingValue(array $values, string $term): ?string
    {
        $normalizedTerm = Str::lower($term);

        foreach ($values as $value) {
            if (is_string($value) && Str::contains(Str::lower($value), $normalizedTerm)) {
                return $value;
            }
        }

        return null;
    }

    /**
     * @param  array<int, mixed>  $values
     */
    private function containsTerm(array $values, string $term): bool
    {
        return $this->matchingValue($values, $term) !== null;
    }

    /**
     * @param  array<int, array{type: string, title: string, excerpt: string, url: string, locale: string|null}>  $results
     */
    private function countType(array $results, string $type): int
    {
        return count(array_filter(
            $results,
            fn (array $result): bool => $result['type'] === $type
        ));
    }

    /**
     * @param  array<int|string, mixed>  $values
     * @return array<int, string>
     */
    private function flattenStrings(array $values): array
    {
        $strings = [];

        foreach ($values as $value) {
            if (is_array($value)) {
                $strings = array_merge($strings, $this->flattenStrings($value));
            } elseif (is_string($value) && trim($value) !== '') {
                $strings[] = $value;
            }
        }

        return $strings;
    }

    /**
     * @return array<int, array{type: string, title: string, excerpt: string, url: string, locale: string|null}>
     */
    private function searchStaticText(string $term): array
    {
        $results = [];

        foreach (['en', 'si', 'ta'] as $locale) {
            $translations = require lang_path($locale.'/site.php');
            $localeResults = 0;

            foreach ($this->flattenTranslationEntries($translations) as $key => $text) {
                if (! $this->containsTerm([$text], $term)) {
                    continue;
                }

                $results[] = $this->result(
                    'page',
                    $this->staticPageTitle($this->staticPageKey($key), $locale),
                    Str::limit($text, 240),
                    $this->staticPageUrl($this->staticPageKey($key)),
                    $locale
                );
                $localeResults++;

                if ($localeResults >= self::RESULTS_PER_TYPE) {
                    break;
                }
            }
        }

        return $results;
    }

    private function staticPageTitle(string $pageKey, string $locale): string
    {
        $titleKey = match ($pageKey) {
            'search' => null,
            'about', 'about.vision', 'vision' => 'vision',
            'about.history', 'history' => 'history',
            'about.team', 'employees', 'team' => 'team',
            'schemes' => 'schemes',
            'publications' => 'publications',
            'downloads' => 'downloads',
            'faq' => 'faq',
            'citizen_services', 'appeals_objections', 'beneficiary_data' => 'citizen_services',
            'social_registry', 'social_protection', 'what_is_social_registry', 'scope_and_coverage', 'inclusion_criteria' => 'social_registry',
            'media', 'announcement', 'latest_news', 'archived_news', 'press_release', 'notice', 'workshop' => 'media',
            'videos', 'video_gallery' => 'videos',
            'rti', 'rti_act' => 'rti_act',
            'rti_regulations' => 'rti_regulations',
            'rti_application_form' => 'rti_application_form',
            'rti_information_officer' => 'rti_information_officer',
            'careers' => 'careers',
            'procurements' => 'procurements',
            'procurements.contract_awards' => 'procurements.contract_awards',
            'contact' => 'contact',
            'privacy_policy' => 'privacy_policy',
            'copyright_notice' => 'copyright_notice',
            'disclaimer' => 'disclaimer',
            default => 'home',
        };

        return $titleKey === null
            ? trans('site.search.title', [], $locale)
            : ($titleKey === 'procurements.contract_awards'
                ? trans('site.procurements.contract_awards', [], $locale)
                : trans('site.titles.'.$titleKey, [], $locale));
    }

    private function staticPageUrl(string $pageKey): string
    {
        return match ($pageKey) {
            'about', 'about.vision', 'vision' => route('about.vision'),
            'about.history', 'history' => route('about.history'),
            'about.team', 'employees', 'team' => route('about.team'),
            'search' => route('search'),
            'schemes' => route('schemes'),
            'publications' => route('publications'),
            'downloads' => route('publications', ['category' => 'forms-handbooks']),
            'faq' => route('faq'),
            'social_registry' => route('social-registry'),
            'social_protection' => route('social-registry').'#social-protection',
            'what_is_social_registry' => route('social-registry').'#what-is-a-social-registry',
            'scope_and_coverage' => route('social-registry').'#scope-and-coverage',
            'inclusion_criteria' => route('social-registry').'#inclusion-criteria',
            'appeals_objections' => 'https://eservices.wbb.gov.lk/',
            'beneficiary_data' => 'https://iwms.wbb.gov.lk/household/search',
            'citizen_services' => route('social-registry'),
            'media' => route('media'),
            'videos', 'video_gallery' => route('videos'),
            'announcement', 'latest_news' => route('media', ['category' => NewsItem::CATEGORY_LATEST_NEWS]),
            'archived_news' => route('media', ['status' => 'archived']),
            'press_release' => route('media', ['category' => 'Press Release']),
            'notice' => route('media', ['category' => 'Notice']),
            'workshop' => route('media', ['category' => 'Workshop']),
            'rti', 'rti_act' => route('rti.act'),
            'rti_regulations' => route('rti.regulations'),
            'rti_application_form' => route('rti.application-form'),
            'rti_information_officer' => route('rti.information-officer'),
            'careers' => route('careers'),
            'procurements.contract_awards' => route('procurements', ['status' => 'awards']),
            'procurements' => route('procurements'),
            'contact' => route('contact.index'),
            'privacy_policy' => route('legal.privacy'),
            'copyright_notice' => route('legal.copyright'),
            'disclaimer' => route('legal.disclaimer'),
            default => route('home'),
        };
    }

    /**
     * @param  array<string, mixed>  $translations
     */
    private function staticPageKey(string $key): string
    {
        $segments = explode('.', $key);
        $section = $segments[0];

        if ($section === 'about') {
            return match ($segments[1] ?? '') {
                'history', 'established', 'mandate', 'authority' => 'about.history',
                'leadership', 'board', 'board_appointment' => 'about.team',
                'government', 'ministry' => 'home',
                default => 'about.vision',
            };
        }

        if ($section === 'social_registry_page') {
            return match ($segments[1] ?? '') {
                'social_protection_title', 'social_protection_body' => 'social_protection',
                'what_title', 'what_body' => 'what_is_social_registry',
                'scope_title', 'scope_body' => 'scope_and_coverage',
                'inclusion_title', 'framework_title', 'framework_heading', 'framework_intro', 'dimensions' => 'inclusion_criteria',
                default => 'social_registry',
            };
        }

        if ($section === 'procurements' && ($segments[1] ?? '') === 'contract_awards') {
            return 'procurements.contract_awards';
        }

        if ($section === 'cookies') {
            return 'privacy_policy';
        }

        if ($section === 'rti') {
            return match ($segments[1] ?? '') {
                'regulations_summary' => 'rti_regulations',
                'application_form_summary' => 'rti_application_form',
                'officer_summary', 'officer_empty', 'officer_empty_text', 'name', 'telephone', 'mobile', 'email' => 'rti_information_officer',
                default => 'rti_act',
            };
        }

        $pageKey = in_array($section, ['nav', 'titles'], true)
            ? ($segments[1] ?? 'home')
            : $section;

        if ($section === 'footer') {
            return match ($segments[1] ?? '') {
                'about_board', 'organization', 'established' => 'about.vision',
                'welfare_tiers' => 'schemes',
                'acts_gazettes' => 'publications',
                'application_downloads' => 'publications',
                'need_assistance', 'hotline_hours', 'dial', 'send_message',
                'headquarters', 'view_map', 'general_phone' => 'contact',
                'privacy_policy' => 'privacy_policy',
                'copyright_notice' => 'copyright_notice',
                'disclaimer' => 'disclaimer',
                default => 'home',
            };
        }

        return match ($pageKey) {
            'about', 'about.vision', 'about.history', 'about.team', 'vision', 'history', 'team',
            'employees', 'publications', 'downloads', 'media',
            'careers', 'procurements', 'contact', 'schemes',
            'faq', 'citizen_services', 'social_registry', 'social_protection', 'what_is_social_registry',
            'scope_and_coverage', 'inclusion_criteria', 'appeals_objections', 'beneficiary_data',
            'announcement', 'latest_news', 'archived_news', 'press_release', 'notice', 'workshop', 'videos' => $pageKey,
            'video_gallery' => 'videos',
            'rti', 'rti_act', 'rti_regulations', 'rti_application_form', 'rti_information_officer',
            'privacy_policy', 'copyright_notice', 'disclaimer' => $pageKey,
            'about_people' => 'about.team',
            'media_detail' => 'media',
            'hotline' => 'contact',
            'scheme_data' => 'schemes',
            'contact_us' => 'contact',
            'complaints' => 'contact',
            'downloads_forms' => 'publications',
            'media_press' => 'media',
            'search' => 'search',
            default => 'home',
        };
    }

    /**
     * @param  array<int|string, mixed>  $values
     * @return array<string, string>
     */
    private function flattenTranslationEntries(array $values, string $prefix = ''): array
    {
        $entries = [];

        foreach ($values as $key => $value) {
            $translationKey = $prefix === '' ? (string) $key : $prefix.'.'.$key;

            if ($translationKey === 'search' || str_starts_with($translationKey, 'search.')) {
                continue;
            }

            if (is_array($value)) {
                $entries = array_merge(
                    $entries,
                    $this->flattenTranslationEntries($value, $translationKey)
                );
            } elseif (is_string($value) && trim($value) !== '') {
                $entries[$translationKey] = $value;
            }
        }

        return $entries;
    }

    /**
     * @return array{type: string, title: string, excerpt: string, url: string, locale: string|null}
     */
    private function result(
        string $type,
        string $title,
        string $excerpt,
        string $url,
        ?string $locale = null
    ): array {
        return [
            'type' => $type,
            'title' => Str::limit($title, 140),
            'excerpt' => Str::limit($excerpt, 240),
            'url' => $url,
            'locale' => $locale,
        ];
    }
}
