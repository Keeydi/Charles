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
        Schema::table('bookings', function (Blueprint $table) {
            // Cancellation request workflow
            $table->enum('cancellation_status', ['pending', 'approved', 'rejected'])->nullable()->after('cancellation_reason');
            $table->text('cancellation_request_reason')->nullable()->after('cancellation_status');
            $table->timestamp('cancellation_requested_at')->nullable()->after('cancellation_request_reason');
            $table->unsignedBigInteger('cancellation_requested_by')->nullable()->after('cancellation_requested_at');
            $table->timestamp('cancellation_approved_at')->nullable()->after('cancellation_requested_by');
            $table->unsignedBigInteger('cancellation_approved_by')->nullable()->after('cancellation_approved_at');
            $table->text('cancellation_approval_reason')->nullable()->after('cancellation_approved_by');

            // Add foreign keys
            $table->foreign('cancellation_requested_by')
                ->references('id')
                ->on('parishioners')
                ->onDelete('set null');

            $table->foreign('cancellation_approved_by')
                ->references('id')
                ->on('users')
                ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropForeignKey('bookings_cancellation_requested_by_foreign');
            $table->dropForeignKey('bookings_cancellation_approved_by_foreign');
            $table->dropColumn([
                'cancellation_status',
                'cancellation_request_reason',
                'cancellation_requested_at',
                'cancellation_requested_by',
                'cancellation_approved_at',
                'cancellation_approved_by',
                'cancellation_approval_reason',
            ]);
        });
    }
};
