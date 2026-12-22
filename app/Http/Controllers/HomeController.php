<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\GovernmentAffiliation;
use App\Models\HeroSlide;
use App\Models\ImportantNotice;
use App\Models\NewsItem;
use App\Models\Procurement;
use App\Models\Publication;
use App\Models\WelfareScheme;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Show the main public homepage of Welfare Benefits Board.
     */
    public function index(): View
    {
        $importantInformation = ImportantNotice::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $featuredNews = NewsItem::query()
            ->current()
            ->where('is_published', true)
            ->orderByDesc('published_date')
            ->take(3)
            ->get();

        $upcomingEvents = Event::query()
            ->where('event_date', '>=', today()->toDateString())
            ->orderBy('event_date')
            ->orderBy('id')
            ->take(3)
            ->get();

        $latestCirculars = Publication::where('is_active', true)
            ->whereIn('category', array_keys(Publication::CATEGORIES))
            ->orderBy('published_date', 'desc')
            ->take(4)
            ->get();

        $latestProcurements = Procurement::query()
            ->current()
            ->orderByDesc('deadline_date')
            ->take(4)
            ->get();

        $homeSchemes = $this->homeSchemeCards();

        $stats = [
            'screened_families' => '3,500,000+',
            'active_beneficiaries' => '2,300,000+',
            'divisions' => '341',
            'state_banks' => '100%',
        ];

        $governmentAffiliations = GovernmentAffiliation::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $heroSlides = HeroSlide::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('frontend.home', compact(
            'importantInformation',
            'featuredNews',
            'upcomingEvents',
            'latestCirculars',
            'latestProcurements',
            'homeSchemes',
            'stats',
            'governmentAffiliations',
            'heroSlides',
        ));
    }

    /**
     * Active schemes for the homepage, with the Aswesuma tiers shown as one programme.
     *
     * @return array<int, array{name: string, badge: string, duration: string, description: string, indicators: array<int, string>, allowance: string, monthly_allowance: int, tone: string}>
     */
    private function homeSchemeCards(): array
    {
        $cards = [];
        $aswesumaIncluded = false;
        $generalToneIndex = 0;
        $generalTones = ['emerald', 'violet', 'cyan'];

        $schemes = WelfareScheme::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        foreach ($schemes as $scheme) {
            if ($scheme->parent_id !== null) {
                continue;
            }

            $englishName = (string) ($scheme->content['en']['name'] ?? '');
            $card = $scheme->publicCard();

            if (str_contains($englishName, 'Aswesuma')) {
                if ($aswesumaIncluded) {
                    continue;
                }

                $aswesumaIncluded = true;
                $card['name'] = __('site.home.aswesuma');
                $card['description'] = __('site.home.aswesuma_summary');
                $card['badge'] = __('site.home.core_beneficiary');
                $card['url'] = $scheme->publicUrl();
                $card['tone'] = 'aswesuma';
                $cards[] = $card;

                continue;
            }

            $card['tone'] = $this->homeSchemeTone(
                $englishName,
                $generalTones[$generalToneIndex % count($generalTones)],
            );

            if (! in_array($card['tone'], ['elderly', 'disability', 'kidney'], true)) {
                $generalToneIndex++;
            }

            $cards[] = $card;
        }

        return $cards;
    }

    private function homeSchemeTone(string $englishName, string $fallback): string
    {
        if (str_contains($englishName, 'Elderly') || str_contains($englishName, '70')) {
            return 'elderly';
        }

        if (str_contains($englishName, 'Disabilit')) {
            return 'disability';
        }

        if (str_contains($englishName, 'Kidney') || str_contains($englishName, 'CKDu')) {
            return 'kidney';
        }

        return $fallback;
    }
}
