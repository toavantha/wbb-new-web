<?php

namespace App\Http\Controllers;

use App\Models\ContractAward;
use App\Support\ManagedStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ContractAwardController extends Controller
{
    /**
     * Download a published contract award document.
     */
    public function download(ContractAward $contractAward): StreamedResponse|RedirectResponse
    {
        $filePath = $this->publicFilePath($contractAward);

        if ($filePath === null) {
            return back()->with('error', 'The requested contract award document is not available.');
        }

        return ManagedStorage::download($filePath, $this->downloadName($contractAward, $filePath));
    }

    /**
     * Open a published contract award document in the browser.
     */
    public function view(ContractAward $contractAward): StreamedResponse|RedirectResponse
    {
        $filePath = $this->publicFilePath($contractAward);

        if ($filePath === null) {
            return back()->with('error', 'The requested contract award document is not available.');
        }

        $extension = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
        $filename = $this->downloadName($contractAward, $filePath);

        if (in_array($extension, ['docx', 'doc', 'zip'], true)) {
            return ManagedStorage::download($filePath, $filename);
        }

        return ManagedStorage::inline(
            $filePath,
            $filename,
            [
                'Content-Type' => ManagedStorage::mimeType($filePath) ?: 'application/pdf',
                'Content-Disposition' => 'inline; filename="'.addslashes($filename).'"',
            ]
        );
    }

    private function publicFilePath(ContractAward $contractAward): ?string
    {
        abort_unless($contractAward->is_active, 404);

        if (! $contractAward->fileExists()) {
            return null;
        }

        return $contractAward->file_path;
    }

    private function downloadName(ContractAward $contractAward, string $filePath): string
    {
        $extension = pathinfo($filePath, PATHINFO_EXTENSION);

        return Str::slug($contractAward->localizedTitle()).'.'.$extension;
    }
}
