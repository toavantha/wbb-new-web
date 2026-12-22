<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('legal_pages', function (Blueprint $table) {
            $table->string('title_si')->nullable()->change();
            $table->string('title_ta')->nullable()->change();
            $table->longText('body_si')->nullable()->change();
            $table->longText('body_ta')->nullable()->change();
        });

        Schema::table('information_officers', function (Blueprint $table) {
            $table->string('name_si')->nullable()->change();
            $table->string('name_ta')->nullable()->change();
        });

        Schema::table('faqs', function (Blueprint $table) {
            $table->text('question_si')->nullable()->change();
            $table->text('question_ta')->nullable()->change();
            $table->text('answer_si')->nullable()->change();
            $table->text('answer_ta')->nullable()->change();
        });

        Schema::table('newsletters', function (Blueprint $table) {
            $table->string('title_si')->nullable()->change();
            $table->string('title_ta')->nullable()->change();
            $table->text('description_si')->nullable()->change();
            $table->text('description_ta')->nullable()->change();
        });

        Schema::table('events', function (Blueprint $table) {
            $table->string('name_si')->nullable()->change();
            $table->string('name_ta')->nullable()->change();
            $table->string('venue_si')->nullable()->change();
            $table->string('venue_ta')->nullable()->change();
            $table->text('description_si')->nullable()->change();
            $table->text('description_ta')->nullable()->change();
        });

        Schema::table('important_notices', function (Blueprint $table) {
            $table->text('message_si')->nullable()->change();
            $table->text('message_ta')->nullable()->change();
        });

        Schema::table('contact_information', function (Blueprint $table) {
            $table->string('hotline_hours_si')->nullable()->change();
            $table->string('hotline_hours_ta')->nullable()->change();
        });

        Schema::table('government_affiliations', function (Blueprint $table) {
            $table->string('name_si')->nullable()->change();
            $table->string('name_ta')->nullable()->change();
            $table->string('title_si')->nullable()->change();
            $table->string('title_ta')->nullable()->change();
            $table->string('ministry_si')->nullable()->change();
            $table->string('ministry_ta')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('legal_pages', function (Blueprint $table) {
            $table->string('title_si')->nullable(false)->change();
            $table->string('title_ta')->nullable(false)->change();
            $table->longText('body_si')->nullable(false)->change();
            $table->longText('body_ta')->nullable(false)->change();
        });

        Schema::table('information_officers', function (Blueprint $table) {
            $table->string('name_si')->nullable(false)->change();
            $table->string('name_ta')->nullable(false)->change();
        });

        Schema::table('faqs', function (Blueprint $table) {
            $table->text('question_si')->nullable(false)->change();
            $table->text('question_ta')->nullable(false)->change();
            $table->text('answer_si')->nullable(false)->change();
            $table->text('answer_ta')->nullable(false)->change();
        });

        Schema::table('newsletters', function (Blueprint $table) {
            $table->string('title_si')->nullable(false)->change();
            $table->string('title_ta')->nullable(false)->change();
            $table->text('description_si')->nullable(false)->change();
            $table->text('description_ta')->nullable(false)->change();
        });

        Schema::table('events', function (Blueprint $table) {
            $table->string('name_si')->nullable(false)->change();
            $table->string('name_ta')->nullable(false)->change();
            $table->string('venue_si')->nullable(false)->change();
            $table->string('venue_ta')->nullable(false)->change();
            $table->text('description_si')->nullable(false)->change();
            $table->text('description_ta')->nullable(false)->change();
        });

        Schema::table('important_notices', function (Blueprint $table) {
            $table->text('message_si')->nullable(false)->change();
            $table->text('message_ta')->nullable(false)->change();
        });

        Schema::table('contact_information', function (Blueprint $table) {
            $table->string('hotline_hours_si')->nullable(false)->change();
            $table->string('hotline_hours_ta')->nullable(false)->change();
        });

        Schema::table('government_affiliations', function (Blueprint $table) {
            $table->string('name_si')->nullable(false)->change();
            $table->string('name_ta')->nullable(false)->change();
            $table->string('title_si')->nullable(false)->change();
            $table->string('title_ta')->nullable(false)->change();
            $table->string('ministry_si')->nullable(false)->change();
            $table->string('ministry_ta')->nullable(false)->change();
        });
    }
};
