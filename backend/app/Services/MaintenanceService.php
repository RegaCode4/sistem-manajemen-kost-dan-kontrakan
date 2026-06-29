<?php

namespace App\Services;

use App\Models\Expense;
use App\Models\MaintenanceRequest;
use App\Models\RentalRoom;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class MaintenanceService
{
    public function __construct(private RoomService $rooms) {}

    /**
     * Create a maintenance request and put the room into maintenance status.
     *
     * @param  array<string, mixed>  $data
     */
    public function open(array $data): MaintenanceRequest
    {
        return DB::transaction(function () use ($data) {
            $request = MaintenanceRequest::query()->create($data);

            $this->rooms->changeStatus($request->room, RentalRoom::STATUS_MAINTENANCE);

            return $request;
        });
    }

    /**
     * Transition a request status. When marked done, record the cost as an
     * expense and free the room if it is not occupied.
     */
    public function changeStatus(MaintenanceRequest $request, string $status): MaintenanceRequest
    {
        return DB::transaction(function () use ($request, $status) {
            $wasDone = $request->status === MaintenanceRequest::STATUS_DONE;

            $request->update([
                'status' => $status,
                'resolved_at' => $status === MaintenanceRequest::STATUS_DONE ? Carbon::now() : null,
            ]);

            if ($status === MaintenanceRequest::STATUS_DONE && ! $wasDone) {
                $this->recordExpense($request);

                if ($request->room->status === RentalRoom::STATUS_MAINTENANCE) {
                    $this->rooms->changeStatus($request->room, RentalRoom::STATUS_AVAILABLE);
                }
            }

            return $request;
        });
    }

    private function recordExpense(MaintenanceRequest $request): void
    {
        if ((float) $request->cost <= 0) {
            return;
        }

        $alreadyRecorded = Expense::query()
            ->where('source_type', $request->getMorphClass())
            ->where('source_id', $request->id)
            ->exists();

        if ($alreadyRecorded) {
            return;
        }

        $request->expenses()->create([
            'room_id' => $request->room_id,
            'category' => 'Maintenance',
            'description' => $request->title,
            'amount' => $request->cost,
            'spent_at' => Carbon::now()->toDateString(),
        ]);
    }
}
