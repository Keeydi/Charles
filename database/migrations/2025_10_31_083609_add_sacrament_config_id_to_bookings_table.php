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
            // Add the new sacrament_config_id column (nullable initially for data migration)
            $table->unsignedBigInteger('sacrament_config_id')->nullable()->after('parishioner_id');

            // Add foreign key constraint
            $table->foreign('sacrament_config_id')
                ->references('id')
                ->on('sacrament_configs')
                ->onDelete('restrict');
        });

        // Migrate existing data from sacrament_type to sacrament_config_id
        $this->migrateExistingData();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropForeign(['sacrament_config_id']);
            $table->dropColumn('sacrament_config_id');
        });
    }

    /**
     * Migrate existing booking data from sacrament_type string to sacrament_config_id foreign key
     */
    private function migrateExistingData(): void
    {
        $bookings = \DB::table('bookings')->get();

        foreach ($bookings as $booking) {
            // Find the matching sacrament config by type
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
};
