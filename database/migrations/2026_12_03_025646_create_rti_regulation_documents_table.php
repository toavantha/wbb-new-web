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
        Schema::create('rti_regulation_documents', function (Blueprint $table) {
            $table->id();
            $table->string('locale');
            $table->string('title');
            $table->string('file_path');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        $existing = DB::table('rti_documents')->where('section', 'regulations')->first();

        if ($existing === null) {
            return;
        }

        $titles = [
            'en' => 'RTI Regulations',
            'si' => 'රෙගුලාසි',
            'ta' => 'ஒழுங்குவிதிகள்',
        ];
        $columns = [
            'en' => 'file_path',
            'si' => 'file_path_si',
            'ta' => 'file_path_ta',
        ];
        $now = now();

        foreach ($columns as $locale => $column) {
            $filePath = $existing->{$column} ?? null;

            if (! is_string($filePath) || $filePath === '') {
                continue;
            }

            DB::table('rti_regulation_documents')->insert([
                'locale' => $locale,
                'title' => $titles[$locale],
                'file_path' => $filePath,
                'sort_order' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rti_regulation_documents');
    }
};
