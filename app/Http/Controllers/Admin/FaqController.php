<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use App\Services\CmsActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FaqController extends Controller
{
    public function index(): View
    {
        $faqs = Faq::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->paginate(12);

        return view('admin.faqs.index', [
            'faqs' => $faqs,
        ]);
    }

    public function create(): View
    {
        return view('admin.faqs.create');
    }

    public function store(Request $request, CmsActivityLogger $activityLogger): RedirectResponse
    {
        $validated = $this->validatedFaq($request);
        $validated['is_active'] = $request->boolean('is_active');

        $faq = Faq::create($validated);
        $activityLogger->record(
            $request,
            'created',
            'faq',
            $faq->id,
            'FAQ #'.$faq->id,
        );

        return redirect()
            ->route('admin.faqs.index')
            ->with('success', 'FAQ created successfully.');
    }

    public function edit(Faq $faq): View
    {
        return view('admin.faqs.edit', [
            'faq' => $faq,
        ]);
    }

    public function update(
        Request $request,
        Faq $faq,
        CmsActivityLogger $activityLogger,
    ): RedirectResponse {
        $validated = $this->validatedFaq($request);
        $validated['is_active'] = $request->boolean('is_active');

        $faq->update($validated);
        $activityLogger->record(
            $request,
            'updated',
            'faq',
            $faq->id,
            'FAQ #'.$faq->id,
        );

        return redirect()
            ->route('admin.faqs.index')
            ->with('success', 'FAQ updated successfully.');
    }

    public function destroy(
        Request $request,
        Faq $faq,
        CmsActivityLogger $activityLogger,
    ): RedirectResponse {
        $faq->delete();
        $activityLogger->record(
            $request,
            'deleted',
            'faq',
            $faq->id,
            'FAQ #'.$faq->id,
        );

        return redirect()
            ->route('admin.faqs.index')
            ->with('success', 'FAQ deleted successfully.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedFaq(Request $request): array
    {
        return $request->validate([
            'question' => ['required', 'string', 'max:500'],
            'question_si' => ['nullable', 'string', 'max:500'],
            'question_ta' => ['nullable', 'string', 'max:500'],
            'answer' => ['required', 'string', 'max:5000'],
            'answer_si' => ['nullable', 'string', 'max:5000'],
            'answer_ta' => ['nullable', 'string', 'max:5000'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:999999'],
            'is_active' => ['sometimes', 'boolean'],
        ]);
    }
}
