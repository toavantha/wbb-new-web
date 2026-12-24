<?php

namespace App\Http\Controllers;

use App\Models\WelfareScheme;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SchemeController extends Controller
{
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
}
