<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\RoomDetailResource;
use App\Http\Resources\RoomResource;
use App\Models\RentalRoom;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    /**
     * GET /api/rooms/available
     * Filters: type, min_price, max_price, floor, facilities[], sort, q
     */
    public function available(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'type' => ['nullable', 'in:Standard,AC,En-Suite'],
            'min_price' => ['nullable', 'numeric', 'min:0'],
            'max_price' => ['nullable', 'numeric', 'min:0'],
            'floor' => ['nullable', 'integer'],
            'facilities' => ['nullable', 'array'],
            'facilities.*' => ['integer'],
            'q' => ['nullable', 'string'],
            'sort' => ['nullable', 'in:price_asc,price_desc,newest'],
            'status' => ['nullable', 'in:available,occupied,maintenance,all'],
        ]);

        $status = $validated['status'] ?? RentalRoom::STATUS_AVAILABLE;

        $query = RentalRoom::query()
            ->with(['primaryPhoto', 'facilityList'])
            ->when($status !== 'all', fn ($q) => $q->where('status', $status))
            ->when($validated['type'] ?? null, fn ($q, $v) => $q->where('type', $v))
            ->when($validated['min_price'] ?? null, fn ($q, $v) => $q->where('monthly_price', '>=', $v))
            ->when($validated['max_price'] ?? null, fn ($q, $v) => $q->where('monthly_price', '<=', $v))
            ->when($validated['floor'] ?? null, fn ($q, $v) => $q->where('floor', $v))
            ->when($validated['q'] ?? null, fn ($q, $v) => $q->where('room_code', 'like', "%{$v}%"))
            ->when($validated['facilities'] ?? null, function ($q, $facilities) {
                foreach ($facilities as $facilityId) {
                    $q->whereHas('facilityList', fn ($f) => $f->where('facilities.id', $facilityId));
                }
            });

        match ($validated['sort'] ?? 'newest') {
            'price_asc' => $query->orderBy('monthly_price'),
            'price_desc' => $query->orderByDesc('monthly_price'),
            default => $query->latest('updated_at'),
        };

        $rooms = $query->paginate(min((int) $request->integer('per_page', 12), 50));

        return RoomResource::collection($rooms)
            ->additional(['success' => true])
            ->response();
    }

    /**
     * GET /api/rooms/stats
     * Live occupancy counters for the landing page hero.
     */
    public function stats(): JsonResponse
    {
        $counts = RentalRoom::query()
            ->selectRaw('count(*) as total')
            ->selectRaw('sum(case when status = ? then 1 else 0 end) as available', [RentalRoom::STATUS_AVAILABLE])
            ->first();

        $total = (int) ($counts->total ?? 0);
        $available = (int) ($counts->available ?? 0);
        $occupancyRate = $total > 0 ? (int) round((($total - $available) / $total) * 100) : 0;

        return response()->json([
            'success' => true,
            'data' => [
                'totalRooms' => $total,
                'availableRooms' => $available,
                'occupancyRate' => $occupancyRate,
            ],
        ]);
    }

    /**
     * GET /api/rooms/{id}
     */
    public function show(RentalRoom $room): JsonResponse
    {
        $room->load([
            'primaryPhoto',
            'photos' => fn ($query) => $query->orderByDesc('is_primary')->orderBy('id'),
            'facilityList' => fn ($query) => $query->orderBy('name'),
        ]);

        return response()->json([
            'success' => true,
            'data' => new RoomDetailResource($room),
        ]);
    }
}
