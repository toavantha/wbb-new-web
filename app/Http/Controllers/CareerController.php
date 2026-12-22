<?php

namespace App\Http\Controllers;

use App\Models\Career;
use App\Support\ManagedStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CareerController extends Controller
{
    /**
     * Show career vacancies and opportunities at Welfare Benefits Board.
     */
    public function index(Request $request): View
    {
        $status = $request->query('status', 'current');

        if (! in_array($status, ['current', 'expired'], true)) {
            $status = 'current';
        }

        $careers = Career::query()
            ->when($status === 'expired', fn ($query) => $query->expired(), fn ($query) => $query->current())
            ->orderBy('closing_date', $status === 'expired' ? 'desc' : 'asc')
            ->get();

        return view('frontend.careers', [
            'careers' => $careers,
            'status' => $status,
            'currentCount' => Career::query()->current()->count(),
            'expiredCount' => Career::query()->expired()->count(),
        ]);
    }

    public function downloadDocument(Career $career, string $documentType): StreamedResponse|RedirectResponse
    {
        abort_unless($career->is_active, 404);
        abort_unless(in_array($documentType, Career::DOCUMENT_TYPES, true), 404);

        $locale = app()->getLocale();
        $path = $this->existingDocumentPath($career, $documentType, $locale);

        if ($path === null && in_array($locale, ['si', 'ta'], true)) {
            $path = $this->existingDocumentPath($career, $documentType, 'en');
        }

        if ($path === null) {
            return back()->with('error', 'There are no documents uploaded');
        }

        return ManagedStorage::download($path);
    }

    private function existingDocumentPath(Career $career, string $documentType, string $locale): ?string
    {
        $field = $locale === 'en'
            ? "{$documentType}_file_path"
            : "{$documentType}_{$locale}_file_path";
        $path = $career->{$field};

        if (! is_string($path) || $path === '' || ! ManagedStorage::exists($path)) {
            return null;
        }

        return $path;
    }
}
