<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HeroSlide;
use App\Services\CmsActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use RuntimeException;

class HeroSlideController extends Controller
{
    public function index(CmsActivityLogger $activityLogger): View
    {
        $slides = HeroSlide::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->paginate(12);
        $photoUploaders = $activityLogger->latestActorsFor('hero_slide_photo', $slides->pluck('id')->all());

        return view('admin.hero-slides.index', compact('slides', 'photoUploaders'));
    }

    public function create(): View
    {
        $nextSortOrder = ((int) HeroSlide::query()->max('sort_order')) + 1;
        $motions = array_keys(HeroSlide::MOTIONS);
        $suggestedMotion = $motions[($nextSortOrder - 1) % count($motions)];

        return view('admin.hero-slides.create', compact('nextSortOrder', 'suggestedMotion'));
    }

    public function store(Request $request, CmsActivityLogger $activityLogger): RedirectResponse
    {
        $validated = $this->validatedInput($request, requireImage: true);
        $uploadedImage = $request->file('image');

        if ($uploadedImage === null) {
            throw new RuntimeException('Unable to store the homepage photograph.');
        }

        $imagePath = $uploadedImage->store('hero-slides', 'public');

        if (! is_string($imagePath)) {
            throw new RuntimeException('Unable to store the homepage photograph.');
        }

        $slide = HeroSlide::create([
            'image_path' => $imagePath,
            'motion' => $validated['motion'],
            'sort_order' => $validated['sort_order'],
            'is_active' => $request->boolean('is_active'),
        ]);

        $activityLogger->record($request, 'created', 'hero_slide', $slide->id, 'Homepage photograph');
        $activityLogger->record(
            $request,
            'uploaded',
            'hero_slide_photo',
            $slide->id,
            'Homepage photograph',
            'Uploaded homepage photograph: '.$uploadedImage->getClientOriginalName(),
        );

        return redirect()
            ->route('admin.hero-slides.index')
            ->with('success', 'Homepage photograph added successfully.');
    }

    public function edit(HeroSlide $heroSlide): View
    {
        return view('admin.hero-slides.edit', compact('heroSlide'));
    }

    public function update(
        Request $request,
        HeroSlide $heroSlide,
        CmsActivityLogger $activityLogger,
    ): RedirectResponse {
        $validated = $this->validatedInput($request, requireImage: false);
        $uploadedImage = $request->file('image');
        $previousImagePath = $heroSlide->image_path;
        $previousImageWasUploaded = $heroSlide->isUploadedFile();

        $attributes = [
            'motion' => $validated['motion'],
            'sort_order' => $validated['sort_order'],
            'is_active' => $request->boolean('is_active'),
        ];

        if ($uploadedImage !== null) {
            $imagePath = $uploadedImage->store('hero-slides', 'public');

            if (! is_string($imagePath)) {
                throw new RuntimeException('Unable to store the homepage photograph.');
            }

            $attributes['image_path'] = $imagePath;
        }

        $heroSlide->update($attributes);
        $activityLogger->record($request, 'updated', 'hero_slide', $heroSlide->id, 'Homepage photograph');

        if ($uploadedImage !== null) {
            $activityLogger->record(
                $request,
                'uploaded',
                'hero_slide_photo',
                $heroSlide->id,
                'Homepage photograph',
                'Replaced homepage photograph with: '.$uploadedImage->getClientOriginalName(),
            );

            if ($previousImageWasUploaded) {
                $this->deleteStoredImage($previousImagePath);
                $activityLogger->record(
                    $request,
                    'removed',
                    'hero_slide_photo',
                    $heroSlide->id,
                    'Homepage photograph',
                    'Replaced previous homepage photograph: '.basename($previousImagePath),
                );
            }
        }

        return redirect()
            ->route('admin.hero-slides.index')
            ->with('success', 'Homepage photograph updated successfully.');
    }

    public function destroy(
        HeroSlide $heroSlide,
        Request $request,
        CmsActivityLogger $activityLogger,
    ): RedirectResponse {
        $slideId = $heroSlide->id;
        $imagePath = $heroSlide->image_path;
        $imageWasUploaded = $heroSlide->isUploadedFile();

        if ($imageWasUploaded) {
            $this->deleteStoredImage($imagePath);
        }

        $heroSlide->delete();
        $activityLogger->record($request, 'deleted', 'hero_slide', $slideId, 'Homepage photograph');

        if ($imageWasUploaded) {
            $activityLogger->record(
                $request,
                'removed',
                'hero_slide_photo',
                $slideId,
                'Homepage photograph',
                'Removed homepage photograph: '.basename((string) $imagePath),
            );
        }

        return redirect()
            ->route('admin.hero-slides.index')
            ->with('success', 'Homepage photograph removed successfully.');
    }

    /**
     * @return array{motion: string, sort_order: int}
     */
    private function validatedInput(Request $request, bool $requireImage): array
    {
        $validated = $request->validate([
            'image' => [$requireImage ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'motion' => ['required', 'string', Rule::in(array_keys(HeroSlide::MOTIONS))],
            'sort_order' => ['required', 'integer', 'min:0', 'max:999999'],
        ]);

        return [
            'motion' => $validated['motion'],
            'sort_order' => $validated['sort_order'],
        ];
    }

    private function deleteStoredImage(?string $imagePath): void
    {
        if ($imagePath === null) {
            return;
        }

        if (! Storage::disk('public')->delete($imagePath)) {
            throw new RuntimeException('Unable to remove the homepage photograph.');
        }
    }
}
