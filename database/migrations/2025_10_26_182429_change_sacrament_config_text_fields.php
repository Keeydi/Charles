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
        Schema::table('sacrament_configs', function (Blueprint $table) {
            // Change required_documents from json to longText to support HTML content from RichEditor
            $table->longText('required_documents')->nullable()->change();
            // Change booking_policies from json to text to support plain text from Textarea
            $table->text('booking_policies')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sacrament_configs', function (Blueprint $table) {
            // Revert back to json
            $table->json('required_documents')->nullable()->change();
            $table->json('booking_policies')->nullable()->change();
        });
    }
};
