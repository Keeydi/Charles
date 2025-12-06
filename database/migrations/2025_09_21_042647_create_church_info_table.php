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
        Schema::create('church_info', function (Blueprint $table) {
            $table->id();
            $table->string('name')->default('Our Church');
            $table->text('address')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->string('priest_name')->nullable();
            $table->text('priest_bio')->nullable();
            $table->json('carousel_images')->nullable();
            $table->text('about_us')->nullable();
            $table->text('contact_info')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('church_info');
    }
};
