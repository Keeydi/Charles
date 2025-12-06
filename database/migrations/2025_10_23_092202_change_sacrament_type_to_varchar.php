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
            // Change sacrament_type from enum to varchar to allow custom values
            $table->string('sacrament_type', 255)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sacrament_configs', function (Blueprint $table) {
            // Revert back to enum if needed
            $table->enum('sacrament_type', [
                'binyag',
                'first_communion',
                'confirmation',
                'confession',
                'wedding',
                'pagpapahid_ng_langis',
            ])->change();
        });
    }
};
