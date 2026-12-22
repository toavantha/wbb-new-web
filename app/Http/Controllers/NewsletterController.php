<?php

namespace App\Http\Controllers;

use App\Models\Newsletter;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class NewsletterController extends Controller
{
    public function index(): View
    {
        $newsletters = Newsletter::query()
            ->orderByDesc('published_date')
            ->orderByDesc('id')
            ->paginate(9);

        return view('frontend.newsletters', compact('newsletters'));
    }

    public function download(Newsletter $newsletter, ?string $locale = null): StreamedResponse
    {
        $locale = in_array($locale, Newsletter::LOCALES, true) ? $locale : app()->getLocale();
        $filePath = $newsletter->filePath($locale);

        abort_unless(is_string($filePath) && Storage::disk('public')->exists($filePath), 404);

        $slug = Str::slug($newsletter->localized('title', $locale));
        $filename = ($slug !== '' ? $slug : 'newsletter-'.$newsletter->id).'.pdf';

        return Storage::disk('public')->download($filePath, $filename);
    }
}
