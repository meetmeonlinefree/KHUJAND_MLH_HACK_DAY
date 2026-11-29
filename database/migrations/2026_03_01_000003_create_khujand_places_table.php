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
        Schema::create('khujand_places', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('category')->index();
            $table->string('illustration_key', 40)->default('education');
            $table->text('description');
            $table->string('age_range', 64);
            $table->string('address');
            $table->string('phone')->nullable();
            $table->string('schedule');
            $table->string('website')->nullable();
            $table->string('source_url')->nullable();
            $table->string('logo_url')->nullable();
            $table->string('logo_domain')->nullable();
            $table->string('verification_note')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('khujand_places');
    }
};
