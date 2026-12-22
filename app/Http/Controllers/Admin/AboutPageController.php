<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AboutPage;
use App\Services\CmsActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AboutPageController extends Controller
{
    public function edit(string $page): View
    {
        $aboutPage = $this->page($page);

        return view('admin.about.edit', [
            'aboutPage' => $aboutPage,
            'fields' => AboutPage::fields($page),
            'heading' => AboutPage::heading($page),
        ]);
    }

    public function update(Request $request, string $page, CmsActivityLogger $activityLogger): RedirectResponse
    {
        $aboutPage = $this->page($page);
        $validated = $request->validate($this->rules($page));

        $content = [];

        foreach (['en', 'si', 'ta'] as $locale) {
            foreach (array_keys(AboutPage::fields($page)) as $field) {
                $value = $validated['content'][$locale][$field] ?? '';
                $content[$locale][$field] = is_string($value) ? trim($value) : '';
            }
        }

        $aboutPage->update(['content' => $content]);

        $activityLogger->record($request, 'updated', 'about_page', $aboutPage->id, AboutPage::heading($page));

        return redirect()
            ->route('admin.about.edit', $page)
            ->with('success', AboutPage::heading($page).' updated successfully.');
    }

    /**
     * @return array<string, list<string>>
     */
    private function rules(string $page): array
    {
        $rules = [];

        foreach (AboutPage::fields($page) as $field => $definition) {
            $max = $definition['long'] ? '5000' : '191';
            $rules["content.en.{$field}"] = ['required', 'string', 'max:'.$max];
            $rules["content.si.{$field}"] = ['nullable', 'string', 'max:'.$max];
            $rules["content.ta.{$field}"] = ['nullable', 'string', 'max:'.$max];
        }

        return $rules;
    }

    private function page(string $page): AboutPage
    {
        abort_unless(in_array($page, [AboutPage::VISION, AboutPage::HISTORY], true), 404);

        return AboutPage::query()->where('slug', $page)->firstOrFail();
    }
}
