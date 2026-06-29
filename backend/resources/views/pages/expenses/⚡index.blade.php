<?php

use App\Models\Expense;
use App\Models\RentalRoom;
use Flux\Flux;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

new #[Title('Pengeluaran')] class extends Component {
    use WithPagination;

    public ?int $room_id = null;
    public string $category = '';
    public ?string $description = null;
    public string $amount = '';
    public string $spent_at = '';

    public function mount(): void
    {
        $this->spent_at = now()->toDateString();
    }

    #[Computed]
    public function expenses()
    {
        return Expense::query()->with('room')->latest('spent_at')->paginate(15);
    }

    #[Computed]
    public function rooms()
    {
        return RentalRoom::query()->orderBy('room_code')->get();
    }

    public function save(): void
    {
        $validated = $this->validate([
            'room_id' => ['nullable', 'exists:rental_rooms,id'],
            'category' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'amount' => ['required', 'numeric', 'min:0'],
            'spent_at' => ['required', 'date'],
        ]);

        Expense::create($validated);
        $this->reset(['room_id', 'category', 'description', 'amount']);
        $this->spent_at = now()->toDateString();
        unset($this->expenses);
        Flux::toast(variant: 'success', text: __('Pengeluaran dicatat.'));
    }

    public function delete(int $id): void
    {
        Expense::findOrFail($id)->delete();
        unset($this->expenses);
        Flux::toast(variant: 'success', text: __('Pengeluaran dihapus.'));
    }

    public function rupiah(float $value): string
    {
        return 'Rp '.number_format($value, 0, ',', '.');
    }
}; ?>

<div>
    <div class="flex flex-col gap-6">
        <x-page-header :title="__('Pengeluaran')" :subtitle="__('Pengeluaran operasional & maintenance')" icon="arrow-trending-down" />

        <flux:card>
            <flux:heading size="lg" class="mb-3">{{ __('Tambah Pengeluaran') }}</flux:heading>
            <form wire:submit="save" class="grid gap-3 md:grid-cols-5">
                <flux:select wire:model="room_id" :placeholder="__('Kamar (opsional)')">
                    <flux:select.option value="">{{ __('Umum / Operasional') }}</flux:select.option>
                    @foreach ($this->rooms as $room)
                        <flux:select.option value="{{ $room->id }}">{{ $room->room_code }}</flux:select.option>
                    @endforeach
                </flux:select>
                <flux:input wire:model="category" :placeholder="__('Kategori')" required />
                <flux:input wire:model="amount" type="number" step="0.01" :placeholder="__('Jumlah')" required />
                <flux:input wire:model="spent_at" type="date" required />
                <flux:button type="submit" variant="primary">{{ __('Simpan') }}</flux:button>
                <flux:input wire:model="description" :placeholder="__('Deskripsi')" class="md:col-span-5" />
            </form>
        </flux:card>

        <flux:card>
            <div class="overflow-x-auto"><flux:table>
                <flux:table.columns>
                    <flux:table.column>{{ __('Tanggal') }}</flux:table.column>
                    <flux:table.column>{{ __('Kategori') }}</flux:table.column>
                    <flux:table.column>{{ __('Kamar') }}</flux:table.column>
                    <flux:table.column>{{ __('Deskripsi') }}</flux:table.column>
                    <flux:table.column>{{ __('Jumlah') }}</flux:table.column>
                    <flux:table.column></flux:table.column>
                </flux:table.columns>
                <flux:table.rows>
                    @forelse ($this->expenses as $expense)
                        <flux:table.row>
                            <flux:table.cell>{{ $expense->spent_at->format('d M Y') }}</flux:table.cell>
                            <flux:table.cell>{{ $expense->category }}</flux:table.cell>
                            <flux:table.cell>{{ $expense->room?->room_code ?? '-' }}</flux:table.cell>
                            <flux:table.cell>{{ $expense->description ?? '-' }}</flux:table.cell>
                            <flux:table.cell>{{ $this->rupiah((float) $expense->amount) }}</flux:table.cell>
                            <flux:table.cell><flux:button size="xs" variant="danger" wire:click="delete({{ $expense->id }})" wire:confirm="{{ __('Hapus?') }}">{{ __('Hapus') }}</flux:button></flux:table.cell>
                        </flux:table.row>
                    @empty
                        <flux:table.row><flux:table.cell colspan="6">
                            <div class="flex flex-col items-center gap-2 py-8 text-center">
                                <flux:icon name="arrow-trending-down" variant="outline" class="size-8 text-zinc-300 dark:text-zinc-600" />
                                <flux:text class="text-sm text-zinc-500">{{ __('Belum ada pengeluaran.') }}</flux:text>
                            </div>
                        </flux:table.cell></flux:table.row>
                    @endforelse
                </flux:table.rows>
            </flux:table></div>
        </flux:card>

        <div>{{ $this->expenses->links() }}</div>
    </div>
</div>
