<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\ManagedStorage;
use App\Support\StoredFileAccess;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class StoredFileController extends Controller
{
    /**
     * Stream a CMS-managed file from the private or public disk.
     */
    public function show(Request $request, string $path): StreamedResponse
    {
        abort_unless(StoredFileAccess::allows($request->user(), $path) && ManagedStorage::exists($path), 404);

        $mimeType = ManagedStorage::mimeType($path) ?: 'application/octet-stream';

        return ManagedStorage::inline($path, basename($path), [
            'Content-Type' => $mimeType,
            'Content-Disposition' => 'inline; filename="'.addslashes(basename($path)).'"',
        ]);
    }
}
