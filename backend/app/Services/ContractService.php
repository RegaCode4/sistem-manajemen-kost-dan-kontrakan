<?php

namespace App\Services;

use App\Models\RentalRoom;
use App\Models\TenantContract;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class ContractService
{
    public function __construct(private RoomService $rooms) {}

    /**
     * Create a contract and mark its room occupied.
     *
     * @param  array<string, mixed>  $data
     */
    public function create(array $data): TenantContract
    {
        return DB::transaction(function () use ($data) {
            $contract = TenantContract::query()->create($data);

            $this->rooms->changeStatus(
                $contract->room,
                RentalRoom::STATUS_OCCUPIED
            );

            return $contract;
        });
    }

    /**
     * Renew a contract by extending the end date by the given months.
     */
    public function renew(TenantContract $contract, int $months = 12): TenantContract
    {
        $base = $contract->contract_end->isFuture()
            ? $contract->contract_end
            : Carbon::now();

        $contract->update([
            'contract_end' => $base->copy()->addMonths($months),
            'status' => TenantContract::STATUS_ACTIVE,
        ]);

        return $contract;
    }

    /**
     * Terminate a contract and free the room.
     */
    public function terminate(TenantContract $contract): TenantContract
    {
        return DB::transaction(function () use ($contract) {
            $contract->update([
                'status' => TenantContract::STATUS_TERMINATED,
                'contract_end' => Carbon::now(),
            ]);

            $room = $contract->room;

            if ($room->status === RentalRoom::STATUS_OCCUPIED) {
                $this->rooms->changeStatus($room, RentalRoom::STATUS_AVAILABLE);
            }

            return $contract;
        });
    }
}
