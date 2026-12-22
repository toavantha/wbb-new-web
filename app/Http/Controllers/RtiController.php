<?php

namespace App\Http\Controllers;

use App\Models\InformationOfficer;
use App\Models\RtiDocument;
use App\Models\RtiRegulationDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class RtiController extends Controller
{
    public function act(): View
    {
        return $this->document('act');
    }

    public function regulations(Request $request): View
    {
        $locale = in_array(app()->getLocale(), RtiRegulationDocument::LOCALES, true)
            ? app()->getLocale()
            : 'en';
        $documents = $this->regulationDocuments($locale);
        $selectedDocument = $documents->firstWhere('id', (int) $request->query('document')) ?? $documents->first();

        return view('frontend.rti.regulations', [
            'documents' => $documents,
            'selectedDocument' => $selectedDocument,
            'showingEnglishRegulations' => $locale !== 'en'
                && $selectedDocument instanceof RtiRegulationDocument
                && $selectedDocument->locale === 'en',
        ]);
    }

    public function regulationFile(RtiRegulationDocument $rtiRegulationDocument): StreamedResponse
    {
        return $this->streamRegulationDocument($rtiRegulationDocument, inline: true);
    }

    public function regulationDownload(RtiRegulationDocument $rtiRegulationDocument): StreamedResponse
    {
        return $this->streamRegulationDocument($rtiRegulationDocument, inline: false);
    }

    public function applicationForm(): View
    {
        return $this->document('application-form');
    }

    public function informationOfficer(): View
    {
        return view('frontend.rti.information-officer', [
            'informationOfficer' => InformationOfficer::query()->first(),
        ]);
    }

    public function file(string $section, ?string $locale = null): StreamedResponse
    {
        return $this->streamDocument($section, $locale, inline: true);
    }

    public function download(string $section, ?string $locale = null): StreamedResponse
    {
        return $this->streamDocument($section, $locale, inline: false);
    }

    private function document(string $section): View
    {
        abort_unless(in_array($section, RtiDocument::SECTIONS, true), 404);

        return view('frontend.rti.document', [
            'section' => $section,
            'rtiDocument' => RtiDocument::query()->where('section', $section)->first(),
        ]);
    }

    /**
     * @return Collection<int, RtiRegulationDocument>
     */
    private function regulationDocuments(string $locale): Collection
    {
        $documents = RtiRegulationDocument::query()
            ->where('locale', $locale)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        if ($documents->isNotEmpty() || $locale === 'en') {
            return $documents;
        }

        return RtiRegulationDocument::query()
            ->where('locale', 'en')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
    }

    private function streamRegulationDocument(RtiRegulationDocument $document, bool $inline): StreamedResponse
    {
        abort_unless(Storage::disk('public')->exists($document->file_path), 404);

        $filename = 'rti-regulations-'.$document->id.'.pdf';
        $headers = [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => ($inline ? 'inline' : 'attachment').'; filename="'.$filename.'"',
        ];

        if ($inline) {
            return Storage::disk('public')->response($document->file_path, $filename, $headers);
        }

        return Storage::disk('public')->download($document->file_path, $filename, ['Content-Type' => 'application/pdf']);
    }

    private function streamDocument(string $section, ?string $locale, bool $inline): StreamedResponse
    {
        abort_unless(in_array($section, RtiDocument::SECTIONS, true), 404);

        $rtiDocument = RtiDocument::query()->where('section', $section)->firstOrFail();
        $locale ??= app()->getLocale();
        $filePath = $rtiDocument->filePath($locale);

        abort_unless(is_string($filePath) && Storage::disk('public')->exists($filePath), 404);

        $filename = 'rti-'.$section.'.pdf';
        $headers = [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => ($inline ? 'inline' : 'attachment').'; filename="'.$filename.'"',
        ];

        if ($inline) {
            return Storage::disk('public')->response($filePath, $filename, $headers);
        }

        return Storage::disk('public')->download($filePath, $filename, ['Content-Type' => 'application/pdf']);
    }
}
