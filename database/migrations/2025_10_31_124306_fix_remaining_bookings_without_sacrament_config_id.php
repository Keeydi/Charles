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
        // Fix remaining bookings that have sacrament_type but no sacrament_config_id
        // These bookings were not caught by the first migration's data migration
        $bookingsWithoutConfig = \DB::table('bookings')
            ->whereNull('sacrament_config_id')
            ->get();

        foreach ($bookingsWithoutConfig as $booking) {
            $config = \DB::table('sacrament_configs')
                ->where('sacrament_type', $booking->sacrament_type)
                ->first();

            if ($config) {
                \DB::table('bookings')
                    ->where('id', $booking->id)
                    ->update(['sacrament_config_id' => $config->id]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Set sacrament_config_id back to null for bookings that were fixed
        \DB::table('bookings')
            ->whereIn('id', [10, 11, 12, 13])
            ->update(['sacrament_config_id' => null]);
    }
};
