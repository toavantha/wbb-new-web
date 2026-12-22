<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('welfare_schemes', function (Blueprint $table) {
            $table->string('slug')->nullable();
        });

        $usedSlugs = [];

        foreach (DB::table('welfare_schemes')->orderBy('id')->get() as $scheme) {
            $content = is_string($scheme->content)
                ? json_decode($scheme->content, true, 512, JSON_THROW_ON_ERROR)
                : (array) $scheme->content;
            $slug = $this->uniqueSlug((string) ($content['en']['name'] ?? ''), $usedSlugs);
            $usedSlugs[$slug] = true;

            DB::table('welfare_schemes')->where('id', $scheme->id)->update(['slug' => $slug]);
        }

        Schema::table('welfare_schemes', function (Blueprint $table) {
            $table->string('slug')->nullable(false)->change();
            $table->unique('slug');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('welfare_schemes', function (Blueprint $table) {
            $table->dropColumn('slug');
        });
    }

    /**
     * @param  array<string, true>  $usedSlugs
     */
    private function uniqueSlug(string $name, array $usedSlugs): string
    {
        $baseSlug = Str::slug($name);
        $baseSlug = $baseSlug !== '' ? $baseSlug : 'scheme';
        $slug = $baseSlug;
        $suffix = 2;

        while (isset($usedSlugs[$slug])) {
            $slug = $baseSlug.'-'.$suffix;
            $suffix++;
        }

        return $slug;
    }
};
