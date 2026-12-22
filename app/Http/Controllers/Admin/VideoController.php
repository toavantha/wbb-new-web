<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Video;
use App\Services\CmsActivityLogger;
use App\Support\VideoLink;
use Closure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VideoController extends Controller
{
    public function index(): View
    {
        $videos = Video::query()
            ->orderByDesc('uploaded_at')
            ->orderByDesc('id')
            ->paginate(12);

        return view('admin.videos.index', [
            'videos' => $videos,
        ]);
    }

    public function create(): View
    {
        return view('admin.videos.create');
    }

    public function store(Request $request, CmsActivityLogger $activityLogger): RedirectResponse
    {
        $validated = $this->validatedVideo($request);
        $validated['is_active'] = $request->boolean('is_active');

        $video = Video::query()->create($validated);
        $activityLogger->record($request, 'created', 'video', $video->id, $video->title);

        return redirect()
            ->route('admin.videos.index')
            ->with('success', 'Video published successfully.');
    }

    public function edit(Video $video): View
    {
        return view('admin.videos.edit', [
            'video' => $video,
        ]);
    }

    public function update(
        Request $request,
        Video $video,
        CmsActivityLogger $activityLogger,
    ): RedirectResponse {
        $validated = $this->validatedVideo($request);
        $validated['is_active'] = $request->boolean('is_active');

        $video->update($validated);
        $activityLogger->record($request, 'updated', 'video', $video->id, $video->title);

        return redirect()
            ->route('admin.videos.index')
            ->with('success', 'Video updated successfully.');
    }

    public function destroy(
        Request $request,
        Video $video,
        CmsActivityLogger $activityLogger,
    ): RedirectResponse {
        $title = $video->title;
        $videoId = $video->id;
        $video->delete();
        $activityLogger->record($request, 'deleted', 'video', $videoId, $title);

        return redirect()
            ->route('admin.videos.index')
            ->with('success', 'Video deleted successfully.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedVideo(Request $request): array
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:191'],
            'title_si' => ['nullable', 'string', 'max:191'],
            'title_ta' => ['nullable', 'string', 'max:191'],
            'description' => ['nullable', 'string', 'max:1000'],
            'description_si' => ['nullable', 'string', 'max:1000'],
            'description_ta' => ['nullable', 'string', 'max:1000'],
            'uploaded_at' => ['required', 'date'],
            'video_url' => ['required', 'string', 'max:2048', function (string $attribute, mixed $value, Closure $fail): void {
                if (! is_string($value) || VideoLink::parse($value) === null) {
                    $fail('Enter a YouTube, Vimeo, or Dailymotion link, or a direct https link to an MP4, WebM, OGG, or MOV file.');
                }
            }],
        ]);

        foreach (['description', 'description_si', 'description_ta'] as $field) {
            $value = $validated[$field] ?? null;
            $validated[$field] = is_string($value) && trim($value) !== '' ? trim($value) : null;
        }

        return $validated;
    }
}
