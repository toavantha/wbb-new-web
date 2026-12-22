<?php

namespace App\Http\Controllers;

use App\Models\LegalPage;
use Illuminate\View\View;

class LegalPageController extends Controller
{
    public function show(string $slug): View
    {
        abort_unless(in_array($slug, LegalPage::SLUGS, true), 404);

        return view('frontend.legal-page', [
            'legalPage' => LegalPage::query()->where('slug', $slug)->firstOrFail(),
        ]);
    }
}
