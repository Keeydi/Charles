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
        // Add funeral to the sacrament_type enum
        Schema::table('bookings', function (Blueprint $table) {
            $table->enum('sacrament_type', [
                'binyag',
                'first_communion',
                'confirmation',
                'confession',
                'wedding',
                'pagpapahid_ng_langis',
                'house_blessing',
                'car_blessing',
                'funeral',
            ])->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert to the previous enum values (without funeral)
        Schema::table('bookings', function (Blueprint $table) {
            $table->enum('sacrament_type', [
                'binyag',
                'first_communion',
                'confirmation',
                'confession',
                'wedding',
                'pagpapahid_ng_langis',
                'house_blessing',
                'car_blessing',
            ])->change();
        });
    }
};
