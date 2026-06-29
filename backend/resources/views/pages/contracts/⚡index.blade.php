<?php

use App\Models\TenantContract;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

new #[Title('Penyewa & Kontrak')] class extends Component {
    use WithPagination;

    #[Url]
    public string $search = '';

    #[Url]
    public string $status = '';

    public function updating(): void
    {
        $this->resetPage();
    }

    #[Computed]
    public function contracts()
    {
        return TenantContract::query()
            ->with('room')
            ->when($this->search !== '', fn ($q) => $q->where(fn ($w) => $w
                ->where('tenant_name', 'like', "%{$this->search}%")
                ->orWhere('phone', 'like', "%{$this->search}%")))
            ->when($this->status !== '', fn ($q) => $q->where('status', $this->status))
            ->latest('contract_start')
            ->paginate(15);
    }

    public function rupiah(float $value): string
    {
        return 'Rp '.number_format($value, 0, ',', '.');
    }
}; ?>

<div>
    <div class="flex flex-col gap-6">
        <x-page-header :title="__('Penyewa & Kontrak')" :subtitle="__('Kelola penyewa, kontrak & deposit')" icon="users">
            <x-slot:actions>
                <flux:button :href="route('contracts.create')" icon="plus" variant="primary" wire:navigate>{{ __('Tambah Kontrak') }}</flux:button>
            </x-slot:actions>
        </x-page-header>

        <flux:card>
            <div class="grid gap-3 md:grid-cols-3">
                <flux:input wire:model.live.debounce.300ms="search" :placeholder="__('Cari nama / telepon...')" icon="magnifying-glass" class="md:col-span-2" />
                <flux:select wire:model.live="status" :placeholder="__('Semua Status')">
                    <flux:select.option value="">{{ __('Semua Status') }}</flux:select.option>
                    <flux:select.option value="active">{{ __('Aktif') }}</flux:select.option>
                    <flux:select.option value="terminated">{{ __('Diakhiri') }}</flux:select.option>
                    <flux:select.option value="completed">{{ __('Selesai') }}</flux:select.option>
                </flux:select>
            </div>
        </flux:card>

        <flux:card>
            <div class="overflow-x-auto"><flux:table>
                <flux:table.columns>
                    <flux:table.column>{{ __('Penyewa') }}</flux:table.column>
                    <flux:table.column>{{ __('Kamar') }}</flux:table.column>
                    <flux:table.column>{{ __('Periode') }}</flux:table.column>
                    <flux:table.column>{{ __('Sewa') }}</flux:table.column>
                    <flux:table.column>{{ __('Pembayaran') }}</flux:table.column>
                    <flux:table.column>{{ __('Status') }}</flux:table.column>
                    <flux:table.column></flux:table.column>
                </flux:table.columns>
                <flux:table.rows>
                    @forelse ($this->contracts as $contract)
                        <flux:table.row>
                            <flux:table.cell>
                                <div class="flex items-center gap-2">
                                    {{ $contract->tenant_name }}
                                    @if ($contract->is_blacklisted)
                                        <flux:badge size="sm" color="red">{{ __('Blacklist') }}</flux:badge>
                                    @endif
                                </div>
                            </flux:table.cell>
                            <flux:table.cell>{{ $contract->room->room_code }}</flux:table.cell>
                            <flux:table.cell>{{ $contract->contract_start->format('d/m/y') }} - {{ $contract->contract_end->format('d/m/y') }}</flux:table.cell>
                            <flux:table.cell>{{ $this->rupiah((float) $contract->monthly_rent) }}</flux:table.cell>
                            <flux:table.cell>
                                @php($pc = ['current' => 'green', 'overdue' => 'red', 'paid_ahead' => 'blue'][$contract->payment_status])
                                <flux:badge size="sm" :color="$pc">{{ $contract->payment_status }}</flux:badge>
                            </flux:table.cell>
                            <flux:table.cell><flux:badge size="sm">{{ $contract->status }}</flux:badge></flux:table.cell>
                            <flux:table.cell><flux:button size="xs" :href="route('contracts.show', $contract)" wire:navigate>{{ __('Detail') }}</flux:button></flux:table.cell>
                        </flux:table.row>
                    @empty
                        <flux:table.row>
                            <flux:table.cell colspan="7">
                                <div class="flex flex-col items-center gap-2 py-8 text-center">
                                    <flux:icon name="users" variant="outline" class="size-8 text-zinc-300 dark:text-zinc-600" />
                                    <flux:text class="text-sm text-zinc-500">{{ __('Belum ada kontrak.') }}</flux:text>
                                </div>
                            </flux:table.cell>
                        </flux:table.row>
                    @endforelse
                </flux:table.rows>
            </flux:table></div>
        </flux:card>

        <div>{{ $this->contracts->links() }}</div>
    </div>
</div>
