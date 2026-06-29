<?php

use App\Models\RentalRoom;
use App\Services\RoomService;
use Flux\Flux;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

new #[Title('Kamar')] class extends Component {
    use WithPagination;

    #[Url]
    public string $search = '';

    #[Url]
    public string $type = '';

    #[Url]
    public string $status = '';

    #[Url]
    public string $floor = '';

    public function updating(): void
    {
        $this->resetPage();
    }

    #[Computed]
    public function rooms()
    {
        return RentalRoom::query()
            ->with('primaryPhoto')
            ->withCount('facilityList')
            ->when($this->search !== '', fn ($q) => $q->where('room_code', 'like', "%{$this->search}%"))
            ->when($this->type !== '', fn ($q) => $q->where('type', $this->type))
            ->when($this->status !== '', fn ($q) => $q->where('status', $this->status))
            ->when($this->floor !== '', fn ($q) => $q->where('floor', $this->floor))
            ->orderBy('room_code')
            ->paginate(12);
    }

    public function changeStatus(int $id, string $status): void
    {
        $room = RentalRoom::findOrFail($id);
        app(RoomService::class)->changeStatus($room, $status);
        unset($this->rooms);
        Flux::toast(variant: 'success', text: __('Status kamar diperbarui.'));
    }

    public function delete(int $id): void
    {
        RentalRoom::findOrFail($id)->delete();
        unset($this->rooms);
        Flux::toast(variant: 'success', text: __('Kamar dihapus.'));
    }

    public function rupiah(float $value): string
    {
        return 'Rp '.number_format($value, 0, ',', '.');
    }
}; ?>

<div>
    <div class="flex flex-col gap-6">
        <x-page-header :title="__('Manajemen Kamar')" :subtitle="__('Kelola kamar, foto, fasilitas & status')" icon="building-office-2">
            <x-slot:actions>
                <flux:button :href="route('rooms.create')" icon="plus" variant="primary" wire:navigate>{{ __('Tambah Kamar') }}</flux:button>
            </x-slot:actions>
        </x-page-header>

        <flux:card>
            <div class="grid gap-3 md:grid-cols-4">
                <flux:input wire:model.live.debounce.300ms="search" :placeholder="__('Cari kode kamar...')" icon="magnifying-glass" />
                <flux:select wire:model.live="type" :placeholder="__('Semua Tipe')">
                    <flux:select.option value="">{{ __('Semua Tipe') }}</flux:select.option>
                    <flux:select.option value="Standard">Standard</flux:select.option>
                    <flux:select.option value="AC">AC</flux:select.option>
                    <flux:select.option value="En-Suite">En-Suite</flux:select.option>
                </flux:select>
                <flux:select wire:model.live="status" :placeholder="__('Semua Status')">
                    <flux:select.option value="">{{ __('Semua Status') }}</flux:select.option>
                    <flux:select.option value="available">{{ __('Kosong') }}</flux:select.option>
                    <flux:select.option value="occupied">{{ __('Terisi') }}</flux:select.option>
                    <flux:select.option value="maintenance">{{ __('Maintenance') }}</flux:select.option>
                </flux:select>
                <flux:input wire:model.live="floor" type="number" :placeholder="__('Lantai')" />
            </div>
        </flux:card>

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($this->rooms as $room)
                <flux:card class="flex flex-col gap-3 transition-shadow duration-200 hover:shadow-md">
                    <div class="flex aspect-video items-center justify-center overflow-hidden rounded-lg bg-zinc-100 dark:bg-zinc-700">
                        @if ($room->primaryPhoto)
                            <img src="{{ Storage::url($room->primaryPhoto->path) }}" alt="{{ __('Foto kamar') }} {{ $room->room_code }}" loading="lazy" class="h-full w-full object-cover transition-transform duration-300 hover:scale-105" />
                        @else
                            <flux:icon name="photo" class="text-zinc-400" />
                        @endif
                    </div>
                    <div class="flex items-center justify-between">
                        <flux:heading size="lg">{{ $room->room_code }}</flux:heading>
                        @if ($room->is_featured)
                            <flux:badge size="sm" color="yellow" icon="star">{{ __('Unggulan') }}</flux:badge>
                        @endif
                    </div>
                    <flux:text class="text-sm">{{ $room->type }} · {{ __('Lantai') }} {{ $room->floor }} · {{ $room->facility_list_count }} {{ __('fasilitas') }}</flux:text>
                    <flux:heading>{{ $this->rupiah((float) $room->monthly_price) }}<span class="text-sm font-normal text-zinc-500">/{{ __('bln') }}</span></flux:heading>

                    <div class="flex items-center gap-2">
                        @php($statusColor = ['available' => 'green', 'occupied' => 'blue', 'maintenance' => 'amber'][$room->status])
                        <flux:badge size="sm" :color="$statusColor">{{ ['available' => 'Kosong', 'occupied' => 'Terisi', 'maintenance' => 'Maintenance'][$room->status] }}</flux:badge>
                    </div>

                    <div class="mt-auto flex items-center gap-2">
                        <flux:button size="sm" :href="route('rooms.show', $room)" icon="eye" wire:navigate>{{ __('Lihat') }}</flux:button>
                        <flux:button size="sm" :href="route('rooms.edit', $room)" icon="pencil" wire:navigate>{{ __('Edit') }}</flux:button>
                        <flux:dropdown>
                            <flux:button size="sm" icon="ellipsis-horizontal" />
                            <flux:menu>
                                <flux:menu.item wire:click="changeStatus({{ $room->id }}, 'available')">{{ __('Set Kosong') }}</flux:menu.item>
                                <flux:menu.item wire:click="changeStatus({{ $room->id }}, 'maintenance')">{{ __('Set Maintenance') }}</flux:menu.item>
                                <flux:menu.separator />
                                <flux:menu.item variant="danger" wire:click="delete({{ $room->id }})" wire:confirm="{{ __('Hapus kamar ini?') }}">{{ __('Hapus') }}</flux:menu.item>
                            </flux:menu>
                        </flux:dropdown>
                    </div>
                </flux:card>
            @empty
                <flux:card class="col-span-full">
                    <x-empty-state icon="building-office-2" :title="__('Belum ada kamar')" :message="__('Tidak ada kamar yang cocok dengan filter. Coba ubah filter atau tambah kamar baru.')">
                        <x-slot:action>
                            <flux:button :href="route('rooms.create')" icon="plus" variant="primary" size="sm" wire:navigate>{{ __('Tambah Kamar') }}</flux:button>
                        </x-slot:action>
                    </x-empty-state>
                </flux:card>
            @endforelse
        </div>

        <div>{{ $this->rooms->links() }}</div>
    </div>
</div>
