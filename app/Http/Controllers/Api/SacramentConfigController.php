<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SacramentConfig;
use Illuminate\Http\JsonResponse;

class SacramentConfigController extends Controller
{
    /**
     * Get sacrament configuration for calendar date picker
     */
    public function show(string $id): JsonResponse
    {
        $config = SacramentConfig::find($id);

        if (! $config) {
            return response()->json(['error' => 'Sacrament config not found'], 404);
        }

        return response()->json([
            'id' => $config->id,
            'sacrament_type' => $config->sacrament_type,
            'display_name' => $config->sacrament_display_name,
            'booking_policies' => $config->booking_policies ?? [],
            'available_times' => $config->available_times ?? [],
            'allowed_days' => $config->booking_policies['allowed_days'] ?? [],
        ]);
    }
}
