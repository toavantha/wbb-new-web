<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;

final class ManagedStorage
{
    public static function store(UploadedFile $file, string $directory, bool $public): string
    {
        $path = $file->store($directory, $public ? 'public' : 'local');

        if (! is_string($path) || $path === '') {
            throw new RuntimeException('Unable to store the uploaded file.');
        }

        return $path;
    }

    public static function exists(?string $path): bool
    {
        return self::diskFor($path) !== null;
    }

    public static function diskFor(?string $path): ?string
    {
        if (! self::isSafePath($path)) {
            return null;
        }

        if (Storage::disk('local')->exists($path)) {
            return 'local';
        }

        if (Storage::disk('public')->exists($path)) {
            return 'public';
        }

        return null;
    }

    public static function mimeType(string $path): ?string
    {
        $disk = self::diskFor($path);

        if ($disk === null) {
            return null;
        }

        $mimeType = Storage::disk($disk)->mimeType($path);

        return is_string($mimeType) ? $mimeType : null;
    }

    public static function download(string $path, ?string $name = null): StreamedResponse
    {
        $disk = self::diskFor($path);
        abort_unless($disk !== null, 404);

        return Storage::disk($disk)->download($path, $name ?? basename($path));
    }

    /**
     * @param  array<string, string>  $headers
     */
    public static function inline(string $path, string $name, array $headers = []): StreamedResponse
    {
        $disk = self::diskFor($path);
        abort_unless($disk !== null, 404);

        return Storage::disk($disk)->response($path, $name, $headers);
    }

    public static function delete(?string $path): bool
    {
        if (! self::isSafePath($path)) {
            return false;
        }

        $deleted = false;

        foreach (['local', 'public'] as $disk) {
            if (Storage::disk($disk)->exists($path) && Storage::disk($disk)->delete($path)) {
                $deleted = true;
            }
        }

        return $deleted;
    }

    public static function takeOffline(?string $path): void
    {
        self::move($path, 'public', 'local');
    }

    public static function publish(?string $path): void
    {
        self::move($path, 'local', 'public');
    }

    public static function isSafePath(?string $path): bool
    {
        return is_string($path)
            && $path !== ''
            && ! str_contains($path, '..')
            && ! str_starts_with($path, '/')
            && ! str_contains($path, '\\');
    }

    private static function move(?string $path, string $from, string $to): void
    {
        if (! self::isSafePath($path) || ! Storage::disk($from)->exists($path)) {
            return;
        }

        if (! Storage::disk($to)->exists($path)) {
            $stream = Storage::disk($from)->readStream($path);

            if (! is_resource($stream)) {
                throw new RuntimeException('Unable to read the stored file.');
            }

            Storage::disk($to)->writeStream($path, $stream);
        }

        Storage::disk($from)->delete($path);
    }
}
