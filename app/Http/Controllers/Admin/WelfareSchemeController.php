<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WelfareScheme;
use App\Services\CmsActivityLogger;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class WelfareSchemeController extends Controller
{
    public function index(): View
    {
        $welfareSchemes = WelfareScheme::query()
            ->with('parent')
            ->orderByRaw('CASE WHEN parent_id IS NULL THEN 0 ELSE 1 END')
            ->orderByRaw('COALESCE(parent_id, id)')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->paginate(10);

        return view('admin.welfare-schemes.index', compact('welfareSchemes'));
    }

    public function create(): View
    {
        $nextSortOrder = ((int) WelfareScheme::query()->max('sort_order')) + 1;
        $parentSchemes = $this->parentSchemeOptions();

        return view('admin.welfare-schemes.create', compact('nextSortOrder', 'parentSchemes'));
    }

    public function store(Request $request, CmsActivityLogger $activityLogger): RedirectResponse
    {
        $validated = $this->validatedInput($request);
        $validated['is_active'] = $request->boolean('is_active');
        $welfareScheme = WelfareScheme::create($validated);
        $activityLogger->record(
            $request,
            'created',
            'welfare_scheme',
            $welfareScheme->id,
            $welfareScheme->localizedContent()['name'],
        );

        return redirect()->route('admin.welfare-schemes.index')->with('success', 'Welfare scheme added successfully.');
    }

    public function edit(WelfareScheme $welfareScheme): View
    {
        $parentSchemes = $this->parentSchemeOptions($welfareScheme);

        return view('admin.welfare-schemes.edit', compact('welfareScheme', 'parentSchemes'));
    }

    public function update(
        Request $request,
        WelfareScheme $welfareScheme,
        CmsActivityLogger $activityLogger,
    ): RedirectResponse {
        $validated = $this->validatedInput($request, $welfareScheme);
        $validated['is_active'] = $request->boolean('is_active');
        $welfareScheme->update($validated);
        $activityLogger->record(
            $request,
            'updated',
            'welfare_scheme',
            $welfareScheme->id,
            $welfareScheme->localizedContent()['name'],
        );

        return redirect()->route('admin.welfare-schemes.index')->with('success', 'Welfare scheme updated successfully.');
    }

    public function destroy(
        WelfareScheme $welfareScheme,
        Request $request,
        CmsActivityLogger $activityLogger,
    ): RedirectResponse {
        if ($welfareScheme->children()->exists()) {
            return redirect()->route('admin.welfare-schemes.index')
                ->with('error', 'Remove this scheme’s sub-schemes before deleting it.');
        }

        $schemeId = $welfareScheme->id;
        $schemeName = $welfareScheme->localizedContent()['name'];
        $welfareScheme->delete();
        $activityLogger->record($request, 'deleted', 'welfare_scheme', $schemeId, $schemeName);

        return redirect()->route('admin.welfare-schemes.index')->with('success', 'Welfare scheme deleted successfully.');
    }

    /**
     * @return Collection<int, WelfareScheme>
     */
    private function parentSchemeOptions(?WelfareScheme $current = null): Collection
    {
        return WelfareScheme::query()
            ->whereNull('parent_id')
            ->when($current, fn ($query) => $query->whereKeyNot($current->id))
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
    }

    /**
     * @return array{parent_id: int|null, content: array<string, array{name: string, badge: string, duration: string, description: string, indicators: array<int, string>}>, monthly_allowance: int, sort_order: int}
     */
    private function validatedInput(Request $request, ?WelfareScheme $welfareScheme = null): array
    {
        $rules = [
            'parent_id' => ['nullable', 'integer', 'exists:welfare_schemes,id'],
            'monthly_allowance' => ['required', 'integer', 'min:0'],
            'sort_order' => ['required', 'integer', 'min:0'],
        ];

        $rules['content.en.name'] = ['required', 'string', 'max:191'];
        $rules['content.en.badge'] = ['required', 'string', 'max:191'];
        $rules['content.en.duration'] = ['required', 'string', 'max:191'];
        $rules['content.en.description'] = ['required', 'string', 'max:2000'];
        $rules['content.en.indicators'] = ['required', 'string', 'max:4000'];

        foreach (['si', 'ta'] as $locale) {
            $rules["content.{$locale}.name"] = ['nullable', 'string', 'max:191'];
            $rules["content.{$locale}.badge"] = ['nullable', 'string', 'max:191'];
            $rules["content.{$locale}.duration"] = ['nullable', 'string', 'max:191'];
            $rules["content.{$locale}.description"] = ['nullable', 'string', 'max:2000'];
            $rules["content.{$locale}.indicators"] = ['nullable', 'string', 'max:4000'];
        }

        $validated = $request->validate($rules);
        $parentId = $validated['parent_id'] ?? null;
        $validated['parent_id'] = $parentId === null ? null : (int) $parentId;

        if ($validated['parent_id'] !== null) {
            if ($welfareScheme !== null && $welfareScheme->children()->exists()) {
                throw ValidationException::withMessages([
                    'parent_id' => 'A scheme that already has sub-schemes must stay a main scheme.',
                ]);
            }

            $parentIsMainScheme = WelfareScheme::query()
                ->whereKey($validated['parent_id'])
                ->whereNull('parent_id')
                ->exists();

            if (! $parentIsMainScheme || $welfareScheme?->id === $validated['parent_id']) {
                throw ValidationException::withMessages([
                    'parent_id' => 'Choose a main scheme.',
                ]);
            }
        }

        foreach (['en', 'si', 'ta'] as $locale) {
            $localeContent = $validated['content'][$locale] ?? [];
            $indicatorText = $localeContent['indicators'] ?? '';
            $indicators = preg_split('/\r\n|\r|\n/', is_string($indicatorText) ? $indicatorText : '');
            $indicators = is_array($indicators) ? $indicators : [];
            $indicators = array_values(array_filter(array_map('trim', $indicators), fn (string $indicator): bool => $indicator !== ''));

            if ($locale === 'en' && $indicators === []) {
                throw ValidationException::withMessages([
                    'content.en.indicators' => 'Enter at least one criterion.',
                ]);
            }

            foreach (['name', 'badge', 'duration', 'description'] as $field) {
                $value = $localeContent[$field] ?? '';
                $validated['content'][$locale][$field] = is_string($value) ? $value : '';
            }

            $validated['content'][$locale]['indicators'] = $indicators;
        }

        return $validated;
    }
}
