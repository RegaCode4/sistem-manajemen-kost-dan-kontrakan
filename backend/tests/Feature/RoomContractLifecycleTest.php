<?php

use App\Events\RoomAvailabilityChanged;
use App\Models\Expense;
use App\Models\MaintenanceRequest;
use App\Models\RentalRoom;
use App\Models\TenantContract;
use App\Services\ContractService;
use App\Services\MaintenanceService;
use App\Services\RoomService;
use Illuminate\Support\Facades\Event;

it('broadcasts when room availability changes', function () {
    Event::fake([RoomAvailabilityChanged::class]);

    $room = RentalRoom::factory()->available()->create();
    app(RoomService::class)->changeStatus($room, RentalRoom::STATUS_MAINTENANCE);

    Event::assertDispatched(RoomAvailabilityChanged::class, fn ($e) => $e->room->id === $room->id);
});

it('broadcasts the exact room_id and status payload on the public channel', function () {
    $room = RentalRoom::factory()->available()->create();

    $event = new RoomAvailabilityChanged($room->fresh());

    expect($event->broadcastWith())->toBe([
        'room_id' => $room->id,
        'status' => RentalRoom::STATUS_AVAILABLE,
    ]);
    expect($event->broadcastAs())->toBe('RoomAvailabilityChanged');
    expect($event->broadcastOn()[0]->name)->toBe('rooms.availability');
});

it('does not broadcast when status is unchanged', function () {
    Event::fake([RoomAvailabilityChanged::class]);

    $room = RentalRoom::factory()->available()->create();
    app(RoomService::class)->changeStatus($room, RentalRoom::STATUS_AVAILABLE);

    Event::assertNotDispatched(RoomAvailabilityChanged::class);
});

it('occupies the room when a contract is created', function () {
    $room = RentalRoom::factory()->available()->create();

    app(ContractService::class)->create([
        'room_id' => $room->id,
        'tenant_name' => 'Andi',
        'contract_start' => now()->toDateString(),
        'contract_end' => now()->addYear()->toDateString(),
        'monthly_rent' => 1000000,
        'deposit_paid' => 1000000,
    ]);

    expect($room->fresh()->status)->toBe(RentalRoom::STATUS_OCCUPIED);
});

it('frees the room when a contract is terminated', function () {
    $room = RentalRoom::factory()->occupied()->create();
    $contract = TenantContract::factory()->create(['room_id' => $room->id]);

    app(ContractService::class)->terminate($contract);

    expect($contract->fresh()->status)->toBe(TenantContract::STATUS_TERMINATED);
    expect($room->fresh()->status)->toBe(RentalRoom::STATUS_AVAILABLE);
});

it('renews a contract by extending the end date', function () {
    $contract = TenantContract::factory()->create([
        'contract_end' => now()->addMonth()->toDateString(),
    ]);
    $originalEnd = $contract->contract_end->copy();

    app(ContractService::class)->renew($contract, 12);

    expect($contract->fresh()->contract_end->gt($originalEnd))->toBeTrue();
});

it('sets the room to maintenance when a request is opened', function () {
    $room = RentalRoom::factory()->available()->create();

    app(MaintenanceService::class)->open([
        'room_id' => $room->id,
        'title' => 'AC rusak',
        'cost' => 0,
        'reported_at' => now()->toDateString(),
    ]);

    expect($room->fresh()->status)->toBe(RentalRoom::STATUS_MAINTENANCE);
});

it('records an expense and frees the room when maintenance is done', function () {
    $room = RentalRoom::factory()->available()->create();

    $request = app(MaintenanceService::class)->open([
        'room_id' => $room->id,
        'title' => 'Ganti keran',
        'cost' => 150000,
        'reported_at' => now()->toDateString(),
    ]);

    app(MaintenanceService::class)->changeStatus($request, MaintenanceRequest::STATUS_DONE);

    expect($room->fresh()->status)->toBe(RentalRoom::STATUS_AVAILABLE);
    expect(Expense::where('category', 'Maintenance')->where('amount', 150000)->exists())->toBeTrue();
});
