<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\FacilityResource;
use App\Models\Facility;
use Illuminate\Http\JsonResponse;

class FacilityController extends Controller
{
    /**
     * GET /api/facilities
     */
    public function index(): JsonResponse
    {
        $facilities = Facility::query()->orderBy('name')->get();

        return response()->json([
            'success' => true,
            'data' => FacilityResource::collection($facilities),
        ]);
    }
}
