<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Services\CmsActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use RuntimeException;

class EventController extends Controller
{
    public function index(CmsActivityLogger $activityLogger): View
    {
        $events = Event::query()
            ->orderByDesc('event_date')
            ->orderByDesc('id')
            ->paginate(12);
        $photoUploaders = $activityLogger->latestActorsFor('event_photo', $events->pluck('id')->all());

        return view('admin.events.index', compact('events', 'photoUploaders'));
    }

    public function create(): View
    {
        return view('admin.events.create');
    }

    public function store(Request $request, CmsActivityLogger $activityLogger): RedirectResponse
    {
        $validated = $this->validatedInput($request);
        $uploadedImages = $this->uploadedImages($request);
        $validated['image_path'] = $uploadedImages['en'] instanceof UploadedFile
            ? $this->storeUploadedImage($uploadedImages['en'])
            : 'images/wbb-default-event.jpg';

        foreach (['si', 'ta'] as $locale) {
            if ($uploadedImages[$locale] instanceof UploadedFile) {
                $validated['image_path_'.$locale] = $this->storeUploadedImage($uploadedImages[$locale]);
            }
        }

        $event = Event::create($validated);
        $activityLogger->record($request, 'created', 'event', $event->id, $event->name);

        foreach (Event::LOCALES as $locale) {
            if ($uploadedImages[$locale] instanceof UploadedFile) {
                $activityLogger->record(
                    $request,
                    'uploaded',
                    'event_photo',
                    $event->id,
                    $event->name,
                    'Uploaded '.$locale.' event image: '.$uploadedImages[$locale]->getClientOriginalName(),
                );
            }
        }

        return redirect()
            ->route('admin.events.index')
            ->with('success', 'Event published successfully.');
    }

    public function edit(Event $event): View
    {
        return view('admin.events.edit', compact('event'));
    }

    public function update(
        Request $request,
        Event $event,
        CmsActivityLogger $activityLogger,
    ): RedirectResponse {
        $validated = $this->validatedInput($request);
        $event->update($validated);
        $activityLogger->record($request, 'updated', 'event', $event->id, $event->name);
        $this->storeImages($request, $event, $activityLogger, replacing: true);

        return redirect()
            ->route('admin.events.index')
            ->with('success', 'Event updated successfully.');
    }

    public function destroy(
        Event $event,
        Request $request,
        CmsActivityLogger $activityLogger,
    ): RedirectResponse {
        $eventId = $event->id;
        $eventName = $event->name;

        foreach (Event::LOCALES as $locale) {
            $imagePath = $locale === 'en' ? $event->image_path : $event->getAttribute('image_path_'.$locale);

            if (is_string($imagePath) && $imagePath !== '' && Storage::disk('public')->exists($imagePath)) {
                $this->deleteStoredImage($imagePath);
                $activityLogger->record(
                    $request,
                    'removed',
                    'event_photo',
                    $eventId,
                    $eventName,
                    'Removed '.$locale.' event image: '.basename($imagePath),
                );
            }
        }

        $event->delete();
        $activityLogger->record($request, 'deleted', 'event', $eventId, $eventName);

        return redirect()
            ->route('admin.events.index')
            ->with('success', 'Event removed successfully.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedInput(Request $request): array
    {
        $validated = $request->validate([
            'event_date' => ['required', 'date'],
            'name' => ['required', 'string', 'max:191'],
            'name_si' => ['nullable', 'string', 'max:191'],
            'name_ta' => ['nullable', 'string', 'max:191'],
            'venue' => ['required', 'string', 'max:191'],
            'venue_si' => ['nullable', 'string', 'max:191'],
            'venue_ta' => ['nullable', 'string', 'max:191'],
            'description' => ['required', 'string'],
            'description_si' => ['nullable', 'string'],
            'description_ta' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'image_si' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'image_ta' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        unset($validated['image'], $validated['image_si'], $validated['image_ta']);

        return $validated;
    }

    /**
     * @return array{en: ?UploadedFile, si: ?UploadedFile, ta: ?UploadedFile}
     */
    private function uploadedImages(Request $request): array
    {
        $images = [];

        foreach (Event::LOCALES as $locale) {
            $field = $locale === 'en' ? 'image' : 'image_'.$locale;
            $uploadedImage = $request->file($field);
            $images[$locale] = $uploadedImage instanceof UploadedFile ? $uploadedImage : null;
        }

        return $images;
    }

    private function storeUploadedImage(?UploadedFile $uploadedImage): string
    {
        if (! $uploadedImage instanceof UploadedFile) {
            throw new RuntimeException('Unable to store the event image.');
        }

        $imagePath = $uploadedImage->store('events', 'public');

        if (! is_string($imagePath)) {
            throw new RuntimeException('Unable to store the event image.');
        }

        return $imagePath;
    }

    private function storeImages(
        Request $request,
        Event $event,
        CmsActivityLogger $activityLogger,
        bool $replacing,
    ): void {
        foreach (Event::LOCALES as $locale) {
            $field = $locale === 'en' ? 'image' : 'image_'.$locale;
            $uploadedImage = $request->file($field);

            if (! $uploadedImage instanceof UploadedFile) {
                continue;
            }

            $attribute = $locale === 'en' ? 'image_path' : 'image_path_'.$locale;
            $previousPath = $event->getAttribute($attribute);
            $imagePath = $uploadedImage->store('events', 'public');

            if (! is_string($imagePath)) {
                throw new RuntimeException('Unable to store the event image.');
            }

            $event->update([$attribute => $imagePath]);
            $activityLogger->record(
                $request,
                'uploaded',
                'event_photo',
                $event->id,
                $event->name,
                'Uploaded '.$locale.' event image: '.$uploadedImage->getClientOriginalName(),
            );

            if ($replacing && is_string($previousPath) && $previousPath !== '' && $previousPath !== $imagePath && Storage::disk('public')->exists($previousPath)) {
                $this->deleteStoredImage($previousPath);
                $activityLogger->record(
                    $request,
                    'removed',
                    'event_photo',
                    $event->id,
                    $event->name,
                    'Replaced previous '.$locale.' event image: '.basename($previousPath),
                );
            }
        }
    }

    private function deleteStoredImage(string $imagePath): void
    {
        if (! Storage::disk('public')->delete($imagePath)) {
            throw new RuntimeException('Unable to remove the event image.');
        }
    }
}
