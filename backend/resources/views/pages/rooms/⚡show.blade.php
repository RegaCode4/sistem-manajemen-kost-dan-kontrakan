<?php

use App\Models\RentalRoom;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Detail Kamar')] class extends Component {
    public RentalRoom $room;

    public function mount(RentalRoom $room): void
    {
        $this->room = $room->load(['photos', 'facilityList', 'contracts' => fn ($q) => $q->latest('contract_start'), 'maintenanceRequests' => fn ($q) => $q->latest('reported_at')]);
    }

    public function rupiah(float $value): string
    {
        return 'Rp '.number_format($value, 0, ',', '.');
    }
}; ?>

<div>
    <div class="flex flex-col gap-6">
        <x-page-header :title="__('Kamar') . ' ' . $room->room_code" :subtitle="$room->type . ' · ' . __('Lantai') . ' ' . $room->floor" icon="building-office-2">
            <x-slot:actions>
                <flux:button :href="route('rooms.edit', $room)" icon="pencil" wire:navigate>{{ __('Edit') }}</flux:button>
                <flux:button :href="route('rooms.index')" variant="ghost" wire:navigate>{{ __('Kembali') }}</flux:button>
            </x-slot:actions>
        </x-page-header>

        <div class="grid gap-6 lg:grid-cols-3">
            <div class="lg:col-span-2">
                <flux:card>
                    @if ($room->photos->isNotEmpty())
                        <div class="grid grid-cols-2 gap-3 sm:grid-cols-3">
                            @foreach ($room->photos as $photo)
                                <img src="{{ Storage::url($photo->path) }}" class="aspect-square w-full rounded-lg object-cover" />
                            @endforeach
                        </div>
                    @else
                        <div class="flex aspect-video items-center justify-center rounded-lg bg-zinc-100 dark:bg-zinc-700">
                            <flux:icon name="photo" class="text-zinc-400" />
                        </div>
                    @endif
                </flux:card>
            </div>

            <flux:card class="flex flex-col gap-3">
                @php($statusColor = ['available' => 'green', 'occupied' => 'blue', 'maintenance' => 'amber'][$room->status])
                <flux:badge :color="$statusColor">{{ ['available' => 'Kosong', 'occupied' => 'Terisi', 'maintenance' => 'Maintenance'][$room->status] }}</flux:badge>
                <flux:heading size="lg">{{ $this->rupiah((float) $room->monthly_price) }}<span class="text-sm font-normal text-zinc-500">/{{ __('bln') }}</span></flux:heading>
                <flux:text>{{ __('Tipe') }}: {{ $room->type }}</flux:text>
                <flux:text>{{ __('Lantai') }}: {{ $room->floor }}</flux:text>
                <flux:text>{{ __('Luas') }}: {{ $room->area_m2 ?? '-' }} m²</flux:text>
                <flux:text>{{ __('Maks. Penghuni') }}: {{ $room->max_occupants }}</flux:text>
                <flux:separator />
                <flux:text class="font-medium">{{ __('Fasilitas') }}</flux:text>
                <div class="flex flex-wrap gap-1">
                    @forelse ($room->facilityList as $facility)
                        <flux:badge size="sm">{{ $facility->name }}</flux:badge>
                    @empty
                        <flux:text class="text-sm text-zinc-500">{{ __('Belum ada fasilitas.') }}</flux:text>
                    @endforelse
                </div>
            </flux:card>
        </div>

        <flux:card>
            <flux:heading size="lg" class="mb-3">{{ __('Riwayat Kontrak') }}</flux:heading>
            <div class="overflow-x-auto"><flux:table>
                <flux:table.columns>
                    <flux:table.column>{{ __('Penyewa') }}</flux:table.column>
                    <flux:table.column>{{ __('Mulai') }}</flux:table.column>
                    <flux:table.column>{{ __('Berakhir') }}</flux:table.column>
                    <flux:table.column>{{ __('Status') }}</flux:table.column>
                    <flux:table.column></flux:table.column>
                </flux:table.columns>
                <flux:table.rows>
                    @forelse ($room->contracts as $contract)
                        <flux:table.row>
                            <flux:table.cell>{{ $contract->tenant_name }}</flux:table.cell>
                            <flux:table.cell>{{ $contract->contract_start->format('d M Y') }}</flux:table.cell>
                            <flux:table.cell>{{ $contract->contract_end->format('d M Y') }}</flux:table.cell>
                            <flux:table.cell><flux:badge size="sm">{{ $contract->status }}</flux:badge></flux:table.cell>
                            <flux:table.cell><flux:button size="xs" :href="route('contracts.show', $contract)" wire:navigate>{{ __('Lihat') }}</flux:button></flux:table.cell>
                        </flux:table.row>
                    @empty
                        <flux:table.row>
                            <flux:table.cell colspan="5">{{ __('Belum ada kontrak.') }}</flux:table.cell>
                        </flux:table.row>
                    @endforelse
                </flux:table.rows>
            </flux:table></div>
        </flux:card>
    </div>
</div>
