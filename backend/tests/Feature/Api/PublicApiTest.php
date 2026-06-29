<?php

use App\Models\BookingRequest;
use App\Models\Facility;
use App\Models\RentalRoom;
use App\Models\RoomPhoto;
use App\Models\User;
use App\Notifications\BookingReceivedNotification;
use Illuminate\Support\Facades\Notification;

it('lists only available rooms with filters', function () {
    RentalRoom::factory()->available()->create(['type' => 'AC', 'monthly_price' => 1500000]);
    RentalRoom::factory()->available()->create(['type' => 'Standard', 'monthly_price' => 900000]);
    RentalRoom::factory()->occupied()->create(['type' => 'AC']);

    $response = $this->getJson('/api/rooms/available?type=AC');

    $response->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonPath('data.0.type', 'AC')
        ->assertJsonPath('data.0.status', 'available')
        ->assertJsonCount(1, 'data');
});

it('exposes exactly the contracted room fields with an absolute primary photo url', function () {
    $room = RentalRoom::factory()->available()->create();
    $facility = Facility::factory()->create();
    $room->facilityList()->attach($facility);
    RoomPhoto::factory()->primary()->create([
        'room_id' => $room->id,
        'path' => 'rooms/sample-1.jpg',
    ]);

    $response = $this->getJson('/api/rooms/available');

    $response->assertOk()
        ->assertJsonStructure([
            'data' => [
                '*' => [
                    'id', 'room_code', 'type', 'floor', 'monthly_price', 'area_m2',
                    'max_occupants', 'status', 'is_featured', 'primary_photo_url',
                    'facilities' => ['*' => ['id', 'name', 'icon']],
                ],
            ],
            'meta' => ['current_page', 'last_page', 'per_page', 'total'],
            'links' => ['first', 'last', 'prev', 'next'],
        ])
        ->assertJsonPath('data.0.primary_photo_url', 'http://localhost:8000/storage/rooms/sample-1.jpg');

    expect(array_keys($response->json('data.0')))->toEqualCanonicalizing([
        'id', 'room_code', 'type', 'floor', 'monthly_price', 'area_m2',
        'max_occupants', 'status', 'is_featured', 'primary_photo_url', 'facilities',
    ]);
});

it('returns every room regardless of status when status=all', function () {
    RentalRoom::factory()->available()->count(2)->create();
    RentalRoom::factory()->occupied()->create();
    RentalRoom::factory()->create(['status' => RentalRoom::STATUS_MAINTENANCE]);

    $this->getJson('/api/rooms/available?status=all')
        ->assertOk()
        ->assertJsonPath('meta.total', 4);
});

it('filters by an explicit non-available status', function () {
    RentalRoom::factory()->available()->create();
    RentalRoom::factory()->create(['status' => RentalRoom::STATUS_MAINTENANCE]);

    $this->getJson('/api/rooms/available?status=maintenance')
        ->assertOk()
        ->assertJsonPath('meta.total', 1)
        ->assertJsonPath('data.0.status', 'maintenance');
});

it('defaults to only available rooms when no status is given', function () {
    RentalRoom::factory()->available()->create();
    RentalRoom::factory()->occupied()->create();

    $this->getJson('/api/rooms/available')
        ->assertOk()
        ->assertJsonPath('meta.total', 1)
        ->assertJsonPath('data.0.status', 'available');
});

it('paginates available rooms with a success envelope', function () {
    RentalRoom::factory()->available()->count(3)->create();

    $this->getJson('/api/rooms/available')
        ->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonPath('meta.total', 3);
});

it('filters available rooms by price range', function () {
    RentalRoom::factory()->available()->create(['monthly_price' => 500000]);
    RentalRoom::factory()->available()->create(['monthly_price' => 2000000]);

    $response = $this->getJson('/api/rooms/available?min_price=1000000&max_price=2500000');

    $response->assertOk()->assertJsonCount(1, 'data');
});

it('shows room detail with absolute photo urls and facilities', function () {
    $room = RentalRoom::factory()->available()->create();
    $facility = Facility::factory()->create();
    $room->facilityList()->attach($facility);
    RoomPhoto::factory()->primary()->create(['room_id' => $room->id, 'path' => 'rooms/sample-1.jpg']);
    RoomPhoto::factory()->create(['room_id' => $room->id, 'path' => 'rooms/sample-2.jpg']);

    $response = $this->getJson("/api/rooms/{$room->id}")
        ->assertOk()
        ->assertJsonPath('data.id', $room->id)
        ->assertJsonPath('data.facilities.0.id', $facility->id)
        ->assertJsonPath('data.primary_photo_url', 'http://localhost:8000/storage/rooms/sample-1.jpg')
        ->assertJsonStructure([
            'data' => [
                'id', 'room_code', 'type', 'floor', 'monthly_price', 'area_m2',
                'max_occupants', 'status', 'is_featured', 'primary_photo_url', 'photos',
                'facilities' => ['*' => ['id', 'name', 'icon']],
            ],
        ]);

    $photos = $response->json('data.photos');
    expect($photos)->toBeArray()->toHaveCount(2);
    expect($photos)->each->toBeString();
    expect($photos[0])->toBe('http://localhost:8000/storage/rooms/sample-1.jpg');
});

it('returns live room occupancy stats', function () {
    RentalRoom::factory()->available()->count(3)->create();
    RentalRoom::factory()->occupied()->create();

    $this->getJson('/api/rooms/stats')
        ->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonPath('data.totalRooms', 4)
        ->assertJsonPath('data.availableRooms', 3)
        ->assertJsonPath('data.occupancyRate', 25);
});

it('returns zero stats without dividing by zero when there are no rooms', function () {
    $this->getJson('/api/rooms/stats')
        ->assertOk()
        ->assertJsonPath('data.totalRooms', 0)
        ->assertJsonPath('data.occupancyRate', 0);
});

it('returns facilities list', function () {
    Facility::factory()->count(3)->create();

    $this->getJson('/api/facilities')
        ->assertOk()
        ->assertJsonCount(3, 'data');
});

it('accepts a booking request for an available room and notifies staff', function () {
    Notification::fake();

    $room = RentalRoom::factory()->available()->create();
    User::factory()->create(['is_active' => true]);

    $response = $this->postJson('/api/booking-requests', [
        'room_id' => $room->id,
        'full_name' => 'Budi Santoso',
        'phone' => '08123456789',
        'email' => 'budi@example.com',
        'message' => 'Tertarik menyewa',
    ]);

    $response->assertCreated()->assertJsonPath('success', true);

    expect(BookingRequest::where('room_id', $room->id)->where('full_name', 'Budi Santoso')->exists())->toBeTrue();

    Notification::assertSentTo(User::first(), BookingReceivedNotification::class);
});

it('rejects a booking for an unavailable room with a structured error', function () {
    $room = RentalRoom::factory()->occupied()->create();

    $this->postJson('/api/booking-requests', [
        'room_id' => $room->id,
        'full_name' => 'Budi',
        'phone' => '0812',
    ])
        ->assertStatus(422)
        ->assertJsonPath('success', false)
        ->assertJsonStructure(['message', 'errors' => ['room_id']]);
});
