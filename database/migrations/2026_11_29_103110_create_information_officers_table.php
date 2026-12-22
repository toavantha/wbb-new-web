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
        Schema::create('information_officers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('name_si');
            $table->string('name_ta');
            $table->string('telephone');
            $table->string('mobile');
            $table->string('email');
            $table->string('photo_path');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('information_officers');
    }
};
