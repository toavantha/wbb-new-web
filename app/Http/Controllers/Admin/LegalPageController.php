<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LegalPage;
use App\Services\CmsActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LegalPageController extends Controller
{
    public function edit(string $slug): View
    {
        return view('admin.legal.edit', [
            'legalPage' => $this->page($slug),
            'heading' => $this->heading($slug),
        ]);
    }

    public function update(Request $request, string $slug, CmsActivityLogger $activityLogger): RedirectResponse
    {
        $legalPage = $this->page($slug);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:191'],
            'title_si' => ['nullable', 'string', 'max:191'],
            'title_ta' => ['nullable', 'string', 'max:191'],
            'body' => ['required', 'string', 'max:20000'],
            'body_si' => ['nullable', 'string', 'max:20000'],
            'body_ta' => ['nullable', 'string', 'max:20000'],
        ]);

        $legalPage->update($validated);

        $activityLogger->record(
            $request,
            'updated',
            'legal_page',
            $legalPage->id,
            $legalPage->title,
        );

        return redirect()
            ->route('admin.legal.edit', $slug)
            ->with('success', $this->heading($slug).' saved successfully.');
    }

    private function page(string $slug): LegalPage
    {
        abort_unless(in_array($slug, LegalPage::SLUGS, true), 404);

        return LegalPage::query()->where('slug', $slug)->firstOrFail();
    }

    private function heading(string $slug): string
    {
        return match ($slug) {
            'privacy-policy' => 'Privacy Policy',
            'copyright-notice' => 'Copyright Notice',
            'disclaimer' => 'Disclaimer',
            default => abort(404),
        };
    }
}
