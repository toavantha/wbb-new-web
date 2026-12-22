<?php

namespace App\Http\Controllers;

use App\Models\Video;
use Illuminate\View\View;

class VideoController extends Controller
{
    public function index(): View
    {
        $videos = Video::query()
            ->where('is_active', true)
            ->orderByDesc('uploaded_at')
            ->orderByDesc('id')
            ->get()
            ->filter(fn (Video $video): bool => $video->playback() !== null)
            ->values();

        $playlist = $videos->map(function (Video $video): array {
            $playback = $video->playback();

            return [
                'id' => $video->id,
                'title' => $video->localized('title'),
                'description' => $video->localized('description'),
                'date' => $video->uploaded_at?->format('d/m/Y') ?? '',
                'provider' => $playback['provider'] ?? '',
                'source' => $playback['source'] ?? '',
            ];
        })->all();

        return view('frontend.videos', [
            'videos' => $videos,
            'playlist' => $playlist,
        ]);
    }
}
