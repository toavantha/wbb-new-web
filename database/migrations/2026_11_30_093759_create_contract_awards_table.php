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
        Schema::create('contract_awards', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('title_si')->nullable();
            $table->string('title_ta')->nullable();
            $table->date('published_date');
            $table->string('file_path');
            $table->string('file_size')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index('published_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contract_awards');
    }
};
