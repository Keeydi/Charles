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
        Schema::create('page_settings', function (Blueprint $table) {
            $table->id();
            $table->string('page')->unique(); // 'about', 'contact', etc.
            $table->string('section')->nullable(); // section within the page
            $table->string('key'); // specific setting key
            $table->text('value')->nullable(); // setting value
            $table->string('type')->default('text'); // text, textarea, image, json, etc.
            $table->text('description')->nullable(); // admin description
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['page', 'section', 'key']);
            $table->index(['page', 'is_active']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('page_settings');
    }
};
