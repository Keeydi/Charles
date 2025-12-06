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
        Schema::create('sacrament_configs', function (Blueprint $table) {
            $table->id();
            $table->enum('sacrament_type', [
                'binyag', 'first_communion', 'confirmation',
                'confession', 'wedding', 'pagpapahid_ng_langis',
            ])->unique();
            $table->json('pricing')->nullable(); // Different pricing structures
            $table->json('required_documents')->nullable(); // Required documents array
            $table->text('description')->nullable();
            $table->json('booking_policies')->nullable(); // Cancellation/reschedule policies
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index('sacrament_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sacrament_configs');
    }
};
