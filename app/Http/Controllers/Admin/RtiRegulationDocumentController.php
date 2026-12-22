<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RtiRegulationDocument;
use App\Services\CmsActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use RuntimeException;

class RtiRegulationDocumentController extends Controller
{
    public function store(Request $request, CmsActivityLogger $activityLogger): RedirectResponse
    {
        $validated = $request->validate([
            'locale' => ['required', Rule::in(RtiRegulationDocument::LOCALES)],
            'title' => ['required', 'string', 'max:200'],
            'file' => ['required', 'file', 'mimes:pdf', 'extensions:pdf', 'max:20480'],
        ]);

        $uploadedFile = $request->file('file');

        if (! $uploadedFile instanceof UploadedFile) {
            throw new RuntimeException('Unable to store the RTI regulation.');
        }

        $filePath = $this->storeUploadedFile($uploadedFile);
        $sortOrder = (int) RtiRegulationDocument::query()->where('locale', $validated['locale'])->max('sort_order');

        $document = RtiRegulationDocument::query()->create([
            'locale' => $validated['locale'],
            'title' => $validated['title'],
            'file_path' => $filePath,
            'sort_order' => $sortOrder + 1,
        ]);

        $activityLogger->record(
            $request,
            'uploaded',
            'rti_regulation_document',
            $document->id,
            $document->title,
            'Uploaded '.$document->locale.' regulation: '.$uploadedFile->getClientOriginalName(),
        );

        return redirect()
            ->route('admin.rti.documents.edit', 'regulations')
            ->with('success', 'RTI regulation saved successfully.');
    }

    public function destroy(Request $request, RtiRegulationDocument $rtiRegulationDocument, CmsActivityLogger $activityLogger): RedirectResponse
    {
        $filePath = $rtiRegulationDocument->file_path;

        if (is_string($filePath) && $filePath !== '' && Storage::disk('public')->exists($filePath)) {
            if (! Storage::disk('public')->delete($filePath)) {
                throw new RuntimeException('Unable to remove the RTI regulation.');
            }
        }

        $documentId = $rtiRegulationDocument->id;
        $title = $rtiRegulationDocument->title;
        $locale = $rtiRegulationDocument->locale;
        $rtiRegulationDocument->delete();

        $activityLogger->record(
            $request,
            'removed',
            'rti_regulation_document',
            $documentId,
            $title,
            'Removed '.$locale.' regulation.',
        );

        return redirect()
            ->route('admin.rti.documents.edit', 'regulations')
            ->with('success', 'RTI regulation removed successfully.');
    }

    private function storeUploadedFile(mixed $uploadedFile): string
    {
        if (! $uploadedFile instanceof UploadedFile) {
            throw new RuntimeException('Unable to store the RTI regulation.');
        }

        $filePath = $uploadedFile->store('rti-documents', 'public');

        if (! is_string($filePath)) {
            throw new RuntimeException('Unable to store the RTI regulation.');
        }

        return $filePath;
    }
}
