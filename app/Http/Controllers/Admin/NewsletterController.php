<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Newsletter;
use App\Services\CmsActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use RuntimeException;

class NewsletterController extends Controller
{
    public function index(CmsActivityLogger $activityLogger): View
    {
        $newsletters = Newsletter::query()
            ->orderByDesc('published_date')
            ->orderByDesc('id')
            ->paginate(12);
        $fileUploaders = $activityLogger->latestActorsFor('newsletter_file', $newsletters->pluck('id')->all());

        return view('admin.newsletters.index', compact('newsletters', 'fileUploaders'));
    }

    public function create(): View
    {
        return view('admin.newsletters.create');
    }

    public function store(Request $request, CmsActivityLogger $activityLogger): RedirectResponse
    {
        $validated = $this->validatedInput($request, requireFile: true);
        $uploadedFiles = $this->uploadedFiles($request);
        $validated['file_path'] = $this->storeUploadedFile($uploadedFiles['en']);

        foreach (['si', 'ta'] as $locale) {
            if ($uploadedFiles[$locale] instanceof UploadedFile) {
                $validated['file_path_'.$locale] = $this->storeUploadedFile($uploadedFiles[$locale]);
            }
        }

        $newsletter = Newsletter::create($validated);
        $activityLogger->record($request, 'created', 'newsletter', $newsletter->id, $newsletter->title);

        foreach (Newsletter::LOCALES as $locale) {
            if ($uploadedFiles[$locale] instanceof UploadedFile) {
                $activityLogger->record(
                    $request,
                    'uploaded',
                    'newsletter_file',
                    $newsletter->id,
                    $newsletter->title,
                    'Uploaded '.$locale.' newsletter: '.$uploadedFiles[$locale]->getClientOriginalName(),
                );
            }
        }

        return redirect()
            ->route('admin.newsletters.index')
            ->with('success', 'Newsletter published successfully.');
    }

    public function edit(Newsletter $newsletter): View
    {
        return view('admin.newsletters.edit', compact('newsletter'));
    }

    public function update(
        Request $request,
        Newsletter $newsletter,
        CmsActivityLogger $activityLogger,
    ): RedirectResponse {
        $validated = $this->validatedInput($request, requireFile: false);
        $newsletter->update($validated);
        $activityLogger->record($request, 'updated', 'newsletter', $newsletter->id, $newsletter->title);
        $this->storeFiles($request, $newsletter, $activityLogger);

        return redirect()
            ->route('admin.newsletters.index')
            ->with('success', 'Newsletter updated successfully.');
    }

    public function destroy(
        Newsletter $newsletter,
        Request $request,
        CmsActivityLogger $activityLogger,
    ): RedirectResponse {
        $newsletterId = $newsletter->id;
        $newsletterTitle = $newsletter->title;

        foreach (Newsletter::LOCALES as $locale) {
            $filePath = $locale === 'en' ? $newsletter->file_path : $newsletter->getAttribute('file_path_'.$locale);

            if (is_string($filePath) && $filePath !== '' && Storage::disk('public')->exists($filePath)) {
                $this->deleteStoredFile($filePath);
                $activityLogger->record(
                    $request,
                    'removed',
                    'newsletter_file',
                    $newsletterId,
                    $newsletterTitle,
                    'Removed '.$locale.' newsletter file: '.basename($filePath),
                );
            }
        }

        $newsletter->delete();
        $activityLogger->record($request, 'deleted', 'newsletter', $newsletterId, $newsletterTitle);

        return redirect()
            ->route('admin.newsletters.index')
            ->with('success', 'Newsletter removed successfully.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedInput(Request $request, bool $requireFile): array
    {
        $fileRules = ['file', 'mimes:pdf', 'extensions:pdf', 'max:20480'];
        $validated = $request->validate([
            'published_date' => ['required', 'date'],
            'title' => ['required', 'string', 'max:191'],
            'title_si' => ['nullable', 'string', 'max:191'],
            'title_ta' => ['nullable', 'string', 'max:191'],
            'description' => ['required', 'string'],
            'description_si' => ['nullable', 'string'],
            'description_ta' => ['nullable', 'string'],
            'file' => array_merge([$requireFile ? 'required' : 'nullable'], $fileRules),
            'file_si' => array_merge(['nullable'], $fileRules),
            'file_ta' => array_merge(['nullable'], $fileRules),
        ]);

        unset($validated['file'], $validated['file_si'], $validated['file_ta']);

        return $validated;
    }

    /**
     * @return array{en: ?UploadedFile, si: ?UploadedFile, ta: ?UploadedFile}
     */
    private function uploadedFiles(Request $request): array
    {
        $files = [];

        foreach (Newsletter::LOCALES as $locale) {
            $field = $locale === 'en' ? 'file' : 'file_'.$locale;
            $uploadedFile = $request->file($field);
            $files[$locale] = $uploadedFile instanceof UploadedFile ? $uploadedFile : null;
        }

        return $files;
    }

    private function storeUploadedFile(?UploadedFile $uploadedFile): string
    {
        if (! $uploadedFile instanceof UploadedFile) {
            throw new RuntimeException('Unable to store the newsletter.');
        }

        $filePath = $uploadedFile->store('newsletters', 'public');

        if (! is_string($filePath)) {
            throw new RuntimeException('Unable to store the newsletter.');
        }

        return $filePath;
    }

    private function storeFiles(
        Request $request,
        Newsletter $newsletter,
        CmsActivityLogger $activityLogger,
    ): void {
        foreach (Newsletter::LOCALES as $locale) {
            $field = $locale === 'en' ? 'file' : 'file_'.$locale;
            $uploadedFile = $request->file($field);

            if (! $uploadedFile instanceof UploadedFile) {
                continue;
            }

            $attribute = $locale === 'en' ? 'file_path' : 'file_path_'.$locale;
            $previousPath = $newsletter->getAttribute($attribute);
            $filePath = $this->storeUploadedFile($uploadedFile);

            $newsletter->update([$attribute => $filePath]);
            $activityLogger->record(
                $request,
                'uploaded',
                'newsletter_file',
                $newsletter->id,
                $newsletter->title,
                'Uploaded '.$locale.' newsletter: '.$uploadedFile->getClientOriginalName(),
            );

            if (is_string($previousPath) && $previousPath !== '' && $previousPath !== $filePath && Storage::disk('public')->exists($previousPath)) {
                $this->deleteStoredFile($previousPath);
                $activityLogger->record(
                    $request,
                    'removed',
                    'newsletter_file',
                    $newsletter->id,
                    $newsletter->title,
                    'Replaced previous '.$locale.' newsletter file: '.basename($previousPath),
                );
            }
        }
    }

    private function deleteStoredFile(string $filePath): void
    {
        if (! Storage::disk('public')->delete($filePath)) {
            throw new RuntimeException('Unable to remove the newsletter.');
        }
    }
}
