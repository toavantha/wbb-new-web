<?php

namespace App\Http\Controllers;

use App\Models\WelfareScheme;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SchemeController extends Controller
{
    /**
     * Show overview of welfare benefit schemes, with sub-schemes grouped under their parent.
     */
    public function index(): View
    {
        $schemes = [];

        foreach ($this->activeMainSchemes() as $welfareScheme) {
            $card = $welfareScheme->publicCard();
            $children = $welfareScheme->children;

            if ($children->isNotEmpty()) {
                $card['tiers'] = $children
                    ->map(fn (WelfareScheme $child): array => $child->publicCard())
                    ->all();

                if ($welfareScheme->monthly_allowance === 0) {
                    $card['allowance'] = '';
                    $card['duration'] = '';
                }
            }

            $schemes[] = $card;
        }

        return view('frontend.schemes', compact('schemes'));
    }

    /**
     * Show one welfare scheme using the content stored in the CMS.
     */
    public function show(WelfareScheme $welfareScheme): View|RedirectResponse
    {
        abort_unless($welfareScheme->is_active, 404);

        if ($welfareScheme->parent_id !== null) {
            abort_unless($welfareScheme->parent?->is_active, 404);

            return redirect()->to($welfareScheme->publicUrl());
        }

        $children = $welfareScheme->children()->where('is_active', true)->get();

        if ($children->isNotEmpty()) {
            return view('frontend.aswesuma', [
                'scheme' => $welfareScheme->publicCard(),
                'tiers' => $children->map(fn (WelfareScheme $child): array => $child->publicCard()),
            ]);
        }

        $scheme = $welfareScheme->publicCard();

        return view('frontend.scheme', compact('scheme'));
    }

    /**
     * @return Collection<int, WelfareScheme>
     */
    private function activeMainSchemes(): Collection
    {
        return WelfareScheme::query()
            ->where('is_active', true)
            ->whereNull('parent_id')
            ->with(['children' => function ($query): void {
                $query->where('is_active', true);
            }])
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
    }
}
