<?php

namespace App\Console\Commands;

use App\Models\RoomPhoto;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

#[Signature('rooms:prune-photos {--dry-run : List orphaned photos without deleting}')]
#[Description('Remove room_photos rows whose underlying file no longer exists on the public disk')]
class PruneMissingRoomPhotos extends Command
{
    public function handle(): int
    {
        $disk = Storage::disk('public');
        $deleted = 0;

        RoomPhoto::query()->with('room')->chunkById(100, function ($photos) use ($disk, &$deleted) {
            foreach ($photos as $photo) {
                if ($disk->exists($photo->path)) {
                    continue;
                }

                $this->line("Missing: {$photo->path} (room #{$photo->room_id})");

                if (! $this->option('dry-run')) {
                    $wasPrimary = $photo->is_primary;
                    $roomId = $photo->room_id;
                    $photo->delete();
                    $deleted++;

                    if ($wasPrimary) {
                        $this->promotePrimary($roomId, $disk);
                    }
                }
            }
        });

        if ($this->option('dry-run')) {
            $this->info('Dry run complete — nothing deleted.');
        } else {
            $this->info("Pruned {$deleted} orphaned photo row(s).");
        }

        return self::SUCCESS;
    }

    private function promotePrimary(int $roomId, \Illuminate\Contracts\Filesystem\Filesystem $disk): void
    {
        $next = RoomPhoto::query()
            ->where('room_id', $roomId)
            ->get()
            ->first(fn (RoomPhoto $p) => $disk->exists($p->path));

        if ($next !== null) {
            $next->update(['is_primary' => true]);
            $next->room?->update(['photo' => $next->path]);
        } else {
            \App\Models\RentalRoom::query()->whereKey($roomId)->update(['photo' => null]);
        }
    }
}
