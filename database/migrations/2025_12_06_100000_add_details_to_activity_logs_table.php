<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('activity_logs', function (Blueprint $table) {
            // SQLite doesn't support AFTER clause, so we add columns without it
            if (!Schema::hasColumn('activity_logs', 'description')) {
                $table->string('description')->nullable();
            }
            if (!Schema::hasColumn('activity_logs', 'url')) {
                $table->string('url')->nullable();
            }
            if (!Schema::hasColumn('activity_logs', 'method')) {
                $table->string('method')->nullable();
            }
            if (!Schema::hasColumn('activity_logs', 'ip_address')) {
                $table->string('ip_address', 45)->nullable();
            }
            if (!Schema::hasColumn('activity_logs', 'user_agent')) {
                $table->text('user_agent')->nullable();
            }
            // Note: created_at index should already exist from the initial migration
        });
    }

    public function down(): void
    {
        Schema::table('activity_logs', function (Blueprint $table) {
            $table->dropColumn(['description', 'url', 'method', 'ip_address', 'user_agent']);
        });
    }
};

