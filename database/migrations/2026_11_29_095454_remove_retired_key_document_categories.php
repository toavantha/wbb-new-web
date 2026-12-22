<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

return new class extends Migration
{
    /**
     * Remove publications that belonged to the retired Key Documents sections.
     */
    public function up(): void
    {
        $retiredCategories = ['Act', 'Gazette', 'Circular', 'Report'];

        $publications = DB::table('publications')
            ->whereIn('category', $retiredCategories)
            ->get(['file_path']);

        foreach ($publications as $publication) {
            if (! is_string($publication->file_path) || $publication->file_path === '') {
                continue;
            }

            if (Storage::disk('public')->exists($publication->file_path)) {
                Storage::disk('public')->delete($publication->file_path);
            }
        }

        DB::table('publications')->whereIn('category', $retiredCategories)->delete();
    }

    /**
     * Deleted publication records are not restored.
     */
    public function down(): void
    {
        //
    }
};
