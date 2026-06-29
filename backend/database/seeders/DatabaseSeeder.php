<?php

namespace Database\Seeders;

use App\Models\BookingRequest;
use App\Models\Expense;
use App\Models\Facility;
use App\Models\Invoice;
use App\Models\MaintenanceRequest;
use App\Models\Payment;
use App\Models\RentalRoom;
use App\Models\RoomPhoto;
use App\Models\Setting;
use App\Models\TenantContract;
use App\Models\TenantRating;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->seedUsers();
        $this->seedSettings();
        $this->seedSamplePhotos();
        $facilities = $this->seedFacilities();
        $rooms = $this->seedRooms($facilities);
        $this->seedContractsAndFinance($rooms);
        $this->seedMaintenance($rooms);
        $this->seedBookings($rooms);
    }

    private function seedUsers(): void
    {
        User::factory()->owner()->create([
            'name' => 'Pemilik Kos',
            'email' => 'owner@kost.test',
        ]);

        User::factory()->admin()->create([
            'name' => 'Admin Operasional',
            'email' => 'admin@kost.test',
        ]);
    }

    private function seedSettings(): void
    {
        foreach (Setting::DEFAULTS as $key => $value) {
            Setting::query()->updateOrCreate(['key' => $key], ['value' => $value]);
        }
    }

    /**
     * Generate placeholder room images on the public disk so the seeded photo
     * paths (rooms/sample-1.jpg ... sample-5.jpg) resolve to real files.
     */
    private function seedSamplePhotos(): void
    {
        $disk = Storage::disk('public');
        $palette = [
            1 => [120, 144, 156],
            2 => [96, 125, 139],
            3 => [69, 90, 100],
            4 => [84, 110, 122],
            5 => [55, 71, 79],
        ];

        foreach ($palette as $index => [$r, $g, $b]) {
            $path = "rooms/sample-{$index}.jpg";

            if ($disk->exists($path)) {
                continue;
            }

            $image = imagecreatetruecolor(800, 600);
            imagefill($image, 0, 0, imagecolorallocate($image, $r, $g, $b));

            $textColor = imagecolorallocate($image, 236, 239, 241);
            imagestring($image, 5, 330, 285, "Kamar {$index}", $textColor);

            ob_start();
            imagejpeg($image, null, 80);
            $disk->put($path, (string) ob_get_clean());
            imagedestroy($image);
        }
    }

    /**
     * @return Collection<int, Facility>
     */
    private function seedFacilities()
    {
        $items = [
            ['name' => 'WiFi', 'icon' => 'wifi'],
            ['name' => 'AC', 'icon' => 'snowflake'],
            ['name' => 'Kamar Mandi Dalam', 'icon' => 'home'],
            ['name' => 'Kasur', 'icon' => 'home'],
            ['name' => 'Lemari', 'icon' => 'archive-box'],
            ['name' => 'Meja Belajar', 'icon' => 'pencil'],
            ['name' => 'Dapur Bersama', 'icon' => 'fire'],
            ['name' => 'Parkir Motor', 'icon' => 'truck'],
            ['name' => 'Air Panas', 'icon' => 'bolt'],
            ['name' => 'TV Kabel', 'icon' => 'tv'],
        ];

        return collect($items)->map(fn ($item) => Facility::query()->create($item));
    }

    /**
     * @param  Collection<int, Facility>  $facilities
     * @return Collection<int, RentalRoom>
     */
    private function seedRooms($facilities)
    {
        $rooms = collect();

        for ($floor = 1; $floor <= 3; $floor++) {
            for ($n = 1; $n <= 6; $n++) {
                $code = sprintf('K-%d%02d', $floor, $n);
                $room = RentalRoom::factory()->create([
                    'room_code' => $code,
                    'floor' => $floor,
                ]);

                $room->facilityList()->attach(
                    $facilities->random(rand(2, 5))->pluck('id')->all()
                );

                RoomPhoto::factory()->primary()->create(['room_id' => $room->id]);
                RoomPhoto::factory()->count(2)->create(['room_id' => $room->id]);

                $rooms->push($room);
            }
        }

        return $rooms;
    }

    /**
     * @param  Collection<int, RentalRoom>  $rooms
     */
    private function seedContractsAndFinance($rooms): void
    {
        $admin = User::query()->where('role', User::ROLE_ADMIN)->first();

        $occupiedRooms = $rooms->where('status', RentalRoom::STATUS_OCCUPIED);

        foreach ($occupiedRooms as $room) {
            $contract = TenantContract::factory()->create([
                'room_id' => $room->id,
                'monthly_rent' => $room->monthly_price,
                'deposit_paid' => $room->monthly_price,
            ]);

            for ($i = 5; $i >= 0; $i--) {
                $period = Carbon::now()->subMonths($i)->startOfMonth();
                $isPaid = $i > 0;

                $invoice = Invoice::factory()->create([
                    'contract_id' => $contract->id,
                    'invoice_number' => 'INV-'.$period->format('Ym').'-'.$contract->id,
                    'period_month' => $period->toDateString(),
                    'amount' => $contract->monthly_rent,
                    'late_fee' => 0,
                    'due_date' => $period->copy()->day(5)->toDateString(),
                    'status' => $isPaid ? Invoice::STATUS_PAID : Invoice::STATUS_UNPAID,
                ]);

                if ($isPaid) {
                    Payment::factory()->create([
                        'invoice_id' => $invoice->id,
                        'amount' => $invoice->amount,
                        'paid_at' => $period->copy()->day(rand(1, 5))->toDateString(),
                        'verified_by' => $admin?->id,
                    ]);
                }
            }

            TenantRating::factory()->create(['contract_id' => $contract->id]);
        }

        // Some contracts nearing end for reminder testing.
        $endingRoom = $rooms->where('status', RentalRoom::STATUS_OCCUPIED)->first();
        if ($endingRoom) {
            TenantContract::factory()->ending()->create([
                'room_id' => $endingRoom->id,
                'monthly_rent' => $endingRoom->monthly_price,
            ]);
        }

        Expense::factory()->count(20)->create();
    }

    /**
     * @param  Collection<int, RentalRoom>  $rooms
     */
    private function seedMaintenance($rooms): void
    {
        $maintenanceRooms = $rooms->where('status', RentalRoom::STATUS_MAINTENANCE);

        foreach ($maintenanceRooms as $room) {
            MaintenanceRequest::factory()->create([
                'room_id' => $room->id,
                'status' => MaintenanceRequest::STATUS_IN_PROGRESS,
            ]);
        }

        MaintenanceRequest::factory()->count(5)->create([
            'room_id' => $rooms->random()->id,
        ]);
    }

    /**
     * @param  Collection<int, RentalRoom>  $rooms
     */
    private function seedBookings($rooms): void
    {
        $availableRooms = $rooms->where('status', RentalRoom::STATUS_AVAILABLE);

        foreach ($availableRooms->take(5) as $room) {
            BookingRequest::factory()->create(['room_id' => $room->id]);
        }
    }
}
