<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContractAward;
use App\Services\CmsActivityLogger;
use App\Support\ManagedStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContractAwardController extends Controller
{
    /**
     * List published contract award documents.
     */
    public function index(): View
    {
        $awards = ContractAward::query()
            ->orderByDesc('published_date')
            ->orderByDesc('id')
            ->paginate(10);

        return view('admin.contract-awards.index', compact('awards'));
    }

    /**
     * Show the contract award upload form.
     */
    public function create(): View
    {
        return view('admin.contract-awards.create');
    }

    /**
     * Store a contract award document.
     */
    public function store(Request $request, CmsActivityLogger $activityLogger): RedirectResponse
    {
        $validated = $this->validatedAward($request, requireDocument: true);
        $file = $request->file('document');
        $validated['file_path'] = ManagedStorage::store($file, 'contract-awards', false);
        $validated['file_size'] = $this->formatFileSize($file->getSize());
        $validated['is_active'] = $request->boolean('is_active');

        $award = ContractAward::create($validated);
        if (! $award->is_active) {
            ManagedStorage::takeOffline($award->file_path);
        }

        $activityLogger->record(
            $request,
            'created',
            'contract_award',
            $award->id,
            $award->title,
            'Uploaded contract award document'
        );

        return redirect()
            ->route('admin.contract-awards.index')
            ->with('success', 'Contract award document uploaded successfully.');
    }

    /**
     * Show the contract award edit form.
     */
    public function edit(ContractAward $contractAward): View
    {
        return view('admin.contract-awards.edit', ['award' => $contractAward]);
    }

    /**
     * Update a contract award document.
     */
    public function update(Request $request, ContractAward $contractAward, CmsActivityLogger $activityLogger): RedirectResponse
    {
        $validated = $this->validatedAward($request, requireDocument: false);
        $validated['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('document')) {
            $file = $request->file('document');
            $validated['file_path'] = ManagedStorage::store($file, 'contract-awards', false);
            $validated['file_size'] = $this->formatFileSize($file->getSize());

            if (filled($contractAward->file_path)) {
                ManagedStorage::delete($contractAward->file_path);
            }
        }

        $contractAward->update($validated);

        if (! $contractAward->is_active) {
            ManagedStorage::takeOffline($contractAward->file_path);
        }

        $activityLogger->record(
            $request,
            'updated',
            'contract_award',
            $contractAward->id,
            $contractAward->title,
            'Updated contract award document'
        );

        return redirect()
            ->route('admin.contract-awards.index')
            ->with('success', 'Contract award document updated successfully.');
    }

    /**
     * Delete a contract award document.
     */
    public function destroy(Request $request, ContractAward $contractAward, CmsActivityLogger $activityLogger): RedirectResponse
    {
        if (filled($contractAward->file_path)) {
            ManagedStorage::delete($contractAward->file_path);
        }

        $title = $contractAward->title;
        $id = $contractAward->id;
        $contractAward->delete();

        $activityLogger->record(
            $request,
            'removed',
            'contract_award',
            $id,
            $title,
            'Deleted contract award document'
        );

        return redirect()
            ->route('admin.contract-awards.index')
            ->with('success', 'Contract award document deleted successfully.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedAward(Request $request, bool $requireDocument): array
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:191'],
            'title_si' => ['nullable', 'string', 'max:191'],
            'title_ta' => ['nullable', 'string', 'max:191'],
            'published_date' => ['required', 'date'],
            'document' => [$requireDocument ? 'required' : 'nullable', 'file', 'mimes:pdf,docx,zip', 'extensions:pdf,docx,zip', 'max:20480'],
        ]);

        unset($validated['document']);

        foreach (['title_si', 'title_ta'] as $field) {
            $value = trim((string) ($validated[$field] ?? ''));
            $validated[$field] = $value === '' ? null : $value;
        }

        return $validated;
    }

    private function formatFileSize(int $bytes): string
    {
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2).' MB';
        }

        return number_format($bytes / 1024, 0).' KB';
    }
}
