<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RtiDocument;
use App\Models\RtiRegulationDocument;
use App\Services\CmsActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use RuntimeException;

class RtiDocumentController extends Controller
{
    public function edit(string $section): View
    {
        abort_unless(in_array($section, RtiDocument::SECTIONS, true), 404);

        if ($section === 'regulations') {
            return view('admin.rti.regulations', [
                'documents' => RtiRegulationDocument::query()
                    ->orderBy('sort_order')
                    ->orderBy('id')
                    ->get()
                    ->groupBy('locale'),
            ]);
        }

        return view('admin.rti.document', [
            'section' => $section,
            'sectionLabel' => $this->sectionLabel($section),
            'rtiDocument' => RtiDocument::query()->where('section', $section)->first(),
        ]);
    }

    public function update(Request $request, string $section, CmsActivityLogger $activityLogger): RedirectResponse
    {
        abort_unless(in_array($section, RtiDocument::SECTIONS, true), 404);
        abort_if($section === 'regulations', 404);

        $rtiDocument = RtiDocument::query()->where('section', $section)->first();
        $requireEnglishFile = ! $rtiDocument instanceof RtiDocument || ! $rtiDocument->hasOwnFile('en');
        $fileRules = ['file', 'mimes:pdf', 'extensions:pdf', 'max:20480'];

        $request->validate([
            'file' => array_merge([$requireEnglishFile ? 'required' : 'nullable'], $fileRules),
            'file_si' => array_merge(['nullable'], $fileRules),
            'file_ta' => array_merge(['nullable'], $fileRules),
        ]);

        if (! $rtiDocument instanceof RtiDocument) {
            $rtiDocument = RtiDocument::create([
                'section' => $section,
                'file_path' => $this->storeUploadedFile($request->file('file')),
            ]);
            $activityLogger->record($request, 'created', 'rti_document', $rtiDocument->id, $this->sectionLabel($section));
            $activityLogger->record(
                $request,
                'uploaded',
                'rti_document_file',
                $rtiDocument->id,
                $this->sectionLabel($section),
                'Uploaded en document: '.$request->file('file')?->getClientOriginalName(),
            );
        }

        $this->storeReplacementFiles($request, $rtiDocument, $activityLogger, skipEnglish: $rtiDocument->wasRecentlyCreated);

        return redirect()
            ->route('admin.rti.documents.edit', $section)
            ->with('success', $this->sectionLabel($section).' saved successfully.');
    }

    private function storeReplacementFiles(
        Request $request,
        RtiDocument $rtiDocument,
        CmsActivityLogger $activityLogger,
        bool $skipEnglish,
    ): void {
        foreach (RtiDocument::LOCALES as $locale) {
            if ($skipEnglish && $locale === 'en') {
                continue;
            }

            $field = $locale === 'en' ? 'file' : 'file_'.$locale;
            $uploadedFile = $request->file($field);

            if (! $uploadedFile instanceof UploadedFile) {
                continue;
            }

            $attribute = $locale === 'en' ? 'file_path' : 'file_path_'.$locale;
            $previousPath = $rtiDocument->getAttribute($attribute);
            $filePath = $this->storeUploadedFile($uploadedFile);
            $rtiDocument->update([$attribute => $filePath]);
            $activityLogger->record(
                $request,
                'uploaded',
                'rti_document_file',
                $rtiDocument->id,
                $this->sectionLabel($rtiDocument->section),
                'Uploaded '.$locale.' document: '.$uploadedFile->getClientOriginalName(),
            );

            if (is_string($previousPath) && $previousPath !== '' && $previousPath !== $filePath && Storage::disk('public')->exists($previousPath)) {
                $this->deleteStoredFile($previousPath);
                $activityLogger->record(
                    $request,
                    'removed',
                    'rti_document_file',
                    $rtiDocument->id,
                    $this->sectionLabel($rtiDocument->section),
                    'Replaced previous '.$locale.' document: '.basename($previousPath),
                );
            }
        }
    }

    private function storeUploadedFile(mixed $uploadedFile): string
    {
        if (! $uploadedFile instanceof UploadedFile) {
            throw new RuntimeException('Unable to store the RTI document.');
        }

        $filePath = $uploadedFile->store('rti-documents', 'public');

        if (! is_string($filePath)) {
            throw new RuntimeException('Unable to store the RTI document.');
        }

        return $filePath;
    }

    private function deleteStoredFile(string $filePath): void
    {
        if (! Storage::disk('public')->delete($filePath)) {
            throw new RuntimeException('Unable to remove the RTI document.');
        }
    }

    private function sectionLabel(string $section): string
    {
        return match ($section) {
            'act' => 'RTI Act',
            'regulations' => 'RTI Regulations',
            'application-form' => 'RTI Application Form',
            default => 'RTI',
        };
    }
}
