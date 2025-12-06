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
            $table->string('display_name')->nullable()->after('sacrament_type');
        });

        // Populate display_name based on sacrament_type
        $displayNames = [
            'binyag' => 'Binyag (Baptism)',
            'first_communion' => 'First Communion',
            'confirmation' => 'Confirmation',
            'confession' => 'Confession',
            'wedding' => 'Wedding',
            'pagpapahid_ng_langis' => 'Pagpapahid ng Langis',
            'house_blessing' => 'House Blessing',
            'car_blessing' => 'Car Blessing',
            'funeral' => 'Funeral',
        ];

        foreach ($displayNames as $type => $displayName) {
            \DB::table('sacrament_configs')
                ->where('sacrament_type', $type)
                ->update(['display_name' => $displayName]);
        }

        // Make display_name non-nullable after populating
        Schema::table('sacrament_configs', function (Blueprint $table) {
            $table->string('display_name')->nullable(false)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sacrament_configs', function (Blueprint $table) {
            $table->dropColumn('display_name');
        });
    }
};
