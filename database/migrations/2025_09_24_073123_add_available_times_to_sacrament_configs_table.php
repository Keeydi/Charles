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
            $table->json('available_times')->nullable()->after('booking_policies');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sacrament_configs', function (Blueprint $table) {
            $table->dropColumn('available_times');
        });
    }
};
