<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use Illuminate\View\View;

class FaqController extends Controller
{
    /**
     * Show published frequently asked questions in the current language.
     */
    public function index(): View
    {
        $faqs = Faq::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('frontend.faq', [
            'faqs' => $faqs,
        ]);
    }
}
