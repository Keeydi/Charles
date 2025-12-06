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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parishioner_id')->constrained('parishioners')->onDelete('cascade');
            $table->enum('sacrament_type', [
                'binyag', 'first_communion', 'confirmation',
                'confession', 'wedding', 'pagpapahid_ng_langis',
            ]);
            $table->date('requested_date');
            $table->string('time_slot')->nullable();
            $table->integer('number_of_people')->default(1);
            $table->json('requirements_uploaded')->nullable(); // File paths
            $table->json('sponsors')->nullable(); // Sponsor information
            $table->enum('status', [
                'pending', 'accepted', 'rejected', 'cancelled', 'rescheduled',
            ])->default('pending');
            $table->enum('payment_status', ['unpaid', 'paid_on_site'])->default('unpaid');
            $table->string('onsite_receipt_number')->nullable();
            $table->decimal('amount', 10, 2)->nullable();
            $table->text('notes')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->text('cancellation_reason')->nullable();
            $table->timestamp('request_date')->nullable();
            $table->timestamp('processed_at')->nullable();
            $table->foreignId('processed_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('archived_at')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('updated_by')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('archived_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();

            $table->index(['parishioner_id', 'status']);
            $table->index(['sacrament_type', 'status']);
            $table->index(['requested_date', 'status']);
            $table->index('payment_status');
            $table->index('archived_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
