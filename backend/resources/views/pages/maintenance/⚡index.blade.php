<?php

use App\Models\MaintenanceRequest;
use App\Models\RentalRoom;
use App\Services\MaintenanceService;
use Flux\Flux;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

new #[Title('Maintenance')] class extends Component {
    use WithPagination;

    #[Url]
    public string $status = '';

    public ?int $room_id = null;
    public string $title = '';
    public ?string $description = null;
    public string $cost = '0';
    public string $reported_at = '';

    public function mount(): void
    {
        $this->reported_at = now()->toDateString();
    }

    #[Computed]
    public function requests()
    {
        return MaintenanceRequest::query()
            ->with('room')
            ->when($this->status !== '', fn ($q) => $q->where('status', $this->status))
            ->latest('reported_at')
            ->paginate(15);
    }

    #[Computed]
    public function rooms()
    {
        return RentalRoom::query()->orderBy('room_code')->get();
    }

    public function save(): void
    {
        $validated = $this->validate([
            'room_id' => ['required', 'exists:rental_rooms,id'],
            'title' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'cost' => ['required', 'numeric', 'min:0'],
            'reported_at' => ['required', 'date'],
        ]);

        app(MaintenanceService::class)->open($validated);
        $this->reset(['room_id', 'title', 'description', 'cost']);
        $this->reported_at = now()->toDateString();
        unset($this->requests);
        Flux::toast(variant: 'success', text: __('Permintaan maintenance dibuat & kamar di-set maintenance.'));
    }

    public function setStatus(int $id, string $status): void
    {
        $request = MaintenanceRequest::findOrFail($id);
        app(MaintenanceService::class)->changeStatus($request, $status);
        unset($this->requests);
        Flux::toast(variant: 'success', text: __('Status diperbarui.'));
    }

    public function updateCost(int $id, string $cost): void
    {
        MaintenanceRequest::findOrFail($id)->update(['cost' => (float) $cost]);
        unset($this->requests);
    }

    public function rupiah(float $value): string
    {
        return 'Rp '.number_format($value, 0, ',', '.');
    }
}; ?>

<div>
    <div class="flex flex-col gap-6">
        <x-page-header :title="__('Maintenance')" :subtitle="__('Permintaan perbaikan per kamar')" icon="wrench-screwdriver" />

        <flux:card>
            <flux:heading size="lg" class="mb-3">{{ __('Buat Permintaan') }}</flux:heading>
            <form wire:submit="save" class="grid gap-3 md:grid-cols-5">
                <flux:select wire:model="room_id" :placeholder="__('Kamar')" required>
                    @foreach ($this->rooms as $room)
                        <flux:select.option value="{{ $room->id }}">{{ $room->room_code }}</flux:select.option>
                    @endforeach
                </flux:select>
                <flux:input wire:model="title" :placeholder="__('Judul')" required />
                <flux:input wire:model="cost" type="number" step="0.01" :placeholder="__('Perkiraan biaya')" />
                <flux:input wire:model="reported_at" type="date" required />
                <flux:button type="submit" variant="primary">{{ __('Buat') }}</flux:button>
                <flux:input wire:model="description" :placeholder="__('Deskripsi')" class="md:col-span-5" />
            </form>
        </flux:card>

        <flux:card>
            <flux:select wire:model.live="status" class="mb-3 max-w-xs">
                <flux:select.option value="">{{ __('Semua Status') }}</flux:select.option>
                <flux:select.option value="open">{{ __('Open') }}</flux:select.option>
                <flux:select.option value="in_progress">{{ __('Dikerjakan') }}</flux:select.option>
                <flux:select.option value="done">{{ __('Selesai') }}</flux:select.option>
            </flux:select>

            <div class="overflow-x-auto"><flux:table>
                <flux:table.columns>
                    <flux:table.column>{{ __('Kamar') }}</flux:table.column>
                    <flux:table.column>{{ __('Judul') }}</flux:table.column>
                    <flux:table.column>{{ __('Dilaporkan') }}</flux:table.column>
                    <flux:table.column>{{ __('Biaya') }}</flux:table.column>
                    <flux:table.column>{{ __('Status') }}</flux:table.column>
                    <flux:table.column></flux:table.column>
                </flux:table.columns>
                <flux:table.rows>
                    @forelse ($this->requests as $request)
                        <flux:table.row>
                            <flux:table.cell>{{ $request->room->room_code }}</flux:table.cell>
                            <flux:table.cell>{{ $request->title }}</flux:table.cell>
                            <flux:table.cell>{{ $request->reported_at->format('d M Y') }}</flux:table.cell>
                            <flux:table.cell>{{ $this->rupiah((float) $request->cost) }}</flux:table.cell>
                            <flux:table.cell>
                                @php($mc = ['open' => 'zinc', 'in_progress' => 'amber', 'done' => 'green'][$request->status])
                                <flux:badge size="sm" :color="$mc">{{ $request->status }}</flux:badge>
                            </flux:table.cell>
                            <flux:table.cell>
                                <flux:dropdown>
                                    <flux:button size="xs" icon="ellipsis-horizontal" />
                                    <flux:menu>
                                        <flux:menu.item wire:click="setStatus({{ $request->id }}, 'open')">{{ __('Set Open') }}</flux:menu.item>
                                        <flux:menu.item wire:click="setStatus({{ $request->id }}, 'in_progress')">{{ __('Set Dikerjakan') }}</flux:menu.item>
                                        <flux:menu.item wire:click="setStatus({{ $request->id }}, 'done')">{{ __('Set Selesai (catat biaya)') }}</flux:menu.item>
                                    </flux:menu>
                                </flux:dropdown>
                            </flux:table.cell>
                        </flux:table.row>
                    @empty
                        <flux:table.row><flux:table.cell colspan="6">
                            <div class="flex flex-col items-center gap-2 py-8 text-center">
                                <flux:icon name="wrench-screwdriver" variant="outline" class="size-8 text-zinc-300 dark:text-zinc-600" />
                                <flux:text class="text-sm text-zinc-500">{{ __('Belum ada permintaan.') }}</flux:text>
                            </div>
                        </flux:table.cell></flux:table.row>
                    @endforelse
                </flux:table.rows>
            </flux:table></div>
        </flux:card>

        <div>{{ $this->requests->links() }}</div>
    </div>
</div>
