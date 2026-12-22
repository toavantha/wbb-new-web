<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('news_items', function (Blueprint $table) {
            $table->boolean('is_archived')->default(false)->after('is_published');
        });

        DB::table('news_items')
            ->where('category', 'Announcement')
            ->update(['category' => 'Latest News']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('news_items')
            ->where('category', 'Latest News')
            ->update(['category' => 'Announcement']);

        Schema::table('news_items', function (Blueprint $table) {
            $table->dropColumn('is_archived');
        });
    }
};
