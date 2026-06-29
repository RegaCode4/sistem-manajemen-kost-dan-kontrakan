<?php

use App\Models\Invoice;
use App\Services\InvoiceService;
use Flux\Flux;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

new #[Title('Invoice')] class extends Component {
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
    public function invoices()
    {
        return Invoice::query()
            ->with(['contract.room', 'payments'])
            ->when($this->search !== '', fn ($q) => $q->where('invoice_number', 'like', "%{$this->search}%")
                ->orWhereHas('contract', fn ($c) => $c->where('tenant_name', 'like', "%{$this->search}%")))
            ->when($this->status !== '', fn ($q) => $q->where('status', $this->status))
            ->latest('period_month')
            ->paginate(15);
    }

    public function generateMonthly(): void
    {
        $count = app(InvoiceService::class)->generateForAllActiveContracts(now());
        unset($this->invoices);
        Flux::toast(variant: 'success', text: __(':count invoice dibuat.', ['count' => $count]));
    }

    public function rupiah(float $value): string
    {
        return 'Rp '.number_format($value, 0, ',', '.');
    }
}; ?>

<div>
    <div class="flex flex-col gap-6">
        <x-page-header :title="__('Invoice')" :subtitle="__('Tagihan sewa bulanan & status pembayaran')" icon="document-text">
            <x-slot:actions>
                <flux:button wire:click="generateMonthly" icon="document-plus" variant="primary" wire:confirm="{{ __('Buat invoice untuk semua kontrak aktif bulan ini?') }}">{{ __('Generate Invoice Bulanan') }}</flux:button>
            </x-slot:actions>
        </x-page-header>

        <flux:card>
            <div class="grid gap-3 md:grid-cols-3">
                <flux:input wire:model.live.debounce.300ms="search" :placeholder="__('Cari no invoice / penyewa...')" icon="magnifying-glass" class="md:col-span-2" />
                <flux:select wire:model.live="status" :placeholder="__('Semua Status')">
                    <flux:select.option value="">{{ __('Semua Status') }}</flux:select.option>
                    <flux:select.option value="unpaid">{{ __('Belum Bayar') }}</flux:select.option>
                    <flux:select.option value="paid">{{ __('Lunas') }}</flux:select.option>
                    <flux:select.option value="overdue">{{ __('Terlambat') }}</flux:select.option>
                    <flux:select.option value="partial">{{ __('Sebagian') }}</flux:select.option>
                </flux:select>
            </div>
        </flux:card>

        <flux:card>
            <div class="overflow-x-auto"><flux:table>
                <flux:table.columns>
                    <flux:table.column>{{ __('No Invoice') }}</flux:table.column>
                    <flux:table.column>{{ __('Penyewa') }}</flux:table.column>
                    <flux:table.column>{{ __('Periode') }}</flux:table.column>
                    <flux:table.column>{{ __('Total') }}</flux:table.column>
                    <flux:table.column>{{ __('Jatuh Tempo') }}</flux:table.column>
                    <flux:table.column>{{ __('Status') }}</flux:table.column>
                    <flux:table.column></flux:table.column>
                </flux:table.columns>
                <flux:table.rows>
                    @forelse ($this->invoices as $invoice)
                        <flux:table.row>
                            <flux:table.cell>{{ $invoice->invoice_number }}</flux:table.cell>
                            <flux:table.cell>{{ $invoice->contract->tenant_name }}</flux:table.cell>
                            <flux:table.cell>{{ $invoice->period_month->format('M Y') }}</flux:table.cell>
                            <flux:table.cell>{{ $this->rupiah($invoice->totalDue()) }}</flux:table.cell>
                            <flux:table.cell>{{ $invoice->due_date->format('d M Y') }}</flux:table.cell>
                            <flux:table.cell>
                                @php($sc = ['unpaid' => 'zinc', 'paid' => 'green', 'overdue' => 'red', 'partial' => 'amber'][$invoice->status])
                                <flux:badge size="sm" :color="$sc">{{ $invoice->status }}</flux:badge>
                            </flux:table.cell>
                            <flux:table.cell>
                                <div class="flex gap-1">
                                    <flux:button size="xs" :href="route('invoices.show', $invoice)" wire:navigate>{{ __('Lihat') }}</flux:button>
                                    <flux:button size="xs" :href="route('invoices.pdf', $invoice)" icon="arrow-down-tray">PDF</flux:button>
                                </div>
                            </flux:table.cell>
                        </flux:table.row>
                    @empty
                        <flux:table.row><flux:table.cell colspan="7">
                            <div class="flex flex-col items-center gap-2 py-8 text-center">
                                <flux:icon name="document-text" variant="outline" class="size-8 text-zinc-300 dark:text-zinc-600" />
                                <flux:text class="text-sm text-zinc-500">{{ __('Belum ada invoice.') }}</flux:text>
                            </div>
                        </flux:table.cell></flux:table.row>
                    @endforelse
                </flux:table.rows>
            </flux:table></div>
        </flux:card>

        <div>{{ $this->invoices->links() }}</div>
    </div>
</div>
